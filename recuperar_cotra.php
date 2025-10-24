<?php
include("conexion_db/conexion.php");
$cor_message = "";
$erro_message="";

function generarCodigo() {
    return rand(100000, 999999);
}
  


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['envio'])) {
    $codigo = $_POST['matricula2'];
    $email1 = $_POST['email3'] ;
    

    $stmt = ("SELECT*FROM usuarios WHERE correo = '$email1' and codigo_restauracion = $codigo");
    
    $result =$conn->query($stmt);
    if ($result->num_rows > 0) {
        header("Location: cambio_contra.php"); 
        exit();

    }
else{
    $erro_message = "codigo erroneo/email erroneo";
    $cor_message = "ingresa el codigo";
}

}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action1'])) {
// Obtener los datos del formulario
    $email1 = $_POST['email2'] ;
    $stmt = $conn->prepare("SELECT correo FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $email1);
    $stmt->execute();
    $result = $stmt->get_result();
    
if ($result->num_rows > 0) {
    $codigo = generarCodigo();

    $stmt = $conn->prepare("UPDATE usuarios SET codigo_restauracion = ? WHERE correo = ?");
    $stmt->bind_param("is", $codigo, $email1);
    $stmt->execute();
   
    try {
        // Enviar el código al correo electrónico del usuario
        $direccion = $email1;
        $asunto = "Recuperación de contraseña";
        $mensaje = "Hola ". ",\n\n";
        $mensaje .= "Tu código de recuperación de contraseña es: $codigo\n\n";
        $mensaje .= "Este código expirará en 10 minutos.\n\n";
        $tucorreo = 'From: florvillagomez85@gmail.com';
        
        if(mail($direccion,$asunto,$mensaje,$tucorreo)){
            $cor_message = "ingresa el codigo";
        
        }
        else {
            $erro_message = "Datos erroneos";
           
        
        }
        
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }
 
}
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
    
  <style>
            /* Estilo básico para el pop-up */
            .contra {
                color:#1BC727;
            }
            .popup {
                display: none; /* Inicia oculto */
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
                z-index: 1000;
            }
            .popup-content {
                background-color: white;
                    padding: 20px;
                    margin: 10% auto;
                    width: 300px;
                    border-radius: 10px;
                    text-align: center;
                    }
                    .close-btn {
                    background-color: #c67062;
                    color: white;
                    border: none;
                    padding: 5px 10px;
                    cursor: pointer;
                    border-radius: 5px;
                    }
                    .enviar {
                    background-color: #85f119;
                    color: white;
                    border: none;
                    padding: 5px 10px;
                    cursor: pointer;
                    border-radius: 5px;
                    }
                </style>
                            <?php if ($erro_message): ?>
                                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                    <span class="block sm:inline"><?php echo $erro_message; ?></span>
                                </div>
                            <?php endif; ?>
                    
                    <?php if ($cor_message ): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">
                    <form class="mt-8 space-y-6" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <input type="hidden" name="remember" value="true">
                            <div class="rounded-md shadow-sm -space-y-px">
                           
                                <div>
                                <label for="email-address" class="sr-only">Correo electrónico</label>
                                <input id="email-address" name="email3" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="Correo electrónico">
                                </div>
                                <div>
                                <label for="matricula" class="sr-only"><?php echo $cor_message; ?></label>
                                <input  name="matricula2" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="codigo de verificacion">
                                </div>
                
                            </div>
                            <br>

                        <button class="enviar" name="envio">Enviar</button>
                        </form>
                    </span>
                    </div>
                    <?php endif; ?>
               
<br>
                <!-- Pop-up -->
                <div id="popup" class="popup">
                    <div class="popup-content">
                    <p class="mt-2 text-center text-sm text-gray-600">
                        Ingresa tu correo y matricula para restablecer tu contraseña
                    </p>

                    <form class="mt-8 space-y-6" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <input type="hidden" name="remember" value="true">
                            <div class="rounded-md shadow-sm -space-y-px">

                                <div>
                                <label for="email-address" class="sr-only">Correo electrónico</label>
                                <input id="email-address" name="email2" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="Correo electrónico">
                                </div>
                                
                
                            </div>
                            <br>
                        
    
                        <button class="close-btn" onclick="closePopup()">Cerrar</button>

                        <button class="enviar" name="action1">Enviar</button>
                        </form>
                    </div>
                 
                </div>
</body>
</html>
