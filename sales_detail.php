<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<?php
$sale_id = (int)$_GET['id'];
$q = "SELECT s.*, m.nama as m_nama, u.username FROM sales s JOIN merchants m ON s.merchant_id = m.id JOIN users u ON s.user_id = u.id WHERE s.id=$sale_id";
$sale = mysqli_fetch_assoc(mysqli_query($conn, $q));

if(!$sale) die("<h2>Transaksi tidak ditemukan.</h2><a href='sales_journal.php'>Kembali</a>");

$items = mysqli_query($conn, "SELECT si.qty, si.subtotal, p.nama, p.harga FROM sale_items si JOIN products p ON si.product_id = p.id WHERE si.sale_id=$sale_id");
?>

<h2>🧾 Detail Transaksi #<?php echo $sale['id']; ?></h2>
<div class="receipt-box">
    <p><strong>Tanggal:</strong> <?php echo date('d-m-Y H:i:s', strtotime($sale['tanggal'])); ?></p>
    <p><strong>Merchant:</strong> <?php echo $sale['m_nama']; ?> | <strong>Kasir:</strong> <?php echo $sale['username']; ?></p>
    <hr>
    <table class="pos-table">
        <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
        <?php while($i = mysqli_fetch_assoc($items)): ?>
        <tr><td><?php echo $i['nama']; ?></td><td><?php echo $i['qty']; ?></td><td>Rp <?php echo number_format($i['harga'],0,',','.'); ?></td><td>Rp <?php echo number_format($i['subtotal'],0,',','.'); ?></td></tr>
        <?php endwhile; ?>
        <tr><td colspan="3" align="right"><strong>Total:</strong></td><td>Rp <?php echo number_format($sale['total_harga'],0,',','.'); ?></td></tr>
        <tr><td colspan="3" align="right"><strong>Diskon (<?php echo $sale['diskon_persen']; ?>%):</strong></td><td>- Rp <?php echo number_format($sale['total_harga'] * ($sale['diskon_persen']/100),0,',','.'); ?></td></tr>
        <tr><td colspan="3" align="right" style="font-size:1.2em"><strong>Total Bayar:</strong></td><td style="font-size:1.2em"><strong>Rp <?php echo number_format($sale['total_bayar'],0,',','.'); ?></strong></td></tr>
    </table>
    <button onclick="window.print()" class="btn-print">🖨️ Cetak Ulang</button>
    <a href="sales_journal.php" class="btn-cancel">Kembali ke Jurnal</a>
</div>

<?php include 'includes/footer.php'; ?>