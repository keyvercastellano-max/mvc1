<?php
// index.php
require_once __DIR__ . '/src/model/models.php';
require_once __DIR__ . '/src/control/controllers.php';

$model = new TodoModel();
$controller = new TodoController($model);
$controller->handleRequest();