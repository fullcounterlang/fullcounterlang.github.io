
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido. Use GET.']);
    exit;
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "unefa_registro";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Conexión fallida: ' . htmlspecialchars($conn->connect_error)]);
    exit;
}

$conn->set_charset('utf8mb4');

$query = "SELECT cedula, nombre, apellido, carrera, semestre, sexo, email, etnia_indigena FROM estudiantes";
$result = $conn->query($query);

if ($result === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la consulta: ' . htmlspecialchars($conn->error)]);
    exit;
}

$registros = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $registros[] = array_map('htmlspecialchars', $row);
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($registros);

$result->free();
$conn->close();
?>