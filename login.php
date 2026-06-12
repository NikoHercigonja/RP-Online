<?php
session_start();
include 'connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $lozinka = $_POST['lozinka'];

    $sql = "SELECT korisnicko_ime, lozinka, razina 
            FROM korisnik 
            WHERE korisnicko_ime = ?";

    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $db_username, $db_password, $db_razina);
    mysqli_stmt_fetch($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0 && password_verify($lozinka, $db_password)) {
        $_SESSION['username'] = $db_username;
        $_SESSION['razina'] = $db_razina;

        header("Location: administrator.php");
        exit;
    } else {
        $msg = 'Neispravni podaci. <a href="registracija.php">Registrirajte se</a>.';
    }
}

include 'head.php';
include 'header.php';
?>

<div class="form-box">
    <h2>Prijava</h2>

    <p><?php echo $msg; ?></p>

    <form method="POST" action="">
        <div class="form-item">
            <label>Korisničko ime</label>
            <input type="text" name="username" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label>Lozinka</label>
            <input type="password" name="lozinka" class="form-field-textual" required>
        </div>

        <button type="submit">Prijavi se</button>
    </form>
</div>

<?php include 'footer.php'; ?>