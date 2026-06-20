<?php

return [

    // =========================
    // 🔥 MODE ACTIF
    // =========================
    'mode_data' => 'core', // core | system

    // =========================
    // 🔵 CORE DATASET
    // =========================
    'core_dataset' => __DIR__ . '/../dataset/core/core_crypto_seeded.bin',
  // insere l'annex chemin du fichier pour reversibilite ici 
    // =========================
    // 🟢 SYSTEM DATASET
    // =========================
    'system_dataset' => __DIR__ . '/../dataset/system/inputv3_10M.mbk',

    // =========================
    // 🔐 CIPHER PARAMS
    // =========================
    'iv' => 'default_iv',
    'key' => 41,
    'blk_size' => 256
];