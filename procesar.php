
<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "unefa_registro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $_SESSION['mensaje'] = "<div class='error'>Conexión fallida: " . htmlspecialchars($conn->connect_error) . "</div>";
    header("Location: index.php");
    exit;
}

$conn->set_charset('utf8mb4');

$cedula = isset($_POST['cedula']) ? filter_var($_POST['cedula'], FILTER_SANITIZE_STRING) : '';
$nombre = isset($_POST['nombre']) ? filter_var($_POST['nombre'], FILTER_SANITIZE_STRING) : '';
$apellido = isset($_POST['apellido']) ? filter_var($_POST['apellido'], FILTER_SANITIZE_STRING) : '';
$fecha_nacimiento = isset($_POST['fecha_nacimiento']) ? filter_var($_POST['fecha_nacimiento'], FILTER_SANITIZE_STRING) : '';
$carrera = isset($_POST['carrera']) ? filter_var($_POST['carrera'], FILTER_SANITIZE_STRING) : '';
$semestre = isset($_POST['semestre']) ? filter_var($_POST['semestre'], FILTER_SANITIZE_NUMBER_INT) : '';
$direccion = isset($_POST['direccion']) ? filter_var($_POST['direccion'], FILTER_SANITIZE_STRING) : '';
$sexo = isset($_POST['sexo']) ? filter_var($_POST['sexo'], FILTER_SANITIZE_STRING) : '';
$email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
$tipo_sangre = isset($_POST['tipo_sangre']) ? filter_var($_POST['tipo_sangre'], FILTER_SANITIZE_STRING) : '';
$etnia_indigena = isset($_POST['etnia_indigena']) ? filter_var($_POST['etnia_indigena'], FILTER_SANITIZE_STRING) : '';
$peso = isset($_POST['peso']) ? filter_var($_POST['peso'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : '';
$altura = isset($_POST['altura']) ? filter_var($_POST['altura'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : '';
$estado_civil = isset($_POST['estado_civil']) ? filter_var($_POST['estado_civil'], FILTER_SANITIZE_STRING) : '';
$trabajo = isset($_POST['trabajo']) ? filter_var($_POST['trabajo'], FILTER_SANITIZE_STRING) : '';
$nucleo = isset($_POST['nucleo']) ? filter_var($_POST['nucleo'], FILTER_SANITIZE_STRING) : '';
$lugar_de_nacimiento = isset($_POST['lugar_de_nacimiento']) ? filter_var($_POST['lugar_de_nacimiento'], FILTER_SANITIZE_STRING) : '';
$edad = isset($_POST['edad']) ? filter_var($_POST['edad'], FILTER_SANITIZE_NUMBER_INT) : '';

$campos = [
    'Cédula' => $cedula,
    'Nombre' => $nombre,
    'Apellido' => $apellido,
    'Fecha de Nacimiento' => $fecha_nacimiento,
    'Carrera' => $carrera,
    'Semestre' => $semestre,
    'Dirección' => $direccion,
    'Sexo' => $sexo,
    'Email' => $email,
    'Tipo de sangre' => $tipo_sangre,
    'Etnia indígena' => $etnia_indigena,
    'Peso' => $peso,
    'Altura' => $altura,
    'Estado civil' => $estado_civil,
    'Trabajo' => $trabajo,
    'Núcleo' => $nucleo,
    'Lugar de nacimiento' => $lugar_de_nacimiento,
    'Edad' => $edad
];

$errores = [];
foreach ($campos as $nombre_campo => $valor) {
    if (empty($valor) && $valor !== '0') {
        $errores[] = "El campo '$nombre_campo' es obligatorio.";
    }
}

if (!preg_match("/^[VE]-[0-9]{7,8}$/", $cedula)) {
    $errores[] = "Formato de cédula inválido. Debe ser V-12345678 o E-12345678.";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no tiene un formato válido.";
}

if (!empty($fecha_nacimiento) && !preg_match("/^\d{4}-\d{2}-\d{2}$/", $fecha_nacimiento)) {
    $errores[] = "La fecha de nacimiento debe tener el formato YYYY-MM-DD.";
}

if (!empty($semestre) && (!is_numeric($semestre) || $semestre < 1 || $semestre > 8)) {
    $errores[] = "El semestre debe ser un número entre 1 y 8.";
}

if (!empty($peso) && (!is_numeric($peso) || $peso <= 0)) {
    $errores[] = "El peso debe ser un número mayor a 0.";
}

if (!empty($altura) && (!is_numeric($altura) || $altura <= 0)) {
    $errores[] = "La altura debe ser un número mayor a 0.";
}

if (!empty($edad) && (!is_numeric($edad) || $edad < 0 || $edad > 150)) {
    $errores[] = "La edad debe ser un número entre 0 y 150.";
}

if (!empty($sexo) && !in_array($sexo, ['M', 'F'])) {
    $errores[] = "El sexo debe ser 'Masculino' o 'Femenino'.";
}

if (!empty($nombre) && (strtolower($nombre) === 'edad' || !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre))) {
    $errores[] = "El nombre no puede ser 'Edad' y debe contener solo letras y espacios.";
}

if (!empty($errores)) {
    $_SESSION['mensaje'] = "<div class='error'><ul>";
    foreach ($errores as $error) {
        $_SESSION['mensaje'] .= "<li>" . htmlspecialchars($error) . "</li>";
    }
    $_SESSION['mensaje'] .= "</ul></div>";
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("INSERT INTO estudiantes (cedula, nombre, apellido, fecha_nacimiento, carrera, semestre, direccion, sexo, email, tipo_sangre, etnia_indigena, peso, altura, estado_civil, trabajo, nucleo, lugar_de_nacimiento, edad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt === false) {
    $_SESSION['mensaje'] = "<div class='error'>Error al preparar la consulta: " . htmlspecialchars($conn->error) . "</div>";
    header("Location: index.php");
    exit;
}

$stmt->bind_param("sssssisssssddssssi", $cedula, $nombre, $apellido, $fecha_nacimiento, $carrera, $semestre, $direccion, $sexo, $email, $tipo_sangre, $etnia_indigena, $peso, $altura, $estado_civil, $trabajo, $nucleo, $lugar_de_nacimiento, $edad);

try {
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "<div class='message'>Estudiante registrado exitosamente.</div>";
    } else {
        throw new Exception($stmt->error);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
    if (strpos($error, 'Duplicate entry') !== false) {
        $_SESSION['mensaje'] = "<div class='error'>Error: La cédula '$cedula' ya está registrada.</div>";
    } else {
        $_SESSION['mensaje'] = "<div class='error'>Error al registrar: " . htmlspecialchars($error) . "</div>";
    }
}

$stmt->close();
$conn->close();

header("Location: index.php");
exit;
?>
