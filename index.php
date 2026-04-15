<?php
// Mengarahkan user secara otomatis ke halaman register
// Jadi saat membuka index.php, langsung pindah ke auth/register.php
header("Location: auth/register.php");

/* menghentikan script supaya tidak menjalankan kode lain setelah redirect */
?>