<?php

class RoundTripTest implements TestInterface
{
    public static function needs(): array
    {
        return ["cipher", "state", "dataset"];
    }
    public function getName(): string
    {
        return "roundtrip";
    }

    public function getType(): string
    {
        return "system";
    }

    public function run(array $context): array
    {
        $cipher = $context['cipher'];
        $inputFile = $context['dataset'];

        if (!file_exists($inputFile)) {
            throw new Exception("Input file not found: " . $inputFile);
        }

        $base = __DIR__ . '/../../runtime/io';

        $encDir = $base . '/encrypted';
        $decDir = $base . '/decrypted';

        if (!is_dir($encDir)) mkdir($encDir, 0777, true);
        if (!is_dir($decDir)) mkdir($decDir, 0777, true);

        $encFile = $encDir . '/enc.bin';
        $decFile = $decDir . '/dec.bin';

        $size = filesize($inputFile);

        // 🔐 encrypt
        $t1 = microtime(true);
        $cipher->encryptFile($inputFile, $encFile);
        $t2 = microtime(true);

        // 🔁 decrypt
        $cipher->decryptFile($encFile, $decFile);
        $t3 = microtime(true);

        $encryptTime = $t2 - $t1;
        $decryptTime = $t3 - $t2;

        $inHash  = hash_file('sha256', $inputFile);
        $outHash = hash_file('sha256', $decFile);

        $ok = ($inHash === $outHash);

        return [
            "name" => $this->getName(),
            "metrics" => [
                "input_size"    => $size,
                "encrypt_time"  => $encryptTime,
                "decrypt_time"  => $decryptTime,
                "encrypt_speed" => ($size / 1024 / 1024) / max($encryptTime, 0.000001),
                "decrypt_speed" => ($size / 1024 / 1024) / max($decryptTime, 0.000001)
            ],
            "meta" => [
                "type" => $this->getType(),
                "status" => $ok ? "PASS" : "FAIL"
            ]
        ];
    }
}
