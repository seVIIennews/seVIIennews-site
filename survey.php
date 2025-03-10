<?php

function make_options_survey($id, $name, $options=["yes","no"]) {
    ?>
    <h2><?= $name ?></h2>
    <form action="result.php">
        <fieldset>
        <?php
            foreach ($options as $option) {
                ?>
                <input type="radio" id="<?= $option ?>" name="result" value="<?= $option ?>">
                <label for="<?= $option ?>"><?= $option ?></label>
                <?php
            }
        ?>
        </fieldset>
        <input type="hidden" name="survey" value="<?= $id ?>">
        <input type="submit" value="Submit">
    </form>
    <?php
}