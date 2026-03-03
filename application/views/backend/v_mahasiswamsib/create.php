<form class="" action="<?php echo site_url ('MahasiswaMSIB/save') ?>" method="post"> 
  <label>ID MSIB</label><br> 
  <input autocomplete="off" type="text" name="no_mhs_msib" value=""><p></p> 
 
  <label>Mahasiswa </label><br> 
  <!-- <input autocomplete="off" type="text" name="NIM_Mahasiswa" value=""><p></p> -->
<select name="NIM_Mahasiswa"><option value="NIM_Mahasiswa">Pilih Mahasiswa</option>
<?php foreach($Mahasiswa->result_array() as $r ){?>
<option value="<?php echo $r['NIM_Mahasiswa']?>"><?php echo $r['NIM_Mahasiswa'];?> | <?php echo $r['nama'];?></option>
<?php } ?></select><p></p>
    
  <label>Mitra</label><br> 
  <!-- <input autocomplete="off" type="text" name="kode_mitra" value=""><p></p>  -->
  <select name="kode_mitra"><option value="kode_mitra">Pilih Mitra</option>
<?php foreach($JenisMSIB->result_array() as $r ){?>
<option value="<?php echo $r['kode_mitra']?>"><?php echo $r['kode_mitra'];?> | <?php echo $r['PT_Mitra'];?></option>
<?php } ?></select><p></p>


  <button type="submit" name="button">Simpan</button> 
  <a  href="<?php  echo  site_url('MahasiswaMSIB')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>