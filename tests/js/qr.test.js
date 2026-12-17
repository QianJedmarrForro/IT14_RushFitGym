import test from 'node:test';
import assert from 'node:assert/strict';
import QRCode from 'qrcode';
import { decodeQr, createAttendanceClient } from '../../resources/js/qr-core.js';

test('a generated membership QR decodes to the exact member ID offline', () => {
    const qr = QRCode.create('RFG-000123');
    const scale = 8, margin = 4, size = (qr.modules.size + margin * 2) * scale;
    const data = new Uint8ClampedArray(size * size * 4).fill(255);
    for (let y = 0; y < size; y++) for (let x = 0; x < size; x++) {
        const row = Math.floor(y / scale) - margin, col = Math.floor(x / scale) - margin;
        if (row >= 0 && col >= 0 && row < qr.modules.size && col < qr.modules.size && qr.modules.get(row, col)) {
            const offset = (y * size + x) * 4;
            data[offset] = data[offset + 1] = data[offset + 2] = 0;
        }
    }
    assert.equal(decodeQr({ data, width: size, height: size }), 'RFG-000123');
    assert.equal(decodeQr({ data: new Uint8ClampedArray(400).fill(255), width: 10, height: 10 }), null);
});

test('attendance submission trims scanned ID, forwards CSRF, and reports backend rejection', async () => {
    let received;
    const client = createAttendanceClient('/scan', 'csrf-value', async (url, options) => {
        received = { url, ...options };
        return { ok: false, json: async () => ({ message: 'Membership is expired.' }) };
    });
    await assert.rejects(client(' RFG-000123 '), /Membership is expired/);
    assert.equal(received.url, '/scan');
    assert.deepEqual(JSON.parse(received.body), { member_id: 'RFG-000123' });
    assert.equal(received.headers['X-CSRF-TOKEN'], 'csrf-value');
    await assert.rejects(client(''), /member ID/);
});

test('a lost response reuses the scan key until the server acknowledges it', async () => {
    const keys = [];
    const submit = createAttendanceClient('/scan', 'csrf', async (_, options) => {
        keys.push(options.headers['Idempotency-Key']);
        if (keys.length === 1) throw new Error('Offline');
        return { ok: true, json: async () => ({ action: 'checked_in' }) };
    });
    await assert.rejects(submit('QA-1'), /Offline/);
    await submit('QA-1');
    await submit('QA-1');
    assert.match(keys[0], /^[0-9a-f-]{36}$/);
    assert.equal(keys[0], keys[1]);
    assert.notEqual(keys[1], keys[2]);
});
