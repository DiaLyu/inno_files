<?php
if($_REQUEST['action'] === "close") {
    if (!isset($_COOKIE["popup-news"])) {
        $value ="Y";
        setcookie("popup-news", $value, time()+ 60 * 60 * 24 * 365 * 3, '/');
        echo 'ok';
    }
}