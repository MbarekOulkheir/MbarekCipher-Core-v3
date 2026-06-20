<?php

class ArrayUtils
{
    public static function deepCopy(array $state): array
    {
        return array_map(
            fn($v) => is_array($v) ? self::deepCopy($v) : $v,
            $state
        );
    }
}