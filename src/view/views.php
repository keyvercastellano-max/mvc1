<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajo MVC</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
    <div class="container">
        <h1>Login MVC</h1>

        <?php if ($flash): ?>
            <div class="alert <?= $flash['ok'] ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['msg']) ?>
            </div>
        <?php endif; ?>

        <?php if ($currentUser): ?>
            <div class="card session-banner">
                <div>
                    <strong>Sesión iniciada como:</strong> <?= htmlspecialchars($currentUser['username']) ?>
                    <span class="badge-online">● Conectado</span>
                    <div class="user-email">
                        <?= htmlspecialchars($currentUser['email']) ?>
                    </div>
                </div>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="btn-logout">Cerrar Sesión</button>
                </form>
            </div>
        <?php else: ?>
            <div class="auth-grid">

                <div class="card">
                    <h2>Iniciar Sesión</h2>
                    <form action="index.php" method="POST">
                        <input type="hidden" name="action" value="login">
                        <div class="form-group">
                            <label>Correo Electrónico</label>
                            <input type="email" name="email" placeholder="usuario@correo.com">
                        </div>
                        <div class="form-group">
                            <label>Contraseña</label>
                            <input type="password" name="password" placeholder="••••••••">
                        </div>
                        <button type="submit">Entrar</button>
                    </form>
                </div>

                <div class="card">
                    <h2>Crear Cuenta</h2>
                    <form action="index.php" method="POST">
                        <input type="hidden" name="action" value="register">
                        <div class="form-group">
                            <label>Nombre de Usuario</label>
                            <input type="text" name="username" placeholder="Ej. Key123">
                        </div>
                        <div class="form-group">
                            <label>Gmail</label>
                            <input type="email" name="email" placeholder="Ej. keyver@correo.com">
                        </div>
                        <div class="form-group">
                            <label>Contraseña</label>
                            <input type="password" name="password" placeholder="contraseña: ">
                        </div>
                        <button type="submit" class="btn-register">Registrar</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Cuentas Registradas (<?= count($users) ?>)</h2>
            
            <?php if (empty($users)): ?>
                <p class="empty-msg"></p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Fecha Registro</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>#<?= $user['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                                    <td>
                                        <?php if ($currentUser && $currentUser['id'] == $user['id']): ?>
                                            <span class="badge-online">En línea</span>
                                        <?php else: ?>
                                            <span class="badge-offline">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="index.php" method="POST">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn-delete">Borrar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>