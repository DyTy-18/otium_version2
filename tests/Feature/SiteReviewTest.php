<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cambios de la revisión del 2 dic. 2026: reunión sin costo, Consultorio sin precio,
 * versión en inglés con su propia dirección, hreflang y datos estructurados.
 */
class SiteReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_free_diagnosis_url_redirects_to_meeting_page(): void
    {
        $this->get('/diagnostico-gratuito')->assertRedirect('/agendar-reunion')->assertStatus(301);
        $this->get('/agendar-reunion')->assertOk()->assertSee('Agende una reunión sin costo');
    }

    public function test_free_diagnosis_wording_is_gone(): void
    {
        foreach (['/', '/servicios', '/nosotros', '/agendar-reunion', '/servicios/consultorio', '/servicios/outsourcing-contable'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('iagnóstico gratuito');
        }
    }

    public function test_consultorio_does_not_publish_a_price(): void
    {
        $html = $this->get('/servicios/consultorio')->assertOk()->getContent();

        $this->assertStringNotContainsString('500', strip_tags($html));
        $this->assertStringNotContainsString('"price"', $html);
        $this->assertStringContainsString('Tarifa accesible', $html);
    }

    public function test_english_pages_have_their_own_urls_and_hreflang(): void
    {
        $pairs = [
            '/' => '/en',
            '/doing-business' => '/en/doing-business-in-bolivia',
            '/servicios/advisory' => '/en/advisory',
            '/international-support' => '/en/international-support',
            '/servicios/constitucion-empresas' => '/en/company-formation-bolivia',
            '/servicios/global-professionals' => '/en/freelancers-remote-workers-bolivia',
        ];

        foreach ($pairs as $es => $en) {
            $this->get($en)->assertOk()
                ->assertSee('<html lang="en"', false)
                ->assertSee('hreflang="es" href="' . url($es) . '"', false)
                ->assertSee('hreflang="x-default" href="' . url($en) . '"', false);

            $this->get($es)->assertOk()
                ->assertSee('<html lang="es"', false)
                ->assertSee('hreflang="en" href="' . url($en) . '"', false);
        }
    }

    public function test_language_comes_from_the_url_not_the_session(): void
    {
        $this->withSession(['locale' => 'en'])->get('/servicios')->assertSee('<html lang="es"', false);
        $this->get('/lang/en')->assertRedirect('/en');
    }

    public function test_internal_notes_and_unconfirmed_claims_are_removed(): void
    {
        $this->get('/international-support')->assertOk()
            ->assertDontSee('Sin testimonios propios')
            ->assertDontSee('Top 10');

        $this->get('/doing-business')->assertOk()
            ->assertDontSee('ganancias de capital')
            ->assertDontSee('italiano')
            ->assertDontSee('portugués');
    }

    public function test_structured_data_is_valid_json(): void
    {
        foreach (['/', '/en', '/servicios/consultorio', '/doing-business', '/servicios/advisory', '/servicios/global-professionals'] as $path) {
            $html = $this->get($path)->getContent();
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);

            $this->assertNotEmpty($blocks[1], "Sin datos estructurados en $path");
            foreach ($blocks[1] as $json) {
                $this->assertIsArray(json_decode($json, true), "JSON-LD inválido en $path");
            }
        }

        $this->assertStringContainsString('"FAQPage"', $this->get('/servicios/consultorio')->getContent());
        $this->assertStringContainsString('"https://www.otium.com.bo/#org"', $this->get('/')->getContent());
    }

    public function test_llms_txt_is_published(): void
    {
        $this->assertFileExists(public_path('llms.txt'));
        $this->assertStringContainsString('/agendar-reunion', file_get_contents(public_path('llms.txt')));
    }
}
