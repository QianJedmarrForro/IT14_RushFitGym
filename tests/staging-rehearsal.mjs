// Run against a locally built production image. Never reads a project .env or host database.
import { spawnSync } from 'node:child_process';
import { randomBytes, createCipheriv, createDecipheriv } from 'node:crypto';
import { setTimeout as delay } from 'node:timers/promises';
import assert from 'node:assert/strict';

const image = process.argv[2];
const previous = process.argv[3];
if (previous?.startsWith('-')) throw new Error('Provide a local rollback image tag.');
if (!image || image.startsWith('-')) throw new Error('Provide the local production image tag.');
const prefix = 'rushfit-rehearsal-' + randomBytes(8).toString('hex');
const db = prefix + '-db';
const app = prefix + '-app';
const root = randomBytes(24).toString('hex');
const password = randomBytes(24).toString('hex');
const variables = {
    APP_ENV: 'production', APP_DEBUG: 'false', APP_URL: 'https://gym.example',
    APP_KEY: 'base64:' + randomBytes(32).toString('base64'),
    SESSION_SECURE_COOKIE: 'true', SESSION_DRIVER: 'database', CACHE_STORE: 'database',
    DB_CONNECTION: 'mysql', DB_HOST: db, DB_PORT: '3306', DB_DATABASE: 'rehearsal',
    DB_USERNAME: 'rehearsal', DB_PASSWORD: password, PORT: '8765',
    RAILWAY_ENVIRONMENT_ID: 'local-rehearsal',
};

function docker(label, args, env = {}, input) {
    const result = spawnSync('docker', args, {
        input, env: { ...process.env, ...env }, timeout: 180000, maxBuffer: 16 * 1024 * 1024,
    });
    // Neither Docker arguments nor command output should appear in CI failure reports.
    if (result.status !== 0) throw new Error(label + ' failed. Review the isolated runtime configuration.');
    return result.stdout;
}

const appOptions = ['--network', prefix, ...Object.keys(variables).flatMap(name => ['-e', name])];
const sql = (statement, database = 'rehearsal') => docker('SQL check',
    ['exec', '-e', 'MYSQL_PWD', db, 'mysql', '-uroot', '-N', '-B', database, '-e', statement],
    { MYSQL_PWD: root }).toString().trim();

async function ready(check, name) {
    for (let attempt = 0; attempt < 90; attempt++) {
        try { if (await check()) return; } catch { /* Startup is still in progress. */ }
        await delay(1000);
    }
    throw new Error(name + ' failed readiness checks.');
}

const started = [];
let networkCreated = false;
try {
    docker('Check local image', ['image', 'inspect', image, '--format', '{{.Id}}']);
    docker('Create isolated network', ['network', 'create', prefix]);
    networkCreated = true;
    docker('Start new temporary MySQL', [
        'run', '--rm', '-d', '--name', db, '--network', prefix, '--tmpfs', '/var/lib/mysql',
        '-e', 'MYSQL_ROOT_PASSWORD', '-e', 'MYSQL_DATABASE=rehearsal', '-e', 'MYSQL_USER=rehearsal',
        '-e', 'MYSQL_PASSWORD', 'mysql:8.4',
    ], { MYSQL_ROOT_PASSWORD: root, MYSQL_PASSWORD: password });
    started.push(db);
    await ready(() => docker('MySQL readiness',
        ['exec', '-e', 'MYSQL_PWD', db, 'mysql', '--protocol=TCP', '-h127.0.0.1', '-urehearsal', 'rehearsal', '-N', '-e', 'SELECT 1'],
        { MYSQL_PWD: password }).toString().trim() === '1', 'MySQL');

    docker('Pre-deploy migrations', ['run', '--rm', '--pull=never', ...appOptions,
        image, 'php', 'artisan', 'migrate', '--force', '--no-interaction'], variables);
    assert.equal(sql('SELECT COUNT(*) FROM users'), '0', 'Unexpected seeded users');
    docker('Start production runtime', ['run', '--rm', '-d', '--pull=never', '--name', app,
        ...appOptions, '-p', '127.0.0.1::8765', image], variables);
    started.push(app);
    const socket = docker('Find local port', ['port', app, '8765/tcp']).toString().trim();
    assert.match(socket, /^127\.0\.0\.1:\d+$/);
    const request = path => fetch('http://' + socket + path, {
        headers: { 'X-Forwarded-Proto': 'https', 'X-Forwarded-Host': 'gym.example' },
        redirect: 'manual', signal: AbortSignal.timeout(4000),
    });
    await ready(async () => (await request('/up')).status === 200, 'Web server');
    const login = await request('/login');
    assert.equal(login.status, 200);
    assert.ok(login.headers.getSetCookie().some(cookie => /; secure/i.test(cookie) && /; httponly/i.test(cookie)),
        'Session cookie must be secure and HTTP-only');
    assert.equal((await request('/admin')).headers.get('location'), 'https://gym.example/login');
    assert.equal(sql('SELECT COUNT(*) FROM users'), '0', 'Web startup created a user');
    console.log('PASS separate migrations, empty account roster, health, secure cookies and admin redirect');

    // Synthetic marker only, never real records. Hold both the key and backup in process memory.
    sql("CREATE TABLE restore_probe (id INT PRIMARY KEY, marker VARCHAR(32)); INSERT INTO restore_probe VALUES (1, 'synthetic')");
    const dump = docker('Create synthetic dump', ['exec', '-e', 'MYSQL_PWD', db, 'mysqldump',
        '-uroot', '--single-transaction', '--no-tablespaces', '--set-gtid-purged=OFF', 'rehearsal'], { MYSQL_PWD: root });
    const key = randomBytes(32);
    const nonce = randomBytes(12);
    const cipher = createCipheriv('aes-256-gcm', key, nonce);
    const encrypted = Buffer.concat([cipher.update(dump), cipher.final()]);
    const decrypt = createDecipheriv('aes-256-gcm', key, nonce);
    decrypt.setAuthTag(cipher.getAuthTag());
    const verified = Buffer.concat([decrypt.update(encrypted), decrypt.final()]);
    assert.ok(dump.equals(verified));
    sql('CREATE DATABASE restored');
    docker('Restore synthetic backup', ['exec', '-i', '-e', 'MYSQL_PWD', db, 'mysql', '-uroot', 'restored'],
        { MYSQL_PWD: root }, verified);
    assert.equal(sql('SELECT marker FROM restore_probe WHERE id=1', 'restored'), 'synthetic');
    for (const table of ['migrations', 'membership_plans', 'users', 'sessions']) {
        const query = 'SELECT COUNT(*) FROM ' + table;
        assert.equal(sql(query), sql(query, 'restored'));
    }
    console.log('PASS authenticated encryption and restore into an independent schema');

    sql("GRANT ALL ON restored.* TO 'rehearsal'@'%'");
    for (const [target, label] of [[image, 'candidate'], [previous, 'previous']]) {
        if (!target) continue;
        const name = prefix + '-' + label;
        docker('Check restored runtime', ['run', '--rm', '-d', '--pull=never', '--name', name,
            ...appOptions, '-p', '127.0.0.1::8765', target], { ...variables, DB_DATABASE: 'restored' });
        started.push(name);
        const restoredPort = docker('Inspect restored port', ['port', name, '8765/tcp']).toString().trim();
        assert.match(restoredPort, /^127\.0\.0\.1:\d+$/);
        const sessionCount = Number(sql('SELECT COUNT(*) FROM sessions', 'restored'));
        await ready(async () => (await fetch('http://' + restoredPort + '/login', {
            redirect: 'manual', signal: AbortSignal.timeout(4000),
        })).status === 200, label);
        assert.ok(Number(sql('SELECT COUNT(*) FROM sessions', 'restored')) > sessionCount,
            'Login did not use the restored database');
        assert.equal(sql('SELECT COUNT(*) FROM users', 'restored'), '0');
        console.log('PASS ' + label + ' image login and session storage on the restored schema');
    }
} finally {
    for (const container of started.reverse()) {
        try { docker('Stop temporary service', ['stop', container]); }
        catch { console.error('Check temporary service ' + container); process.exitCode = 1; }
    }
    if (networkCreated) docker('Remove test network', ['network', 'rm', prefix]);
}
