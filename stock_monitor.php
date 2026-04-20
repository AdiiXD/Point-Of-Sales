<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>📦 Monitoring Stok</h2>
<table class="stock-table">
    <tr><th>ID</th><th>Merchant</th><th>Produk</th><th>Stok</th><th>Status</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT p.id, p.nama, p.stok, m.nama as m_nama FROM products p JOIN merchants m ON p.merchant_id = m.id ORDER BY p.stok ASC");
    while($row = mysqli_fetch_assoc($result)) {
        if($row['stok'] <= 0) $status = '<span class="badge-habis">Habis</span>';
        elseif($row['stok'] <= 10) $status = '<span class="badge-menipis">Menipis</span>';
        else $status = '<span class="badge-ok">Tersedia</span>';
        
        echo "<tr class='".($row['stok']<=10?'row-alert':'')."'>
            <td>{$row['id']}</td>
            <td>{$row['m_nama']}</td>
            <td>{$row['nama']}</td>
            <td><strong>{$row['stok']}</strong></td>
            <td>$status</td>
        </tr>";
    }
    ?>
</table>
<p><small>💡 Produk dengan stok ≤ 10 akan ditandai sebagai "Menipis".</small></p>

<?php include 'includes/footer.php'; ?>