<form class="" action="<?php echo site_url ('JenisMSIB/save') ?>" method="post"> 
  <label>Kode Mitra</label><br> 
  <input autocomplete="off" type="text" name="kode_mitra" value=""><p></p> 
 
  <label>Jenis Program MSIB</label><br> 
  <select type="text" name="jenis_program"value=>
    <option value="Magang Bersertifikat">Magang Bersertifikat</option>
    <option value="Studi Independent">Studi Independent</option>
  </select><br><br>
  <label>PT Mitra</label><br> 
  <input autocomplete="off" type="text" name="PT_Mitra" value=""><p></p>  

  <button type="submit" name="button">Simpan</button> 
  <a  href="<?php  echo  site_url('JenisMSIB')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>