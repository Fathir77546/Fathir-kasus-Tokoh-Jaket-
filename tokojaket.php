<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pilihan = $_POST['jaket'];

    switch ($pilihan) {
        case 1:
            echo "Anda memilih: Jaket Jeans → Harga Rp 250.000.";
            break;
        case 2:
            echo "Anda memilih: Jaket Kulit → Harga Rp 500.000.";
            break;
        case 3:
            echo "Anda memilih: Jaket Hoodie → Harga Rp 150.000.";
            break;
        case 4:
            echo "Anda memilih: Jaket Bomber → Harga Rp 300.000.";
            break;
        case 5:
            echo "Anda memilih: Jaket Parka → Harga Rp 400.000.";
            break;
        default:
            echo "Pilihan tidak tersedia di toko.";
    }
}
?>

<form method="post">
    <h3>Menu Toko Jaket</h3>
    <label>1. Jaket Jeans - Rp 250.000</label><br>
    <label>2. Jaket Kulit - Rp 500.000</label><br>
    <label>3. Jaket Hoodie - Rp 150.000</label><br>
    <label>4. Jaket Bomber - Rp 300.000</label><br>
    <label>5. Jaket Parka - Rp 400.000</label><br><br>

    <input type="number" name="jaket" placeholder="Masukkan nomor jaket" required>
    <button type="submit">Beli</button>
</form>