<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced PHP Image Carousel</title>
    <style>
        .carousel-container {
            height: 450px;
            position: relative;
            margin: auto;
            overflow: hidden;
        }
        .carousel-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        .carousel-slide.active {
            opacity: 1;
        }
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .prev, .next {
            cursor: pointer;
            position: absolute;
            top: 50%;
            width: auto;
            padding: 16px;
            margin-top: -22px;
            color: white;
            font-weight: bold;
            font-size: 24px;
            transition: 0.6s ease;
            border-radius: 0 3px 3px 0;
            user-select: none;
            background-color: rgba(0,0,0,0.8);
            z-index: 2;
        }
        .next {
            right: 0;
            border-radius: 3px 0 0 3px;
        }
        .prev:hover, .next:hover {
            background-color: rgba(0,0,0,1);
        }
        .dot-container {
            opacity: 0;
        }
        .dot {
            cursor: pointer;
            height: 15px;
            width: 15px;
            margin: 0 5px;
            background-color: #bbb;
            border-radius: 50%;
            display: inline-block;
            transition: background-color 0.6s ease;
        }
        .active-dot, .dot:hover {
            background-color: #717171;
        }
    </style>
</head>
<body>
    <div class="carousel-container">
        <?php
        $images = [
            "img/Entada.jpg",
            "img/Fut.jpg",
            "img/Naturaleza1.jpg"
        ];

        foreach ($images as $index => $image) {
            $activeClass = $index === 0 ? ' active' : '';
            echo "<div class='carousel-slide$activeClass'>";
            echo "<img src='$image' alt='Image " . ($index + 1) . "'>";
            echo "</div>";
        }
        ?>
        <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
        <a class="next" onclick="changeSlide(1)">&#10095;</a>
    </div>

    <div class="dot-container">
        <?php
        foreach ($images as $index => $image) {
            echo "<span class='dot' onclick='currentSlide(" . ($index + 1) . ")'></span>";
        }
        ?>
    </div>

    <script>
        let slideIndex = 1;
        let slideInterval;
        showSlides(slideIndex);
        startAutoSlide();

        function changeSlide(n) {
            showSlides(slideIndex += n);
            resetAutoSlide();
        }

        function currentSlide(n) {
            showSlides(slideIndex = n);
            resetAutoSlide();
        }

        function showSlides(n) {
            let i;
            let slides = document.getElementsByClassName("carousel-slide");
            let dots = document.getElementsByClassName("dot");
            if (n > slides.length) {slideIndex = 1}
            if (n < 1) {slideIndex = slides.length}
            for (i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
                dots[i].classList.remove("active-dot");
            }
            slides[slideIndex-1].classList.add("active");
            dots[slideIndex-1].classList.add("active-dot");
        }

        function startAutoSlide() {
            slideInterval = setInterval(() => {
                changeSlide(1);
            }, 5000); // Change slide every 5 seconds
        }

        function resetAutoSlide() {
            clearInterval(slideInterval);
            startAutoSlide();
        }
    </script>
</body>
</html>
