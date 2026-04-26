<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nisn',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'kelas',
        'kompetensi_keahlian',
        'sekolah',
        'status',
        'sudah_cek'
    ];
}