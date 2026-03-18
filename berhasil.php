<?php
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $film = $_POST['film'];
    $jumlah = $_POST['jumlah'];
    $kursi = $_POST['kursi'];
    $pembayaran = $_POST['pembayaran'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berhasil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="success-body">
    <div class="berhasil">
        <h2>Pesanan Berhasil!</h2>
        <p>
            Terima kasih telah memesan tiket di PrimeWatch. 
            Tiket selanjutnya akan dikirim melalui email. 
            Cek email secara berkala.
        </p>
        <form method="POST" action="invoice.php">
            <input type="hidden" name="nama" value="<?php echo $nama; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="film" value="<?php echo $film; ?>">
            <input type="hidden" name="jumlah" value="<?php echo $jumlah; ?>">
            <input type="hidden" name="kursi" value="<?php echo $kursi; ?>">
            <input type="hidden" name="pembayaran" value="<?php echo $pembayaran; ?>">
            <button type="submit" class="detail-button">Detail Pemesanan</button>
        </form>
    </div>
</body>
</html>