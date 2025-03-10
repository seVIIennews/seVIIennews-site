<?php
include "./../subsite.php";
$survey = $_GET["survey"];
$result = $_GET["result"];

file_put_contents("result/" . $survey . ".txt", $result, FILE_APPEND | LOCK_EX);
sub_site("Danke für deine Meinung", "aktionen-und-tipps-der-redaktion/result.php", "result-content.php");
