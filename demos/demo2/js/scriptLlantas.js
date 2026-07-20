function mostrar(id) {
      // Añadir efecto de loading
      const buttons = document.querySelectorAll('.selector button');
      const clickedButton = event.target;
      
      // Remover clases activas
      document.querySelectorAll('.contenido').forEach(div => {
        div.classList.remove('active');
      });
      buttons.forEach(btn => btn.classList.remove('active'));
      
      // Pequeño delay para el efecto
      setTimeout(() => {
        document.getElementById(id).classList.add('active');
        clickedButton.classList.add('active');
      }, 100);
    }

    // Efecto de entrada suave al cargar la página
    window.addEventListener('load', () => {
      document.body.style.opacity = '0';
      document.body.style.transform = 'translateY(20px)';
      document.body.style.transition = 'all 0.6s ease-out';
      
      setTimeout(() => {
        document.body.style.opacity = '1';
        document.body.style.transform = 'translateY(0)';
      }, 100);
    });