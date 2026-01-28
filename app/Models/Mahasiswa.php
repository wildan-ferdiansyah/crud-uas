<?php

namespace App\Models;

use CodeIgniter\Model;

class Mahasiswa extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'nama',
        'nim',
        'jurusan'
    ];


    protected $validationRules = [
        'nama' => 'required|min_length[3]',
        'nim'  => 'required|min_length[5]',
        'jurusan' => 'required'
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama wajib diisi',
            'min_length' => 'Nama minimal 3 karakter'
        ],
        'nim' => [
            'required' => 'NIM wajib diisi',
            'min_length' => 'NIM minimal 5 karakter'
        ],
        'jurusan' => [
            'required' => 'Jurusan wajib diisi'
        ]
    ];

    protected $skipValidation = false;
}