<?php

class _TemplateTest {

    public function getName(): string {
        return "template";
    }

    public function getType(): string {
        return "stat"; // stat | system | performance | hybrid
    }

    public function run(array $input): array {

        $cipher = $input['cipher'] ?? [];
        $n = count($cipher);

        return [
            "name" => $this->getName(),

            "metrics" => [
                // valeurs spécifiques au test
            ],

            "meta" => [
                "type" => $this->getType(),
                "status" => "UNKNOWN",
                "confidence" => 0.0
            ]
        ];
    }
}