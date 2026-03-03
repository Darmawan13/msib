<!--untuk memanggil halaman tambah atau file create.php--> 
<a  href="<?php  echo  site_url('MahasiswaMSIB/create')  ?>"><button  type="button" 
name="button" title="untuk menambah data">Tambah</button></a> 
 
<table border="1" width="70%"> 
  <tr> 
    <td>No</td> 
    <td>ID MSIB</td> 
    <td>Mahasiswa</td> 
    <td>Mitra</td>
    <td>Aksi</td> 
  </tr> 
  <?php 
  $no=1; 
  //$read yang diambil dari control function index 
  foreach ($read->result_array() as $row) { 
  ?> 
  <tr> 
    <td><?php echo $no ?></td> 
    <td><?php echo $row['no_mhs_msib'] ?></td> 
    <td><?php echo $row['nama'] ?></td> 
    <td><?php echo $row['PT_Mitra'] ?></td>
   
    <td> 
      <!--memanggil halaman edit atau edit.php--> 
      <a  href="<?php  echo  site_url('MahasiswaMSIB/edit/'.$row['no_mhs_msib'])?>" 
title="tombol utk merubah data">Ubah</a> | 

      <!--memanggil aksi delete--> 
      <a  href="<?php  echo  site_url('MahasiswaMSIB/delete/'.$row['no_mhs_msib'])?>" 
onclick="javascript:  return  confirm('Yakin  Mau  dihapus  <?php  echo 
$row['no_mhs_msib'];?>')">Hapus</a> 
    </td> 
  </tr> 
  <?php 
  $no++; 
  } 
  ?> 
</table>