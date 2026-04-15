<?php
include '../config/koneksi.php';
/* menghubungkan file ini ke database */

/*
 Mengecek apakah user sudah login dan rolenya adalah user
 Jika tidak, akan diarahkan ke halaman login middleware
*/
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

/*
 Mengambil ID user yang sedang login
*/
$user_id = $_SESSION['user']['id'];

/*
 Mengambil data tugas berdasarkan status
*/
$open = mysqli_query($koneksi, "
    SELECT * FROM tasks 
    WHERE user_id='$user_id' AND status='open'
");

$progress = mysqli_query($koneksi, "
    SELECT * FROM tasks 
    WHERE user_id='$user_id' AND status='in_progress'
");

$done = mysqli_query($koneksi, "
    SELECT * FROM tasks 
    WHERE user_id='$user_id' AND status='done'
");

/*
 Mengambil semua data tugas untuk pilihan upload file
*/
$data = mysqli_query($koneksi, "
    SELECT * FROM tasks 
    WHERE user_id='$user_id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="container">

    <!-- Bagian header -->
    <div class="header">
        <h2>Dashboard Siswa</h2>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </div>

    <!-- Form untuk upload file tugas -->
    <form action="../process/update.php" method="POST" enctype="multipart/form-data" class="form-upload">

        <h3>Kirim Tugas</h3>

        <!-- Pilih tugas -->
        <select name="task_id" required>
            <option value="">Pilih Tugas</option>

            <!-- looping semua tugas user -->
            <?php while($row = mysqli_fetch_assoc($data)) { ?>
                <option value="<?= $row['id']; ?>">
                    <?= $row['task']; ?>
                    <!-- nama tugas -->
                </option>
            <?php } ?>

        </select>

        <!-- Upload file -->
        <input type="file" name="file" required>

        <button type="submit">Upload File</button>

    </form>

    <!-- Tampilan tugas seperti papan (kanban) -->
    <div class="board">

        <!-- Kolom Open -->
        <div class="column">

            <h3>Open (<?= mysqli_num_rows($open); ?>)</h3>
            <!-- jumlah tugas open -->

            <?php while($row = mysqli_fetch_assoc($open)) { ?>
            <!-- looping tugas open -->

                <div class="card">

                    <b><?= $row['task']; ?></b>
                    <p><?= $row['description']; ?></p>
                    <small><?= date('d-m-Y H:i', strtotime($row['deadline'])); ?></small>

                    <!-- cek Jika ada file -->
                    <?php if($row['file'] != NULL) { ?>
                        <div class="file">
                            <a href="../uploads/<?= $row['file']; ?>" target="_blank">
                                 Lihat File
                            </a>

                        </div>
                    <?php } ?>

                    <!-- Tombol ubah status -->
                    <div class="aksi">
                        <a href="../process/update.php?id=<?= $row['id']; ?>&status=in_progress" 
                           class="btn-progress">
                           ➡️ Mulai
                        </a>
                    </div>

                </div>

            <?php } ?>

        </div>

        <!-- Kolom In Progress -->
        <div class="column">

            <h3>In Progress (<?= mysqli_num_rows($progress); ?>)</h3>

            <?php while($row = mysqli_fetch_assoc($progress)) { ?>

                <div class="card">

                    <b><?= $row['task']; ?></b>
                    <p><?= $row['description']; ?></p>
                    <small><?= date('d-m-Y H:i', strtotime($row['deadline'])); ?></small>

                    <!-- Jika ada file -->
                    <?php if($row['file'] != NULL) { ?>
                        <div class="file">
                            <a href="../uploads/<?= $row['file']; ?>" target="_blank" class="lihat">
                                 Lihat File
                            </a>

                        </div>
                    <?php } ?>

                    <div class="aksi">
                        <a href="../process/update.php?id=<?= $row['id']; ?>&status=done"
                           class="btn-done">
                           ➡️ Selesai
                        </a>
                    </div>

                </div>

            <?php } ?>

        </div>

        <!-- Kolom Done -->
        <div class="column">

            <h3>Done (<?= mysqli_num_rows($done); ?>)</h3>

            <?php while($row = mysqli_fetch_assoc($done)) { ?>

                <div class="card">

                    <b><?= $row['task']; ?></b>
                    <p><?= $row['description']; ?></p>
                    <small><?= date('d-m-Y H:i', strtotime($row['deadline'])); ?></small>

                    <!-- Jika ada file -->
                    <?php if($row['file'] != NULL) { ?>
                        <div class="file">
                            <a href="../uploads/<?= $row['file']; ?>" target="_blank">
                                 Lihat File
                            </a>

                        </div>
                    <?php } ?>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

<!-- memanggil sweetalert -->
<?php include '../config/alert.php'; ?>

</body>
</html>