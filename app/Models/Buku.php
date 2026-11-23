<?php
namespace App\Models;

class Buku
{
    public static function getAll()
    {
        return [
            ['kode' => 'BK004', 'judul' => 'Pemrograman Web'],
            ['kode' => 'BK001', 'judul' => 'Dasar PHP'],
            ['kode' => 'BK002', 'judul' => 'Belajar Laravel'],
            ['kode' => 'BK003', 'judul' => 'Logika Web'],
        ];
    }

    public static function findByKode($kode)
    {
        foreach (self::getAll() as $item) {
            if ($item['kode'] === $kode) {
                return $item;
            }
        }

        return null;
    }
}
