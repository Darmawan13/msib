<form  class=""  action="<?php  echo  site_url('Mahasiswa/update/'.$edit['NIM_Mahasiswa']) 
?>" method="post"> 

  <label>NIM Mahasiswa</label><br> 
  <input  type="text"  name="NIM_Mahasiswa"  disabled  value="<?php  echo 
$edit['NIM_Mahasiswa'] ?>"><p></p> 
  <input  type="text"  name="NIM_Mahasiswa"  hidden  value="<?php  echo 
$edit['NIM_Mahasiswa'] ?>"><p></p> 
 
  <label>Nama</label><br> 
  <input  type="text"  name="nama"  value="<?php  echo 
$edit['nama'] ?>"><p></p> 

<label>Alamat</label><br> 
  <input  type="text"  name="alamat"  value="<?php  echo 
$edit['alamat'] ?>"><p></p> 

<label>NIP Dosen Pembimbing</label><br> 
<!-- <input  type="text"  name="Kd_Prodi"  value="<?php  echo 
$edit['NIP_Dosen_Pembimbing'] ?>"><p></p> 
<?php  echo $edit['NIP_Dosen_Pembimbing'] ?>"><p></p>  -->
<select name="NIP_Dosen_Pembimbing"><option value="<?php echo $edit['NIP_Dosen_Pembimbing']?>">Pilih Dosen Pembimbing </option>
<?php echo $edit['Kd_Prodi'];?></option> <?php foreach($Dospen->result_array() as $r ){?>
<option value="<?php echo $r['NIP_Dosen_Pembimbing']?>"><?php echo $r['NIP_Dosen_Pembimbing'];?> | <?php echo $r['Nama'];?></option></option>
<?php } ?></select><p></p>

<label>Kode Prodi</label><br> 
<!-- <input  type="text"  name="Kd_Prodi"  value="<?php  echo 
$edit['Kd_Prodi'] ?>"><p></p> 
<?php  echo $edit['Kd_Prodi'] ?>"><p></p>  -->
<select name="Kd_Prodi"><option value="<?php echo $edit['Kd_Prodi']?>">Pilih Kode Prodi </option>
<?php echo $edit['Kd_Prodi'];?></option> <?php foreach($Prodi->result_array() as $r ){?>
<option value="<?php echo $r['Kd_Prodi']?>"><?php echo $r['Kd_Prodi'];?> | <?php echo $r['Nama_prodi'];?></option></option>
<?php } ?></select><p></p>

  <button type="submit" name="button">Perbaharui</button> 
  <a  href="<?php  echo  site_url('Mahasiswa')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>