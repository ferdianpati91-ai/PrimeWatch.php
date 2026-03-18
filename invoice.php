<?php
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $film = $_POST['film'];
    $jumlah = $_POST['jumlah'];
    $kursi = $_POST['kursi'];
    $pembayaran = $_POST['pembayaran'];
    $harga = 50000;
    $total = $jumlah * $harga;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="invoice-body">
    <div class="invoice">
        <h2>Detail Pemesanan Tiket</h2>
        <p>Nama: <?php echo $nama; ?></p>
        <p>Email: <?php echo $email; ?></p>
        <p>Film: <?php echo $film; ?></p>
        <p>Jumlah Tiket: <?php echo $jumlah; ?></p>
        <p>Kursi: <?php echo $kursi; ?></p>
        <p>Metode Pembayaran: <?php echo $pembayaran; ?></p>
        <p>Harga per Tiket: Rp <?php echo $harga; ?></p>
        <p>Total Bayar: Rp <?php echo $total; ?></p>
        <form action="formPesan.php">
            <button type="submit" class="pesanLagi-button">Pesan Lagi</button>
        </form>
    </div>
</body>
</html>