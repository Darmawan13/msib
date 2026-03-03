<form class="" action="<?php echo site_url ('Dospen/save') ?>" method="post"> 
  <label>NIP Dosen Pembimbing</label><br> 
  <input autocomplete="off" type="text" name="NIP_Dosen_Pembimbing" value=""><p></p> 
 
  <label>Nama</label><br> 
  <input autocomplete="off" type="text" name="Nama" value=""><p></p> 
 
 <label>Email</label><br> 
  <input autocomplete="off" type="text" name="email" value=""><p></p> 



  <button type="submit" name="button">Simpan</button> 
  <a  href="<?php  echo  site_url('Dospen')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>