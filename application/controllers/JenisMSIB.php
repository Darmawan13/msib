<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
class JenisMSIB extends CI_Controller{ 
  /* 
    $view berfungsi untuk membaca file view seperti read.php, create.php 
    dan edit.php dengan lokasi folder views/backend/v_kategori/ 
  */ 
  private $view    = "backend/v_jenismsib/"; 
    //memanggil control Kategori/index dalam keadaan refresh 
  private $redirect = "JenisMSIB"; 
 
  public function __construct() 
  { 
    parent::__construct();
    //control Kategori menghubungkan model M_jenismsib 
    $this->load->model('M_jenismsib'); 
  } 
 
  function index(){ 
    //memanggil model M_jenismsib dengan function GetAll 
    $read = $this->M_jenismsib->GetAll(); 
      $data = array( 
        //'read' variabel yang akan dipanggil pada view read.php 
        'read'=> $read,
        'judul'  => " Data Program Magang Studi Independent Bersertifikat",
        'sub'  => " " 
      ); 
    /* 
    dengan $this->view artinya memanggil private $view="backend/v_jenismsib/" 
    dilanjutkan dengan 'read' untuk memanggil read.php 
    */ 
    $this->template->load('backend/template',$this->view.'read', $data); 
    // $this->load->view($this->view.'read', $data); 
  } 
 
  public function create(){ 
    //untuk create tidak memangil model, langsung ke view dengan data baru 
     $data = array( 
       'create'   => '' 
     ); 
   $this->load->view($this->view.'create', $data); 
 } 
 
  public function save(){ 
      $data = array( 
         'kode_mitra'=> $this->input->post('kode_mitra'), 
         'jenis_program'=> $this->input->post('jenis_program'),
         'PT_Mitra'=> $this->input->post('PT_Mitra')
      ); 
    $this->M_jenismsib->save($data); 
    //dengan $this->redirect artinya memanggil private $redirect = "Kategori" 
    redirect($this->redirect,'refresh'); 
  } 
 
  public function edit(){ 
    /* 
    segment 1 adalah control, segment 2 adalah function, segment 2 adalah PK, 
    data yang akan ditambilkan hanya yang dipilih saja sesuai PK yang dipilih 
    */ 
    $kd   = $this->uri->segment(3); 
      $data = array( 
        //'edit' variabel yang akan dipanggil pada view edit.php 
        'edit'   => $this->M_jenismsib->edit($kd) 
      ); 
    $this->load->view($this->view.'edit', $data); 
  }
  public function update(){ 
    $kd = $this->uri->segment(3); 
      $data = array( 
        /* 
        'nama_kategori' =nama yang diambil dari fild pada tabel 
        $this->input->post('nama_admin') =nama yang diambil dari form 
        */ 
    
        'kode_mitra'=> $this->input->post('kode_mitra'), 
        'jenis_program'=> $this->input->post('jenis_program'),
        'PT_Mitra'=> $this->input->post('PT_Mitra')
      ); 
    $this->M_jenismsib->update($kd,$data); 
    redirect($this->redirect,'refresh'); 
  } 
 
  public function delete(){ 
    $kd = $this->uri->segment(3); 
      $data = array( 
        //data akan dihapus sesuai uri->segment(3) yang dipilih 
        'kode_mitra' => $kd
      ); 
    $this->M_jenismsib->delete($data); 
    redirect($this->redirect,'refresh'); 
  } 
 
}