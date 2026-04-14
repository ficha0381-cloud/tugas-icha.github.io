<?php
// Konfigurasi database
$host = "localhost";
$db   = "db_buah";
$user = "root";
$pass = "";
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    // Koneksi PDO
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Koneksi berhasil!\n\n";

    // ====== SHOW DATA ======
    echo "=== DATA BUAH ===\n";
    $stmt = $pdo->query("SELECT * FROM buah");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(count($data) > 0){
        foreach($data as $row){
            echo "ID: {$row['id']} | Nama: {$row['nama_buah']} | Warna: {$row['warna']}\n";
        }
    } else {
        echo "Data kosong!\n";
    }

    echo "\n=== UPDATE DATA ===\n";

    // Input dari CLI
    echo "Masukkan ID yang ingin diupdate: ";
    $id = trim(fgets(STDIN));

    echo "Masukkan nama buah baru: ";
    $nama = trim(fgets(STDIN));

    echo "Masukkan warna baru: ";
    $warna = trim(fgets(STDIN));

    // Query update
    $sql = "UPDATE buah SET nama_buah = :nama, warna = :warna WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nama' => $nama,
        ':warna' => $warna,
        ':id' => $id
    ]);

    if($stmt->rowCount() > 0){
        echo "Data berhasil diupdate!\n";
    } else {
        echo "Tidak ada data yang diupdate.\n";
    }

    // ====== SHOW DATA SETELAH UPDATE ======
    echo "\n=== DATA SETELAH UPDATE ===\n";
    $stmt = $pdo->query("SELECT * FROM buah");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($data as $row){
        echo "ID: {$row['id']} | Nama: {$row['nama_buah']} | Warna: {$row['warna']}\n";
    }

} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>