<?php

class TestManager
{
    /**
     * Retourne la liste des tests à exécuter.
     */
    public static function getTests(
        string $mode,
        ?string $test = null
    ): array
    {
        $mode = strtoupper($mode);

        // 🎯 test unique
        if (!empty($test)) {
            return [$test];
        }

        return self::resolveMode($mode);
    }

    /**
     * Résout un mode en liste de tests.
     */
    private static function resolveMode(string $mode): array
    {
        $registry = TestRegistry::get();

        if (!isset($registry[$mode])) {
            throw new \InvalidArgumentException(
                "Unknown mode: $mode"
            );
        }

        if ($mode === 'ALL') {
            return array_keys(
                array_merge(...array_values($registry))
            );
        }

        return array_keys($registry[$mode]);
    }

    /**
     * Exécute un test.
     */
    public static function execute(
        string $testName,
        array $context
    ): array
    {
        $className = self::findClass($testName);

        if ($className === null) {
            return self::errorResult(
                $testName,
                'NOT_FOUND',
                'unknown'
            );
        }

        if (!self::validateContext($context)) {
            return self::errorResult(
                $testName,
                'INVALID_CONTEXT',
                'error'
            );
        }

        $test = new $className();

        return $test->run($context);
    }

    /**
     * Recherche la classe associée au test.
     */
    private static function findClass(
        string $testName
    ): ?string
    {
        $registry = TestRegistry::get();

        foreach ($registry as $tests) {

            if (isset($tests[$testName])) {
                return $tests[$testName];
            }
        }

        return null;
    }

    /**
     * Validation minimale du contexte.
     */
    private static function validateContext(
        array $context
    ): bool
    {
        return isset($context['engine'])
            && isset($context['plain']);
    }

    /**
     * Structure d'erreur standard.
     */
    private static function errorResult(
        string $name,
        string $status,
        string $type
    ): array
    {
        return [
            'name' => $name,
            'metrics' => [],
            'meta' => [
                'status' => $status,
                'type' => $type,
                'confidence' => 0.0
            ]
        ];
    }
}