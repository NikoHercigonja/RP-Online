<?php
include 'connect.php';

$picture = $_FILES['pphoto']['name'];
$title = $_POST['title'];
$about = $_POST['about'];
$content = $_POST['content'];
$category = $_POST['category'];
$date = date('d.m.Y.');
$archive = isset($_POST['archive']) ? 1 : 0;

$target_dir = 'img/' . $picture;
move_uploaded_file($_FILES["pphoto"]["tmp_name"], $target_dir);

$sql = "INSERT INTO vijesti 
        (datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $date,
    $title,
    $about,
    $content,
    $picture,
    $category,
    $archive
);
mysqli_stmt_execute($stmt);

include 'head.php';
include 'header.php';
?>

<div class="single-news">

    <div class="section-title">
        <?php echo strtoupper(htmlspecialchars($category)); ?>
    </div>

    <img src="img/<?php echo htmlspecialchars($picture); ?>" alt="">

    <div class="single-content">

        <h1><?php echo htmlspecialchars($title); ?></h1>

        <p><?php echo htmlspecialchars($about); ?></p>

        <p><?php echo nl2br(htmlspecialchars($content)); ?></p>

    </div>

</div>

<?php include 'footer.php'; ?>