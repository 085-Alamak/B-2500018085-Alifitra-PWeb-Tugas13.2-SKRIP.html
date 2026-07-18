<?php

// =========================
// DATA BARANG (ARRAY)
// =========================
$barang = [
    [
        "kode" => "BR001",
        "nama" => "Laptop ASUS",
        "kategori" => "Elektronik",
        "harga" => 8500000,
        "stok" => 5
    ],
    [
        "kode" => "BR002",
        "nama" => "Mouse Logitech",
        "kategori" => "Aksesoris",
        "harga" => 250000,
        "stok" => 20
    ],
    [
        "kode" => "BR003",
        "nama" => "Keyboard Mechanical",
        "kategori" => "Aksesoris",
        "harga" => 650000,
        "stok" => 12
    ],
    [
        "kode" => "BR004",
        "nama" => "Monitor Samsung",
        "kategori" => "Elektronik",
        "harga" => 2300000,
        "stok" => 8
    ],
    [
        "kode" => "BR005",
        "nama" => "Flashdisk 64GB",
        "kategori" => "Penyimpanan",
        "harga" => 120000,
        "stok" => 30
    ]
];


// =========================
// FUNCTION
// =========================

function tampilBarang($data)
{
    $no = 1;

    foreach($data as $b)
    {
        echo "<tr>";
        echo "<td>$no</td>";
        echo "<td>".$b['kode']."</td>";
        echo "<td>".$b['nama']."</td>";
        echo "<td>".$b['kategori']."</td>";
        echo "<td>Rp ".number_format($b['harga'],0,",",".")."</td>";
        echo "<td>".$b['stok']."</td>";
        echo "</tr>";

        $no++;
    }
}

function jumlahBarang($data)
{
    return count($data);
}

function totalStok($data)
{
    $total = 0;

    foreach($data as $b)
    {
        $total += $b['stok'];
    }

    return $total;
}

function totalNilaiBarang($data)
{
    $total = 0;

    foreach($data as $b)
    {
        $total += $b['harga'] * $b['stok'];
    }

    return $total;
}

function barangTermahal($data)
{
    $mahal = $data[0];

    foreach($data as $b)
    {
        if($b['harga'] > $mahal['harga'])
        {
            $mahal = $b;
        }
    }

    return $mahal;
}

function stokTerbanyak($data)
{
    $stok = $data[0];

    foreach($data as $b)
    {
        if($b['stok'] > $stok['stok'])
        {
            $stok = $b;
        }
    }

    return $stok;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Sistem Inventaris Barang</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Sistem Inventaris Barang</h1>

<table>

<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
</tr>

<?php tampilBarang($barang); ?>

</table>

<div class="card">

<h2>Informasi Inventaris</h2>

<p><b>Jumlah Barang :</b>
<?php echo jumlahBarang($barang); ?>
</p>

<p><b>Total Seluruh Stok :</b>
<?php echo totalStok($barang); ?>
</p>

<p><b>Total Nilai Inventaris :</b>
Rp <?php echo number_format(totalNilaiBarang($barang),0,",","."); ?>
</p>

<p><b>Barang Termahal :</b>

<?php

$mahal = barangTermahal($barang);

echo $mahal['nama'];

?>

</p>

<p><b>Stok Terbanyak :</b>

<?php

$stok = stokTerbanyak($barang);

echo $stok['nama']." (".$stok['stok']." pcs)";

?>

</p>

</div>

</div>

</body>
</html>
