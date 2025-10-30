<?php
// ======== KONFIGURASI DATABASE ========
$host = "localhost";
$user = "root";
$pass = ""; // ubah jika ada password MySQL
$db = "dinkes";

$conn = new mysqli($host, $user, $pass, $db, port: 3307);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $kritik = trim($_POST['kritik'] ?? '');
    $saran = trim($_POST['saran'] ?? '');

    if (empty($nama) || empty($email) || empty($kritik) || empty($saran)) {
        $error = "⚠️ Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ Format email tidak valid.";
    } else {
        $sql = "INSERT INTO masukan (Nama, Email, Kritik, Saran) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nama, $email, $kritik, $saran);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "❌ Gagal menyimpan data: " . $conn->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukan Pengguna</title>
    <link rel="stylesheet" href="masukan.css">
</head>

<body>

    <div class="container-masukan">
        <?php if ($success): ?>
            <div class="alert-success">✅ Terima kasih! Masukan Anda berhasil dikirim.</div>
        <?php elseif (!empty($error)): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <h2>💬 Formulir Masukan</h2>

        <form method="POST" action="">
            <div class="floating-group">
                <input type="text" id="nama" name="nama" placeholder=" " required>
                <label for="nama">Nama Lengkap</label>
            </div>

            <div class="floating-group">
                <input type="email" id="email" name="email" placeholder=" " required>
                <label for="email">Email</label>
            </div>

            <label for="kritik">Kritik <span style="color:red">*</span></label>
            <textarea id="kritik" name="kritik" placeholder="Tuliskan kritik Anda di sini..." required></textarea>

            <label for="saran">Saran <span style="color:red">*</span></label>
            <textarea id="saran" name="saran" placeholder="Tuliskan saran Anda di sini..." required></textarea>

            <button type="submit" class="btn-submit">Kirim Masukan</button>
            <div class="btn-group">
    
            <a href="index.php" class="btn-back"> Kembali ke Beranda</a>
            </div>

        </form>



    </div>

</body>

</html>