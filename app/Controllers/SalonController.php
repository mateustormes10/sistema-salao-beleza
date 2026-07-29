<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Tenant;

/**
 * Vitrine pública do salão — divulgação + agendar
 */
class SalonController
{
    public function vitrine(string $slug): void
    {
        $empresa = Tenant::requireTenant($slug);

        $galeria = Database::fetchAll(
            "SELECT * FROM empresa_galeria WHERE empresa_id = ? ORDER BY ordem ASC LIMIT 8",
            [$empresa['id']]
        );

        $servicos = Database::fetchAll(
            "SELECT id, nome, preco, tempo_minutos, cor FROM servicos WHERE empresa_id = ? AND ativo = 1 ORDER BY nome LIMIT 30",
            [$empresa['id']]
        );

        // Placeholders se o dono ainda não enviou fotos
        $placeholders = [
            'https://images.unsplash.com/photo-1560066984-138dadb4c035?w=800&q=80',
            'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=800&q=80',
            'https://images.unsplash.com/photo-1595476108010-b4d1f595b71b?w=800&q=80',
            'https://images.unsplash.com/photo-1633681926022-84c1235ec211?w=800&q=80',
            'https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?w=800&q=80',
            'https://images.unsplash.com/photo-1562322140-8baeececf3df?w=800&q=80',
            'https://images.unsplash.com/photo-1605497788044-5a32c7078486?w=800&q=80',
            'https://images.unsplash.com/photo-1492106087820-4b4ad23b5d4a?w=800&q=80',
        ];

        $fotos = [];
        for ($i = 1; $i <= 8; $i++) {
            $found = null;
            foreach ($galeria as $g) {
                if ((int)$g['ordem'] === $i) {
                    $found = $g;
                    break;
                }
            }
            $fotos[] = [
                'ordem' => $i,
                'url' => $found ? upload_url($found['arquivo']) : $placeholders[$i - 1],
                'titulo' => $found['titulo'] ?? '',
                'custom' => (bool)$found
            ];
        }

        view('salon/vitrine', [
            'title' => $empresa['nome_fantasia'],
            'empresa' => $empresa,
            'fotos' => $fotos,
            'servicos' => $servicos
        ]);
    }
}
