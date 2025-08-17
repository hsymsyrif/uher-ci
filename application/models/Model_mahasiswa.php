<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_mahasiswa extends CI_Model
{
    private $table;

    public function __construct()
    {
        parent::__construct();
        $this->table = 'mhs_17220033';
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function get_all()
    {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result();
    }

    public function delete_by_nim($nim)
    {
        return $this->db->where('nim', $nim)->delete($this->table);
    }
}
