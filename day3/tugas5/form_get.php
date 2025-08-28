<?php
// Ambil data dengan GET
$nama = isset($_GET['nama']) ? $_GET['nama'] : '';
$umur = isset($_GET['umur']) ? $_GET['umur'] : '';
?>
<form method="get">
    Nama: <input type="text" name="nama"><br>
    Umur: <input type="text" name="umur"><br>
    <button type="submit">kirim</button>
</form>

<?php
if ($nama && $umur) {
    echo "Halo, $nama! Umurmu $umur tahun.";
}
     
