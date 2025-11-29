<?php
require("function.php");
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Pastikan id dari GET ada dan cast ke integer
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data buku
$buku = query("SELECT * FROM buku WHERE id = $id");
if (!$buku) {
    echo "<script>
            alert('Data buku tidak ditemukan!');
            window.location.href = 'index.php';
          </script>";
    exit;
}
$buku = $buku[0]; // ambil array pertama

// Ambil data kategori
$kategori = query("SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Ketika tombol submit diklik
if (isset($_POST['tombol_submit'])) {
    // Validasi id_kategori
    $id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
    if ($id_kategori <= 0) {
        echo "<script>
                alert('Pilih kategori yang valid!');
                window.history.back();
              </script>";
        exit;
    }

    if (ubah_data($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah di database!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diubah di database!');
                window.location.href = 'index.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light white bg-info">
    <div class="container">
        <a class="navbar-brand text-white" href="#">SIMBS</a>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active text-white" aria-current="page" href="index.php">Data Buku</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= htmlspecialchars($_SESSION["username"]); ?>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="p-4 container">
    <div class="row">
        <h1 class="mb-2">Ubah Data Buku</h1>

        <div class="col-md-6">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $buku['id']; ?>">
                <input type="hidden" name="gambarLama" value="<?= $buku['gambar']; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">No ISBN</label>
                    <input type="number" class="form-control" name="isbn" value="<?= htmlspecialchars($buku['isbn']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($buku['judul']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Halaman</label>
                    <input type="text" class="form-control" name="jmlhal" value="<?= htmlspecialchars($buku['jmlhal']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Penulis</label>
                    <input type="text" class="form-control" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" value="<?= htmlspecialchars($buku['penerbit']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $row): ?>
                            <option value="<?= $row['id_kategori']; ?>" <?= $row['id_kategori'] == $buku['id_kategori'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tahun Terbit</label>
                    <input type="date" class="form-control" name="tahun_terbit" value="<?= htmlspecialchars($buku['tahun_terbit']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                    <small>Gambar sekarang: <?= htmlspecialchars($buku['gambar']); ?></small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="tombol_submit" class="btn btn-info text-white btn-sm">Submit</button>
                    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
