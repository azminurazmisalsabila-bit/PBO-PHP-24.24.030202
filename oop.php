<?php
class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function info(): string
    {
        return "Judul: {$this->judul} | Penulis: {$this->penulis} | Tahun Terbit: {$this->tahun}";
    }
}

$koleksiBuku = [
    new Buku('Kisah Abu Bakar Ash-Shiddiq', 'Dr. Ali Muhammad Ash-Shallabi', 2013),
    new Buku('Kisah Ali bin Abi Thalib', 'Dr. Ali Muhammad Ash-Shallabi', 2014),
    new Buku('Kisah Umar bin Khattab', 'Dr. Ali Muhammad Ash-Shallabi', 2012),
];

echo "\n=== Versi OOP ===\n";

foreach ($koleksiBuku as $item) {
    echo $item->info() . "\n";
}
