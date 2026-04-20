<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>📦 Warehouse (Produk & Stok)</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $merchant_id = (int)$_POST['merchant_id'];
    $nama        = esc($_POST['nama']);
    $harga       = (float)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    if ($_POST['action'] == 'add') {
        mysqli_query($conn, "INSERT INTO products (merchant_id, nama, harga, stok) VALUES ($merchant_id, '$nama', $harga, $stok)");
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "UPDATE products SET merchant_id=$merchant_id, nama='$nama', harga=$harga, stok=$stok WHERE id=$id");
    }
    redirect('warehouse.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    redirect('warehouse.php');
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

$merchants = mysqli_query($conn, "SELECT id, nama FROM merchants");
?>

<form method="POST" class="form-box">
    <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
    <?php if ($edit_data): ?><input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>"><?php endif; ?>
    
    <select name="merchant_id" required>
        <option value="">Pilih Merchant</option>
        <?php while($m = mysqli_fetch_assoc($merchants)): ?>
            <option value="<?php echo $m['id']; ?>" <?php echo ($edit_data && $edit_data['merchant_id'] == $m['id']) ? 'selected' : ''; ?>><?php echo $m['nama']; ?></option>
        <?php endwhile; ?>
    </select>
    <input type="text" name="nama" placeholder="Nama Produk" value="<?php echo $edit_data['nama'] ?? ''; ?>" required>
    <input type="number" name="harga" placeholder="Harga" step="0.01" value="<?php echo $edit_data['harga'] ?? ''; ?>" required>
    <input type="number" name="stok" placeholder="Stok" value="<?php echo $edit_data['stok'] ?? ''; ?>" required>
    <button type="submit"><?php echo $edit_data ? 'Update' : 'Tambah'; ?></button>
    <?php if ($edit_data): ?><a href="warehouse.php" class="btn-cancel">Batal</a><?php endif; ?>
</form>

<table>
    <tr><th>ID</th><th>Merchant</th><th>Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT p.*, m.nama as m_nama FROM products p JOIN merchants m ON p.merchant_id = m.id");
    while ($row = mysqli_fetch_assoc($result)) {
        $row['harga'] = number_format($row['harga'], 0, ',', '.');
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['m_nama']}</td>
            <td>{$row['nama']}</td>
            <td>Rp {$row['harga']}</td>
            <td>{$row['stok']}</td>
            <td>
                <a href='warehouse.php?edit={$row['id']}'>Edit</a> |
                <a href='warehouse.php?delete={$row['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

<?php include 'includes/footer.php'; ?>