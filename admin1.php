<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiantes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            color: #2e7d32;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2e7d32;
        }
        input, select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #4caf50;
            border-radius: 4px;
            transition: border-color 0.3s ease;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #2e7d32;
            box-shadow: 0 0 0 2px rgba(46, 125, 50, 0.2);
        }
        button {
            width: 100%;
            padding: 0.75rem;
            background-color: #4caf50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }
        button:hover {
            background-color: #45a049;
        }
        button:active {
            transform: scale(0.98);
        }
        .form-group {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registro de Estudiantes</h2>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Aquí iría el código para procesar el formulario
            echo "<p style='color: #2e7d32; text-align: center;'>Registro exitoso!</p>";
        }
        ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group" style="animation-delay: 0.1s;">
                <label for="matricula">Matrícula:</label>
                <input type="text" id="matricula" name="mat" required>
            </div>
            <div class="form-group" style="animation-delay: 0.2s;">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="name" required>
            </div>
            <div class="form-group" style="animation-delay: 0.3s;">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email1" required>
            </div>
            <div class="form-group" style="animation-delay: 0.4s;">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password1" required>
            </div>
            <div class="form-group" style="animation-delay: 0.5s;">
                <label for="carrera">Carrera:</label>
                <select id="carrera" name="carrera" required>
                    <option value="">Selecciona una carrera</option>
                    <option value="TICS">TICS</option>
                    <option value="Sistemas">Sistemas</option>
                    <option value="administracion">administracion</option>
                    <option value="industrial">industrial</option>
                </select>
            </div>
            <div class="form-group" style="animation-delay: 0.6s;">
                <button type="submit" name="action2">Registrar</button>
            </div>
        </form>
    </div>
</body>
</html>
<?php include("conexion_db/conexion.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action2'])) {
    // Obtener los datos del formulario
    $nombre = $_POST['name'];
    $matricula = $_POST['mat'];
    $carrera = $_POST['carrera'];
    $correo = $_POST['email1'];
    $contrasena =$_POST['password1'];

    // Insertar los datos en la base de datos
    $sql = "INSERT INTO usuarios ( matricula, nombre_c, correo, carrera, contraseña) VALUES (?, ?, ?, ?, ?)";
    $resul = $conn->prepare($sql);
    $resul->execute([ $matricula,$nombre, $correo, $carrera, $contrasena]);
}
?>