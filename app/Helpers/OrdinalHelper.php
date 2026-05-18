<?php

namespace App\Helpers;

class OrdinalHelper
{
    public static function cardinalParaOrdinal($textoCardinal, $genero = 'masculino')
    {
        $mapa = [
            // Unidades
            'um' => 'primeiro',
            'dois' => 'segundo',
            'três' => 'terceiro',
            'quatro' => 'quarto',
            'cinco' => 'quinto',
            'seis' => 'sexto',
            'sete' => 'sétimo',
            'oito' => 'oitavo',
            'nove' => 'nono',

            // De 10 a 19
            'dez' => 'décimo',
            'onze' => 'décimo primeiro',
            'doze' => 'décimo segundo',
            'treze' => 'décimo terceiro',
            'quatorze' => 'décimo quarto',
            'catorze' => 'décimo quarto',
            'quinze' => 'décimo quinto',
            'dezesseis' => 'décimo sexto',
            'dezessete' => 'décimo sétimo',
            'dezoito' => 'décimo oitavo',
            'dezenove' => 'décimo nono',

            // Dezenas
            'vinte' => 'vigésimo',
            'trinta' => 'trigésimo',
            'quarenta' => 'quadragésimo',
            'cinquenta' => 'quinquagésimo',
            'sessenta' => 'sexagésimo',
            'setenta' => 'septuagésimo',
            'oitenta' => 'octogésimo',
            'noventa' => 'nonagésimo',

            // Cem
            'cem' => 'centésimo',
            'cento' => 'centésimo',
        ];

        $textoCardinal = trim(strtolower($textoCardinal));

        // Verifica se é cardinal direto no mapa
        if (isset($mapa[$textoCardinal])) {
            $ordinal = $mapa[$textoCardinal];
        }
        // Trata compostos como "vinte e um", "trinta e dois", etc.
        elseif (strpos($textoCardinal, ' e ') !== false) {
            [$dezena, $unidade] = explode(' e ', $textoCardinal);
            $dezenaOrdinal = $mapa[$dezena] ?? $dezena;
            $unidadeOrdinal = $mapa[$unidade] ?? $unidade;
            $ordinal = "$dezenaOrdinal $unidadeOrdinal";
        } else {
            // Caso não consiga converter, retorna o original
            return $textoCardinal;
        }

        // Converte para feminino se necessário
        if ($genero === 'feminino') {
            $ordinal = self::ordinalParaFeminino($ordinal);
        }

        return $ordinal;
    }

    public static function ordinalParaFeminino($texto)
    {
        $masculino = [
            'primeiro', 'segundo', 'terceiro', 'quarto', 'quinto',
            'sexto', 'sétimo', 'oitavo', 'nono', 'décimo', 'vigésimo',
            'trigésimo', 'quadragésimo', 'quinquagésimo', 'sexagésimo',
            'septuagésimo', 'octogésimo', 'nonagésimo', 'centésimo'
        ];

        $feminino  = [
            'primeira', 'segunda', 'terceira', 'quarta', 'quinta',
            'sexta', 'sétima', 'oitava', 'nona', 'décima', 'vigésima',
            'trigésima', 'quadragésima', 'quinquagésima', 'sexagésima',
            'septuagésima', 'octogésima', 'nonagésima', 'centésima'
        ];

        return str_replace($masculino, $feminino, $texto);
    }
}
