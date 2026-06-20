<?php

class Dataset
{
    // =========================================================
    // 📂 CORE DATA (MODE MANUEL / ACTIF ACTUELLEMENT)
    // =========================================================
    public static function loadCore(string $path): array
    {
        if (!file_exists($path)) {
            throw new Exception("Core dataset not found: $path");
        }

        $data = file_get_contents($path);

        // ✔ conversion en bytes (mode LAB actuel)
        return array_values(unpack("C*", $data));
    }

    // =========================================================
    // 📂 SYSTEM DATA (MODE MANUEL / ACTIF ACTUELLEMENT)
    // =========================================================
    public static function loadSystem(string $path): string
    {
        if (!file_exists($path)) {
            throw new Exception("System dataset not found: $path");
        }

        // ✔ on garde le chemin (streaming manuel)
        return $path;
    }

    // =========================================================
    // 🤖 MODE AUTOMATISÉ (OPTIONNEL - DÉCOMMENTER SI BESOIN)
    // =========================================================
    /*
    public static function load(string $mode, string $path)
    {
        $mode = strtolower($mode);

        return $mode === 'core'
            ? self::loadCore($path)
            : self::loadSystem($path);
    }
    */
}