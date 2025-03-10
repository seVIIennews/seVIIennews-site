<!DOCTYPE html>
<html lang="de-DE">
    <head>
        <title>seVIInews - Schülerzeitung des Siebenpfeiffer-Gymnasiums Kusel</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <div id="sidebar">
            <nav>
                <?php
                    $start="/seVIInews";
                    $actual_site="/seVIInews";
                    include "nav.php";
                    include "articlehelp.php";
                ?>
            </nav>
        </div>
        <div id="main-foot">
            <main>
                <div class="title-screen">
                    <!-- TODO: add some cool photo -->
                    <h1>seVIIen news</h1>
                </div>
                <div id="content">
                    <p>
                        Hallo zusammen! Ihr lest: Die neue, digitale Schülerzeitung des SGKs. Wer niemals später als die anderen erfahren will, was an unserer Schule geschieht, der ist hier genau richtig.
                        Unserem Namenspatron Philipp Jakob Siebenpfeiffer zu Ehren hat unsere Website insgesamt sieben Bereiche, die ihr unten erforschen könnt.
                        Die Artikel, die ihr dort finden werdet, wurden von Schülern für Schüler geschrieben. Wir Redakteure und Redakteurinnen stellen uns weiter unten vor.
                    </p>
                    <h2>Letzte Artikel:</h2>
                    <?php
                        list_articles(10, "general", ".") # generate a list of the last 10 articles
                    ?>
                    <article id="ziele">
                        <h2>Unsere Ziele/Aufgaben:</h2>
                        <ul>
                            <?php
                                print_file("site/ziele.txt", "li") # prints
                            ?>
                        </ul>
                    </article>
                    <article id="ueberuns">
                        <h2>Wir über uns...</h2>
                        <p>(Stand: Schuljahr 2023/24)</p>
                        <?php
                            print_file("site/info_wir.txt", "p")
                        ?>
                    </article>
                </div>
            </main>
            <footer>
                <?php
                    print_file("site/footer.txt", "p")
                ?>
            </footer>
        </div>
    </body>
</html>