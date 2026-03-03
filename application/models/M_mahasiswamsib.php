<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
class M_mahasiswamsib extends CI_Model{ 
  //$table sebagai tabel yang digunakan, dengan pemanggilannya $this->table 
  private $table     = 'mahasiswa_program_msib'; 
  //$pk atau Primary Key yang digunakan, dengan pemanggilannya $this->pk 
  private $pk     = 'no_mhs_msib'; 
 
  public function GetAll(){ 
    $this->db->order_by($this->pk, 'desc'); 
    $this->db->join('program_mbkmmsib','mahasiswa_program_msib.kode_mitra=program_mbkmmsib.kode_mitra');
    $this->db->join('mahasiswa','mahasiswa_program_msib.NIM_Mahasiswa=mahasiswa.NIM_Mahasiswa');
    return $this->db->get($this->table); 
  
  } 
  
  public function save($data){ 
    return $this->db->insert($this->table, $data); }
  
 
  public function edit($kd){ 
    $this->db->where($this->pk, $kd); 
    // $this->db->join('program_mbkmmsib','mahasiswa_program_msib.kode_mitra=program_mbkmmsib.kode_mitra');
    // $this->db->join('mahasiswa','mahasiswa.NIM_Mahasiswa=program_mbkmmsib.kode_mitra');
    return $this->db->get($this->table)->row_array(); 
  } 
 
  public function update($kd,$data){ 
    $this->db->where($this->pk, $kd); 
    return $this->db->update($this->table, $data); 
  } 
 
  public function delete($data){ 
    $this->db->where($data); 
    return $this->db->delete($this->table); 
  } 
  public function search($data){
    $this->db->like($this->pk,$data);
    $this->db->or_like('NIM_Mahasiswa','$data');
    $this->db->or_like('kode_mitra','$data');
    $this->db->join('mahasiswa','mahasiswa.NIM_Mahasiswa=mahasiswa.NIM_Mahasiswa');
    $this->db->join('program_mbkmmsib','program_mbkmmsib.kode_mitra=program_mbkmmsib.kode_mitra');
    return $this->db->get($this->table);
  }
 
}