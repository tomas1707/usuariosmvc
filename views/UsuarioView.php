<h1>Gestión de Usuarios</h1>

<form action="?menu=crear" method="POST">
    <input type="text" name="usuario" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Email" required>
    <button type="submit">Agregar</button>
</form>

<hr>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $fila): ?>
        <tr>
            <td><?= e($fila['id']) ?></td>
            <td><?= e($fila['nombre']) ?></td>
            <td><?= e($fila['email']) ?></td>
            
            <td>
                <a href="?menu=eliminar&id=<?= $fila['id'] ?>">Eliminar</a>
                <a href="?menu=editar&id=<?= $fila['id'] ?>">Actualizar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>