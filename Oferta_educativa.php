<!DOCTYPE html>
<html lang="en">
<head>
<?php
include 'includes/header.php';
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Botones</title>
    <style>
        .nav-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap;
            
        }

        .nav-button {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            width: 200px;
            height: 200px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 20px 4px 8px rgba(0, 0, 0, 0.2); /* Opcional: añade una sombra */
            position: relative;
            overflow: hidden;
        }

        .nav-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background-color: #75b83b;
        }

        .nav-button:hover .icon-container img {
            filter: brightness(0) invert(1);
        }

        .nav-button:hover .button-text {
            color: white;
        }

        .icon-container {
            width: 120px;
            height: 120px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-container img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            transition: all 0.3s ease;
        }

        .button-text {
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            text-align: center;
            color: #15440f;
            transition: color 0.3s ease;
            margin-top: auto;
        }
        

        /* Ripple effect */
        .nav-button::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            background-image: radial-gradient(circle, #fff 10%, transparent 10.01%);
            background-repeat: no-repeat;
            background-position: 50%;
            transform: scale(10, 10);
            opacity: 0;
            transition: transform .5s, opacity 1s;
        }

        .nav-button:active::after {
            transform: scale(0, 0);
            opacity: .3;
            transition: 0s;
        }
    </style>
</head>
<body>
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
    <div class="nav-container">
        <?php foreach ($buttons as $button): ?>
            <button class="nav-button" 
                    onclick="window.location.href='<?php echo htmlspecialchars($button['url']); ?>'">
                <div class="icon-container">
                    <img src="<?php echo htmlspecialchars($button['icon']); ?>" 
                         alt="<?php echo htmlspecialchars($button['text']); ?>"
                         class="button-icon">
                </div>
                <span class="button-text"><?php echo htmlspecialchars($button['text']); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    <script>
        // Add ripple effect to buttons
        document.querySelectorAll('.nav-button').forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = button.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const circle = document.createElement('div');
                circle.style.left = x + 'px';
                circle.style.top = y + 'px';

                this.appendChild(circle);

                setTimeout(() => circle.remove(), 500);
            });
        });
    </script>
</body>
<?php
include 'includes/footer.php';
?>
</html>
