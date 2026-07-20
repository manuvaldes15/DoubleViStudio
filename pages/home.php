<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#000">
  <meta name="description"
    content="Conoce nuestra propuesta digital: diseño moderno, animaciones y experiencias web memorables para marcas y negocios.">
  <meta name="keywords"
    content="diseño web, DoubleViStudio, desarrollo web El Salvador, páginas web, landing page, paquetes web, Vi Start, Vi Boost, Vi Elite">
  <meta name="author" content="DoubleViStudio">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="Inicio | DoubleViStudio - Diseño Web Profesional" />
  <meta property="og:description"
    content="Conoce nuestra propuesta digital: diseño moderno, animaciones y experiencias web memorables para marcas y negocios." />
  <meta property="og:image" content="https://doublevistudio.com/assets/media/double_isologo_FN.png" />
  <meta property="og:url" content="https://doublevistudio.com/pages/home.php" />
  <meta property="og:type" content="website" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Inicio | DoubleViStudio - Diseño Web Profesional" />
  <meta name="twitter:description"
    content="Conoce nuestra propuesta digital: diseño moderno, animaciones y experiencias web memorables para marcas y negocios." />
  <meta name="twitter:image" content="https://doublevistudio.com/assets/media/double_isologo_FN.png" />

  <?php include '../includes/head.php' ?>

  <!-- <link rel="icon" type="image/png" href="../assets/media/double_isologo_Ft.png"> -->
  <link rel="stylesheet" href="../assets/css/style.css" />
  <link rel="stylesheet" href="../assets/css/home.css" />
  <link rel="stylesheet" href="../assets/css/navbar.css" />

  <title>Inicio | DoubleViStudio - Diseño Web Profesional</title>
</head>

<body>

  <header>
    <h1 style="display: none;">Diseño Web Profesional en El Salvador | DoubleViStudio</h1>
    <?php $currentPage = 'home'; ?>
    <?php include('../includes/navbar.php'); ?>
  </header>
  <!--Carrusel-->
  <main class="carrusel">
    <!--Lista de todas las cosas que veremos por slide-->
    <section class="lista">

      <div class="item active">
        <img src="../assets/media/laptop.webp" alt="Laptop">
        <div class="contenedor">
          <div class="autor">DoubleViStudio</div>
          <div class="titulo">Vuelo Digital</div>
          <h2 class="tema">VI START</h2>
          <p class="des" style="font-size: 14px;">
            Comienza con fuerza. El paquete Vi Start está diseñado especialmente para emprendedores, marcas personales y
            pequeñas empresas que desean tener presencia en línea sin complicaciones.
          </p>
          <div class="botones">
            <a href="packages.php?paquete=start" class="btn">VER MÁS</a>
          </div>
        </div>
      </div>

      <div class="item">
        <img src="../assets/media/teclado.webp" alt="Teclado" loading="lazy" decoding="async" />
        <div class="contenedor">
          <div class="autor">DoubleViStudio</div>
          <div class="titulo">Imagen Profesional</div>
          <h2 class="tema">VI BOOST</h2>
          <p class="des" style="font-size: 14px;">
            Da el siguiente paso en tu presencia digital. Vi Boost es el paquete perfecto para empresas que desean más
            estructura, más impacto y más conexión con sus clientes.
          </p>
          <div class="botones">
            <a href="packages.php?paquete=boost" class="btn">VER MÁS</a>
          </div>
        </div>
      </div>

      <div class="item">
        <img src="../assets/media/mujer.webp" alt="Programadora" loading="lazy" decoding="async" />
        <div class="contenedor">
          <div class="autor">DoubleViStudio</div>
          <div class="titulo">Aventura ilimitada</div>
          <h2 class="tema">VI ELITE</h2>
          <p class="des" style="font-size: 14px;">
            La excelencia no es un lujo, es una decisión. El paquete Vi Elite es una experiencia completa, creada para
            marcas que exigen lo mejor.
          </p>
          <div class="botones">
            <a href="packages.php?paquete=elite" class="btn">VER MÁS</a>
          </div>
        </div>
      </div>
    </section>

    <section class="thumbnail">

      <div class="item">
        <img src="../assets/media/laptop.webp" alt="" loading="lazy" decoding="async" />
        <div class="contenedor">
          <div class="titulo">
            VI START
          </div>
          <div class="des">
            Tu primer paso al mundo digital
          </div>
        </div>
      </div>
      <div class="item">
        <img src="../assets/media/teclado.webp" alt="" loading="lazy" decoding="async" />
        <div class=" contenedor">
          <div class="titulo">
            VI BOOST
          </div>
          <div class="des">
            Para empresas en crecimiento
          </div>
        </div>
      </div>
      <div class="item">
        <img src="../assets/media/mujer.webp" alt="" loading="lazy" decoding="async" />
        <div class="contenedor">
          <div class="titulo">
            VI ELITE
          </div>
          <div class="des">
            Una experiencia web sin límites
          </div>
        </div>
      </div>

    </section>

    <div class="flechas">
      <button id="prev">
        < </button>
          <button id="next"> > </button>
    </div>

    <div class="time"></div>
  </main>


  <script src="../assets/js/home.js"></script>
  <script src="../assets/js/navbar.js"></script>
</body>

</html>