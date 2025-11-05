<?php
// uklada se do /tmp/
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include_once $_SERVER["DOCUMENT_ROOT"] . "/Db.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/Message.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/GameBase.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/Game.php";
include_once $_SERVER["DOCUMENT_ROOT"] . "/game_objects/Player.php";

Game::getInstance()->init();
Player::getInstance()->init();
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
        <?php
            GameBase::renderMessages();
        ?>
        <div class="battleBody">
            <?php
            switch (GameBase::getRouteAtIndex(0)) {
                case 'user':
                    Player::getInstance()->render();
                    break;
                default:
                    Game::getInstance()->render();
                    break;
            }
            ?>
        </div>
    </body>
</html>
