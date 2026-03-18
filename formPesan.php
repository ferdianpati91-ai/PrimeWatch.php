<?php
    $filmz = [
        "Avatar: Fire and Ash",
        "Star Wars: The Force Awakens",
        "Avengers: Doomsday",
        "Jurassic World",
        "Demon Slayer: Kimetsu no Yaiba Infinity Castle",
        "Godzilla x Kong: The New Empire",
        "Fast X"
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="order-body">
    <div class="pemesanan">
        <div class="title-order">
            <h2>Pemesanan Tiket</h2>
        </div>
        <form method="POST" class="input-order" action="berhasil.php">
            <label for="nama" class="text-order">Nama:</label>
            <input type="text" name="nama" id="nama" placeholder="About You" required>
            <label for="email" class="text-order">Email:</label>
            <input type="email" name="email" id="email" placeholder="The@gmail.com" required>
            <label class="text-order">Pilih Film:</label>
            <table class="film-table">
                <?php foreach($filmz as $f): ?>
                    <tr>
                        <td>
                            <input type="radio" name="film" value="<?php echo $f; ?>" required>
                            <label><?php echo $f; ?></label>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <label for="jumlah" class="text-order">Jumlah Tiket:</label>
            <input type="number" name="jumlah" id="jumlah" placeholder="19" required>
            <label for="kursi" class="text-order">Pilih Kursi:</label>
            <input type="text" name="kursi" id="kursi" placeholder="7S" required>
            <label class="text-order">Metode Pembayaran:</label>
            <table class="pembayaran-table">
                <tr>
                    <td>
                        <input type="radio" name="pembayaran" id="cash" value="Cash" required>
                        <label for="cash">Cash</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="radio" name="pembayaran" id="qris" value="QRIS" required>
                        <label for="qris">QRIS</label>
                    </td>
                </tr>
            </table>
            <button type="submit" class="pesan-button">Pesan</button>
            <button type="reset" class="reset-button">Muat Ulang</button>
        </form>
    </div>
</body>
</html>