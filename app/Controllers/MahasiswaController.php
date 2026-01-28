<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Mahasiswa;

class MahasiswaController extends BaseController {
  protected $mahasiswa;

  public function __construct()
  {
    $this->mahasiswa = new Mahasiswa();
  }

  public function index() 
  {
    $data = [
      'title' => 'Data Mahasiswa',
      'mahasiswa' => $this->mahasiswa->findAll(),
    ];
    return view('mahasiswa/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => 'Tambah Data Mahasiswa',
    ];
    return view('mahasiswa/create', $data);
  }

  public function store() 
  {
    $this->mahasiswa->insert([
      'nim'  => $this->request->getPost('nim'),
      'nama'  => $this->request->getPost('nama'),
      'jurusan'  => $this->request->getPost('jurusan'),
    ]);

    return redirect()->to(site_url('mahasiswa'));
  }

  public function edit($id) 
  {
    $data = [
      'title' => 'Edit Data Mahasiswa',
      'mahasiswa' => $this->mahasiswa->find($id),
    ];

    return view('mahasiswa/edit', $data);
  }

  public function update($id)
  {
    $this->mahasiswa->update($id, [
      'nim' => $this->request->getPost('nim'),
      'nama' => $this->request->getPost('nama'),
      'jurusan' => $this->request->getPost('jurusan'),
    ]);

    return redirect()->to(site_url('mahasiswa'));
  }

  public function delete($id)
  {
    $this->mahasiswa->delete($id);

    return redirect()->to(site_url('mahasiswa')); 
  }
}