<?php 
declare(strict_types=1);
namespace MbarekCipher\Core;

require_once __DIR__ . '/classes/IndexEngine.php';
require_once __DIR__ . '/classes/Header.php';

use MbarekCipher\Core\Classes\Header;
use MbarekCipher\Core\Classes\IndexEngine;

class CipherV3 { 
    private IndexEngine $engine;
    private int $key;
    private int $Blk_size; 
    private int $mod = 257;
    private ?string $iv = null;
      
    public function __construct(
        int $key = 41,
        int $Blk_size = 256,
        ?string $iv = null
    ) {
        $this->engine = new IndexEngine();
        $this->key = $key;
        $this->Blk_size = $Blk_size;
        // IV unique par instance (si non fourni)
        $this->iv = $iv ?? random_bytes(16);
    }

    public function getBlockSize(): int
    {
        return $this->Blk_size;
    } 
    public function createState(): array
    {
        $iv = $this->iv;
        $key = $this->key;

        $ivHash = hash('sha256', $iv . ':' . $key, true);

        return [
            'S' => $this->initS($ivHash, $key),
            'globalIndex' => 0,
        ];
    }
    private function router(int $i, array $S, int $idx, int $idxI, int $rot): int
    {
        // --- sources principales ---
        $a = $this->engine->D($idx,  $S[0] ^ $S[1]);
        $b = $this->engine->D($idxI, $S[2] ^ $S[3]);
        $c = ($rot ^ $S[4]);
        // --- fusion principale (stable core) ---
        $core = (($a ^ ($b << 1)) + $c) & 0xFF;
        // --- feedback léger global ---
        $global = $core ^ (($S[0] + $S[2] + $i) & 0xFF);
        $global = ($global + (($core << 3) ^ ($core >> 2))) & 0xFF;
        // --- injection de chaos LOCAL (nouveau) ---
        $i = ($i + ($this->engine->D($i, $S[3]) & 0x0F)) & 0xFF;
        $local_noise = (($i * 31) & 0xFF);

        // --- mélange final ---
        $mask = ($global ^ $local_noise) & 0xFF;
        $mask ^= (($S[4] << 1) ^ ($S[0] >> 2)) & 0xFF;
        $mask = ($mask + ($i * 29)) & 0xFF;
        // --- rotation conservée (diffusion spatiale) ---
        $rot = $rot & 7;
        return (($mask << $rot) | ($mask >> (8 - $rot))) & 0xFF;
    }
   private function updateCenteredState(array $S, int $S_newp, int $S_newi, int $mix): array
    {
        $center = (
            $S[2]
            ^ (($S[0] << 1) | ($S[0] >> 7))
            ^ (($S[4] >> 1) | ($S[4] << 7))
            ^ $mix
        ) & 0xFF;

        $S_new0 = $S_newp ^ $center;
        $S_new1 = $S_newi ^ (($center << 1) & 0xFF);

        $S[0] = $S_new0;
        $S[1] = $S_new1;

        $S[4] = ($S_new0 ^ $S[1] ^ ($center >> 2)) & 0xFF;
        $S[3] = ($S_new1 ^ $S[0] ^ ($center << 2)) & 0xFF;

        $S[2] = (
            $center
            ^ (($S_new0 + $S_new1) & 0xFF)
            ^ (($center << 1) | ($center >> 7))
        ) & 0xFF;

        return $S;
    }

  public function encrypt(array $plaintext, array &$state): array
    {
        $this->normalizeState($state);

        $Sg = $state['S'];
        $cipher = [];

        foreach ($plaintext as $i => $p) {

            $t = $state['globalIndex']++;
            $S = $Sg;

            // ---------------- CORE SEED ----------------
            $Sl_seed = $S[0] ^ $S[2];

            $Sl2 = $this->engine->D($Sl_seed, 0x34) & 0xFF;

            // ---------------- STATE LOGIC ----------------
            $statei = $this->engine->state($S[1] ^ $S[2], $S[0] ^ $S[3]);

            $idx = $this->engine->norm($t ^ $statei);

            $rot = (($idx + $S[1] + $S[2]) & 7);

            $mask = $this->router($t, $S, $idx, $idx, $rot);

            // ---------------- CORE TRANSFORM ----------------
            $w = $this->engine->D($idx, $S[2] ^ $S[3]);

            $tmp = ($p ^ $mask ^ $Sl2) & 0xFF;
            $j = ($tmp + $w) & 0xFF;

            // ---------------- REBUILD MEMORY (IMPORTANT FIX) ----------------
            $memory =
            (
                $S[0] ^
                (($S[1] << 1) & 0xFF) ^
                (($S[2] >> 1) & 0xFF) ^
                $S[3] ^
                (($S[4] << 2) & 0xFF)
            ) & 0xFF;

            // ---------------- NEW STATE (MISSING PIECE FIXED) ----------------
            $S_newp = $this->engine->D(
                $idx,
                $S[$i % 2] ^ $mask ^ $j ^ $memory
            );

            $S_newi = $this->engine->D(
                $idx,
                $S[($i + 1) % 5] ^ $mask ^ (($j << 1) & 0xFF)
            );

            // ---------------- CENTERED STATE UPDATE ----------------
            $Sg = $this->updateCenteredState($Sg, $S_newp, $S_newi, $mask);
            // ---------------- FINAL OUTPUT ----------------
            $cipher[] = ($j + $mask) & 0xFF;
        }
       $state['S'] = $Sg;

        return $cipher;
    }
    /* ========================= DECRYPT ========================= */ 
    public function decrypt(array $cipher, array &$state): array
    {
        $this->normalizeState($state);

        $Sg = $state['S'];
        $plaintext = [];

        foreach ($cipher as $i => $c) {

            $t = $state['globalIndex']++;
            $S = $Sg;

            // ---------------- CORE SEED ----------------
            $Sl_seed = $S[0] ^ $S[2];

            $Sl2 = $this->engine->D($Sl_seed, 0x34) & 0xFF;

            // ---------------- STATE LOGIC ----------------
            $statei = $this->engine->state($S[1] ^ $S[2], $S[0] ^ $S[3]);

            $idx = $this->engine->norm($t ^ $statei);

            $rot = (($idx + $S[1] + $S[2]) & 7);

            $mask = $this->router($t, $S, $idx, $idx, $rot);

            // ---------------- REVERSE CORE ----------------
            $j = ($c - $mask) & 0xFF;

            $w = $this->engine->D($idx, $S[2] ^ $S[3]);

            $tmp = ($j - $w) & 0xFF;
           
            $p = $tmp ^ $mask ^ $Sl2;

            // ---------------- MEMORY (SAME AS ENCRYPT) ----------------
            $memory =
            (
                $S[0] ^
                (($S[1] << 1) & 0xFF) ^
                (($S[2] >> 1) & 0xFF) ^
                $S[3] ^
                (($S[4] << 2) & 0xFF)
            ) & 0xFF;

            // ---------------- STATE REGEN (SAME STRUCTURE) ----------------
            $S_newp = $this->engine->D(
                $idx,
                $S[$i % 2] ^ $mask ^ $j ^ $memory
            );

            $S_newi = $this->engine->D(
                $idx,
                $S[($i + 1) % 5] ^ $mask ^ (($j << 1) & 0xFF)
            );
            // Update du state central (Sg) avec permutation + injection (p, i, mask)
            $Sg = $this->updateCenteredState($Sg, $S_newp, $S_newi, $mask);
            $plaintext[] = $p;
        }
        $state['S'] = $Sg;

        return $plaintext;
    }
    private function normalizeState(array &$state): void
    {
        if (!array_key_exists('S', $state)) {
            throw new \RuntimeException("State error: missing S");
        }

        if (!is_array($state['S'])) {
            throw new \RuntimeException("State error: S must be array");
        }

        if (!array_key_exists('globalIndex', $state)) {
            throw new \RuntimeException("State error: missing globalIndex (state reset detected)");
        }
    }
    public function stringToArray(string $text): array { 
        return array_values(unpack("C*", $text)); 
    } 
    public function arrayToString(array $arr): string { 
        $out = ""; 
        foreach ($arr as $v) { $out .= chr($v); 
    } 
    return $out; 
    } 

    public function encryptText(string $text): string
    {
        $state = $this->createState();
        $data = $this->stringToArray($text);
        $enc = $this->encrypt($data, $state);
        return $this->arrayToString($enc);
    }

    public function decryptText(string $cipher): string
    {
        $state = $this->createState();
        $data = $this->stringToArray($cipher);
        $dec = $this->decrypt($data, $state);
        return $this->arrayToString($dec);
    }
    
    public function encryptFile(string $input, string $output): void
    {
        $in  = fopen($input, 'rb');
        $out = fopen($output, 'wb');

        // 1. HEADER V3
        $iv = $this->iv;
        $fileHash = hash_file('sha256', $input);
        $header = new Header($iv, [
            'version' => 3,
            'algo' => 'CipherV3',
            'key_hint' => crc32((string)$this->key),
            'meta' => array_merge(
                $meta ?? [],
                ['file_hash' => $fileHash])
        ]);
        fwrite($out, $header->encode());

        // 2. INIT STATE 
        $state = $this->createState();

        $chunkSize = $this->Blk_size;
        // 3. STREAM LOOP
        while (!feof($in)) {

            $chunk = fread($in, $chunkSize);
            if ($chunk === '') break;

            $data = $this->stringToArray($chunk);

            $cipher = $this->encrypt($data, $state);

            fwrite($out, $this->arrayToString($cipher));
        }
        fclose($in);
        fclose($out);
    }
    public function decryptFile(string $input, string $output): void
    {
        $in  = fopen($input, 'rb');
        $out = fopen($output, 'wb');

        // 1. READ HEADER
        // =====================
        $len = unpack('N', fread($in, 4))[1];
        $headerJson = fread($in, $len);
        $header = Header::decode(pack('N', $len) . $headerJson);

        $this->iv  = $header['iv'];
        $state = $this->createState();

        $chunkSize = $this->Blk_size;
        // 3. STREAM LOOP
        // =====================
        while (!feof($in)) {

            $chunk = fread($in, $chunkSize);
            if ($chunk === '') break;

            $data = $this->stringToArray($chunk);
            $plain = $this->decrypt($data, $state);
            fwrite($out, $this->arrayToString($plain));
        }
        fclose($in);
        fclose($out);      
    }
    private function initS(string $iv, $key): array
    {
        $seed = hash('sha256', $iv . $key, true);
        $S = array_values(unpack("C*", $seed));
        // expansion simple pour avoir plus de diffusion
        for ($i = 0; $i < 32; $i++) {

            $S[$i % count($S)] ^= (
                ord($seed[$i % strlen($seed)]) ^ (($i * 31) & 0xFF)
            );
        }
        return $S;
    }
}
?>
