<?php
include 'conexao_pg.php';

try {
    header('Content-Type: application/json; charset=utf-8');

    $pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
    $limite = isset($_GET['limite']) ? min(50, max(1, intval($_GET['limite']))) : 20;
    $offset = ($pagina - 1) * $limite;

    $campos = "id, nome_quadra, descricao, endereco, bairro, zona, tipo_esporte, 
               acessivel, tem_rampa, tem_banheiro_adaptado, tem_iluminacao, 
               tem_vestiario, tem_arquibancada, cobertura, link_foto,
               ST_Y(localizacao::geometry) as latitude,
               ST_X(localizacao::geometry) as longitude";

    if (isset($_GET['lat']) && isset($_GET['lng'])) {
        $lat = floatval($_GET['lat']);
        $lng = floatval($_GET['lng']);
        $raio = isset($_GET['raio']) ? intval($_GET['raio']) : 5000;

        $sql = "SELECT $campos,
                    ROUND(ST_Distance(localizacao, ST_SetSRID(ST_MakePoint($2, $1), 4326)::geography)::numeric) as distancia_metros
                FROM quadras
                WHERE ST_DWithin(localizacao, ST_SetSRID(ST_MakePoint($2, $1), 4326)::geography, $3)
                ORDER BY distancia_metros
                LIMIT $limite OFFSET $offset";
        $result = pg_query_params($conn, $sql, [$lat, $lng, $raio]);

    } elseif (isset($_GET['zona']) && $_GET['zona'] !== '') {
        $sql = "SELECT $campos FROM quadras WHERE zona = $1 ORDER BY nome_quadra LIMIT $limite OFFSET $offset";
        $result = pg_query_params($conn, $sql, [$_GET['zona']]);

    } else {
        $sql = "SELECT $campos FROM quadras ORDER BY nome_quadra LIMIT $limite OFFSET $offset";
        $result = pg_query($conn, $sql);
    }

    if (!$result) {
        throw new Exception(pg_last_error($conn));
    }

    $quadras = [];
    $booleanos = ['acessivel', 'tem_rampa', 'tem_banheiro_adaptado', 'tem_iluminacao', 'tem_vestiario', 'tem_arquibancada', 'cobertura'];

    while ($row = pg_fetch_assoc($result)) {
        foreach ($booleanos as $campo) {
            if (isset($row[$campo])) {
                $row[$campo] = ($row[$campo] === 't');
            }
        }
        $quadras[] = $row;
    }

    echo json_encode([
        'sucesso' => true,
        'pagina' => $pagina,
        'limite' => $limite,
        'total_quadras' => count($quadras),
        'quadras' => $quadras
    ], JSON_UNESCAPED_UNICODE);

    pg_close($conn);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['erro' => true, 'mensagem' => $e->getMessage()]);
}