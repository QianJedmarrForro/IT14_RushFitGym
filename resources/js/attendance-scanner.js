import { decodeQr, createAttendanceClient } from './qr-core';

const scanner = document.getElementById('attendanceScanner');
if (scanner) {
    const video = document.getElementById('scanVideo');
    const output = document.getElementById('scanResult');
    const cameraButton = document.getElementById('startCamera');
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d', { willReadFrequently: true });
    const submit = createAttendanceClient(scanner.dataset.url, scanner.dataset.csrf);
    let stream = null, busy = false, generation = 0;

    function stop() {
        generation++;
        stream?.getTracks().forEach(track => track.stop());
        stream = null;
        video.srcObject = null;
        cameraButton.disabled = false;
    }

    async function record(code) {
        if (busy) return;
        busy = true;
        stop(); // One scan per start prevents a QR left in view from repeatedly toggling attendance.
        output.textContent = 'Recording attendance…';
        try {
            const result = await submit(code);
            output.textContent = `${result.message} (${result.member_id}, ${result.time})`;
            document.getElementById('memberId').value = code.trim();
        } catch (error) {
            output.textContent = error.message;
        } finally {
            busy = false;
        }
    }

    function readFrame(source, width, height) {
        const ratio = Math.min(1, 1200 / Math.max(width, height));
        canvas.width = Math.max(1, Math.round(width * ratio));
        canvas.height = Math.max(1, Math.round(height * ratio));
        context.drawImage(source, 0, 0, canvas.width, canvas.height);
        return decodeQr(context.getImageData(0, 0, canvas.width, canvas.height));
    }

    cameraButton.addEventListener('click', async () => {
        if (busy) return;
        stop();
        const current = generation;
        cameraButton.disabled = true;
        try {
            if (!navigator.mediaDevices?.getUserMedia) throw new Error('Camera requires localhost or HTTPS. Use a QR image or member ID below.');
            const requested = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            if (current !== generation) { requested.getTracks().forEach(track => track.stop()); return; }
            stream = requested;
            video.srcObject = stream;
            await video.play();
            output.textContent = 'Hold one member QR in view. Scanning stops after one result.';
            const tick = () => {
                if (!stream || current !== generation) return;
                if (video.readyState >= 2) {
                    const code = readFrame(video, video.videoWidth, video.videoHeight);
                    if (code) { void record(code); return; }
                }
                requestAnimationFrame(tick);
            };
            tick();
        } catch (error) {
            stop();
            output.textContent = `Camera unavailable: ${error.message} Use image upload or member ID.`;
        }
    });

    document.getElementById('stopCamera').addEventListener('click', stop);
    document.getElementById('manualScan').addEventListener('submit', event => {
        event.preventDefault();
        void record(document.getElementById('memberId').value);
    });
    document.getElementById('qrImage').addEventListener('change', async event => {
        const file = event.target.files[0];
        if (!file || busy) return;
        stop();
        if (file.size > 10 * 1024 * 1024) { output.textContent = 'Choose a QR image smaller than 10 MB.'; return; }
        let bitmap;
        try {
            bitmap = await createImageBitmap(file);
            const code = readFrame(bitmap, bitmap.width, bitmap.height);
            if (!code) throw new Error('No readable QR code found in this image.');
            await record(code);
        } catch (error) {
            output.textContent = error.message;
        } finally {
            bitmap?.close();
            event.target.value = '';
        }
    });
    window.addEventListener('pagehide', stop);
}
