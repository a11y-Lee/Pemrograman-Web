<?php  
session_start(); //memulai session
//hapus session
// session_destroy();
unset($_SESSION['MEMBER']);
// arahkan ke landing page
header('Location:http://localhost/Pemrograman_web/Pertemuan_5/Pekan 5/Pekan 5/myweb/index.php?hal=home');