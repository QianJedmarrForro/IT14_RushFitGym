import jsQR from 'jsqr';

export function decodeQr(image) {
    return jsQR(image.data, image.width, image.height)?.data ?? null;
}

export function createAttendanceClient(url, csrf, fetcher = fetch) {
    return async (value) => {
        const memberId = value.trim();
        if (!memberId || memberId.length > 50) throw new Error('Enter a valid member ID.');
        const response = await fetcher(url, {
            method: 'POST',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ member_id: memberId }),
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Attendance could not be recorded.');
        return result;
    };
}
