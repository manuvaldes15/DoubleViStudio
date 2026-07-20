<script>
     const cursor = document.querySelector('.cursor');
    const cursorFollower = document.querySelector('.cursor-follower');

    document.addEventListener('mousemove', (e) => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
        
        setTimeout(() => {
            cursorFollower.style.left = e.clientX + 'px';
            cursorFollower.style.top = e.clientY + 'px';
        }, 50);
    });

    const hoverElements = document.querySelectorAll('a, button, .btn-box a');
    hoverElements.forEach(element => {
        element.addEventListener('mouseenter', () => {
            cursor.classList.add('hover');
        });
        element.addEventListener('mouseleave', () => {
            cursor.classList.remove('hover');
        });
    });

    window.addEventListener('scroll', () => {
        const header = document.querySelector('.header');
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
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
</script>