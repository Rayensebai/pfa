<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/core/Autoloader.php';
require __DIR__ . '/core/helpers.php';
require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/Router.php';
Router::dispatch();