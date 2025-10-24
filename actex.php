<!DOCTYPE html>
<html lang="es">
<head>
<?php
include 'includes/header.php';
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividades Extracurriculares</title>
    
    <style>
        @font-face {
            font-family: 'Poppins', sans-serif;
          src: url('path/to/Inter-Regular.woff2') format('woff2'),
               url('path/to/Inter-Regular.woff') format('woff');
          font-weight: 400;
          font-style: normal;
        }

        @font-face {
            font-family: 'Poppins', sans-serif;
          src: url('path/to/Inter-Medium.woff2') format('woff2'),
               url('path/to/Inter-Medium.woff') format('woff');
          font-weight: 500;
          font-style: normal;
        }

        @font-face {
            font-family: 'Poppins', sans-serif;
          src: url('path/to/Inter-SemiBold.woff2') format('woff2'),
               url('path/to/Inter-SemiBold.woff') format('woff');
          font-weight: 600;
          font-style: normal;
        }

        @font-face {
            font-family: 'Poppins', sans-serif;
          src: url('path/to/Inter-Bold.woff2') format('woff2'),
               url('path/to/Inter-Bold.woff') format('woff');
          font-weight: 700;
          font-style: normal;
        }

        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-5xl font-bold text-center text-green-700 mb-8">Actividades Extracurriculares</h1>
        <p class="text-center text-lg mb-12 max-w-2xl mx-auto">Descubre y participa en nuestras emocionantes actividades extracurriculares. Desarrolla tus talentos, haz nuevos amigos y enriquece tu experiencia educativa.</p>
        
        <div class="w-full">
            <div class="grid w-full max-w-md mx-auto grid-cols-2 mb-8">
                <button class="tab-button text-lg py-3 px-4 bg-white text-green-600 border-b-2 border-green-600" data-tab="culturales">Culturales</button>
                <button class="tab-button text-lg py-3 px-4" data-tab="deportivas">Deportivas</button>
            </div>
            
            <?php
            $talleres = [
                'culturales' => [
                    [
                        'nombre' => 'Fotografía',
                        'descripcion' => 'Explora tu creatividad capturando momentos únicos y aprende técnicas esenciales para dominar la fotografía en un taller práctico y dinámico.',
                        'horario' => 'Lunes y Viernes 11:00 a 16:00',
                        'imagen' => 'img/foto.jpeg',
                        'instructor' => 'Ana Rodríguez',
                        'cupo' => 15
                    ],
                    [
                        'nombre' => 'Danza',
                        'descripcion' => 'Descubre la magia del movimiento: explora estilos, mejora tu técnica y vive la danza como nunca antes.',
                        'horario' => 'Lunes y Miercoles 11:00 a 16:00',
                        'imagen' => 'img/danza.jpeg',
                        'instructor' => 'Carlos Mendoza',
                        'cupo' => 20
                    ],
                    [
                        'nombre' => 'Dibujo',
                        'descripcion' => 'Explora tu creatividad y aprende técnicas increíbles de dibujo mientras das vida a tus ideas en un ambiente divertido y dinámico.',
                        'horario' => 'Lunes 11:00 a 12:00, Jueves 16:00 a 18:00',
                        'imagen' => 'img/dibujo.jpeg',
                        'instructor' => 'Laura Gómez',
                        'cupo' => 12
                    ],
                    [
                        'nombre' => 'Música',
                        'descripcion' => 'Explora ritmos, crea canciones y descubre el poder de la música en un espacio divertido y creativo donde tú eres el protagonista.',
                        'horario' => 'Lunes 09:00 a 17:00, Martes y Jueves 12:00 a 17:00',
                        'imagen' => 'img/musica.jpeg',
                        'instructor' => 'Miguel Ángel Pérez',
                        'cupo' => 18
                    ]
                    ],
                    'deportivas' => [
                    [
                        'nombre' => 'Escolta de Bandera y Banda de Guerra',
                        'descripcion' => 'Vive el honor y la disciplina, aprende a portar con orgullo nuestro símbolo patrio y a tocar ritmos marciales que inspiran unión y respeto.',
                        'horario' => 'Lunes, Miercoles y Jueves 12:00 a 15:00',
                        'imagen' => 'img/escolta.jpeg',
                        'instructor' => 'Capitán Roberto Sánchez',
                        'cupo' => 30
                    ],
                    [
                        'nombre' => 'Voleibol',
                        'descripcion' => 'En un taller de voleibol, los estudiantes aprenderán habilidades básicas como pases, saques y remates, mientras se divierten con juegos dinámicos y ejercicios en equipo.',
                        'horario' => 'Martes, Miercoles y Jueves 12:00 a 16:00',
                        'imagen' => 'img/voli.jpeg',
                        'instructor' => 'Patricia Hernández',
                        'cupo' => 24
                    ],
                    [
                        'nombre' => 'Ajedrez',
                        'descripcion' => 'Descubre estrategias, desarrolla tu mente y compite en partidas emocionantes mientras aprendes ajedrez de forma divertida y desafiante.',
                        'horario' => 'Martes, Miercoles y Jueves 12:00 a 16:00',
                        'imagen' => 'img/ajedrez.jpeg',
                        'instructor' => 'Maestro Fernando López',
                        'cupo' => 16
                    ],
                    [
                        'nombre' => 'Entrenamiento y Acondicionamiento Funcional',
                        'descripcion' => 'Descubre cómo mejorar tu fuerza, resistencia y movilidad con ejercicios dinámicos que transforman tu cuerpo y potencian tu rendimiento en el día a día.',
                        'horario' => 'Martes, Miercoles y Jueves 12:00 a 16:00',
                        'imagen' => 'img/acon.jpeg',
                        'instructor' => 'Coach Daniela Martínez',
                        'cupo' => 20
                    ],
                    [
                        'nombre' => 'Basquetbol',
                        'descripcion' => 'Aprende habilidades básicas de baloncesto, mejora tu coordinación, trabaja en equipo y diviértete jugando en un ambiente dinámico y motivador.',
                        'horario' => 'Martes y Miercoles 12:00 a 15:00 Viernes 12:00 a 16:00',
                        'imagen' => 'img/basquet.jpeg',
                        'instructor' => 'Entrenador Javier Ruiz',
                        'cupo' => 22
                    ],
                    [
                        'nombre' => 'Taekwondo',
                        'descripcion' => 'Podrás aprender técnicas de autodefensa, mejorar tu flexibilidad, fuerza y disciplina, mientras te diviertes y te superas en un ambiente dinámico y lleno de energía.',
                        'horario' => 'Martes 12:00 a 17:00 Jueves 13:00 a 18:00',
                        'imagen' => 'img/tae.jpeg',
                        'instructor' => 'Maestro Alejandro Kim',
                        'cupo' => 18
                    ],
                    [
                        'nombre' => 'Futbol',
                        'descripcion' => 'los estudiantes pueden mejorar su técnica, aprender jugadas divertidas, competir en mini partidos y trabajar en equipo, todo mientras disfrutan de un ambiente dinámico y activo.',
                        'horario' => 'Lunes a Viernes 11:00 a 16:00',
                        'imagen' => 'img/fut.jpeg',
                        'instructor' => 'Entrenador Ricardo Campos',
                        'cupo' => 26
                    ]
                ]
            ];

            foreach ($talleres as $categoria => $actividades): ?>
                <div class="tab-content <?php echo $categoria === 'culturales' ? 'active' : ''; ?>" id="<?php echo $categoria; ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <?php foreach ($actividades as $taller): ?>
                            <div class="overflow-hidden hover:shadow-lg transition-shadow duration-300 bg-white rounded-lg">
                                <img src="<?php echo $taller['imagen']; ?>" alt="<?php echo $taller['nombre']; ?>" class="w-full h-48 object-cover">
                                <div class="p-6">
                                    <h3 class="text-2xl font-bold mb-2 text-green-700"><?php echo $taller['nombre']; ?></h3>
                                    <p class="text-sm mb-4 line-clamp-3"><?php echo $taller['descripcion']; ?></p>
                                    <div class="flex items-center mb-2">
                                        <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-sm font-semibold"><?php echo $taller['horario']; ?></p>
                                    </div>
                                    <div class="flex items-center mb-4">
                                        <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        <p class="text-sm">Cupo: <?php echo $taller['cupo']; ?> estudiantes</p>
                                    </div>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div id="modal-content"></div>
            <div class="mt-3 text-center">
                <button id="close-modal" class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabName = button.getAttribute('data-tab');
                
                tabButtons.forEach(btn => btn.classList.remove('bg-white', 'text-green-600', 'border-b-2', 'border-green-600'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                button.classList.add('bg-white', 'text-green-600', 'border-b-2', 'border-green-600');
                document.getElementById(tabName).classList.add('active');
            });
        });

        // Modal functionality
        function showModal(tallerJson) {
            const taller = JSON.parse(tallerJson);
            const modalContent = document.getElementById('modal-content');
            modalContent.innerHTML = `
                <h2 class="text-2xl font-bold mb-2">${taller.nombre}</h2>
                <img src="${taller.imagen}" alt="${taller.nombre}" class="w-full h-48 object-cover mb-4 rounded-md">
                <p class="mb-4">${taller.descripcion}</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-semibold mb-2">Horario</h4>
                        <p class="text-sm">${taller.horario}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-2">Instructor</h4>
                        <p class="text-sm">${taller.instructor}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-2">Cupo</h4>
                        <p class="text-sm">${taller.cupo} estudiantes</p>
                    </div>
                </div>
            `;
            document.getElementById('modal').classList.remove('hidden');
        }

        document.getElementById('close-modal').addEventListener('click', () => {
            document.getElementById('modal').classList.add('hidden');
        });
    </script>
</body>
<?php
include 'includes/footer.php';
?>
</html>

