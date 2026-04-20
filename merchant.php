<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>🏪 Manajemen Merchant</h2>

<?php
// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $nama   = esc($_POST['nama']);
    $alamat = esc($_POST['alamat']);
    $telp   = esc($_POST['telepon']);
    
    if ($_POST['action'] == 'add') {
        mysqli_query($conn, "INSERT INTO merchants (nama, alamat, telepon) VALUES ('$nama', '$alamat', '$telp')");
    } elseif ($_POST['action'] == 'edit') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "UPDATE merchants SET nama='$nama', alamat='$alamat', telepon='$telp' WHERE id=$id");
    }
    redirect('merchant.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM merchants WHERE id=$id");
    redirect('merchant.php');
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM merchants WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($res);
}
?>

<form method="POST" class="form-box">
    <input type="hidden" name="action" value="<?php echo $edit_data ? 'edit' : 'add'; ?>">
    <?php if ($edit_data): ?>
        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
    <?php endif; ?>
    <input type="text" name="nama" placeholder="Nama Merchant" value="<?php echo $edit_data['nama'] ?? ''; ?>" required>
    <input type="text" name="alamat" placeholder="Alamat" value="<?php echo $edit_data['alamat'] ?? ''; ?>">
    <input type="text" name="telepon" placeholder="Telepon" value="<?php echo $edit_data['telepon'] ?? ''; ?>">
    <button type="submit"><?php echo $edit_data ? 'Update' : 'Tambah'; ?></button>
    <?php if ($edit_data): ?><a href="merchant.php" class="btn-cancel">Batal</a><?php endif; ?>
</form>

<table>
    <tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Aksi</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM merchants");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['alamat']}</td>
            <td>
                <a href='merchant.php?edit={$row['id']}'>Edit</a> |
                <a href='merchant.php?delete={$row['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

<?php include 'includes/footer.php'; ?>