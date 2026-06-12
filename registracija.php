<?php
include 'connect.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $username = $_POST['username'];
    $pass = $_POST['pass'];
    $passRep = $_POST['passRep'];

    if ($pass !== $passRep) {
        $msg = "Lozinke nisu iste.";
    } else {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $razina = 0;

        $sql = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime = ?";
        $stmt = mysqli_stmt_init($dbc);

        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = "Korisničko ime već postoji.";
        } else {
            $sql = "INSERT INTO korisnik 
                    (ime, prezime, korisnicko_ime, lozinka, razina)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_stmt_init($dbc);
            mysqli_stmt_prepare($stmt, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $ime, $prezime, $username, $hashed_password, $razina);
            mysqli_stmt_execute($stmt);

            $msg = "Registracija uspješna. Možete se prijaviti.";
        }
    }
}

include 'head.php';
include 'header.php';
?>

<div class="form-box">
    <h2>Registracija</h2>

    <p><?php echo $msg; ?></p>

    <form method="POST" action="">
        <div class="form-item">
            <label>Ime</label>
            <input type="text" name="ime" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label>Prezime</label>
            <input type="text" name="prezime" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label>Korisničko ime</label>
            <input type="text" name="username" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label>Lozinka</label>
            <input type="password" name="pass" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label>Ponovi lozinku</label>
            <input type="password" name="passRep" class="form-field-textual" required>
        </div>

        <button type="submit">Registriraj se</button>
    </form>
</div>

<?php include 'footer.php'; ?>