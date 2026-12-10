<?php 

namespace App\Models;

use CodeIgniter\Model;

class ModelKeterangan extends Model
{
    public function AllData()
    {
        return $this->db->table('tbl_keterangan')
        ->get()->getResultArray();
    }

    public function InsertData($data)
    {
        $this->db->table('tbl_keterangan')->insert($data);
    }

    public function DetailData($id_keterangan)
    {
        return $this->db->table('tbl_keterangan')
        ->where('id_keterangan', $id_keterangan)
        ->get()->getRowArray();
    }
    
    public function UpdateData($data)
    {
        $this->db->table('tbl_keterangan')
        ->where('id_keterangan', $data['id_keterangan'])
        ->update($data);
    }

    public function DeleteData($data)
    {
        $this->db->table('tbl_keterangan')
        ->where('id_keterangan', $data['id_keterangan'])
        ->delete($data);
    }
}