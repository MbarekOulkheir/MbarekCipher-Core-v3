<?php

class StreamingTest implements TestInterface
{
    public static function needs(): array
    {
        return ["system_path"];
    }

    public function getName(): string {
        return "streaming";
    }
    public function getType(): string {
        return "system";
    }

    public function run(array $context): array
    {
        $path = $context["system_path"];

        if (!file_exists($path)) {
            return [
                "name" => $this->getName(),
                "metrics" => [
                    "chunks" => 0,
                    "bytes" => 0
                ],
                "meta" => [
                    "type" => $this->getType(),
                    "status" => "BAD",
                    "confidence" => 0.0
                ]
            ];
        }

        $handle = fopen($path, "rb");

        $chunkSize = 4096;

        $totalBytes = 0;
        $chunks = 0;

        while (!feof($handle)) {

            $chunk = fread($handle, $chunkSize);

            $len = strlen($chunk);

            $totalBytes += $len;
            $chunks++;
        }

        fclose($handle);

        return [
            "name" => $this->getName(),

            "metrics" => [
                "chunks" => $chunks,
                "bytes" => $totalBytes
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => "GOOD",
                "confidence" => 1.0
            ]
        ];
    }
}