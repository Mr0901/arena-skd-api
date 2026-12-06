<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use PDO;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_mysql_ssl_ca_option_supports_tidb_cloud_and_filters_empty_value_locally(): void
    {
        $dbConfigPath = config_path('database.php');
        $rawConfig = file_get_contents($dbConfigPath);
        $this->assertIsString($rawConfig);
        $this->assertStringContainsString("PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA')", $rawConfig);

        // Saat kosong di Laragon lokal, array_filter harus menghapus key kosong
        $optionsWhenEmpty = array_filter([
            PDO::MYSQL_ATTR_SSL_CA => null,
        ]);
        $this->assertSame([], $optionsWhenEmpty);

        // Saat MYSQL_ATTR_SSL_CA diisi di cloud TiDB/Koyeb, nilai SSL CA dipertahankan
        $optionsWhenSet = array_filter([
            PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt',
        ]);
        $this->assertSame(
            [PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt'],
            $optionsWhenSet
        );
    }

    public function test_cors_config_allows_api_and_wildcard_origins_for_netlify_and_android(): void
    {
        $this->assertSame(['api/*', 'sanctum/csrf-cookie'], config('cors.paths'));
        $this->assertSame(['*'], config('cors.allowed_methods'));
        $this->assertSame(['*'], config('cors.allowed_origins'));
        $this->assertSame(['*'], config('cors.allowed_headers'));
        $this->assertFalse(config('cors.supports_credentials'));

        $vercelConfig = json_decode((string) file_get_contents(base_path('vercel.json')), true);
        $this->assertIsArray($vercelConfig);
        $this->assertArrayNotHasKey('headers', $vercelConfig);
        $this->assertSame('/api/(.*)', $vercelConfig['routes'][0]['src'] ?? null);
        $this->assertSame('*', $vercelConfig['routes'][0]['headers']['Access-Control-Allow-Origin'] ?? null);
        $this->assertSame(
            'GET, POST, PUT, PATCH, DELETE, OPTIONS',
            $vercelConfig['routes'][0]['headers']['Access-Control-Allow-Methods'] ?? null
        );
        $this->assertSame(
            'X-Requested-With, Content-Type, Accept, Authorization',
            $vercelConfig['routes'][0]['headers']['Access-Control-Allow-Headers'] ?? null
        );
        $this->assertTrue($vercelConfig['routes'][0]['continue'] ?? false);

        // Pastikan api/index.php menormalkan SCRIPT_NAME agar Symfony tidak memotong prefix '/api' di Vercel
        $apiEntrypoint = (string) file_get_contents(base_path('api/index.php'));
        $this->assertStringContainsString("\$_SERVER['SCRIPT_NAME'] = '/index.php'", $apiEntrypoint);
        $this->assertStringContainsString("\$_SERVER['PHP_SELF'] = '/index.php'", $apiEntrypoint);

        $normalizedRequest = \Illuminate\Http\Request::create(
            '/api/auth/register',
            'POST',
            [],
            [],
            [],
            ['SCRIPT_NAME' => '/index.php', 'PHP_SELF' => '/index.php']
        );
        $this->assertSame('/api/auth/register', $normalizedRequest->getPathInfo());

        $netlifyOrigin = 'https://arena-skd-simulasi.netlify.app';

        foreach (['/api/auth/login', '/api/auth/register', '/api/login', '/api/register'] as $endpoint) {
            $preflight = $this->withHeaders([
                'Origin' => $netlifyOrigin,
                'Access-Control-Request-Method' => 'POST',
                'Access-Control-Request-Headers' => 'Content-Type, Authorization',
            ])->options($endpoint);

            $preflight->assertNoContent();
            $this->assertSame('*', $preflight->headers->get('Access-Control-Allow-Origin'));
            $this->assertNull($preflight->headers->get('Access-Control-Allow-Credentials'));
        }

        // Pastikan POST registrasi & login berjalan stateless tanpa CSRF token dari origin Netlify
        $register = $this->withHeaders([
            'Origin' => $netlifyOrigin,
        ])->postJson('/api/register', [
            'name' => 'Peserta Netlify',
            'email' => 'netlify@arenaskd.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'formasi_target' => 'umum',
        ]);

        $register->assertCreated();
        $this->assertSame('*', $register->headers->get('Access-Control-Allow-Origin'));

        $login = $this->withHeaders([
            'Origin' => $netlifyOrigin,
        ])->postJson('/api/login', [
            'email' => 'netlify@arenaskd.id',
            'password' => 'password123',
        ]);

        $login->assertOk()->assertJsonPath('success', true);
        $this->assertSame('*', $login->headers->get('Access-Control-Allow-Origin'));
    }

    public function test_privacy_policy_and_terms_pages_are_publicly_accessible(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Kebijakan Privasi Arena SKD')
            ->assertSee('Hapus Akun Permanen')
            ->assertSee('DELETE /api/profile');

        $this->get('/terms')
            ->assertOk()
            ->assertSee('Ketentuan Layanan Arena SKD')
            ->assertSee('KepmenPANRB No. 674 Tahun 2026');

        $this->get('/up')->assertOk();
    }

    public function test_app_service_provider_forces_https_only_in_production_and_url_scheme_works(): void
    {
        $originalEnv = $this->app['env'];
        $provider = new \App\Providers\AppServiceProvider($this->app);

        try {
            $provider->boot();
            $this->assertStringStartsWith('http://', route('legal.privacy'));

            $this->app['env'] = 'production';
            $provider->boot();
            $this->assertStringStartsWith('https://', route('legal.privacy'));
        } finally {
            $this->app['env'] = $originalEnv;
            URL::forceScheme('http');
        }
    }

    public function test_database_seeder_is_idempotent_for_cloud_start_script(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(110, Question::query()->count());
        $this->assertSame(2, User::query()->count());

        // Jalankan ulang (simulasi restart container start.sh) tidak menghapus/menduplikasi soal atau user
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(110, Question::query()->count());
        $this->assertSame(2, User::query()->count());
    }
}
