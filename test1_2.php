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

    $tiket_id=$_GET['tiket'];
    $tiket = $dataTiket[$tiket_id];

    $total_harga = 0;
    $diskon = 0;

    if(isset($_POST['$hitung_total'])){
        $jumlah= $_POST['jumlah'];
        $harga= $tiket['harga'];
        $total_harga = $harga * $jumlah;

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test 1.2 LSP</title>
</head>
<body>
    <h2>Form Pembelian Tiket</h2>
    <form action="invoice.php" method="POST">
        
        <label for="nama">Nama Pembeli:</label><br>
        <input type="text" id="nama" name="nama" required><br>

        <label for="paket">Paket Dipilih:</label><br>
        <input type="text" id="paket" name="paket" required readonly value = "<?php echo $tiket ['paket']; ?>"><br>

        <label for="harga">Harga Paket:</label><br>
        <input type="text" id="harga" name="harga" required readonly value = "<?php echo $tiket ['harga']; ?>"><br>

        <label for="jumlah">Jumlah Penumpang:</label><br>
        <input type="number" id="jumlah" name="jumlah" required min="1"><br>

        <label for="total">Total Harga:</label><br>
        <input type="text" id="total" name="total" required><br>
        
        <label for="total">Harga Diskon:</label><br>
        <input type="text" id="diskon" name= "diskon" required><br>
        
        <button type="submit">Submit</button>
</body>
</html>

