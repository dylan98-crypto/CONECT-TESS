<?php
session_start();

$servidor = "localhost"; // o "127.0.0.1"
$usuario = "root";
$contraseña = "";
$base_de_datos = "conectes";


// Crear la conexión
$conn = new mysqli($servidor, $usuario, $contraseña, $base_de_datos);

// Comprobar la conexión
if ($conn->connect_error) {
    die("La conexión ha fallado: " . $conn->connect_error);
}

$user_name = 'Donovan Josue'; 
$sql = "SELECT c.name AS course_name, uc.progress 
        FROM courses c
        INNER JOIN user_courses uc ON c.id = uc.course_id
        WHERE usuarios_matricula = '$user_name'"; 

$result = $conn->query($sql);

$courses = [];

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $courses[] = [
      'name' => $row['course_name'],
      'progress' => $row['progress'],
    ];
  }
} else {
  echo "No courses found for user: " . $user_name;
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TESOEM</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .btn-animate {
            transition: all 0.3s ease;
        }
        .btn-animate:hover {
            transform: all 0.3s cubic-bezier(0.31, 1.02, 0.15, 1.71);
            background-color:#4CAF50
        }
        .gradient-bg {
            background: linear-gradient(135deg, #4CAF50 0%, #4CAF50 100%);
        }
        .card-animate {
            transition: all 0.3s ease;
        }
        .card-animate:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .bg-indigo-600 {
            background-color: rgba(27, 199, 39, 1);
}

:root {
            --menu-bg-color: #4CAF50;
            --menu-text-color: #FFFFFF;
            --menu-hover-color: #45a049;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        .hamburger-menu {
            display: inline-block;
            cursor: pointer;
            padding: 15px;
            z-index: 100;
            position: fixed;
            top: 10px;
            left: 10px;
        }

        .hamburger-box {
            width: 30px;
            height: 24px;
            display: inline-block;
            position: relative;
        }

        .hamburger-inner {
            width: 30px;
            height: 3px;
            background-color: var(--menu-bg-color);
            position: absolute;
            transition-property: transform;
            transition-duration: 0.3s;
            transition-timing-function: ease;
        }
        .hamburger-inner::after {
            content: "";
            display: block;
            width: 30px;
            height: 3px;
            background-color: var(--menu-bg-color);
            position: absolute;
            transition-property: transform;
            transition-duration: 0.3s;
            transition-timing-function: ease;
        }
        .hamburger-inner::before {
            content: "";
            display: block;
            width: 30px;
            height: 3px;
            background-color: var(--menu-bg-color);
            position: absolute;
            transition-property: transform;
            transition-duration: 0.3s;
            transition-timing-function: ease;
        }


        .hamburger-inner::before {
            top: -10px;
        }

        .hamburger-inner::after {
            bottom: -10px;
        }

        .hamburger-menu.active .hamburger-inner {
            transform: rotate(45deg);
            background-color: #fff;
        }

        .hamburger-menu.active .hamburger-inner::before {
            transform: rotate(-90deg) translate(-10px, 0);
            background-color: #fff;
        }

        .hamburger-menu.active .hamburger-inner::after {
            transform: rotate(-90deg) translate(10px, 0);
            background-color: #fff;
        }

        .menu-items {
            position: fixed;
            top: 0;
            left: -300px;
            height: 100vh;
            background-color: var(--menu-bg-color);
            padding-top: 60px;
            transition: left 0.3s ease-in-out;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .menu-items.active {
            left: 0;
        }

        .menu-items a {
            display: block;
            padding: 15px 25px;
            color: var(--menu-text-color);
            text-decoration: none;
            font-size: 17px;
            transition: background-color 0.3s ease;
        }

        .menu-items a:hover {
            background-color: var(--menu-hover-color);
        }
    </style>
</head>
<body class="bg-gray-100">
    

    <div class="hamburger-menu" onclick="toggleMenu()">
        <div class="hamburger-box">
            <div class="hamburger-inner"></div>
        </div>
    </div>

    <nav class="menu-items">
        <a href="loli.php">Calificaciones</a>
        <a href="loli1.php">Horario</a>
        <a href="loli2.php">Calendario</a>
    </nav>

    <script>
        function toggleMenu() {
            document.querySelector('.hamburger-menu').classList.toggle('active');
            document.querySelector('.menu-items').classList.toggle('active');
        }

        // Cerrar el menú al hacer clic fuera de él
        document.addEventListener('click', function(e) {
            const hamburgerMenu = document.querySelector('.hamburger-menu');
            const menuItems = document.querySelector('.menu-items');
            if (!hamburgerMenu.contains(e.target) && !menuItems.contains(e.target)) {
                hamburgerMenu.classList.remove('active');
                menuItems.classList.remove('active');
            }
        });
    </script>
    <nav class="bg-white shadow-md">  
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <img src="img/tesoicon.jpg" alt="Logo <?php echo $school_name; ?>" class="h-12 w-auto">
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="text-gray-700 mr-4">Bienvenido, <?php echo $user_name; ?></span>
                    <button onclick="location.href='index.php'" class="btn-animate bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        Cerrar Sesión
                    </button>
                </div>
            </div>
        </div>
    </nav>

    
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
                <center> <h1 class="text-3xl font-bold text-gray-900 mb-6">Calificaciones</h1> </center>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white overflow-hidden shadow rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <div class="space-y-4">
                                    <?php foreach ($courses as $course): ?>
                                        <div class="card-animate bg-gray-50 p-4 rounded-md">
                                            <h3 class="font-medium text-gray-900"><?php echo $course['name']; ?></h3>
                                                <div class="mt-2 w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: <?php echo $course['progress']; ?>%"></div>
                                                    </div>
                                                    <p class="mt-1 text-sm text-gray-600">Calificación: <?php echo $course['progress']; ?></p>
                                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                       
                    </div>
                    
                </div>
                
            </div>
            
        </main>
    

    <footer class="bg-white shadow mt-8">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-500 text-sm">
                2024 TESOEM. Todos los derechos reservados.
            </p>
        </div>
    </footer>

    <script>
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

            // Animación para las tarjetas de cursos
            const cards = document.querySelectorAll('.card-animate');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-5px)';
                    card.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                    card.style.boxShadow = 'none';
                });
            });
        });
    </script>
</body>