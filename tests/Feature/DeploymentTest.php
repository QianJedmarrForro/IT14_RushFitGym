<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\DB;
use Pdo\Mysql;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    public function test_railway_release_includes_the_production_docker_configuration(): void
    {
        $this->assertFileExists(base_path('railway.json'));
        $config = json_decode(file_get_contents(base_path('railway.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('DOCKERFILE', $config['build']['builder']);
        $this->assertSame('Dockerfile', $config['build']['dockerfilePath']);
        $this->assertSame(['php artisan migrate --force'], $config['deploy']['preDeployCommand']);
        $this->assertSame('/up', $config['deploy']['healthcheckPath']);
        $this->assertArrayNotHasKey('startCommand', $config['deploy']);

        $workflow = file_get_contents(base_path('.github/workflows/deploy.yml'));
        $this->assertMatchesRegularExpression('/git archive HEAD [^\\n]*\\brailway\\.json\\b/', $workflow);
    }

    public function test_direct_requests_cannot_spoof_the_public_host_or_scheme(): void
    {
        $this->withHeaders([
            'X-Forwarded-Host' => 'spoof.example',
            'X-Forwarded-Proto' => 'https',
        ])->get('http://local.example/admin')->assertRedirect('http://local.example/login');
    }

    public function test_query_failures_do_not_interpolate_sensitive_bindings(): void
    {
        try {
            DB::select('SELECT * FROM missing_test_table WHERE email = ?', ['private@example.test']);
            $this->fail('The missing table should trigger a query exception.');
        } catch (QueryException $e) {
            $this->assertStringNotContainsString('private@example.test', $e->getMessage());
        }
    }

    public function test_mysql_with_a_ca_verifies_the_server_certificate(): void
    {
        if (! extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('Requires the MySQL PDO driver.');
        }

        $env = Env::getRepository();
        $original = $env->get('MYSQL_ATTR_SSL_CA');
        try {
            $env->set('MYSQL_ATTR_SSL_CA', '/certs/root.pem');
            $options = (require config_path('database.php'))['connections']['mysql']['options'];
            $this->assertSame('/certs/root.pem', $options[Mysql::ATTR_SSL_CA]);
            $this->assertTrue($options[Mysql::ATTR_SSL_VERIFY_SERVER_CERT] ?? false);
        } finally {
            $original === null ? $env->clear('MYSQL_ATTR_SSL_CA') : $env->set('MYSQL_ATTR_SSL_CA', $original);
        }
    }
}
