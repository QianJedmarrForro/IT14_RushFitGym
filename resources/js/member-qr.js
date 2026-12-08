import QRCode from 'qrcode';

const pass = document.getElementById('memberPass');
if (pass) {
    const canvas = document.createElement('canvas');
    document.getElementById('qrCode').append(canvas);
    QRCode.toCanvas(canvas, pass.dataset.memberId, { width: 250, margin: 4 }).catch(() => {
        document.getElementById('qrCode').textContent = `Show staff your member ID: ${pass.dataset.memberId}`;
    });
    document.getElementById('downloadQr').addEventListener('click', () => {
        const link = document.createElement('a');
        link.href = canvas.toDataURL('image/png');
        link.download = `rush-membership-${pass.dataset.memberId}.png`;
        link.click();
    });
}
