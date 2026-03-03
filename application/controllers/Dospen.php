<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
class Dospen extends CI_Controller{ 
  /* 
    $view berfungsi untuk membaca file view seperti read.php, create.php 
    dan edit.php dengan lokasi folder views/backend/v_kategori/ 
  */ 
  private $view    = "backend/v_dospen/"; 
    //memanggil control Kategori/index dalam keadaan refresh 
  private $redirect = "Dospen"; 
 
  public function __construct() 
  { 
    parent::__construct();
    //control Kategori menghubungkan model M_kategori 
    $this->load->model('M_dospen'); 
  } 
 
  function index(){ 
    //memanggil model M_kategori dengan function GetAll 
    $read = $this->M_dospen->GetAll(); 
      $data = array( 
        //'read' variabel yang akan dipanggil pada view read.php 
        'read'=> $read,
        'judul'  => " Data Dosen Pembimbing ",
        'sub'  => " " 
      ); 
    /* 
    dengan $this->view artinya memanggil private $view="backend/v_admin/" 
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
         'NIP_Dosen_Pembimbing'=> $this->input->post('NIP_Dosen_Pembimbing'), 
         'Nama'=> $this->input->post('Nama'),
         'email'=> $this->input->post('email')
      ); 
    $this->M_dospen->save($data); 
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
        'edit'   => $this->M_dospen->edit($kd) 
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
    
        'NIP_Dosen_Pembimbing'=> $this->input->post('NIP_Dosen_Pembimbing'), 
        'Nama'=> $this->input->post('Nama'),
        'email'=> $this->input->post('email')
      ); 
    $this->M_dospen->update($kd,$data); 
    redirect($this->redirect,'refresh'); 
  } 
 
  public function delete(){ 
    $kd = $this->uri->segment(3); 
      $data = array( 
        //data akan dihapus sesuai uri->segment(3) yang dipilih 
        'NIP_Dosen_Pembimbing' => $kd 
      ); 
    $this->M_dospen->delete($data); 
    redirect($this->redirect,'refresh'); 
  } 
 
}