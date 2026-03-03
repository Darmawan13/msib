<form  class=""  action="<?php  echo  site_url('MahasiswaMSIB/update/'.$edit['no_mhs_msib']) 
?>" method="post"> 

  <label>ID MSIB </label><br> 
  <input  type="text"  name="no_mhs_msib"  disabled  value="<?php  echo 
$edit['no_mhs_msib'] ?>"><p></p> 
  <input  type="text"  name="no_mhs_msib"  hidden  value="<?php  echo 
$edit['no_mhs_msib'] ?>"><p></p> 
 
  <label>Mahasiswa</label><br> 
  <!-- <input  type="text"  name="NIM_Mahasiswa"  value="<?php  echo 
$edit['NIM_Mahasiswa'] ?>"><p></p> 
<?php  echo $edit['NIM_Mahasiswa'] ?>"><p></p>   -->
<select name="NIM_Mahasiswa"><option value="<?php echo $edit['NIM_Mahasiswa']?>">Pilih Mahasiswa</option>
<?php echo $edit['NIM_Mahasiswa'];?></option> <?php foreach($Mahasiswa->result_array() as $r ){?>
<option value="<?php echo $r['NIM_Mahasiswa']?>"><?php echo $r['NIM_Mahasiswa'];?> |  <?php echo $r['nama'];?></option></option>
<?php } ?></select><p></p>

<label>Mitra</label><br> 
  <!-- <input  type="text"  name="kode_mitra"  value="<?php  echo 
$edit['kode_mitra'] ?>"><p></p> 
<?php  echo $edit['kode_mitra'] ?>"><p></p>  -->
<select name="kode_mitra"><option value="<?php echo $edit['kode_mitra']?>">Pilih Mitra</option>
<?php echo $edit['kode_mitra'];?></option> <?php foreach($JenisMSIB->result_array() as $r ){?>
<option value="<?php echo $r['kode_mitra']?>"><?php echo $r['kode_mitra'];?> | <?php echo $r['PT_Mitra'];?></option></option>
<?php } ?></select><p></p>



  <button type="submit" name="button">Perbaharui</button> 
  <a  href="<?php  echo  site_url('MahasiswaMSIB')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>