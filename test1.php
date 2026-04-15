<?php
$dataTiket = [
        [
            "nama" =>"Hemat Weekend",
            "rute" => "Surabaya Gubeng -> Yogyakarta Tugu",
            "harga" => "Rp 250.000",
        ],
        [
            "nama" =>"Bisnis Flex",
            "rute" => "Jakarta Gambir -> Bandung",
            "harga" => "Rp 350.000",
        ],
        [
            "nama" =>"Liburan Keluarga",
            "rute" => "Jakarta Pasar Senen -> Semarang Tawang",
            "harga" => "Rp 500.000",
        ],
        [
            "nama" =>"Eksekutif Premium",
            "rute" => "Jakarta Gambir -> Surabaya Pasarturi",
            "harga" => "Rp 900.000",
        ],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test LSP</title>
</head>
<body>
    <h1>Daftar Tiket</h1>
        <?php foreach ($dataTiket as $index => $tiket): ?>
            <h3><?php echo $tiket['nama']; ?></h3>
            <p><?php echo $tiket['rute']; ?></p>
            <p><?php echo $tiket['harga']; ?></p>
        <?php endforeach; ?>
    <a href="test1_2.php?tiket=<?= $index ?>">Beli Tiket</a>
</body>
</html>

