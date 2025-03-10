<!DOCTYPE html>
<html>
    <head>
        <title>Danke!!!</title>
    </head>
    <body>
        <h1>Danke!</h1>
        <?php 
        
        
        $meinung = $_GET["meinung"];
        $file = "zeugs/meinungen.txt";
        if (str_contains($meinung, "weigel") || str_contains($meinung, "Weigel")) {
            die("Du wagst es??");
        }
        file_put_contents($file, "\n" . $meinung, FILE_APPEND | LOCK_EX)
        ?>
        <p>Deine Meinung wurde gespeichert</p>
    </body>
</html>