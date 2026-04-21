<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataQc extends Model
{
    use HasFactory;

    protected $table = 'data_qc';

    protected $fillable = [
        'no', 'thn', 'bln', 'tanggal', 'waspang', 'nama_aswas', 'sto', 'sc', 'inet', 'telpn',
        'nama_plgn', 'alamat_plgn', 'odp_wo', 'odp_real', 'port_odp', 'dc', 'redaman', 'or_code',
        'tag_plgn', 'crew', 'mitra_teknisi', 'nama_teknisi', 'thn_kabel', 'panjang', 'qr_code',
        'odp_cek', 'claim_odp', 'lamp_hook', 'claim_rm', 'bentangan_rapi', 'ikr_rapi', 'patchcore',
        'roset', 'otp', 'door_kabel', 'kesimpulan', 'status'
    ];

    public function fotos()
    {
        return $this->hasMany(QcFoto::class, 'data_qc_id');
    }
}
