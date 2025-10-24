
<?php
include("conexion_db/conexion.php");
$school_name = "TESOEM";
// Aquí iría la lógica de autenticación si se implementa en el futuro
$error_message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['matricula'] === 'admin@gmail.com' && $_POST['password'] === '725') {
        header("Location: admin1.php");
        exit();
    }
    else{
        // Obtener los datos del formulario
        $username = $_POST['matricula'] ;
        $password = $_POST['password'];

        // Proteger contra inyección SQL
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);

        // Consulta para verificar el usuario
        $sql = "SELECT * FROM usuarios WHERE matricula = '$username' and contraseña='$password'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // Login correcto, redirigir a la página de bienvenida
            header("Location: loli.php");
            exit();
        } 
        else {
            // Login incorrecto
            $error_message = "Credenciales incorrectas. Por favor, intente de nuevo.";
        }
    }
}
