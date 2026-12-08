<?php

require_once __DIR__ . '/src/model/models.php';
require_once __DIR__ . '/src/control/controllers.php';

$model = new UserModel();
$controller = new UserController($model);
$controller->handleRequest();