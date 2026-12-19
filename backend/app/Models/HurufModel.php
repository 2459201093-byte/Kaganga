<?php

namespace App\Models;

use CodeIgniter\Model;

class HurufModel extends Model
{
    protected $table         = 'huruf';
    protected $primaryKey    = 'id_huruf';
    protected $returnType    = 'array';
    protected $allowedFields = ['aksara', 'nama_huruf', 'bunyi', 'contoh_kata', 'gambar', 'gambar_langkah', 'audio'];
}
