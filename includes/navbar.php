<nav class="navbar" id="navbar">
  <div class="nav-container">
    <a href="../pages/home.php" class="nav-logo">Double<span class="vi">Vi</span>Studio</a>
    <ul class="nav-menu" id="nav-menu">
      <li class="nav-item">
        <a href="../pages/home.php" class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>">Inicio</a>
      </li>
      <li class="nav-item">
        <a href="../pages/packages.php" class="nav-link <?= $currentPage === 'packages' ? 'active' : '' ?>">Paquetes</a>
      </li>
      <li class="nav-item">
        <a href="../pages/about.php" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">Nosotros</a>
      </li>
    </ul>
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</nav>