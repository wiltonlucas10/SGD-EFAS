<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class JusticaDisciplinaController extends Controller
{
    public function gerarCSV()
    {
        $results = DB::select("
            SELECT U.nro_policia AS NUMERO_POLICIA, 
            F.tipo_fato_id AS TIPO,
            F.local AS LOCAL, 
            F.data_hora AS DATA_HORA,
            F.pergunta_comunicante AS PERGUNTA, 
            F.resposta_comunicante AS RESPOSTA,
            F.observacoes AS OBSERVACOES,
            CASE WHEN F.tipo_fato_id = 2 THEN F.descricao END AS DESCRICAO_NEGATIVA,
            CASE WHEN F.tipo_fato_id = 1 THEN F.descricao END AS DESCRICAO_POSITIVA
            FROM users U
            LEFT JOIN militars M ON M.user_id = U.id 
            LEFT JOIN fatos F ON M.id = F.comunicado_id
            WHERE F.tipo_fato_id IN (1,2) 
            AND M.curso_id = 9
            AND F.status_fato_id IN (2,6)
            AND (
                    (F.tipo_fato_id = 2 AND F.descricao NOT LIKE '%fardamento%' AND F.descricao NOT LIKE'%cabelo%' AND F.descricao NOT LIKE'%amassad%' AND F.descricao NOT LIKE'%mancha%' AND F.descricao NOT LIKE'%amarrotad%' AND F.descricao NOT LIKE'%suja%' AND F.descricao NOT LIKE'%sujo%' AND F.descricao NOT LIKE'%passad%' AND F.descricao NOT LIKE'%vinco%' AND F.descricao NOT LIKE'%vestiario%')
                    OR
                    (F.tipo_fato_id = 1)
                )
            ORDER BY NUMERO_POLICIA, TIPO ASC;
        ");

        // Crie um stream para o arquivo CSV
        $output = fopen('php://temp', 'w');

        // Escreva o cabeçalho do CSV
        fputcsv($output, array('NUMERO_POLICIA', 'TIPO', 'LOCAL', 'DATA_HORA', 'DESCRICAO', 'PERGUNTA', 'RESPOSTA', 'OBSERVACOES'));

        // Escreva os resultados da query no CSV
        foreach ($results as $row) {
            fputcsv($output, (array) $row);
        }

        // Mova o ponteiro interno para o início do stream
        rewind($output);

        // Crie uma resposta com o CSV como conteúdo
        $response = new Response(stream_get_contents($output), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dados.csv"',
        ]);

        // Feche o stream
        fclose($output);

        // Retorne a resposta para download
        return $response;
    }
}
