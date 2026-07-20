<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DoubleViStudio</title>
  <link rel="icon" type="image/png" href="Imagenes/double_isologo_Ft.png" />
  <link rel="stylesheet" href="css/style.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
  <link rel="icon" type="image/png" href="../../../assets/media/double_isologo_Ft.png">
</head>

<body>
  <div class="particles">
    <?php for ($i = 0; $i < 6; $i++): ?>
      <div class="particle"></div>
    <?php endfor; ?>
  </div>

  <div class="cursor"></div>
  <div class="cursor-follower"></div>

  <header class="header">
    <a href="#" class="logo">El PACÍFICO</a>
    <nav class="navbar">
      <a href="#">Inicio</a>
      <a href="views/about.php">Servicios</a>
      <a href="views/catalogo.php">Catálogo</a>
    </nav>
  </header>