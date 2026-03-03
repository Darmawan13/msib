<form  class=""  action="<?php  echo  site_url('Prodi/update/'.$edit['Kd_Prodi']) 
?>" method="post"> 
  <label>Kode Prodi</label><br> 
  <input  type="text"  name="Kd_Prodi"  disabled  value="<?php  echo 
$edit['Kd_Prodi'] ?>"><p></p> 
  <input  type="text"  name="Kd_Prodi"  hidden  value="<?php  echo 
$edit['Kd_Prodi'] ?>"><p></p> 
 
  <label>Jenjang</label><br> 
<select type="text" name="Jenjang" value="">
    <option value="S1">S1</option>
    <option value="D3">D3</option>
  </select><br><br> 

<label>Nama Prodi</label><br> 
  <input  type="text"  name="Nama_prodi"  value="<?php  echo 
$edit['Nama_prodi'] ?>"><p></p> 

  <button type="submit" name="button">Perbaharui</button> 
  <a  href="<?php  echo  site_url('Prodi')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>