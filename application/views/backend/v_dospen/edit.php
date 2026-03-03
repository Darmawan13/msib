<form  class=""  action="<?php  echo  site_url('Dospen/update/'.$edit['NIP_Dosen_Pembimbing']) 
?>" method="post"> 
  <label>NIP Dosen Pembimbing</label><br> 
  <input  type="text"  name="NIP_Dosen_Pembimbing"  disabled  value="<?php  echo 
$edit['NIP_Dosen_Pembimbing'] ?>"><p></p> 
  <input  type="text"  name="NIP_Dosen_Pembimbing"  hidden  value="<?php  echo 
$edit['NIP_Dosen_Pembimbing'] ?>"><p></p> 
 
  <label>Nama</label><br> 
  <input  type="text"  name="Nama"  value="<?php  echo 
$edit['Nama'] ?>"><p></p> 

<label>Email</label><br> 
  <input  type="text"  name="email"  value="<?php  echo 
$edit['email'] ?>"><p></p> 



  <button type="submit" name="button">Perbaharui</button> 
  <a  href="<?php  echo  site_url('Dospen')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>