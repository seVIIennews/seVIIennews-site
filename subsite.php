<?php
function sub_site($title, $actual_site, $content) {
?>
<!DOCTYPE html>
<html lang="de-DE">
    <head>
        <title><?= $title ?></title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../styles.css">
    </head>
    <body>
        <div id="sidebar">
        <nav>
            <?php
                $start="/seVIInews";
                $BASE = "..";
                include "nav.php";
                include "articlehelp.php";
            ?>
        </nav>
        </div>
        <div id="main-foot">
            <main>
                <div class="title-screen">
                    <!-- TODO: add some cool photo -->
                    <h1><?= $title ?></h1>
                </div>
                <div id="content">
                    <?php include("$content") ?>
                </div>
            </main>
            <footer>
                <?php
                    print_file("../site/footer.txt", "p")
                ?>
            </footer>
        </div>
    </body>
</html>
<?php
}