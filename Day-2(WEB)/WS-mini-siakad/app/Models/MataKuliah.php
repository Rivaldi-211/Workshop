<?php

// app/Models/MataKuliah.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mst_matakuliah';

    protected $fillable = [
        'kode', 'nama_matakuliah', 'sks',
    ];
}
