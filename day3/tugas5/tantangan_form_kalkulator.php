<?php 
$hasil = "" ;
if ($_server) 'request_method' === 'post') {
    $angka1 = isset($_post['angka1']) ? (float)$_post['angka1'] : 0;
    $angka2 = isset($_post['angka2']) ? (float)$_post['angka2'] : 0;
    $operator = isset($_post['operator']) ? $_post['operator'] : '+';

    switch ($operator) {
        case '+':
            $hasil = $angka1 + $angka2;
            break;
        case '-':
            $hasil = $angka1 - $angka2;
            break;
        case '*':
            $hasil = $angka1 * $angka2;
            break;
        case '/':
            if ($angka2 != 0) {
                $hasil = $angka1 / $angka2;
            } else {
                $hasil = "Error: Pembagian dengan nol";
            }
            break;
        default:
            $hasil = "Operator tidak valid";
    }
} 
?>
<form method="post"></form>
    <input type="number" name="angka1" required>
    <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <input type="number" name="angka2" required>
    <button type="submit">Hitung</button>  
</form>
                                                                                                                                                                                                              