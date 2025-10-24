<!DOCTYPE html>
<html lang="es">
<?php
include 'includes/header.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directivos TESOEM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #006a00;
            --secondary-color: #9cf59c;
            --text-color: #333;
            --card-bg: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            flex-direction: column;
            align-items: center;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            width: 100%;
            padding: 20px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 10px 20px #7fc954;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgb(201 64 64);
        }

        .card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 4px solid var(--primary-color);
            transition: transform 0.3s ease;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        h1 {
            text-align: center;
            color: #006a00;
            font-size: 2.5rem;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        h2 {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        p {
            color: var(--text-color);
            margin: 5px 0;
            font-size: 0.9rem;
        }

        .cargo {
            font-weight: 600;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
   <br>
   <br> <h1 class="text-5xl font-bold text-center text-green-700 mb-8">Conoce a nuestros directivos</h1>
    <center><div class="container">
        <?php
        $personas = [
            ['nombre' => 'Jose Israel Campero', 'cargo' => 'Director General', 'profesion' => 'Administración Estratégica','imagen'=>'Director.jpeg'],
            ['nombre' => 'Miguel Angel Morua', 'cargo' => 'Subdirector General','profesion' => 'Doctor en Ingeniería Química', 'imagen'=> 'Subdirector.jpeg'],
            ['nombre' => 'Miguel Angel Lucio', 'cargo' => 'Jefe de la División Industrial', 'profesion' => 'M.C.I.E', 'imagen'=>'PERFIL.jpeg'],
            ['nombre' => 'Juan Carlos Corona', 'cargo' => 'Jefe de la División de Sistemas Automotrices', 'profesion' => 'Doctor en Ciencias en Ingeniería Mecánica','imagen'=>'PERFIL.jpeg'],
            ['nombre' => 'Teresita de Jesus Altamirano', 'cargo' => 'Jefa de la División de Contaduría Pública', 'profesion' => 'Contador','imagen'=>'PERFIL.jpeg'],
            ['nombre' => 'Cirilo Martinez Liga', 'cargo' => 'Jefe de la División de Ingeniería en Sistemas', 'profesion' => 'Ingeniero en Sistemas Computacionales','imagen'=>'JSIS.jpeg'],
            ['nombre' => 'Maria del Carmen Araiza', 'cargo' => 'Jefa de la División de Ingeniería Ambiental', 'profesion' => 'Maestra en Ingeniería', 'imagen'=>'PERFIL.jpeg'],
            ['nombre' => 'Beatriz Alcantara Velazquez', 'cargo' => 'Jefa de la División de la Licenciatura en Gastronomía', 'profesion' => 'Maestra en Administración','imagen'=>'PERFIL.jpeg'],
            ['nombre' => 'Blanca Ines Valencia', 'cargo' => 'Jefa de la División de Ingeniería en Tecnologías de la Información y Comunicaciones', 'profesion' => 'Ingeniera en TICS','imagen'=>'JTICS.jpeg'],
            ['nombre' => 'Ramon Eduardo Martinez', 'cargo' => 'Jefe de la División de Ingeniería de Energías Renovables', 'profesion' => 'Maestro','imagen'=>'JREN.jpeg'],
            ['nombre' => 'Jaime Silva Juarez', 'cargo' => 'Jefe de la División de Ingeniería en Administración', 'profesion' => 'Contador','imagen'=>'PERFIL.jpeg']
        ];

        foreach ($personas as $persona) {
            echo "<div class='card'>";
            echo "<center><img src='{$persona['imagen']}' alt='Foto de {$persona['nombre']}' loading='lazy'></center>";
            echo "<h2>{$persona['nombre']}</h2>";
            echo "<p class='cargo'>{$persona['cargo']}</p>";
            echo "<p>{$persona['profesion']}</p>";
            echo "</div>";
        }
        ?>
    </div>
</center>
</body>
<?php
include 'includes/footer.php';
?>
</html>


