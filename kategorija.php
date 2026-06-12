<?php
include 'connect.php';

$kategorija = $_GET['kategorija'];

include 'head.php';
include 'header.php';
?>

<div class="container">

    <div class="section-title">
        <?php echo strtoupper(htmlspecialchars($kategorija)); ?>
    </div>

    <div class="news-box">

        <?php
        $sql = "SELECT * FROM vijesti 
                WHERE arhiva = 0 
                AND kategorija = ?";

        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, "s", $kategorija);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        while($row = mysqli_fetch_array($result)) {
            echo '
            <article class="news">
                <img src="img/'.htmlspecialchars($row['slika']).'" alt="">

                <div class="news-content">
                    <a href="clanak.php?id='.$row['id'].'">
                        <h2>'.htmlspecialchars($row['naslov']).'</h2>
                    </a>

                    <p>'.htmlspecialchars($row['sazetak']).'</p>

                    <p class="author">'.htmlspecialchars($row['datum']).'</p>
                </div>
            </article>';
        }
        ?>

    </div>
</div>

<?php include 'footer.php'; ?>