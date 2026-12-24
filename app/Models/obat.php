<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
    protected $table = 'obats';
protected $primaryKey = 'id_obat';
protected $fillable = [
    'kode_obat',
    'nama_obat',
    'harga',
    'stok',
    'id_kategori'
];
public function kategori()
{
    return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
}
}
