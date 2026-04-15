<?php
// CEK APAKAH DI URL ADA PARAMETER "msg" (contoh: ?msg=login)
if (isset($_GET['msg'])) {

    // AMBIL NILAI msg DARI URL
    $msg = $_GET['msg'];

    // DEFAULT text dan icon
    $text = "";
    $icon = "success";

    // menentukan pesan berdasarkan nilai msg
    if ($msg == 'tambah') {
        $text = "Tugas berhasil ditambahkan";
    } elseif ($msg == 'edit') {
        $text = "Tugas berhasil diupdate";
    } elseif ($msg == 'hapus') {
        $text = "Tugas berhasil dihapus";
    } elseif ($msg == 'login') {
        $text = "Login berhasil!";
    } elseif ($msg == 'logout') {
        $text = "Berhasil logout!";
    } elseif ($msg == 'gagal') {
        $text = "Username atau password salah!";
        $icon = "error";
    } elseif ($msg == 'deadline') {
        $text = "Deadline tidak boleh kurang dari waktu sekarang!";
        $icon = "error";
    }
?>

<!-- MEMANGGIL LIBRARY SWEETALERT DARI CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- MENAMPILKAN POPUP ALERT DARI SWEETALERT -->
<script>
Swal.fire({
    icon: '<?= $icon ?>',
    title: '<?= $text ?>',
}).then(() => {

   // SETELAH POPUP DI CLOSE, URL DIHAPUS PARAMETER msg-NYA
    // supaya tidak muncul lagi saat refresh halaman
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php } ?>
<!-- MENUTUP IF (hanya jalan kalau ada ?msg di URL) -->