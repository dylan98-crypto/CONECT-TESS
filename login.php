<?php
include "metodo_log.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo $school_name; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .btn-animate {
            transition: all 0.3s cubic-bezier(0.31, 1.02, 0.15, 1.71);
            background-color:#1BC727
        }
        .btn-animate:hover {
            transform: all 0.3s cubic-bezier(0.31, 1.02, 0.15, 1.71);
            background-color:#1BC727
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .colortex {
            color:#1BC727
        }

        .border-indigo-500{
            color:#1BC727
        }

    </style>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
<div class="max-w-md w-full space-y-8 p-8 bg-white rounded-xl shadow-2xl">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Iniciar Sesión en <?php echo $school_name; ?>
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Accede a tu cuenta para ver tus cursos y calificaciones
            </p>
        </div>
        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>
        
        <form class="mt-8 space-y-6" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <input type="hidden" name="remember" value="true">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="matricula" class="sr-only">Matricula</label>
                    <input id="matricula" name="matricula" type="matricula" autocomplete="matricula" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="matricula">
                </div>
                <div>
                    <label for="password" class="sr-only">Contraseña</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:z-10 sm:text-sm" placeholder="Contraseña">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900">
                        Recordarme
                    </label>
                </div>
               
            <div>
                <button  type="submit" name="action" class="btn-animate group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Iniciar Sesión
                </button>
            </div> 
        </form>
    </div>
    <div class="text-sm">
            <?php include("recuperar_cotra.php");?>
            <a onclick="showPopup()" class="contra">olvide mi contraseña</a>    
    </div>
    <script>

         // Función para mostrar el pop-up
        function showPopup() {
                document.getElementById("popup").style.display = "block";
         }

        // Función para cerrar el pop-up
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
        document.addEventListener('DOMContentLoaded', function() {
            // Animación para los botones
            const buttons = document.querySelectorAll('.btn-animate');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', () => {
                    button.style.transform = 'translateY(-3px)';
                    button.style.boxShadow = '0 4px 6px rgba(50, 50, 93, 0.11), 0 1px 3px rgba(0, 0, 0, 0.08)';
                });
                button.addEventListener('mouseleave', () => {
                    button.style.transform = 'translateY(0)';
                    button.style.boxShadow = 'none';
                });
            });
        });
    </script>
</body>
</html>