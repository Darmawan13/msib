<html lang="en" dir="ltr"> 
  <head> 
    <meta charset="utf-8"> 
    <title>msib</title> 
  </head> 
  <body> 
 
    <a href="<?php echo site_url('Home') ?>">Beranda</a> | 
    <a href="<?php echo site_url('Admin') ?>">Data Admin</a> | 
    <a href="<?php echo site_url('Prodi') ?>">Data Prodi</a> | 
    <a href="<?php echo site_url('Dospen') ?>">Data Dosen Pembimbing</a> | 
    <a href="<?php echo site_url('Mahasiswa') ?>">Data Mahasiswa</a> | 
    <a href="<?php echo site_url('JenisMSIB') ?>">Data Jenis Program MSIB</a> |
    <a href="<?php echo site_url('MahasiswaMSIB') ?>">Data Mahasiswa MSIB</a> |
    <a href="<?php echo site_url('Auth/logout') ?>">Keluar</a> 
    <hr> 
    <?php echo $judul; echo '<small>'; echo'  '; echo $sub; echo '</small>'; ?> 
    <p></p> 
 
    <!--isi content--> 
    <?php echo $contents ?> 
    <!--end isi content--> 
 
  </body> 
</html>