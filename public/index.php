<?php
// Point d'entrée du projet
define("WEBROOT","https://ngd.alwaysdata.net/");
// dirname(__DIR__) remonte d'un niveau depuis public/  racine du projet
define("ROOT", dirname(__DIR__) . DIRECTORY_SEPARATOR);

if(session_status() == PHP_SESSION_NONE){ session_start(); }

require_once ROOT."bd/database.php";
require_once ROOT."config/helpers.php";
require_once ROOT."config/validator.php";

require_once ROOT."routes/router.php";
