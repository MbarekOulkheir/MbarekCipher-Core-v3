<?php

require_once __DIR__ . '/../core/src/CipherV3.php';

// ENGINE
require_once __DIR__ . '/engine/TestInterface.php';
require_once __DIR__ . '/engine/LabRunner.php';
require_once __DIR__ . '/engine/ScoreEngine.php';
require_once __DIR__ . '/engine/TestManager.php';
require_once __DIR__ . '/engine/ModeResolver.php';
require_once __DIR__ . '/engine/InputResolver.php';

// CORE TESTS
require_once __DIR__ . '/tests/core/EntropyTest.php';
require_once __DIR__ . '/tests/core/ChiSquareTest.php';
require_once __DIR__ . '/tests/core/CorrelationTest.php';
require_once __DIR__ . '/tests/core/AvalancheTest.php';
require_once __DIR__ . '/tests/core/StreamingTest.php';

// SYSTEM TESTS
require_once __DIR__ . '/tests/system/StreamingFileTest.php';
require_once __DIR__ . '/tests/system/RoundTripTest.php';
require_once __DIR__ . '/tests/system/ReversibilityTest.php';

// REGISTRY
require_once __DIR__ . '/registry/TestRegistry.php';

// UTILS
require_once __DIR__ . '/utils/Stats.php';
require_once __DIR__ . '/utils/Dataset.php';
require_once __DIR__ . '/utils/DataContext.php';
require_once __DIR__ . '/utils/ArrayUtils.php';

// REPORT
require_once __DIR__ . '/report/ReportBuilder.php';
require_once __DIR__ . '/report/ReportWriter.php';

// CONFIG
$config = require __DIR__ . '/config/data_config.php';

// =========================
// CLI
// =========================
if (!isset($argv[1])) {
    throw new Exception("Usage: php bootstrap.php <mode> [test]");
}

$mode = strtolower($argv[1]);
$test = $argv[2] ?? null;

// =========================
// TEST SELECTION
// =========================
$rawTests = !empty($test)
    ? TestRegistry::getTestUnique($mode, $test)
    : TestRegistry::getTests($mode);

// =========================
// CIPHER
// =========================
$cipher = new \MbarekCipher\Core\CipherV3(
    $config['key'],
    $config['blk_size'],
    $config['iv']
);

// =========================
// BUILD TEST OBJECTS
// =========================
$tests = [];

foreach ($rawTests as $testClass) {
    $tests[] = new $testClass();
}

// =========================
// CONTEXT BUILD
// =========================
$args = DataContext::buildManual(
    $config,
    $mode,
    $tests,
    $cipher
);

// IMPORTANT: inject tests INTO context
$args['tests'] = $rawTests;

// =========================
// RUNNER (ONE CALL ONLY)
// =========================
$runner = new LabRunner();
$results = $runner->run($args);

// =========================
// REPORT
// =========================
$report = ReportBuilder::build(
    $results,
    $mode,
    $args['datasetInfo'],
    array_keys($args['tests'])
);

$file = ReportWriter::write(
    $report,
    $mode,
    $test ?? null
);

// =========================
// OUTPUT
// =========================
echo $file;