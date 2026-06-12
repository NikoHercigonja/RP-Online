<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['razina'] != 1) {
    echo "Nemate pravo pristupa administratorskoj stranici.";
    exit;
}

include 'connect.php';

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM vijesti WHERE id = ?";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $about = $_POST['about'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $archive = isset($_POST['archive']) ? 1 : 0;

    $picture = $_FILES['pphoto']['name'];

    if ($picture != '') {
        move_uploaded_file($_FILES["pphoto"]["tmp_name"], 'img/' . $picture);

        $sql = "UPDATE vijesti 
                SET naslov=?, sazetak=?, tekst=?, slika=?, kategorija=?, arhiva=? 
                WHERE id=?";

        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "sssssii", $title, $about, $content, $picture, $category, $archive, $id);
        mysqli_stmt_execute($stmt);
    } else {
        $sql = "UPDATE vijesti 
                SET naslov=?, sazetak=?, tekst=?, kategorija=?, arhiva=? 
                WHERE id=?";

        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "ssssii", $title, $about, $content, $category, $archive, $id);
        mysqli_stmt_execute($stmt);
    }
}

include 'head.php';
include 'header.php';
?>

<div class="form-box">
    <h2>Administracija vijesti</h2>
    <p>Prijavljeni ste kao: <?php echo htmlspecialchars($_SESSION['username']); ?></p>

<?php
$query = "SELECT * FROM vijesti ORDER BY id DESC";
$result = mysqli_query($dbc, $query);

while ($row = mysqli_fetch_array($result)) {
?>

    <form enctype="multipart/form-data" action="" method="POST">

        <div class="form-item">
            <label>Naslov vijesti</label>
            <input type="text" name="title" class="form-field-textual"
                   value="<?php echo htmlspecialchars($row['naslov']); ?>">
        </div>

        <div class="form-item">
            <label>Kratki sadržaj</label>
            <textarea name="about" rows="5" class="form-field-textual"><?php echo htmlspecialchars($row['sazetak']); ?></textarea>
        </div>

        <div class="form-item">
            <label>Sadržaj</label>
            <textarea name="content" rows="10" class="form-field-textual"><?php echo htmlspecialchars($row['tekst']); ?></textarea>
        </div>

        <div class="form-item">
            <label>Trenutna slika</label><br>
            <img src="img/<?php echo htmlspecialchars($row['slika']); ?>" width="150"><br><br>
            <input type="file" name="pphoto">
        </div>

        <div class="form-item">
            <label>Kategorija</label>
            <select name="category" class="form-field-textual">
                <option value="sport" <?php if ($row['kategorija'] == 'sport') echo 'selected'; ?>>Sport</option>
                <option value="politika" <?php if ($row['kategorija'] == 'politika') echo 'selected'; ?>>Politika</option>
            </select>
        </div>

        <div class="form-item">
            <label>
                <input type="checkbox" name="archive" <?php if ($row['arhiva'] == 1) echo 'checked'; ?>>
                Arhiviraj
            </label>
        </div>

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <button type="submit" name="update">Izmijeni</button>
        <button type="submit" name="delete">Izbriši</button>

        <hr><br>
    </form>

<?php } ?>

</div>

<?php include 'footer.php'; ?>