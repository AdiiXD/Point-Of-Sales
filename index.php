<?php require_once 'config.php'; requireLogin(); ?>
<?php include 'includes/header.php'; ?>

<h2>👋 Selamat Datang, <?php echo $_SESSION['username']; ?></h2>
<div class="stats">
    <?php
    $merchants = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM merchants"));
    $products  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
    $sales     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM sales"));
    ?>
    <div class="card">Merchant: <strong><?php echo $merchants; ?></strong></div>
    <div class="card">Produk: <strong><?php echo $products; ?></strong></div>
    <div class="card">Transaksi: <strong><?php echo $sales; ?></strong></div>
</div>
<p>Silakan pilih modul di navigasi atas.</p>

<?php include 'includes/footer.php'; ?>