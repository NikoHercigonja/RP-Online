<?php
include 'connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM vijesti WHERE id = ?";
$stmt = mysqli_stmt_init($dbc);

mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($result);

include 'head.php';
include 'header.php';
?>

<div class="single-news">

    <div class="section-title">
        <?php echo strtoupper(htmlspecialchars($row['kategorija'])); ?>
    </div>

    <img src="img/<?php echo htmlspecialchars($row['slika']); ?>" alt="">

    <div class="single-content">
        <h1><?php echo htmlspecialchars($row['naslov']); ?></h1>

        <p><strong><?php echo htmlspecialchars($row['datum']); ?></strong></p>

        <p><?php echo htmlspecialchars($row['sazetak']); ?></p>

        <p><?php echo nl2br(htmlspecialchars($row['tekst'])); ?></p>
    </div>

</div>

<?php include 'footer.php'; ?>