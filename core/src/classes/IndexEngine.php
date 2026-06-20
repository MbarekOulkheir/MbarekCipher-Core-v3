<?php
declare(strict_types=1);
namespace MbarekCipher\Core\Classes;

class IndexEngine {

    private int $mod = 257;
    private int $a = 31;
    private int $b = 17;
    private int $d_a = 37;
    private int $d_b = 7;
    private int $a_inv = 199;   // 31^-1 mod 257
    private int $inv32 = 241;   // 32^-1 mod 257

    /* =========================
       CORE STATE
    ========================= */
    public function state(int $i, int $key = 0): int {

        $x = $this->norm($i ^ ($key << 1));
        $y = $this->norm($key ^ ($i >> 1));

        return $this->norm($this->a * $x + $this->b * $y);
    } 
    public function norm(int $x): int {
        return ($x % $this->mod + $this->mod) % $this->mod;
    }

    public function D(int $x, int $k): int
    {
        $x = $this->norm($x);
        $k = $this->norm($k);

        $x1 = $x + $k;              // pas de norm ici
        $x2 = $this->d_a * $x1;
        $x3 = $x2 + ($this->d_b * $k);

        return $this->norm($x3);
    }

}