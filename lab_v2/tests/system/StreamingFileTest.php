<?php

class StreamingFileTest implements TestInterface
{
    public static function needs(): array
    {
        return ["cipher", "system_path"];
    }

    public function getName(): string
    {
        return "streaming_file";
    }

    public function getType(): string
    {
        return "system";
    }

    public function run(array $context): array
    {
        $cipher = $context["cipher"];
        $input  = $context["system_path"];

        if (!file_exists($input)) {
            return [
                "name" => $this->getName(),
                "metrics" => [],
                "meta" => [
                    "type" => $this->getType(),
                    "status" => "FAIL"
                ]
            ];
        }

        $size = filesize($input);

        $base = __DIR__ . '/../../runtime/io';

        $encDir = $base . '/encrypted';
        $decDir = $base . '/decrypted';

        if (!is_dir($encDir)) mkdir($encDir, 0777, true);
        if (!is_dir($decDir)) mkdir($decDir, 0777, true);

        $encFile = $encDir . '/enc.bin';
        $decFile = $decDir . '/dec.bin';

        // =========================
        // ENCRYPT
        // =========================
        $t1 = microtime(true);
        $cipher->encryptFile($input, $encFile);
        $t2 = microtime(true);

        // =========================
        // DECRYPT
        // =========================
        $cipher->decryptFile($encFile, $decFile);
        $t3 = microtime(true);

        // =========================
        // VALIDATION
        // =========================
        $ok = (
            hash_file('sha256', $input) === hash_file('sha256', $decFile)
        );

        return [
            "name" => $this->getName(),

            "metrics" => [
                "input_size"    => $size,
                "encrypt_time"  => $t2 - $t1,
                "decrypt_time"  => $t3 - $t2,
                "encrypt_speed" => ($size / 1024 / 1024) / max($t2 - $t1, 0.000001),
                "decrypt_speed" => ($size / 1024 / 1024) / max($t3 - $t2, 0.000001),
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => $ok ? "PASS" : "FAIL"
            ]
        ];
    }
}