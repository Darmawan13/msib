<!--untuk memanggil halaman tambah atau file create.php--> 
<a  href="<?php  echo  site_url('Prodi/create')  ?>"><button  type="button" 
name="button" title="untuk menambah data">Tambah</button></a> 
 
<table border="1" width="70%"> 
  <tr> 
    <td>No</td> 
    <td>Kode Prodi</td> 
    <td>Jenjang</td> 
    <td>Nama Prodi</td> 
    <td>Aksi</td> 
  </tr> 
  <?php 
  $no=1; 
  //$read yang diambil dari control function index 
  foreach ($read->result_array() as $row) { 
  ?> 
  <tr> 
    <td><?php echo $no ?></td> 
    <td><?php echo $row['Kd_Prodi'] ?></td> 
    <td><?php echo $row['Jenjang'] ?></td> 
    <td><?php echo $row['Nama_prodi'] ?></td> 
    <td> 
      <!--memanggil halaman edit atau edit.php--> 
      <a  href="<?php  echo  site_url('Prodi/edit/'.$row['Kd_Prodi'])?>" 
title="tombol utk merubah data">Ubah</a> | 
      <!--memanggil aksi delete--> 
      <a  href="<?php  echo  site_url('Prodi/delete/'.$row['Kd_Prodi'])?>" 
onclick="javascript:  return  confirm('Yakin  Mau  dihapus  <?php  echo 
$row['Jenjang'];?>')">Hapus</a> 
    </td> 
  </tr> 
  <?php 
  $no++; 
  } 
  ?> 
</table>