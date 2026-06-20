<?php

class TestExecutor
{
    public static function execute(string $testName, array $input): array
    {
        $registry = TestRegistry::get();

        $className = null;

        // 🔍 recherche du test dans le registry
        foreach ($registry as $group => $tests) {
            if (isset($tests[$testName])) {
                $className = $tests[$testName];
                break;
            }
        }

        // ❌ test non trouvé
        if ($className === null) {
            return [
                "name" => $testName,
                "metrics" => [],
                "meta" => [
                    "status" => "NOT_FOUND",
                    "type" => "unknown",
                    "confidence" => 0.0
                ]
            ];
        }

        // 🧪 instanciation du test uniquement
        $test = new $className();

        // 🔥 sécurité : validation minimale du context
        if (!isset($input['engine']) || !isset($input['plain'])) {
            return [
                "name" => $testName,
                "metrics" => [],
                "meta" => [
                    "status" => "INVALID_CONTEXT",
                    "type" => "error",
                    "confidence" => 0.0
                ]
            ];
        }

        // 🚀 exécution du test
        return $test->run($input);
    }
}