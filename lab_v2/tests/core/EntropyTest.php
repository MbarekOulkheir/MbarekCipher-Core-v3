<?php

class EntropyTest implements TestInterface
{
    public static function needs(): array
    {
        return ["dataset"];
    }

    public function getName(): string {
        return "entropy";
    }

    public function getType(): string {
        return "stat";
    }

    public function run(array $context): array {

        $plain = $context['dataset'];

        $n = count($plain);

        if ($n === 0) {
            return [
                "name" => $this->getName(),

                "metrics" => [
                    "entropy" => 0,
                    "samples" => 0
                ],

                "meta" => [
                    "type" => $this->getType(),
                    "status" => "WEAK",
                    "confidence" => 0.0
                ]
            ];
        }

        $freq = Stats::toFrequency($plain);
        $entropy = Stats::entropy($freq);

        // normalisation simple (optionnelle)
        $normalized = $entropy / log(256,2);

        $status =
            ($normalized > 0.95) ? "GOOD" :
            (($normalized > 0.85) ? "WEAK" : "BAD");

        return [
            "name" => $this->getName(),

            "metrics" => [
                "entropy" => $entropy,
                "normalized" => $normalized,
                "samples" => $n
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => $status,
                "confidence" => 1.0
            ]
        ];
    }
}