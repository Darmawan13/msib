<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
class M_mahasiswa extends CI_Model{ 
  //$table sebagai tabel yang digunakan, dengan pemanggilannya $this->table 
  private $table     = 'mahasiswa'; 
  //$pk atau Primary Key yang digunakan, dengan pemanggilannya $this->pk 
  private $pk     = 'NIM_Mahasiswa'; 
 
  public function GetAll(){ 
    $this->db->order_by($this->pk, 'desc'); 
    $this->db->join('prodi','mahasiswa.Kd_Prodi=prodi.Kd_prodi');
    $this->db->join('dosen_pembimbing','mahasiswa.NIP_Dosen_Pembimbing=dosen_pembimbing.NIP_Dosen_Pembimbing');
    return $this->db->get($this->table); 
    
  } 
 
  public function save($data){ 
    return $this->db->insert($this->table, $data); 
  } 
 
  public function edit($kd){ 
    $this->db->where($this->pk, $kd); 
    $this->db->join('prodi','mahasiswa.Kd_Prodi=prodi.Kd_prodi');
    $this->db->join('dosen_pembimbing','mahasiswa.NIP_Dosen_Pembimbing=dosen_pembimbing.NIP_Dosen_Pembimbing');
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
    $this->db->or_like('Kd_Prodi','$data');
    $this->db->or_like('NIP_Dosen_Pembimbing','$data');
    $this->db->join('prodi','mahasiswa.Kd_Prodi=prodi.Kd_prodi');
    $this->db->join('dosen_pembimbing','mahasiswa.NIP_Dosen_Pembimbing=dosen_pembimbing.NIP_Dosen_Pembimbing');
    return $this->db->get($this->table);
  }
  
}