<?php

class DataContext
{
    // =========================================================
    // 🧠 MODE MANUEL (ACTUEL - UTILISÉ DANS TON BOOTSTRAP)
    // =========================================================
    public static function buildManual(array $config, string $mode, array $tests, $cipher): array
    {
        if ($mode === 'core') {
            $dataset = Dataset::loadCore($config['core_dataset']);
            $type = 'memory_bytes';
        } else {
            $dataset = Dataset::loadSystem($config['system_dataset']);
            $type = 'file_path';
        }

        return [
            // CORE / SYSTEM INPUT
            'dataset' => $dataset,
            'system_path' => $config['system_dataset'],

            // CRYPTO ENGINE (UNIFIED)
            'cipher' => $cipher,

            // STATE (CRYPTO TESTS ONLY)
            'state' => $cipher->createState(),

            // META
            'mode' => $mode,
            'tests' => $tests,

            'iv' => $config['iv'],
            'key' => $config['key'],
            'blk_size' => $config['blk_size'],

            'datasetInfo' => [
                'mode' => $mode,
                'type' => ($mode === 'core') ? 'memory_bytes' : 'file_path',
                'size' => is_array($dataset)
                    ? count($dataset)
                    : filesize($dataset),
                'unit' => 'bytes'
            ]
        ];
    }

    // =========================================================
    // 🤖 MODE AUTOMATISÉ (OPTIONNEL - DÉCOMMENTER PLUS TARD)
    // =========================================================
    /*
    public static function buildAuto(array $config, string $mode, array $tests, $cipher): array
    {
        $dataset = Dataset::load($mode, $config[$mode . '_dataset']);

        return [
            'engine' => $cipher,
            'mode' => $mode,
            'tests' => $tests,
            'dataset' => $dataset,
            'system_data_path' => $config['system_dataset'],
            'iv' => $config['iv'],
            'key' => $config['key'],
            'blk_size' => $config['blk_size'],
            'datasetInfo' => [
                'mode' => $mode,
                'type' => $mode === 'core' ? 'memory_bytes' : 'file_path',
                'size' => is_array($dataset)
                    ? count($dataset)
                    : filesize($dataset),
                'unit' => 'bytes'
            ]
        ];
    }
    */
}