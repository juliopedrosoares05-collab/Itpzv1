<?php

namespace Tests\Feature\Theme;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TemaVisualTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_principal_inclui_css_app_tema(): void
    {
        $layout = File::get(resource_path('views/components/layouts/app.blade.php'));

        $this->assertStringContainsString("asset('css/app-tema.css')", $layout);
    }

    public function test_nenhuma_view_contem_hexadecimais_soltos(): void
    {
        $ficheiros = File::allFiles(resource_path('views'));

        $this->assertNotEmpty($ficheiros);

        foreach ($ficheiros as $ficheiro) {
            $conteudo = $ficheiro->getContents();

            $temHex = preg_match('/#[0-9A-Fa-f]{3,8}\b/', $conteudo) === 1;

            $this->assertFalse(
                $temHex,
                "Hexadecimal solto encontrado em {$ficheiro->getPathname()}"
            );
        }
    }

    public function test_nenhuma_view_contem_svg_sem_width_e_height(): void
    {
        $ficheiros = File::allFiles(resource_path('views'));

        foreach ($ficheiros as $ficheiro) {
            $conteudo = $ficheiro->getContents();
            preg_match_all('/<svg\b[^>]*>/i', $conteudo, $matches);

            foreach ($matches[0] as $svg) {
                $temWidth = preg_match('/\bwidth\s*=\s*["\'][^"\']+["\']/', $svg) === 1;
                $temHeight = preg_match('/\bheight\s*=\s*["\'][^"\']+["\']/', $svg) === 1;

                $this->assertTrue(
                    $temWidth && $temHeight,
                    "SVG sem width/height em {$ficheiro->getPathname()}: {$svg}"
                );
            }
        }
    }
}