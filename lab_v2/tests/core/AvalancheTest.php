<?php

class AvalancheTest implements TestInterface
{
    public static function needs(): array
    {
        return ["cipher", "state", "dataset"];
    }

    public function getName(): string {
        return "avalanche";
    }

    public function getType(): string {
        return "crypto";
    }

    public function run(array $context): array
    {
        $cipher = $context["cipher"];
        $state  = $context["state"];

        $data1 = $context["dataset"];
        $data2 = $data1;

        $data2[0] ^= 1; // mutation 1 bit

        // états séparés
        $state1 = $cipher->createState();
        $state2 = $cipher->createState();

        // encryption
        $c1 = $cipher->encrypt($data1, $state1);
        $c2 = $cipher->encrypt($data2, $state2);

        return [
            "name" => $this->getName(),

            "metrics" => [
                "avalanche" => Stats::avalanche($c1, $c2)
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => "OK",
                "confidence" => 1.0
            ]
        ];
    }
}