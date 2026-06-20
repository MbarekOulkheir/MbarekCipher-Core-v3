<?php
class ScoreEngine
{
    public static function compute(array $results): array
    {
        // =========================
        // CLEAN CATEGORY ALIGNMENT
        // =========================
        $coreTests = ['entropy', 'chi_square', 'correlation'];
        $cryptoTests = ['avalanche', 'reversibility'];
        $systemTests = ['streaming', 'roundtrip', 'streaming_file'];

        $core = 0;
        $crypto = 0;
        $system = 0;

        $coreCount = 0;
        $cryptoCount = 0;
        $systemCount = 0;

        foreach ($results as $name => $result) {

            $score = self::mapStatus($result['meta']['status'] ?? null);

            if (in_array($name, $coreTests, true)) {
                $core += $score;
                $coreCount++;
            }

            if (in_array($name, $cryptoTests, true)) {
                $crypto += $score;
                $cryptoCount++;
            }

            if (in_array($name, $systemTests, true)) {
                $system += $score;
                $systemCount++;
            }
        }

        // =========================
        // NORMALIZATION
        // =========================
        $coreScore = $coreCount ? $core / $coreCount : 0;
        $cryptoScore = $cryptoCount ? $crypto / $cryptoCount : 0;
        $systemScore = $systemCount ? $system / $systemCount : 0;

        // =========================
        // GLOBAL SCORE
        // =========================
        $global =
            ($coreScore * 0.30) +
            ($cryptoScore * 0.50) +
            ($systemScore * 0.20);

        return [
            "core_score" => $coreScore,
            "crypto_score" => $cryptoScore,
            "system_score" => $systemScore,
            "global_score" => $global,
            "global_status" => self::status($global)
        ];
    }

    private static function mapStatus(?string $status): float
    {
        return match ($status) {
            "GOOD", "PASS" => 1.0,
            "WEAK" => 0.5,
            "BAD", "FAIL" => 0.0,
            default => 0.0
        };
    }

    private static function status(float $score): string
    {
        return $score > 0.85 ? "GOOD"
             : ($score > 0.6 ? "WEAK" : "BAD");
    }
}