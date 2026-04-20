<?php require_once 'config.php'; ?>
<?php include 'includes/header.php'; ?>

<h2>Login Sistem</h2>
<form method="POST" action="login.php">
    <label>Username:</label>
    <input type="text" name="username" required>
    <label>Password:</label>
    <input type="password" name="password" required>
    <button type="submit">Masuk</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = esc($_POST['username']);
    $password = $_POST['password'];
    
    $q = "SELECT id, username, password FROM users WHERE username='$username'";
    $res = mysqli_query($conn, $q);
    
    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            redirect('index.php');
        } else {
            echo "<p style='color:red'>Password salah!</p>";
        }
    } else {
        echo "<p style='color:red'>Username tidak ditemukan!</p>";
    }
}
?>
<?php include 'includes/footer.php'; ?>