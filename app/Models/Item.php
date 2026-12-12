<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'etalase_id',
        'nama_barang',
        'merek',
        'ukuran',
        'kondisi',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    public function etalase(): BelongsTo
    {
        return $this->belongsTo(Etalase::class, 'etalase_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'item_id');
    }
}
