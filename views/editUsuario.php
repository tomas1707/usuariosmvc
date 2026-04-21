<h1>Editar Usuario</h1>

<form action="?menu=editarbasedatos" method="POST">
    <input type="text" name="usuario" placeholder="Nombre" value="<?= $resultado['nombre'] ?>" required>
    <input type="email" name="correo" placeholder="Email" value="<?= $resultado['email'] ?>" required>
    <button type="submit">Actualizar</button>
</form>