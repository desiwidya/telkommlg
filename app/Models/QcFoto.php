<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcFoto extends Model
{
    use HasFactory;

    protected $table = 'qc_foto';

    protected $fillable = [
        'data_qc_id', 'jenis_foto', 'ket_foto', 'nama_file'
    ];

    public function dataQc()
    {
        return $this->belongsTo(DataQc::class, 'data_qc_id');
    }
}
