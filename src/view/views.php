<!-- src/view/todoView.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App - MVC en PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="root">
        <h1>Ejemplo de MVC en PHP</h1>

        <!-- Formulario para agregar tarea -->
        <form action="index.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="text" name="todo" placeholder="Escribe Algo:" required>
            <button type="submit">Subir</button>
        </form>

        <!-- Lista de tareas -->
        <ul class="todo-list">
            <?php if (empty($todos)): ?>
                <p>Aún nada :P, ¡agrega algo!</p>
            <?php else: ?>
                <?php foreach ($todos as $todo): ?>
                    <li>
                        <!-- Botón/Formulario para marcar como completado -->
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <button type="submit"><?= $todo['complete'] ? '☑️' : '⬜' ?></button>
                        </form>

                        <!-- Formulario para editar el texto -->
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <input 
                                type="text" 
                                name="text" 
                                value="<?= htmlspecialchars($todo['text']) ?>" 
                                style="<?= $todo['complete'] ? 'text-decoration: line-through;' : '' ?>"
                            >
                            <button type="submit">Guardar</button>
                        </form>

                        <!-- Formulario para borrar -->
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <button type="submit" class="delete">Borrar</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>