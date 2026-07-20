<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Llantas - El Pacífico</title>
  <link rel="icon" type="image/png" href="../../../assets/media/double_isologo_Ft.png">

  <!-- CSS exclusivo para esta vista -->
  <link rel="stylesheet" href="../css/styleLlantas.css">
</head>

<body>

  <div class="container">
    <header>
      <h1>Llantas El Pacífico</h1>
      <p class="subtitle">Tu mejor opción en llantas de calidad</p>
    </header>

    <div class="btn-volver-container">
      <a href="../views/catalogo.php" class="btn-volver">⬅ Volver al catálogo</a>
    </div>

    <div class="selector">
      <button onclick="mostrar('nuevas')" class="active">Llantas Nuevas</button>
      <button onclick="mostrar('usadas')">Llantas Usadas</button>
      <button onclick="mostrar('motos')">Llantas para Motos</button>
    </div>

    <div id="nuevas" class="contenido active">
      <img src="../img/linglong.webp" alt="Llantas nuevas Linglong">
      <table>
        <tr>
          <th>Serie</th>
          <th>Precio Unitario</th>
        </tr>
        <tr>
          <td class="serie">165 / 65 / R13</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">175 / 70 / R13</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">165 / 65 / R14</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">185 / 65 / R14</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">195 / 65 / R15</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">185 / R15</td>
          <td>Consultar</td>
        </tr>
        <tr>
          <td class="serie">205 / 55 / R16</td>
          <td>Consultar</td>
        </tr>
      </table>
    </div>

    <div id="usadas" class="contenido">
      <h2>Llantas Usadas de Calidad</h2>
      <table>
        <tr>
          <td><img src="../img/1758014.webp" class="modelo-img" alt="175/80 R14"><br><span class="serie">175 / 80 R14</span></td>
          <td><img src="../img/1656514.webp" class="modelo-img" alt="165/65 R14"><br><span class="serie">165 / 65 R14</span></td>
          <td><img src="../img/195.jpg" class="modelo-img" alt="195/75 R14"><br><span class="serie">195 / 75 R14</span></td>
        </tr>
      </table>

      <table style="margin-top: 40px;">
        <tr>
          <th>Series Disponibles</th>
        </tr>
        <?php
        $series = [
          "215-55-17",
          "215-45-17",
          "205-45-17",
          "215-50-17",
          "225-65-16",
          "225-65-17",
          "215-65-15",
          "235-55-17",
          "265-65-17",
          "195-65-15",
          "195-50-15",
          "185-65-15",
          "195-55-15",
          "185-60-15",
          "205-55-16",
          "215-60-16",
          "225-60-16",
          "195-50-16",
          "225-45-18",
          "225-55-18",
          "195-80-14",
          "235-75-15",
          "205-50-15"
        ];
        foreach ($series as $s) {
          echo "<tr><td class='serie'>{$s}</td></tr>";
        }
        ?>
      </table>
    </div>

    <div id="motos" class="contenido">
      <h2>Llantas para Motocicletas</h2>
      <table>
        <tr>
          <th>Marca</th>
          <th>Serie</th>
          <th>Precio</th>
        </tr>
        <?php
        $motos = [
          ["DUNLOP", "90 / 90 / 18"],
          ["DUNLOP", "100 / 80 / 17"],
          ["DUNLOP", "110 / 90 / 16"],
          ["DUNLOP", "140 / 70 / 17"],
          ["BLACKSTONE", "410 / 18"],
          ["BLACKSTONE", "90 / 90 / 18"],
          ["BLACKSTONE", "90 / 90 / 19"],
          ["YUNIKCO", "275 / 18"],
          ["YUNIKCO", "110 / 70 / 17"],
          ["YUNIKCO", "100 / 80 / 17"],
          ["YUNIKCO", "410 / 18"],
          ["YUNIKCO", "130 / 70 / 17"],
          ["D-MAX", "275 / 17"]
        ];
        foreach ($motos as $m) {
          echo "<tr><td><span class='marca'>{$m[0]}</span></td><td class='serie'>{$m[1]}</td><td>Consultar</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <script src="../js/scriptLlantas.js"></script>
</body>

</html>