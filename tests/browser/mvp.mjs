import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import fs from 'node:fs/promises';

// Run only against a disposable seeded demo database; this imports 12 members.
const baseURL = process.env.MVP_BASE_URL || 'http://localhost:8014';
const browser = await chromium.launch({ channel: process.env.PLAYWRIGHT_CHANNEL || 'chrome', headless: true });
const contexts = [];
const errors = [];
async function newPage() {
    const context = await browser.newContext({ baseURL });
    contexts.push(context);
    await context.route('**/*', route => new URL(route.request().url()).origin === new URL(baseURL).origin ? route.continue() : route.abort());
    const page = await context.newPage();
    page.on('pageerror', error => errors.push(error.message));
    return page;
}
async function login(page, role, email, password) {
    await page.goto('/login');
    await page.locator(`label:has(input[value="${role}"])`).click();
    await page.locator('#email').fill(email);
    await page.locator('#password').fill(password);
    await page.locator('button[type="submit"]').click();
    await page.waitForURL(url => !url.pathname.endsWith('/login'));
}
try {
    const staff = await newPage();
    await login(staff, 'staff', 'admin@rushgym.test', 'RushAdmin123!');
    await staff.goto('/admin/members/import');
    const suffix = Date.now();
    let csv = await fs.readFile(new URL('../../docs/sample-members.csv', import.meta.url), 'utf8');
    csv = csv.replaceAll('@example.com', `.${suffix}@example.com`);
    await staff.locator('#file').setInputFiles({ name: 'members.csv', mimeType: 'text/csv', buffer: Buffer.from(csv) });
    await staff.getByRole('button', { name: 'Import members', exact: true }).click();
    await staff.getByText('12 members imported').waitFor();
    const credentialRow = staff.locator('tr').filter({ hasText: `ana.cruz.${suffix}@example.com` });
    const password = await credentialRow.locator('code').innerText();
    const member = await newPage();
    await login(member, 'member', `ana.cruz.${suffix}@example.com`, password);
    assert.match(member.url(), /change-password/);
    await member.locator('[name="current_password"]').fill(password);
    await member.locator('[name="password"]').fill('BrowserDemo123!');
    await member.locator('[name="password_confirmation"]').fill('BrowserDemo123!');
    await member.locator('button[type="submit"]').last().click();
    await member.getByText('Your password was changed successfully.').waitFor();
    await member.goto('/member/home');
    assert.equal(await member.locator('#memberPass').count(), 0);
    await staff.goto('/admin/approval-reviews');
    await staff.locator('article').filter({ hasText: 'Ana Cruz' }).first().getByRole('button', { name: 'Approve member', exact: true }).click();
    await member.reload();
    await member.getByText('Awaiting payment', { exact: true }).waitFor();
    await staff.goto('/admin/payments');
    await staff.locator('tr').filter({ hasText: 'Ana Cruz' }).first().getByRole('button', { name: 'Approve', exact: true }).click();
    await member.reload();
    await member.locator('#qrCode canvas').waitFor();
    const memberId = await member.locator('#memberPass').getAttribute('data-member-id');
    const png = await member.locator('#qrCode canvas').evaluate(canvas => canvas.toDataURL('image/png'));
    await staff.goto('/admin/scan-qr');
    await staff.locator('#qrImage').setInputFiles({ name: 'pass.png', mimeType: 'image/png', buffer: Buffer.from(png.split(',')[1], 'base64') });
    await staff.getByText(/Ana Cruz checked in successfully/).waitFor();
    // Simulate a separate checkout outside the five-second duplicate window.
    await new Promise(resolve => setTimeout(resolve, 5100));
    await staff.locator('#memberId').fill(memberId);
    await staff.getByRole('button', { name: 'Record attendance' }).click();
    await staff.getByText(/Ana Cruz checked out successfully/).waitFor();
    await member.goto('/member/attendance');
    await member.getByRole('heading', { name: 'Attendance history', exact: true }).waitFor();
    const denied = await member.goto('/admin/members/import');
    assert.equal(denied.status(), 403);
    await staff.goto('/admin/scan-qr');
    await staff.locator('#memberId').fill('RFG-INVALID');
    await staff.getByRole('button', { name: 'Record attendance' }).click();
    await staff.getByText(/invalid or the membership is not approved/).waitFor();
    await fs.mkdir('tmp/browser', { recursive: true });
    await staff.screenshot({ path: 'tmp/browser/scanner.png', fullPage: true });
    assert.deepEqual(errors, []);
    console.log('PASS: imported-member password change, separate approvals, offline QR generation/image decode, manual checkout, history, and role denial on MySQL.');
} finally {
    await Promise.all(contexts.map(context => context.close()));
    await browser.close();
}
