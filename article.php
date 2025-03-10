<!DOCTYPE html>
<?php
# Articles are linked to this page
$article = $_GET["a"]; # read url parameter
include "articlehelp.php"
?>
<html lang="de-DE">
    <head>
        <title><?= find_title($article) ?> (Schülerzeitung des SGK)</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <div id="sidebar">
            <nav>
                <?php
                    $start="/seVIInews";
                    $actual_site="";
                    include "nav.php"; # prints the navigation found in "nav.php" (no double definitions)
                ?>
            </nav>
        </div>
        <div id="main-foot">
            <main>
                <div id="content">
                    <?php
                        open_article($article, "h1") # prints the article
                    ?>
                </div>
            </main>
            <footer>
                <?php
                    print_file("site/footer.txt", "p");
                ?>
            </footer>
        </div>
    </body>
</html>