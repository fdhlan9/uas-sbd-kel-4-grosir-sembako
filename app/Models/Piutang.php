<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piutang extends Model
{
    protected $primaryKey = 'id_piutang';

    protected $fillable = [
        'id_penjualan',
        'id_konsumen',
        'total_piutang',
        'sisa_piutang',
        'jatuh_tempo',
        'status',
    ];

    // ===== RELASI =====

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    public function konsumen()
    {
        return $this->belongsTo(Konsumen::class, 'id_konsumen');
    }

    public function penerimaanPiutangs()
    {
        return $this->hasMany(PenerimaanPiutang::class, 'id_piutang');
    }
}
