<?php
class CorrelationTest implements TestInterface
{
    public static function needs(): array
    {
        return ["dataset"];
    }

    public function getName(): string {
        return "correlation";
    }

    public function getType(): string {
        return "stat";
    }

    public function run(array $context): array {

        $plain = $context["dataset"];

        $freq = Stats::toFrequency($plain);

        return [
            "name" => $this->getName(),

            "metrics" => [
                "correlation" => Stats::correlation($freq)
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => "OK",
                "confidence" => 1.0
            ]
        ];
    }
}