<?php

interface TestInterface
{
    public static function needs(): array;

    public function getName(): string;

    public function getType(): string;

    public function run(array $context): array;
}