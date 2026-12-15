<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dessert extends Model
{
    use HasFactory;

    protected $table = 'desserts';
    protected $primaryKey = 'id_dessert';

    protected $fillable = [
        'gambar',
        'nama_dessert',
        'komposisi',
        'harga',
        'kategori',
        'asal_daerah',
        'deskripsi',
    ];

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('uploads/desserts/' . $this->gambar))) {
            return asset('uploads/desserts/' . $this->gambar);
        }

        return 'data:image/svg+xml;utf8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">' .
            '<rect width="600" height="600" fill="#F2EEE3"/>' .
            '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#6F635B" font-family="Georgia, serif" font-size="24">' .
            htmlspecialchars($this->nama_dessert, ENT_QUOTES, 'UTF-8') .
            '</text></svg>'
        );
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}