<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelKeterangan;

class Keterangan extends BaseController
{
    public function __construct() 
    {
    $this->ModelKeterangan = new ModelKeterangan();
    }

    public function index()
    {
        $data = [
            'judul' => 'Keterangan',
            'menu'  => 'keterangan', //variabel menu aktif
            'page' => 'v_keterangan',
            'keterangan' => $this->ModelKeterangan->AllData(),
        ];
        return view('v_template_back_end', $data);
    }
    public function UpdateData($id_keterangan)
    {
        $marker = $this->request->getFile('marker');
        $name_file = $marker->getRandomName();
        $data = [
            'id_keterangan'=> $id_keterangan,
            'marker'=> $name_file,
        ];

        $marker ->move('marker', $name_file);
        $this->ModelKeterangan->UpdateData($data);
        session()->setFlashdata('update', 'Marker Berhasil Diupdate');
        return redirect()->to('Keterangan');
    }
}