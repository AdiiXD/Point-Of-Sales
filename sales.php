<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>💵 Point of Sales</h2>

<?php
// Proses Checkout (Form POST)
if (isset($_GET['act']) && $_GET['act'] == 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $merchant_id = (int)$_POST['merchant_id'];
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
                $items[] = ['prod_id' => $prod_id, 'qty' => $qty, 'subtotal' => $subtotal];
            }
        }
    }

    if ($total > 0) {
        mysqli_query($conn, "INSERT INTO sales (merchant_id, user_id, total_harga) VALUES ($merchant_id, {$_SESSION['user_id']}, $total)");
        $sale_id = mysqli_insert_id($conn);

        foreach ($items as $item) {
            mysqli_query($conn, "INSERT INTO sale_items (sale_id, product_id, qty, subtotal) VALUES ($sale_id, {$item['prod_id']}, {$item['qty']}, {$item['subtotal']})");
            mysqli_query($conn, "UPDATE products SET stok = stok - {$item['qty']} WHERE id = {$item['prod_id']}");
        }

        echo "<div class='success'>✅ Transaksi Berhasil! Total: Rp " . number_format($total, 0, ',', '.') . "</div>";
        echo "<a href='sales.php'>Transaksi Baru</a>";
        exit;
    } else {
        echo "<div class='error'>❌ Pilih minimal 1 produk dengan qty > 0</div>";
    }
}

// Ambil data untuk form
$merchants = mysqli_query($conn, "SELECT id, nama FROM merchants");
$products  = mysqli_query($conn, "SELECT id, nama, harga, stok FROM products WHERE stok > 0");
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