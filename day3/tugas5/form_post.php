<?php
$nama = isset($_post['nama']) ? $_post['nama'] : '';
$umur = isset($_post['umur']) ? $_post['umur'] : '';
?> 
<form method="post">
    Nama: <input type="text" name="nama"><br>
    Umur: <input type="text" name="umur"><br>
    <button type="submit">kirim</button>
</form>

<?php
if ($nama && $umur) {
    echo "Halo, $nama! Umurmu $umur tahun.";
}