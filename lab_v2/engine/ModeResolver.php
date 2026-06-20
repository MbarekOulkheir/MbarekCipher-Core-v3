<?php

class ModeResolver
{
    public static function resolve(string $mode): array
    {
        $registry = TestRegistry::get();

        $mode = strtoupper($mode);

        if (!isset($registry[$mode])) {
            throw new \InvalidArgumentException("Unknown mode: $mode");
        }

        if ($mode === 'ALL') {
            return array_keys(array_merge(...array_values($registry)));
        }

        return array_keys($registry[$mode]);
    }
}