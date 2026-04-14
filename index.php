<?php
$db = new PDO('sqlite:database.db');


$db->exec("CREATE TABLE IF NOT EXISTS tareas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT,
    descripcion TEXT
)");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare("INSERT INTO tareas (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([$_POST['nombre'], $_POST['descripcion']]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de Tareas</title>
</head>
<body>

<h2>Agregar tarea</h2>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre de la tarea" required>
    <br><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <br><br>
    <button type="submit">Guardar</button>
</form>

<hr>

<h2>Lista de tareas</h2>

<?php
$result = $db->query("SELECT * FROM tareas");

foreach ($result as $row) {
    echo "<p><strong>" . $row['nombre'] . "</strong>: " . $row['descripcion'] . "</p>";
}
?>

</body>
</html>