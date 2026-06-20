<?php

class Stats
{
    // =========================
    // 📊 MOYENNE
    // =========================
    public static function mean(array $data): float
    {
        // ✔ OK : simple et correct
        // ⚠️ attention division par zéro déjà gérée

        if (count($data) === 0) return 0;

        return array_sum($data) / count($data);
    }

    // =========================
    // 📊 FREQUENCE
    // =========================
    public static function frequency(array $data): array
    {
        // ✔ OK : base pour entropy / chi-square
        return array_count_values($data);
    }

    // =========================
    // 📊 VARIANCE NORMALISÉE
    // =========================
    public static function variance(array $data): float
    {
        $n = count($data);

        // ✔ protection OK
        if ($n === 0) return 0;

        $mean = self::mean($data);

        $sum = 0;

        foreach ($data as $x) {
            $sum += ($x - $mean) ** 2;
        }

        // ⚠️ remarque importante :
        // division par 255² = normalisation byte-space (0–1)
        // ✔ cohérent avec analyse crypto (pas statistique classique)

        return ($sum / $n) / pow(255, 2);
    }

    // =========================
    // 📊 ENTROPY (Shannon)
    // =========================
    public static function entropy(array $freq): float
    {
        // ✔ OK : version standard Shannon entropy

        $total = array_sum($freq);

        if ($total === 0) return 0;

        $entropy = 0;

        foreach ($freq as $f) {

            $p = $f / $total;

            if ($p > 0) {
                $entropy -= $p * log($p, 2);
            }
        }

        // ⚠️ remarque :
        // plus entropy proche de 8 → meilleur hasard byte (0–255)

        return $entropy;
    }

    // =========================
    // 📊 CHI-SQUARE (uniformité)
    // =========================
    public static function chiSquare(array $data): float
    {
        if (empty($data)) return 0;

        $freq = array_count_values($data);
        $total = count($data);

        $chi = 0;

        // ✔ hypothèse forte :
        // distribution uniforme sur 0–255
        $expected = $total / 256;

        for ($i = 0; $i < 256; $i++) {

            $observed = $freq[$i] ?? 0;

            $chi += pow($observed - $expected, 2) / $expected;
        }

        // ⚠️ remarque :
        // plus chi-square est bas → meilleure uniformité

        return $chi;
    }

    // =========================
    // 📊 CORRELATION (dépendance bytes)
    // =========================
    public static function correlation(array $data): float
    {
        $data = array_values($data);

        $n = count($data);

        if ($n < 2) return 0;

        $num = 0;
        $den1 = 0;
        $den2 = 0;

        for ($i = 1; $i < $n; $i++) {

            // ✔ centrage autour de 128 (byte midpoint)
            $x = $data[$i] - 128;
            $y = $data[$i - 1] - 128;

            $num  += $x * $y;
            $den1 += $x * $x;
            $den2 += $y * $y;
        }

        if ($den1 == 0 || $den2 == 0) return 0;

        // ⚠️ remarque :
        // proche de 0 → bonne indépendance
        // proche de ±1 → forte dépendance (mauvais pour cipher)

        return $num / sqrt($den1 * $den2);
    }

    // =========================
    // 📊 AVALANCHE (diffusion bit-level)
    // =========================
    public static function avalanche(array $before, array $after): float
    {
        $len = min(count($before), count($after));

        if ($len === 0) return 0;

        $diffBits = 0;

        for ($i = 0; $i < $len; $i++) {

            $xor = $before[$i] ^ $after[$i];

            $diffBits += self::bitCount($xor);
        }

        // ✔ normalisation correcte :
        // 8 bits par byte

        $ratio = $diffBits / ($len * 8);

        // ⚠️ remarque critique cipher :
        // idéal ~0.5 (bonne avalanche)
        // faible valeur = diffusion insuffisante

        return $ratio;
    }

    // =========================
    // 🔧 BIT COUNT
    // =========================
    private static function bitCount(int $byte): int
    {
        // ✔ simple mais OK pour LAB
        return substr_count(decbin($byte), '1');
    }

    // =========================
    // 📊 FREQUENCE (alias)
    // =========================
    public static function toFrequency(array $cipher): array
    {
        // ⚠️ DUPLICAT de frequency()
        // utile mais redondant

        return array_count_values($cipher);
    }
}