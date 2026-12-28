<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HttpsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::any('/_https', fn () => 'ok');
    }

    public function test_en_local_no_se_fuerza_https(): void
    {
        $this->get('http://localhost/_https')->assertOk()->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_http_redirige_a_https_conservando_la_ruta(): void
    {
        config(['app.force_https' => true]);

        $this->get('http://localhost/_https?a=1')->assertStatus(308)->assertRedirect('https://localhost/_https?a=1');
    }

    public function test_https_responde_con_hsts(): void
    {
        config(['app.force_https' => true]);

        $this->get('https://localhost/_https')->assertOk()->assertHeader('Strict-Transport-Security');
    }

    public function test_solo_se_confia_en_el_proxy_configurado(): void
    {
        config(['app.force_https' => true]);
        $cabeceras = ['X-Forwarded-Proto' => 'https'];

        $this->get('http://localhost/_https', $cabeceras)->assertStatus(308);

        config(['trustedproxy.proxies' => '127.0.0.1']);
        $this->get('http://localhost/_https', $cabeceras)->assertOk();
    }

    public function test_la_comprobacion_de_salud_no_redirige(): void
    {
        config(['app.force_https' => true]);

        $this->get('http://localhost/up')->assertOk();
    }
}
