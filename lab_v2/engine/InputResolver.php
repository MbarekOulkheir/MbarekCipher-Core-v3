
<?php

class InputResolver
{
    public static function resolve(string $mode, ?string $test = null): array
    {
        $mode = strtolower($mode);

        // 🎯 cas test unique
        if (!empty($test)) {
            $tests = [$test];
        } 
        // 🎯 sinon mode complet
        else {
            $tests = ModeResolver::resolve($mode);
        }

        return [
            'mode'  => $mode,
            'tests' => $tests
        ];
    }
}