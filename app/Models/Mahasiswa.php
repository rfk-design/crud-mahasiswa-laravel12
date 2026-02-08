<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    // Primary key bukan id
    protected $primaryKey = 'nim';

    // NIM bukan auto increment
    public $incrementing = false;

    // Tipe primary key string
    protected $keyType = 'string';

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'nim',
        'nama',
        'kelas',
        'matakuliah'
    ];
}
