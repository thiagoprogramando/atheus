<?php

namespace App\Support;

class Money
{
    /** Normaliza para string com 2 casas e ponto decimal ("6000.00"). */
    public static function n(mixed $v): string
    {
        return number_format((float) $v, 2, '.', '');
    }

    public static function add(mixed $a, mixed $b): string
    {
        return bcadd(self::n($a), self::n($b), 2);
    }

    public static function sub(mixed $a, mixed $b): string
    {
        return bcsub(self::n($a), self::n($b), 2);
    }

    /** Formato brasileiro, sem o símbolo: 6.000,00 */
    public static function brl(mixed $v): string
    {
        return number_format((float) $v, 2, ',', '.');
    }

    /** Classe de cor para saldos: negativo, positivo ou neutro (zero). */
    public static function tone(mixed $v): string
    {
        $c = bccomp(self::n($v), '0', 2);

        return $c < 0 ? 'is-neg' : ($c > 0 ? 'is-pos' : '');
    }

    /** Converte "R$ 1.234,56" ou "1234.56" para "1234.56". Vazio vira null. */
    public static function parse(?string $v): ?string
    {
        $v = trim((string) $v);

        if ($v === '') {
            return null;
        }

        $v = preg_replace('/[^\d,.\-]/', '', $v);

        if (str_contains($v, ',')) {
            $v = str_replace('.', '', $v);
            $v = str_replace(',', '.', $v);
        }

        return $v;
    }
}