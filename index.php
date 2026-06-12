<?php
include 'connect.php';
include 'head.php';
include 'header.php';
?>

<div class="container">

    <div class="section-title">
        SPORT
    </div>

    <div class="news-box">

        <?php

        $query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='sport'";
        $result = mysqli_query($dbc, $query);

        while($row = mysqli_fetch_array($result)) {

            echo '
            
            <article class="news">

                <img src="img/'.$row['slika'].'" alt="">

                <div class="news-content">

                    <a href="clanak.php?id='.$row['id'].'">
                        <h2>'.$row['naslov'].'</h2>
                    </a>

                    <p>'.$row['sazetak'].'</p>

                    <p class="author">
                        '.$row['datum'].'
                    </p>

                </div>

            </article>
            
            ';
        }

        ?>

    </div>
</div>

<div class="container">

    <div class="section-title">
        POLITIKA
    </div>

    <div class="news-box">

        <?php

        $query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='politika'";
        $result = mysqli_query($dbc, $query);

        while($row = mysqli_fetch_array($result)) {

            echo '
            
            <article class="news">

                <img src="img/'.$row['slika'].'" alt="">

                <div class="news-content">

                    <a href="clanak.php?id='.$row['id'].'">
                        <h2>'.$row['naslov'].'</h2>
                    </a>

                    <p>'.$row['sazetak'].'</p>

                    <p class="author">
                        '.$row['datum'].'
                    </p>

                </div>

            </article>
            
            ';
        }

        ?>

    </div>

</div>

<?php include 'api.php'; ?>

<?php include 'footer.php'; ?>