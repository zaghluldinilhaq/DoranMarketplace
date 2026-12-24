<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'penerima',
        'phone',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
        'alamat_lengkap',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function toSnapshot(): array
    {
        return [
            'penerima' => $this->penerima,
            'phone' => $this->phone,
            'provinsi' => $this->provinsi,
            'kota' => $this->kota,
            'kecamatan' => $this->kecamatan,
            'kode_pos' => $this->kode_pos,
            'alamat_lengkap' => $this->alamat_lengkap,
        ];
    }
}
