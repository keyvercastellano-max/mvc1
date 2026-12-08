<?php

class UserModel {
    private $file;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->file = __DIR__ . '/users.json';
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
    }

    // Cuentas Registradas
    public function getUsers() {
        return json_decode(file_get_contents($this->file), true) ?? [];
    }

    private function saveUsers($users) {
        file_put_contents($this->file, json_encode(array_values($users), JSON_PRETTY_PRINT));
    }

    // nueva cuenta
    public function register($username, $email, $password) {
        $username = trim($username);
        $email = trim($email);

        if ($username === '' || $email === '' || $password === '') {
            return ['ok' => false, 'msg' => 'Todos los campos son obligatorios.'];
        }

        $users = $this->getUsers();

        // verificar
        foreach ($users as $user) {
            if (strtolower($user['email']) === strtolower($email)) {
                return ['ok' => false, 'msg' => 'Este correo ya está registrado.'];
            }
        }

        $id = count($users) > 0 ? end($users)['id'] + 1 : 1;

        $users[] = [
            'id' => $id,
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT), // Contraseña encriptada
            'created_at' => date('d/m/Y H:i')
        ];

        $this->saveUsers($users);
        return ['ok' => true, 'msg' => 'Cuenta registrada con éxito. ¡Ya puedes iniciar sesión!'];
    }

    // validacion
    public function login($email, $password) {
        $users = $this->getUsers();

        foreach ($users as $user) {
            if (strtolower($user['email']) === strtolower(trim($email))) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['logged_user'] = [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email']
                    ];
                    return ['ok' => true, 'msg' => 'Bienvenido, ' . $user['username']];
                }
            }
        }

        return ['ok' => false, 'msg' => 'Correo o contraseña incorrectos.'];
    }

    // cerrar sesión
    public function logout() {
        unset($_SESSION['logged_user']);
    }

    public function getCurrentUser() {
        return $_SESSION['logged_user'] ?? null;
    }

    public function deleteUser($id) {
        $users = array_filter($this->getUsers(), fn($u) => $u['id'] != $id);
        $this->saveUsers($users);

        if (isset($_SESSION['logged_user']) && $_SESSION['logged_user']['id'] == $id) {
            $this->logout();
        }
    }
}