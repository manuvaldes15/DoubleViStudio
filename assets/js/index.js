// Optimización de rendimiento
document.addEventListener('DOMContentLoaded', function() {
  // Precarga la página destino
  const link = document.createElement('link');
  link.rel = 'prefetch';
  link.href = "../../pages/home.php";
  document.head.appendChild(link);

  // Redirigir después de las animaciones extendidas
  setTimeout(() => {
    window.location.href = "../../pages/home.php";
  }, 9000);
});

// Función para el botón home
function goHome() {
  window.location.href = "inicio.html";
}

// Prevenir scroll durante el splash extendido
document.body.style.overflow = 'hidden';
setTimeout(() => {
  document.body.style.overflow = 'auto';
}, 7500);

// Optimización para dispositivos móviles
if ('ontouchstart' in window) {
  document.body.classList.add('touch-device');
}

// Manejo de orientación
window.addEventListener('orientationchange', function() {
  setTimeout(() => {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
  }, 100);
});

// Establecer altura viewport inicial
const vh = window.innerHeight * 0.01;
document.documentElement.style.setProperty('--vh', `${vh}px`);