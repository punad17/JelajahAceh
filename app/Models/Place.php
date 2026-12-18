<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Place extends Model
{
    protected $fillable = ['nama', 'kategori', 'kota', 'alamat', 'harga', 'rating', 'deskripsi', 'foto_url'];

    protected function casts(): array
    {
        return ['harga' => 'integer', 'rating' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
