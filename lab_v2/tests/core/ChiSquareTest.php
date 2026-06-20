<?php
class ChiSquareTest implements TestInterface
{
    public static function needs(): array
    {
        return ["dataset"];
    }

    public function getName(): string {
        return "chi_square";
    }

    public function getType(): string {
        return "stat";
    }

    public function run(array $context): array {

        $plain = $context["dataset"];

        $freq = Stats::toFrequency($plain);
        $chi = Stats::chiSquare($freq);

        return [
            "name" => $this->getName(),

            "metrics" => [
                "chi_square" => $chi
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => "OK",
                "confidence" => 1.0
            ]
        ];
    }
}