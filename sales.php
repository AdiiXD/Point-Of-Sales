<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>💵 Point of Sales</h2>

<?php
if (isset($_GET['act']) && $_GET['act'] == 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $merchant_id = (int)$_POST['merchant_id'];
    $diskon_persen = (float)$_POST['diskon'];
    $diskon_persen = max(0, min(100, $diskon_persen)); // Clamp 0-100
    $total = 0;
    $items = [];

    foreach ($_POST['qty'] as $prod_id => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) {
            $prod_id = (int)$prod_id;
            $q = "SELECT harga, stok, nama FROM products WHERE id=$prod_id";
            $r = mysqli_query($conn, $q);
            $p = mysqli_fetch_assoc($r);

            if ($p && $qty <= $p['stok']) {
                $subtotal = $p['harga'] * $qty;
                $total += $subtotal;
                $items[] = ['prod_id' => $prod_id, 'nama' => $p['nama'], 'harga' => $p['harga'], 'qty' => $qty, 'subtotal' => $subtotal];
            }
        }
    }

    if ($total > 0) {
        $total_diskon = $total * ($diskon_persen / 100);
        $total_bayar = $total - $total_diskon;

        mysqli_query($conn, "INSERT INTO sales (merchant_id, user_id, total_harga, diskon_persen, total_bayar) VALUES ($merchant_id, {$_SESSION['user_id']}, $total, $diskon_persen, $total_bayar)");
        $sale_id = mysqli_insert_id($conn);

        foreach ($items as $item) {
            mysqli_query($conn, "INSERT INTO sale_items (sale_id, product_id, qty, subtotal) VALUES ($sale_id, {$item['prod_id']}, {$item['qty']}, {$item['subtotal']})");
            mysqli_query($conn, "UPDATE products SET stok = stok - {$item['qty']} WHERE id = {$item['prod_id']}");
        }
        
        // Tampilkan struk langsung
        include 'includes/footer.php'; // Tutup container & body
        ?>
        <div id="receipt" class="receipt-box">
            <h3>🧾 Struk Penjualan #<?php echo $sale_id; ?></h3>
            <p>Tanggal: <?php echo date('d-m-Y H:i:s'); ?></p>
            <table class="pos-table">
                <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
                <?php foreach($items as $i): ?>
                <tr><td><?php echo $i['nama']; ?></td><td><?php echo $i['qty']; ?></td><td>Rp <?php echo number_format($i['harga'],0,',','.'); ?></td><td>Rp <?php echo number_format($i['subtotal'],0,',','.'); ?></td></tr>
                <?php endforeach; ?>
                <tr><td colspan="3" align="right"><strong>Total:</strong></td><td>Rp <?php echo number_format($total,0,',','.'); ?></td></tr>
                <tr><td colspan="3" align="right"><strong>Diskon (<?php echo $diskon_persen; ?>%):</strong></td><td>- Rp <?php echo number_format($total_diskon,0,',','.'); ?></td></tr>
                <tr><td colspan="3" align="right" style="font-size:1.2em"><strong>Total Bayar:</strong></td><td style="font-size:1.2em"><strong>Rp <?php echo number_format($total_bayar,0,',','.'); ?></strong></td></tr>
            </table>
            <button onclick="window.print()" class="btn-print">🖨️ Cetak / Simpan PDF</button>
            <a href="sales.php" class="btn-cancel">Transaksi Baru</a>
        </div>
        <?php exit;
    } else {
        echo "<div class='error'>❌ Pilih minimal 1 produk dengan qty > 0</div>";
    }
}

$merchants = mysqli_query($conn, "SELECT id, nama FROM merchants");
$products  = mysqli_query($conn, "SELECT id, nama, harga, stok FROM products WHERE stok > 0 ORDER BY nama ASC");
?>

<form method="POST" action="sales.php?act=checkout" id="pos-form">
    <div class="form-row">
        <label>Pilih Merchant:</label>
        <select name="merchant_id" required>
            <option value="">-- Pilih --</option>
            <?php while($m = mysqli_fetch_assoc($merchants)): ?>
                <option value="<?php echo $m['id']; ?>"><?php echo $m['nama']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-row">
        <label>Diskon (%):</label>
        <input type="number" name="diskon" value="0" min="0" max="100" step="0.5">
    </div>

    <table class="pos-table">
        <tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Qty</th><th>Subtotal</th></tr>
        <?php while($p = mysqli_fetch_assoc($products)): ?>
        <tr>
            <td><?php echo $p['nama']; ?></td>
            <td>Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
            <td><?php echo $p['stok']; ?></td>
            <td><input type="number" name="qty[<?php echo $p['id']; ?>]" value="0" min="0" max="<?php echo $p['stok']; ?>" class="qty-input" data-price="<?php echo $p['harga']; ?>"></td>
            <td class="subtotal" data-id="<?php echo $p['id']; ?>">0</td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="total-box">
        <h3>Total: Rp <span id="grand-total">0</span></h3>
        <button type="submit" id="btn-checkout" disabled>Checkout</button>
    </div>
</form>

<?php include 'includes/footer.php'; ?>