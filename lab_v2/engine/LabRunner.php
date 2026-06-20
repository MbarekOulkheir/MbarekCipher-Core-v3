<?php

class LabRunner
{
    public function run(array $args): array
    {
        $results = [];

        // =========================
        // 1. récupération des tests
        // =========================
        $tests = $args['tests'] ?? [];

        if (empty($tests)) {
            throw new Exception("No tests provided in context");
        }

        // =========================
        // 2. RESOURCE POOL (OPTIMISATION)
        // =========================
        $pool = [
            'dataset'     => $args['dataset'] ?? null,
            'cipher'      => $args['cipher'] ?? null,
            'state'       => $args['state'] ?? null,
            'system_path' => $args['system_path'] ?? null,
        ];

        // =========================
        // 3. EXECUTION LOOP
        // =========================
        foreach ($tests as $name => $testClass) {

            $test = new $testClass();

            if (!$test instanceof TestInterface) {
                throw new Exception("Invalid test class: " . $testClass);
            }

            // =========================
            // 4. needs() INJECTION
            // =========================
            $needs = $test::needs();
            $context = [];

            foreach ($needs as $key) {

                if (!array_key_exists($key, $pool)) {
                    throw new Exception(
                        "Missing dependency '{$key}' for test {$name}"
                    );
                }

                $context[$key] = $pool[$key];
            }

            // =========================
            // 5. SAFE EXECUTION
            // =========================
            try {
                $result = $test->run($context);

                // normalisation obligatoire
                $result['name'] = $result['name'] ?? $name;

                // ajout metadata uniforme
                $result['meta']['type'] = $test->getType();

                $results[] = $result;

            } catch (Throwable $e) {

                $results[] = [
                    "name" => $name,
                    "metrics" => [],
                    "meta" => [
                        "type" => $test->getType() ?? "unknown",
                        "status" => "FAIL",
                        "error" => $e->getMessage()
                    ]
                ];
            }
        }

        // =========================
        // 6. RETURN RESULTS
        // =========================
        return $results;
    }
}
/* 
//----------------------------------------------
echo "\n==== AFTER INSTANTIATION ====\n";

echo "CLASS: " . get_class($test) . "\n";

// 1. needs static
echo "STATIC NEEDS: ";
print_r($testClass::needs());

// 2. instance check (si existe)
if (method_exists($test, 'needs')) {
    echo "INSTANCE NEEDS: ";
    print_r($test->needs());
}

// 3. optional debug methods (si tu en as)
if (method_exists($test, 'group')) {
    echo "GROUP: " . $test->group() . "\n";
}

if (method_exists($test, 'type')) {
    echo "TYPE: " . $test->type() . "\n";
}

echo "=============================\n\n";
$static = $testClass::needs();
$instance = method_exists($test, 'needs') ? $test->needs() : [];

echo "COMPARISON:\n";

if ($static === $instance) {
    echo "✔ MATCH OK\n";
} else {
    echo "❌ MISMATCH\n";

    echo "STATIC DIFF: ";
    print_r(array_diff($static, $instance));

    echo "INSTANCE DIFF: ";
    print_r(array_diff($instance, $static));
}
exit;
//--------------------------------------------
*/