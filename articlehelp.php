<?php
    /**
     * Writes the given article into HTML
     * @param string $article Article to be accessed
     * @param string $title_tag which level is the headline (should be "h1") for highest
     * @return void
     */
    function open_article(string $article, string $title_tag) {
        ?><article><?php
        $fp = fopen("articles/" . $article . ".txt", "r"); # Open the file under articles/[$article].txt in read mode
        while (!feof($fp)) {
            $line = fgets($fp); # next line
            $line = str_replace("title<:>", $title_tag . "<:>", $line);
            if (str_contains($line, "!!ul!!")) {
                ?><ul><?php
                $line = fgets($fp);
                while (!str_contains($line, "!!end!!")) {
                    ?><li><?= $line ?></li><?php
                    $line = fgets($fp);
                }
                $line = feof($fp) ? "" : fgets($fp);
                ?>
                </ul>
                <?php
            }
            if (str_contains($line, "!!ol!!")) {
                ?><ol><?php
                $line = fgets($fp);
                while (!str_contains($line, "!!end!!")) {
                    ?><li><?= $line ?></li><?php
                    $line = fgets($fp);
                }
                $line = feof($fp) ? "" : fgets($fp);
                ?>
                </ol>
                <?php
            }
            if (preg_match("((h1|h2|h3|h4|h5|h6|h7)(<:>))\n", $line)) {
                echo "<" . explode("<:>", $line)[0] . ">" . explode("<:>", $line)[1] . "</" . explode("<:>", $line)[0] . ">";
            } elseif (str_contains($line, "q<:>")) {
                ?>
                    <p class="question"><?= explode("<:>", $line)[1] ?></p>
                <?php
            } else {
                ?>
                    <p><?= $line; ?></p>
                <?php
            }
        }
        fclose($fp);
        ?></article><?php
    }
    /**
     * Returns title of the artocicle
     * @param string $article path to the article, e. g. interviews/ultes
     * @return string
     */
    function find_title(string $article) {
        $fp = fopen("articles/" . $article . ".txt", "r"); # Open the file under articles/[$article].txt in read mode
        $line = fgets($fp); # first line
        fclose($fp);
        return str_replace("title<:>", "", $line);#remove title description
    }
    /**
     * Writes a list of the last articles into the file
     * @param int $limit max of how many articles should be shown
     * @param string $topic filters topic. "general" if no filter should be applied
     * @return void
     */
    function list_articles(int $limit, string $topic, $base) {
        ?><ol class="articles"><?php
        $i = 0;
        $fp = fopen($base . "/articles.txt", "r");# open list of articles
        while (!feof($fp) and $i < $limit) {
            $line = fgets($fp); # next line
            $article = explode(":",$line);
            if ($topic == explode("/", $article[1])[0] or $topic == "general") { # if the article topic matches
                ?><li><a href="article.php?a=<?= $article[1] ?>" class="<?= $i%3==0 ? "S" : ($i%3==1 ? "G" : "K") ?>"><?= $article[0] ?></a></li><?php # then add a link to the list
            }
            $i += 1;
        }
        ?></ol><?php
        fclose($fp);
    }
    /**
     * writes a file completely into the actual file
     * @param string $file file to be read
     * @param string $line_tag tag which the lines should be tagged, e. g. "p"
     * @return void
     */
    function print_file(string $file, string $line_tag) {
        $fp = fopen($file, "r"); # Open the file in read mode
        while (!feof($fp)) {
            $line = fgets($fp); # next line
            ?><<?=$line_tag?>><?=$line?></<?=$line_tag?>><?php # for example for line_tag = "p": <p>[line]</p>
        }
        fclose($fp);
    }