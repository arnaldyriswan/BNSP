<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $primaryKey = 'id_produk';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_produk',
        'nama_produk',
        'deskripsi_produk',
        'harga',
        'stok',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($produk) {
            $last = self::orderBy('id_produk', 'desc')->first();
            if (!$last) {
                $produk->id_produk = 'PRD-0001';
            } else {
                $num = (int) substr($last->id_produk, 4) + 1;
                $produk->id_produk = 'PRD-' . str_pad($num, 4, '0', STR_PAD_LEFT);
            }
        });
    }
    //
}
