<!DOCTYPE html>
<html lang="es">

<?php
include 'includes/header.php';
?>

<?php
include 'lil.php';
?>

<?php
$features = [
    ["title" => "Programas Académicos", "description" => "Descubre nuestros programas innovadores diseñados para el éxito de los estudiantes.", "icon" => "📚"],
    ["title" => "Profesores Expertos", "description" => "Nuestro equipo de educadores altamente calificados está comprometido con tu aprendizaje.", "icon" => "👨‍🏫"],
    ["title" => "Instalaciones Modernas", "description" => "Disfruta de nuestras instalaciones de vanguardia diseñadas para optimizar tu experiencia educativa.", "icon" => "🏫"]
];
?>

<body class="min-h-screen bg-gray-101">
</div>
    <main>
        <div>
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 animate-fade-in-up">
                <div class="text-center">
                    <h1 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
                        ¡Bienvenido a <?php ECHO "CONEC-TES!"; ?>
                    </h1>
                    <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                        Formando líderes del mañana
                    </p>
                    <div class="mt-10 sm:flex sm:justify-center">
                        <div class="rounded-md shadow">
                            <a href="#" class="btn-animate w-full flex items-center justify-center px-8 py-3 border border-transparent text-white text-base font-medium rounded-md bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                                Conoce más
                            </a>
                        </div>
                        <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                            <a href="https://tesoem.edomex.gob.mx/" class="btn-animate w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                Contáctanos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 animate-fade-in">
            <div class="text-center">
                <h2 class="titulo text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Descubre lo que ofrecemos
                </h2>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                    En <?php echo $school_name; ?>, Nos dedicamos a proporcionar una educación de calidad y un ambiente de aprendizaje estimulante.
                </p>
            </div>
            <div class="mt-10">
                <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($features as $feature): ?>
                        <div class="feature-card pt-6">
                            <div class="flow-root bg-white rounded-lg px-6 pb-8">
                                <div class="-mt-6">
                                    <div>
                                        <span class="inline-flex items-center justify-center p-3 bg-indigo-500 rounded-md shadow-lg text-white text-3xl">
                                            <?php echo $feature['icon']; ?>
                                        </span>
                                    </div>
                                    <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight"><?php echo $feature['title']; ?></h3>
                                    <p class="mt-5 text-base text-gray-500">
                                        <?php echo $feature['description']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    // Define the buttons array with their properties
    $buttons = [
        [
            'icon' => 'img/adm.png',
            'text' => 'Ingenería en Administración',
            'url' => 'adm.html'
        ],
        [
            'icon' => 'img/ambiental.png',
            'text' => 'Ingenería Ambiental',
            'url' => 'ambiental.html'
        ],
        [
            'icon' => 'img/auto.png',
            'text' => 'Ingenería en Automotriz',
            'url' => 'auto.html'
        ],
        [
            'icon' => 'img/conta.png',
            'text' => 'Licenciatura en Contaduría Pública',
            'url' => 'conta.html'
        ],
        [
            'icon' => 'img/enreno.png',
            'text' => 'Ingenería en Energías Renovables',
            'url' => 'enreno.html'
        ],
        [
            'icon' => 'img/gastro.png',
            'text' => 'Licenciatura en Gastronomía',
            'url' => 'gastro.html'
        ],
        [
            'icon' => 'img/ind.png',
            'text' => 'Ingenería Industrial',
            'url' => 'ind.html'
        ],
        [
            'icon' => 'img/siscompu.png',
            'text' => 'Ingenería en Sistemas Computacionales',
            'url' => 'siscompu.html'
        ],
        [
            'icon' => 'img/tics.png',
            'text' => 'Ingenería en Tecnologías de la Información y las Comunicaciones',
            'url' => 'tics.html'
        ],
        
    ];
    ?>
    <br>
    <br>
    
    <div class="text-center">
        <h2 class="titulo2">
            ¡Conoce nuestras Instalaciones!
        </h2>
    </div>
    <br>
    <br>
    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
            Áreas Verdes
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Bask.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Figura.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Naturaleza.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/AreaV.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
            Edificios
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala1.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala2.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala3.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
            Salones
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Salon.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala1.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala2.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala3.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
            Talleres Deportivos
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala1.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala2.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala3.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
            Talleres Culturales
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala1.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala2.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala3.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="text-center">
        <h2 class="titulo text-5xl font-extrabold text-gray-900 sm:text-5xl">
         Auditorio
        </h2>
    </div>

    <section class="carousel">
    
      <div class="carousel__container">
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala1.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala2.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <img
            class="carousel-item__img"
            src="img/Instala3.jpg"
            alt="people"
          />
          <div class="carousel-item__details">
            <div class="controls">
              <span class="fas fa-play-circle"></span>
              <span class="fas fa-plus-circle"></span>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php
include 'includes/footer.php';
?>

</html>