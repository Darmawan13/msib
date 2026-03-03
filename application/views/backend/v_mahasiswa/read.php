<!--untuk memanggil halaman tambah atau file create.php--> 
<a  href="<?php  echo  site_url('Mahasiswa/create')  ?>"><button  type="button" 
name="button" title="untuk menambah data">Tambah</button></a> 
 
<table border="1" width="70%"> 
  <tr> 
    <td>No</td> 
    <td>NIM Mahasiswa</td> 
    <td>Nama</td> 
    <td>Alamat</td>
    <td>Dosen Pembimbing</td>
    <td>Prodi</td>
    <td>Aksi</td> 
  </tr> 
  <?php 
  $no=1; 
  //$read yang diambil dari control function index 
  foreach ($read->result_array() as $row) { 
  ?> 
  <tr> 
    <td><?php echo $no ?></td> 
    <td><?php echo $row['NIM_Mahasiswa'] ?></td> 
    <td><?php echo $row['nama'] ?></td> 
    <td><?php echo $row['alamat'] ?></td>
    <td><?php echo $row ['Nama']?></td>
    <td><?php echo $row ['Nama_prodi']?></td>
    <td> 
      <!--memanggil halaman edit atau edit.php--> 
      <a  href="<?php  echo  site_url('Mahasiswa/edit/'.$row['NIM_Mahasiswa'])?>" 
title="tombol utk merubah data">Ubah</a> | 

      <!--memanggil aksi delete--> 
      <a  href="<?php  echo  site_url('Mahasiswa/delete/'.$row['NIM_Mahasiswa'])?>" 
onclick="javascript:  return  confirm('Yakin  Mau  dihapus  <?php  echo 
$row['nama'];?>')">Hapus</a> 
    </td> 
  </tr> 
  <?php 
  $no++; 
  } 
  ?> 
</table>