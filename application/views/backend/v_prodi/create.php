<form class="" action="<?php echo site_url ('Prodi/save') ?>" method="post"> 
  <label>Kode Prodi</label><br> 
  <input autocomplete="off" type="text" name="Kd_Prodi" value=""><p></p> 
 
  <label>Jenjang</label><br> 
  <select type="text" name="Jenjang" value="">
    <option value="S1">S1</option>
    <option value="D3">D3</option>
  </select><br><br>
  <label>Nama Prodi</label><br> 
  <input autocomplete="off" type="text" name="Nama_prodi" value=""><p></p> 
 
 

  <button type="submit" name="button">Simpan</button> 
  <a  href="<?php  echo  site_url('Prodi')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>