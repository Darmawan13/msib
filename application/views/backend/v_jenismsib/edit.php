<form  class=""  action="<?php  echo  site_url('JenisMSIB/update/'.$edit['kode_mitra']) 
?>" method="post"> 
  <label>Kode Mitra</label><br> 
  <input  type="text"  name="kode_mitra"  disabled  value="<?php  echo 
$edit['kode_mitra'] ?>"><p></p> 
  <input  type="text"  name="kode_mitra"  hidden  value="<?php  echo 
$edit['kode_mitra'] ?>"><p></p> 
 
  <label>Jenis Program MSIB</label><br> 
<select type="text" name="jenis_program" value="">
    <option value="Magang Bersertifikat">Magang Bersertifikat</option>
    <option value="Studi Independent">Studi Independent</option>
  </select><br><br>

<label>PT Mitra</label><br> 
  <input  type="text"  name="PT_Mitra"  value="<?php  echo 
$edit['PT_Mitra'] ?>"><p></p> 

  <button type="submit" name="button">Perbaharui</button> 
  <a  href="<?php  echo  site_url('JenisMSIB')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>