<!--untuk memanggil halaman tambah atau file create.php--> 
<a  href="<?php  echo  site_url('JenisMSIB/create')  ?>"><button  type="button" 
name="button" title="untuk menambah data">Tambah</button></a> 
 
<table border="1" width="70%"> 
  <tr> 
    <td>No</td> 
    <td>Kode Mitra</td> 
    <td>Jenis Program MSIB</td> 
    <td>PT Mitra</td> 
    <td>Aksi</td> 
  </tr> 
  <?php 
  $no=1; 
  //$read yang diambil dari control function index 
  foreach ($read->result_array() as $row) { 
  ?> 
  <tr> 
    <td><?php echo $no ?></td> 
    <td><?php echo $row['kode_mitra'] ?></td> 
    <td><?php echo $row['jenis_program'] ?></td> 
    <td><?php echo $row['PT_Mitra'] ?></td> 
    <td> 

      <!--memanggil halaman edit atau edit.php--> 
    <a  href="<?php  echo  site_url('JenisMSIB/edit/'.$row['kode_mitra'])?>" 
title="tombol utk merubah data">Ubah</a> | 

      <!--memanggil aksi delete--> 
      <a  href="<?php  echo  site_url('JenisMSIB/delete/'.$row['kode_mitra'])?>" 
onclick="javascript:  return  confirm('Yakin  Mau  dihapus  <?php  echo 
$row['kode_mitra'];?>')">Hapus</a> 
    </td> 
  </tr> 
  <?php 
  $no++; 
  } 
  ?> 
</table>