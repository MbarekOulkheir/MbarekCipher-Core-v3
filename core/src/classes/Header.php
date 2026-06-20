<?php
declare(strict_types=1);
namespace MbarekCipher\Core\Classes;

class Header {
    private string $iv;
    private array $meta = [];
    private int $flags = 0;

    public function __construct(string $iv, array $meta = [], int $flags = 0) {
        $this->iv = $iv;
        $this->meta = $meta;
        $this->flags = $flags;
    }
    // Retourne le header sous forme de tableau pour json_encode
    public function toArray(): array {

        $data = [
            'magic'   => 'MBK',
            'version' => 3,
            'algo'    => 'CipherV3',

            'iv' => base64_encode($this->iv),

            'flags'  => $this->flags,
            'meta'   => $this->meta,
        ];

        // 🔐 SAFE JSON pour éviter crash
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return [
            ...$data,
            'checksum_meta' => hash('sha256', json_encode($this->meta ?? [])),
            'header_hash'   => hash('sha256', $json)
        ];
    }

    // Encode le header en JSON + padding dynamique
    public function encode(): string {
        $json = json_encode($this->toArray(), JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new \Exception("Header encode failed");
        }

        return pack('N', strlen($json)) . $json;
    }
    // Décode un header JSON (avec padding éventuel)
    public static function decode(string $stream): array {

        $len  = unpack('N', substr($stream, 0, 4))[1];
        $json = substr($stream, 4, $len);

        $data = json_decode($json, true);

        if (!$data) {
            throw new \Exception("Header corrupted");
        }

        // restore IV
        $data['iv'] = base64_decode($data['iv']);

        return $data;
    }

    // Calcule le checksum de la meta
    private function computeMetaChecksum(): string {
        if (empty($this->meta)) return '';
        return hash('sha256', json_encode($this->meta, JSON_UNESCAPED_SLASHES));
    }
}