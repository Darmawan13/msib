<form class="" action="<?php echo site_url ('Mahasiswa/save') ?>" method="post"> 
  <label>NIM Mahasiswa</label><br> 
  <input autocomplete="off" type="text" name="NIM_Mahasiswa" value=""><p></p> 
 
  <label>Nama </label><br> 
  <input autocomplete="off" type="text" name="nama" value=""><p></p>
    
  <label>Alamat</label><br> 
  <input autocomplete="off" type="text" name="alamat" value=""><p></p> 

  <label>Dosen Pembimbing</label><br> 
  <!-- <input  type="text" name="NIP_Dosen_Pembimbing" value=""><p></p>  -->
<select name="NIP_Dosen_Pembimbing"><option value="NIP_Dosen_Pembimbing">Pilih Dosen Pembiming</option>
<?php foreach($Dospen->result_array() as $r ){?>
<option value="<?php echo $r['NIP_Dosen_Pembimbing']?>"><?php echo $r['NIP_Dosen_Pembimbing'];?> | <?php echo $r['Nama'];?></option>
<?php } ?></select><p></p>

  <label>Kode Prodi</label><br> 
  <!-- <input type="text" name="Kd_Prodi" value=""><p></p>  -->
  <select name="Kd_Prodi"><option value="Kd_Prodi">Pilih Prodi</option>
<?php foreach($Prodi->result_array() as $r ){?>
<option value="<?php echo $r['Kd_Prodi']?>"><?php echo $r['Kd_Prodi'];?> | <?php echo $r['Nama_prodi'];?></option>
<?php } ?></select><p></p>
 
 

  <button type="submit" name="button">Simpan</button> 
  <a  href="<?php  echo  site_url('Mahasiswa')  ?>"><button  type="button" 
name="button">Batal</button></a> 
 
</form>