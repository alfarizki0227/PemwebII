<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Informasi Buku</h1>

<?php
// Buku 1
$judul1 = "Pemrograman PHP Modern";
$pengarang1 = "Budi Raharjo";
$penerbit1 = "Informatika";
$tahun1 = 2023;
$isbn1 = "978-602-1234-56-7";
$harga1 = 85000;
$stok1 = 15;
$kategori1 = "Programming";
$bahasa1 = "Indonesia";
$halaman1 = 450;
$berat1 = 700;

// Buku 2
$judul2 = "MySQL Database Administration";
$pengarang2 = "Andi Saputra";
$penerbit2 = "Elex Media";
$tahun2 = 2022;
$isbn2 = "978-602-9988-11-3";
$harga2 = 95000;
$stok2 = 10;
$kategori2 = "Database";
$bahasa2 = "Inggris";
$halaman2 = 520;
$berat2 = 800;

// Buku 3
$judul3 = "Learning Web Design";
$pengarang3 = "Jennifer Niederst Robbins";
$penerbit3 = "O'Reilly Media, Incorporated";
$tahun3 = 2007;
$isbn3 = "978-059-6527-52-5";
$harga3 = 125000;
$stok3 = 70;
$kategori3 = "Web Design";
$bahasa3 = "Inggris";
$halaman3 = 464;
$berat3 = 700;

// Buku 4
$judul4 = "Pemrograman Web Seri Php: Langkah Mudah Dan Praktis Memahami Seluk Beluk Web Design Untuk Pemula";
$pengarang4 = "Rizki Hidayatullah";
$penerbit4 = "Start Up";
$tahun4 = 2020;
$isbn4 = "9786232442818";
$harga4 = 44500;
$stok4 = 110;
$kategori4 = "Web Design";
$bahasa4 = "Indonesia";
$halaman4 = 228;
$berat4 = 380;

// Buku 5
$judul5= "Tuntunan Praktis Belajar Database Menggunakan Mysql Edisi Revisi";
$pengarang5 = "Abdul Kadir";
$penerbit5 = "Penerbit Andi";
$tahun5 = 2023;
$isbn5 = "9786230132780";
$harga5 = 179100;
$stok5 = 90;
$kategori5 = "Database";
$bahasa5 = "Indonesia";
$halaman5 = 528;
$berat5 = 930;

// fungsi warna badge kategori
function badgeKategori($kategori){
    if($kategori == "Programming") return "bg-primary";
    if($kategori == "Database") return "bg-success";
    if($kategori == "Web Design") return "bg-warning text-dark";

}
?>

<div class="row">

<?php
$buku = [
[$judul1,$pengarang1,$penerbit1,$tahun1,$isbn1,$harga1,$stok1,$kategori1,$bahasa1,$halaman1,$berat1],
[$judul2,$pengarang2,$penerbit2,$tahun2,$isbn2,$harga2,$stok2,$kategori2,$bahasa2,$halaman2,$berat2],
[$judul3,$pengarang3,$penerbit3,$tahun3,$isbn3,$harga3,$stok3,$kategori3,$bahasa3,$halaman3,$berat3],
[$judul4,$pengarang4,$penerbit4,$tahun4,$isbn4,$harga4,$stok4,$kategori4,$bahasa4,$halaman4,$berat4],
[$judul5,$pengarang5,$penerbit5,$tahun5,$isbn5,$harga5,$stok5,$kategori5,$bahasa5,$halaman5,$berat5]
];

foreach($buku as $b){
?>

<div class="col-md-6 mb-4">
    <div class="card h-100">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><?php echo $b[0]; ?></h5>
        </div>

        <div class="card-body">

            <span class="badge <?php echo badgeKategori($b[7]); ?>">
                <?php echo $b[7]; ?>
            </span>

            <table class="table table-borderless mt-3">
                <tr>
                    <th>Pengarang</th>
                    <td>: <?php echo $b[1]; ?></td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td>: <?php echo $b[2]; ?></td>
                </tr>
                <tr>
                    <th>Tahun Terbit</th>
                    <td>: <?php echo $b[3]; ?></td>
                </tr>
                <tr>
                    <th>ISBN</th>
                    <td>: <?php echo $b[4]; ?></td>
                </tr>
                <tr>
                    <th>Bahasa</th>
                    <td>: <?php echo $b[8]; ?></td>
                </tr>
                <tr>
                    <th>Jumlah Halaman</th>
                    <td>: <?php echo $b[9]; ?> halaman</td>
                </tr>
                <tr>
                    <th>Berat</th>
                    <td>: <?php echo $b[10]; ?> gram</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>: Rp <?php echo number_format($b[5],0,',','.'); ?></td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>: <?php echo $b[6]; ?> buku</td>
                </tr>
            </table>

        </div>
    </div>
</div>

<?php } ?>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>