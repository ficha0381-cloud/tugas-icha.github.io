<?php
// Konfigurasi database
$host = "localhost";
$db   = "db_buah";
$user = "root";
$pass = "";
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Proses UPDATE jika form dikirim
    if(isset($_POST['update'])){
        $id    = $_POST['id'];
        $nama  = $_POST['nama'];
        $warna = $_POST['warna'];

        $sql = "UPDATE buah SET nama_buah = :nama, warna = :warna WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama' => $nama,
            ':warna' => $warna,
            ':id' => $id
        ]);

        $pesan = "Data berhasil diupdate!";
    }

    // Ambil data
    $stmt = $pdo->query("SELECT * FROM buah");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buah</title>
</head>
<body>

<h2>Data Buah</h2>

<?php if(isset($pesan)) echo "<p>$pesan</p>"; ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Warna</th>
    </tr>

    <?php foreach($data as $row): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['nama_buah']; ?></td>
        <td><?= $row['warna']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Update Data Buah</h2>

<form method="POST">
    ID: <input type="number" name="id" required><br><br>
    Nama Buah: <input type="text" name="nama" required><br><br>
    Warna: <input type="text" name="warna" required><br><br>
    <button type="submit" name="update">Update</button>
</form>

</body>
</html>