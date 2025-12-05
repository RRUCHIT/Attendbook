<?php
session_start();
define('ROOT', dirname(__FILE__));
require_once ROOT . '/core/App.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/app/helpers/functions.php';
$app = new App();
