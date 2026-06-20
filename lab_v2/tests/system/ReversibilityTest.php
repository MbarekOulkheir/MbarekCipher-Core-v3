<?php

class ReversibilityTest implements TestInterface
{
    public static function needs(): array
    {
        return ["cipher", "state", "dataset"];
    }

    public function getName(): string {
        return "reversibility";
    }

    public function getType(): string {
        return "crypto";
    }

    public function run(array $context): array
    {
        $cipher  = $context["cipher"];
        $state   = $context["state"];
        $data    = $context["dataset"];

        //$state_r = $cipher->createState();
        $state1 = ArrayUtils::deepCopy($state);
        $state2 = ArrayUtils::deepCopy($state);
        // 1. encrypt
        $ciphertext = $cipher->encrypt($data, $state1);
        // 2. decrypt
        $decrypted = $cipher->decrypt($ciphertext, $state2);
        // 3. check
        $ok = ($decrypted === $data);

        return [
            "name" => $this->getName(),

            "metrics" => [
                "match" => $ok ? 1 : 0
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => $ok ? "GOOD" : "BAD",
                "confidence" => $ok ? 1.0 : 0.0
            ]
        ];
    }
}