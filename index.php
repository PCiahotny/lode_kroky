<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/GameBase.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/Player.php";
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Ship battle</title>
        <link rel="stylesheet"  href="/styles.css"/>
    </head>
    <body>
        <header class="header">
            <h1><a href="/">Ship battle</a></h1><?php Player::getInstance()->getUserLinks(); ?>
        </header>
        <div class="battleBody">
        </div>
    </body>
</html>
