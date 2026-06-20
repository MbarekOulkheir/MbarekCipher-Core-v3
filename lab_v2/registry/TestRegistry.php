<?php

class TestRegistry
{
    public static function get(): array
    {
        return [
            'core' => [
                'entropy' => EntropyTest::class,
                'chi_square' => ChiSquareTest::class,
                'correlation' => CorrelationTest::class,
                'avalanche' => AvalancheTest::class,
                'reversibility' => ReversibilityTest::class,
                'streaming' => StreamingTest::class
            ],

            'system' => [
                'streaming_file' => StreamingFileTest::class,
                'roundtrip' => RoundTripTest::class,
            ]
        ];
    }

    public static function getTests(string $mode): array
    {
        $map = self::get();
        $mode = strtolower($mode);

        return $map[$mode] ?? [];
    }

    public static function getTestUnique(string $mode, string $test)
    {
        $modeExists = isset(self::$map[$mode]);
        $testExists = $modeExists && isset(self::$map[$mode][$test]);

        if (!$modeExists || !$testExists) {

            if (!$modeExists) {
                echo "\n❌ Mode inconnu: $mode\n";
                echo "📚 Modes disponibles:\n";

                foreach (array_keys(self::$map) as $m) {
                    echo " - $m\n";
                }

            } else {

                $available = array_keys(self::$map[$mode]);

                echo "\n❌ Test inconnu: $mode/$test\n\n";
                echo "📚 Tests disponibles pour le mode '$mode':\n";

                foreach ($available as $t) {
                    echo " - $t\n";
                }
            }

            echo "\n💡 Usage: php bootstrap.php <mode> <test>\n";

            exit(1);
        }

        return self::$map[$mode][$test];
    }
    private static array $map = [
        'core' => [
            'entropy' => EntropyTest::class,
            'chi_square' => ChiSquareTest::class,
            'correlation' => CorrelationTest::class,
            'avalanche' => AvalancheTest::class,
            'reversibility' => ReversibilityTest::class,
            'streaming' => StreamingTest::class,
        ],
        'system' => [
            'roundtrip' => RoundTripTest::class,
            'streaming_file' => StreamingFileTest::class,
        ]
    ];

}
