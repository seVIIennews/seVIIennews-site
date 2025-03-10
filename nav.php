<a><img src="/seVIInews/seVIInews.png"></a>
<h1><a href="<?=$start?>">seVIIen news</a></h1>
<ul><?php
$fp = fopen(isset($BASE) ? $BASE . "/site/nav.txt" : "site/nav.txt","r");
while (!feof($fp)) {
    $line = fgets($fp);
    $nav = explode(":", $line);
    ?><li><a href="<?= isset($BASE) ? $BASE . "/" . $nav[1] : $nav[1] ?>"<?php  if ($nav[1]===$actual_site): ?> aria-current="page"<?php endif ?>><?= $nav[0] ?></a></li><br>
    <?php
}
?></ul>