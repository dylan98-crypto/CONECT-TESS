<?php include("conexion_db/conexion.php");

$errose_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cotra'])) {
    // Obtener los datos del formulario
    $mat9 = $_POST['matricula9'] ;
    $passwor5 = $_POST['password9'];

    

    $sql = "SELECT * FROM usuarios WHERE matricula ='$mat9'";
    
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $sq ="UPDATE usuarios SET contraseña = '$passwor5' WHERE matricula = '$mat9' ";
        $result = $conn->query($sq);
        header("Location: login.php"); 
        exit();

    } 
  else {
    // Login incorrecto
    $errose_message = "Datos erroneos";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup Automático</title>
    <style>
        /* Estilo del popup */
        #popup {
           
        
            display: none;  /* El popup está oculto por defecto */
            position: fixed;
            top: 10%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 20px;
            color: black;
            background-color: white;
            margin: 10% auto;
            width: 300px;
            border-radius: 10px;
            text-align: center;
            z-index: 1000; /* Asegura que el popup esté por encima de otros elementos */
        }
        
        /* Fondo semitransparente para cubrir el resto de la página */
        #popup-background {
            display: none;  /* El fondo también está oculto por defecto */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6); /* Fondo oscuro */
            z-index: 999; /* Asegura que el fondo esté detrás del popup */
        }
        .enviar {
            background-color: #85f119;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .close-btn {
            position: fixed;
            top: 5px; /* Distancia desde la parte superior */
            left: 240px; /* Distancia desde el borde izquierdo */
            color: #c67062;
            
            
        }
    </style>
</head>
<body>
    <!-- Fondo semitransparente -->
    <div id="popup-background"></div>
    

    <!-- Popup -->
    <div id="popup">
    <p class="mt-2 text-center text-sm text-gray-600">
        Por seguridad cambie su contraseña
    </p>
    
    <form class="mt-8 space-y-6" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <input type="hidden" name="remember" value="true">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="matricula" class="sr-only">matricula</label>
                    <input  name="matricula9" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="matricula">
                </div>
                
                <div>
                    <label for="password" class="sr-only">Contraseña Nueva</label>
                    <input id="password" name="password9" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="Contraseña max 10 digitos">
                </div>
            </div>
        
            <button class="enviar" name="cotra">Enviar</button>
        </form>
       
       

        
    </div>

    <script>
        // Función para mostrar el popup
        function showPopup() {
            document.getElementById("popup").style.display = "block";
            document.getElementById("popup-background").style.display = "block";
        }


        // Mostrar el popup automáticamente al cargar la página
        window.onload = function() {
            showPopup();
        };
    </script>

</body>
</html>
