<?php
require_once 'conexion.php';
$db = (new Conexion())->conectar();
$mensaje = "";
$tipo_alerta = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = trim($_POST['id'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');

    try {
        if ($accion === 'registrar') {
            if (!empty($nombre) && !empty($email)) {
                $stmt = $db->prepare("INSERT INTO usuarios (nombre, email) VALUES (:nom, :em)");
                $stmt->execute(['nom' => $nombre, 'em' => $email]);
                $mensaje = "Usuario registrado con éxito.";
            } else {
                $mensaje = "Por favor completa Nombre y Email.";
                $tipo_alerta = "error";
            }
        } 
        elseif ($accion === 'actualizar') {
            if (!empty($id) && !empty($nombre) && !empty($email)) {
                $stmt = $db->prepare("UPDATE usuarios SET nombre = :nom, email = :em WHERE id = :id");
                $stmt->execute(['nom' => $nombre, 'em' => $email, 'id' => $id]);
                
                if ($stmt->rowCount() > 0) {
                    $mensaje = "Usuario actualizado con éxito.";
                } else {
                    $mensaje = "No se encontró un usuario con ese ID o los datos no cambiaron.";
                    $tipo_alerta = "warning";
                }
            } else {
                $mensaje = "El ID, Nombre y Email son obligatorios para actualizar.";
                $tipo_alerta = "error";
            }
        } 
        elseif ($accion === 'eliminar') {
            if (!empty($id)) {
                $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
                $stmt->execute(['id' => $id]);
                
                if ($stmt->rowCount() > 0) {
                    $mensaje = "Usuario eliminado con éxito.";
                } else {
                    $mensaje = "No se encontró ningún usuario con ese ID.";
                    $tipo_alerta = "warning";
                }
            } else {
                $mensaje = "Debes ingresar un ID para eliminar.";
                $tipo_alerta = "error";
            }
        }
    } catch (PDOException $e) {
        $mensaje = "Error en la base de datos: " . $e->getMessage();
        $tipo_alerta = "error";
    }
}

// 2. CONSULTA GENERAL PARA LA TABLA
$usuarios = $db->query("SELECT * FROM usuarios ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Lenguaje IV</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn-group { margin-top: 20px; }
        button { padding: 10px 15px; margin-right: 10px; border: none; color: white; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .btn-create { background-color: #28a745; }
        .btn-update { background-color: #007bff; }
        .btn-delete { background-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert.warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    </style>
</head>
<body>
<div class="container">
    <h2>Gestión de Usuarios (Módulo Backend/Frontend)</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alert <?= $tipo_alerta ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form action="gestion_usuarios.php" method="POST">
        <div class="form-group">
            <label for="id">ID Usuario (Obligatorio para Actualizar o Eliminar):</label>
            <input type="number" id="id" name="id" placeholder="Ej: 1">
        </div>
        <div class="form-group">
            <label for="nombre">Nombre Completo:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej: Juan Pérez">
        </div>
        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" placeholder="Ej: juan@correo.com">
        </div>
        <div class="btn-group">
            <button type="submit" name="accion" value="registrar" class="btn-create">Registrar (Insert)</button>
            <button type="submit" name="accion" value="actualizar" class="btn-update">Actualizar (Update)</button>
            <button type="submit" name="accion" value="eliminar" class="btn-delete">Eliminar (Delete)</button>
        </div>
    </form>

    <h3>Registros Actuales en la Base de Datos</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($usuarios) > 0): ?>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" style="text-align: center;">No hay registros disponibles.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>