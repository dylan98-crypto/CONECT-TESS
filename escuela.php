<!DOCTYPE html>
<html lang="en">

<?php
include 'includes/header.php';
?>

<div class="text-center">
                <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                    Este apartado esta dedicado para que puedas observar las instalaciones que nuestra escuela brinda a sus alumnos.

                </p>
                <br>
            </div>

<?php
include 'lil.php';
?>
<br>
<br>
<br>

<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
  overflow-x: hidden;
}

.carousel {
    right: -300px;  
  width: 100%;
  position: relative;
  -webkit-box-sizing: border-box;
  box-sizing: border-box;
}

.carousel__container {
  white-space: nowrap;
  margin: 70px 0px;
  padding-bottom: 10px;
  display: inline-block;
}

.categories__title {
 color: rgb(77, 55, 102);
  font-size: 28px;
  position: absolute;
  padding-left: 30px;
}

.carousel-item {
  width: 200px;
  height: 250px;
  border-radius: 20px;
  background-color: #95bcd6;
  overflow: hidden;
  margin-right: 10px;
  margin-top: 30px;
  display: inline-block;
  cursor: pointer;
  -webkit-transition: 1000ms all;
  transition: 1000ms all;
  -webkit-transform-origin: center left;
  transform-origin: center left;
  position: relative;
}

.carousel-item:hover ~ .carousel-item {
  -webkit-transform: translate3d(100px, 0, 0);
  transform: translate3d(100px, 0, 0);
}

.carousel__container:hover .carousel-item {
  opacity: .4;
  color:black;
}

.carousel__container:hover .carousel-item:hover {
  -webkit-transform: scale(1.5);
  transform: scale(1.5);
  opacity: 1;
}

.carousel-item__img {
  width: 200px;
  height: 250px;
  -o-object-fit: cover;
  object-fit: cover;
}

.carousel-item__details {
  background: -webkit-gradient(
    linear,
    left bottom,
    left top,
    from(rgba(0, 0, 0, 0.9)),
    to(rgba(0, 0, 0, 0))
  );
  background: linear-gradient(
    to top,
    rgba(0, 0, 0, 0) 0%,
    rgba(0, 0, 0, 0) 100%
  );
  font-size: 10px;
  opacity: 0;
  -webkit-transition: 450ms opacity;
  transition: 450ms opacity;
  padding: 10px;
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
}

.carousel-item__details:hover {
  opacity: 1;
}

.carousel-item__details span {
  /* width: 10px;
  height: 10px; */
  font-size: 0.9rem;
  color: #2ecc71;
  /* background-color: white; */
}

.carousel-item__details .controls {
  padding-top: 180px;
}

.carousel-item__details .carousel-item__details--title,
.carousel-item__details--subtitle {
  color: #fff;
  margin: 5px 0;
}
</style>
<body>
  

    <div class="text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
            Areas Verdes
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
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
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
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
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
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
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
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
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
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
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
    </body>
<?php
include 'includes/footer.php';
?>
</html>