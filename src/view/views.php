<!-- src/view/views.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App - MVC en PHP</title>
    <!-- El ?v=2 obliga al navegador a descargar el style.css nuevo -->
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
    <div id="root">
        <h1>Ejemplo de MVC</h1>

        <form action="index.php" method="POST" class="add-form">
            <input type="hidden" name="action" value="add">
            <input type="text" name="todo" placeholder="Escribe Algo:" required>
            <button type="submit">Subir</button>
        </form>

        <ul class="todo-list">
            <?php if (empty($todos)): ?>
                <p>Aún nada :P, ¡agrega algo!</p>
            <?php else: ?>
                <?php foreach ($todos as $todo): ?>
                    <li>
                        <form action="index.php" method="POST" class="inline-form">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <button type="submit" class="check-btn"><?= $todo['complete'] ? '☑️' : '⬜' ?></button>
                        </form>

                        <form action="index.php" method="POST" class="inline-form edit-form">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                            <input 
                                type="text" 
                                name="text" 
                                class="edit-input <?= $todo['complete'] ? 'completed' : '' ?>"
                                value="<?= htmlspecialchars($todo['text']) ?>"
                            >
                            <button type="submit">Guardar</button>
                        </form>

                        <form action="index.php" method="POST" class="inline-form">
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