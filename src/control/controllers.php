<?php

class TodoController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function handleRequest() {
        // Si se envió un formulario mediante POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            switch ($action) {
                case 'add':
                    $this->model->addTodo($_POST['todo'] ?? '');
                    break;
                case 'edit':
                    $this->model->editTodo($_POST['id'] ?? 0, $_POST['text'] ?? '');
                    break;
                case 'delete':
                    $this->model->deleteTodo($_POST['id'] ?? 0);
                    break;
                case 'toggle':
                    $this->model->toggleTodo($_POST['id'] ?? 0);
                    break;
            }

            // Redirige a index.php para evitar reenvíos al refrescar
            header('Location: index.php');
            exit;
        }

        // Obtiene las tareas actuales y carga la vista
        $todos = $this->model->getTodos();
        require __DIR__ . '/../view/views.php';
    }
}