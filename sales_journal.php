<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>📖 Jurnal Penjualan</h2>

<form method="GET" class="filter-box">
    <label>Dari:</label><input type="date" name="start" value="<?php echo $_GET['start'] ?? date('Y-m-01'); ?>">
    <label>Sampai:</label><input type="date" name="end" value="<?php echo $_GET['end'] ?? date('Y-m-d'); ?>">
    <button type="submit">Filter</button>
    <a href="sales_journal.php" class="btn-cancel">Reset</a>
</form>

<table class="journal-table">
    <tr><th>ID Transaksi</th><th>Tanggal</th><th>Merchant</th><th>Kasir</th><th>Total</th><th>Diskon</th><th>Bayar</th><th>Aksi</th></tr>
    <?php
    $start = esc($_GET['start'] ?? date('Y-m-01'));
    $end   = esc($_GET['end'] ?? date('Y-m-d'));
    
    $q = "SELECT s.id, s.tanggal, m.nama as m_nama, u.username, s.total_harga, s.diskon_persen, s.total_bayar 
          FROM sales s 
          JOIN merchants m ON s.merchant_id = m.id 
          JOIN users u ON s.user_id = u.id 
          WHERE DATE(s.tanggal) BETWEEN '$start' AND '$end' 
          ORDER BY s.tanggal DESC";
    $result = mysqli_query($conn, $q);
    
    if(mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='8' align='center'>Tidak ada data penjualan pada periode ini.</td></tr>";
    } else {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>#{$row['id']}</td>
                <td>".date('d/m/Y H:i', strtotime($row['tanggal']))."</td>
                <td>{$row['m_nama']}</td>
                <td>{$row['username']}</td>
                <td>Rp ".number_format($row['total_harga'],0,',','.')."</td>
                <td>{$row['diskon_persen']}%</td>
                <td><strong>Rp ".number_format($row['total_bayar'],0,',','.')."</strong></td>
                <td><a href='sales_detail.php?id={$row['id']}'>🔍 Detail</a></td>
            </tr>";
        }
    }
    ?>
</table>

<?php include 'includes/footer.php'; ?>