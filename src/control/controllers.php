<?php

class UserController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $result = null;

            switch ($action) {
                case 'register':
                    $result = $this->model->register(
                        $_POST['username'] ?? '',
                        $_POST['email'] ?? '',
                        $_POST['password'] ?? ''
                    );
                    break;

                case 'login':
                    $result = $this->model->login(
                        $_POST['email'] ?? '',
                        $_POST['password'] ?? ''
                    );
                    break;

                case 'logout':
                    $this->model->logout();
                    $result = ['ok' => true, 'msg' => 'Sesión cerrada correctamente.'];
                    break;

                case 'delete':
                    $this->model->deleteUser($_POST['id'] ?? 0);
                    $result = ['ok' => true, 'msg' => 'Cuenta eliminada del registro.'];
                    break;
            }

            if ($result) {
                $_SESSION['flash'] = $result;
            }

            header('Location: index.php');
            exit;
        }

        // Datos preparados para la vista
        $users = $this->model->getUsers();
        $currentUser = $this->model->getCurrentUser();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require __DIR__ . '/../view/views.php';
    }
}