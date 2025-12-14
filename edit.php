<?php
include 'koneksi.php';

$nisn_lama = $_GET['nisn'];

$query = mysqli_query($koneksi, "SELECT * FROM regis_siswa WHERE nisn='$nisn_lama'");
$row = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_baru     = $_POST['nama'];
    $nisn          = $_POST['nisn'];
    $alamat        = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama         = $_POST['agama'];

    mysqli_query($koneksi, "UPDATE regis_siswa SET 
        nama='$nama_baru', 
        nisn='$nisn',
        alamat='$alamat', 
        jenis_kelamin='$jenis_kelamin', 
        agama='$agama' 
        WHERE nisn='$nisn_lama'");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4 text-center">Edit Data Siswa</h2>
    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NISN</label>
            <input type="text" name="nisn" class="form-control" value="<?= $row['nisn']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required><?= $row['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" <?= ($row['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= ($row['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Agama</label>
            <input type="text" name="agama" class="form-control" value="<?= $row['agama']; ?>" required>
        </div>
        <div class="d-grid gap-2 col-6 mx-auto">
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
