<?php
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("Location: index.php");
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");
    header("Location: index.php");
}

$edit = false;
$row = ['id' => '', 'nama' => '', 'npm' => ''];

if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', npm='$npm' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas CRUD Mahasiswa</title>
</head>
<body>

<h2>CRUD Sederhana (Nama & NPM)</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    
    <input type="text" name="nama" placeholder="Masukkan Nama" value="<?= $row['nama'] ?>" required>
           
    <input type="text" name="npm" placeholder="Masukkan NPM" value="<?= $row['npm'] ?>" required>
    
    <?php if ($edit): ?>
        <button type="submit" name="update">Update</button>
    <?php else: ?>
        <button type="submit" name="tambah">Tambah</button>
    <?php endif; ?>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>NPM</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>
    <?php
    $data = mysqli_query($conn, "SELECT * FROM mahasiswa");
    $no = 1;
    while ($d = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $d['npm']; ?></td>
        <td><?= $d['nama']; ?></td>
        <td>
            <a href="?edit=<?= $d['id']; ?>">Edit</a>
            <a href="?hapus=<?= $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>