<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros | DoubleViStudio - Diseñamos tu vuelo digital</title>

    <meta name="description"
        content="Somos DoubleViStudio, un equipo joven con visión digital. Diseñamos y desarrollamos sitios web con creatividad, funcionalidad y compromiso.">
    <meta name="keywords"
        content="diseño web, DoubleViStudio, desarrollo web El Salvador, páginas web, landing page, paquetes web, Vi Start, Vi Boost, Vi Elite">
    <meta name="author" content="DoubleViStudio">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="Sobre Nosotros | DoubleViStudio - Diseñamos tu vuelo digital" />
    <meta property="og:description"
        content="Somos DoubleViStudio, un equipo joven con visión digital. Diseñamos y desarrollamos sitios web con creatividad, funcionalidad y compromiso." />
    <meta property="og:image" content="https://doublevistudio.com/assets/media/double_isologo_FN.png" />
    <meta property="og:url" content="https://doublevistudio.com/pages/about.php" />
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Sobre Nosotros | Double Vi Studio - Diseñamos tu vuelo digital" />
    <meta name="twitter:description"
        content="Somos DoubleViStudio, un equipo joven con visión digital. Diseñamos y desarrollamos sitios web con creatividad, funcionalidad y compromiso." />
    <meta name="twitter:image" content="https://doublevistudio.com/assets/media/double_isologo_FN.png" />


    <?php include '../includes/head.php' ?>
    <!-- <link rel="icon" type="image/png" href="../assets/media/double_isologo_Ft.png"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/about.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />


</head>

<body>

    <header>
        <h1 style="display: none;">Diseño Web Profesional en El Salvador | DoubleViStudio</h1>
        <?php $currentPage = 'about'; ?>
        <?php include('../includes/navbar.php'); ?>
    </header>

    <div class="main-container">
        <div class="card">
            <div class="loader">
                <p>Nosotros</p>
                <div class="words">
                    <span class="word"></span>
                    <span class="word">diseñamos</span>
                    <span class="word">desarrollamos</span>
                    <span class="word">conectamos</span>
                    <span class="word">optimizamos</span>
                    <span class="word">creamos</span>
                </div>
            </div>
        </div>

        <!-- Nuevas secciones -->
        <div class="info-sections">
            <div class="info-card info-cardPurple">
                <div class="info-header">
                    <i class="bi bi-people-fill" style="color: #F9F9F9"></i>
                    <h2>Sobre Nosotros</h2>
                </div>
                <div class="info-content">
                    <p>En DoubleViStudio somos un equipo de desarrolladores con una visión clara: ayudarte a despegar en el mundo digital. Nos une la pasión por el diseño, el desarrollo web y las buenas ideas. Creamos páginas web funcionales, modernas y fáciles de usar, adaptadas a lo que tu negocio o comunidad necesita.</p>
                    <p>Aunque estamos comenzando, ponemos todo nuestro compromiso, creatividad y conocimientos al servicio de cada cliente, porque creemos que cada proyecto es una oportunidad para crecer juntos.</p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <div class="info-header">
                        <i class="bi bi-heart-fill"></i>
                        <h2>Misión</h2>
                    </div>
                    <div class="info-content">
                        <p>En DoubleViStudio tenemos la misión de brindar soluciones digitales accesibles, modernas y funcionales para comercios, instituciones educativas, iglesias y pequeños negocios. Como estudiantes apasionados por el desarrollo de software, nos enfocamos en crear páginas web que impulsen la presencia en línea de nuestros clientes, combinando creatividad, tecnología y compromiso con cada proyecto.</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-header">
                        <i class="bi bi-eye-fill"></i>
                        <h2>Visión</h2>
                    </div>
                    <div class="info-content">
                        <p>Ser reconocidos como una startup joven y confiable en el ámbito del desarrollo web, destacándonos por la calidad, cercanía y responsabilidad en cada trabajo. Aspiramos a crecer junto a nuestros clientes, convirtiéndonos en un referente para quienes buscan digitalizar sus servicios de forma profesional y asequible.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="RedesSocialesGrid">
            <div class="RedesSociales">
                <div class="icon">
                    <i class="bi bi-instagram"></i>
                </div>
                <strong>Instagram</strong>
                <a target="_blank" href="https://www.instagram.com/double.vi.studio/"><span>Siguenos</span></a>
            </div>

            <div class="RedesSociales">
                <div class="icon">
                    <i class="bi bi-facebook"></i>
                </div>
                <strong>Facebook</strong>
                <a target="_blank" href="https://www.facebook.com/profile.php?id=61576999695320"><span>Siguenos</span></a>
            </div>

            <div class="RedesSociales">
                <div class="icon">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <strong>WhatsApp</strong>
                <a target="_blank" href="https://wa.me/50373400367"><span>Escribenos</span></a>
            </div>

            <div class="RedesSociales">
                <div class="icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <strong>Correo</strong>
                <a href="mailto:soporte@doublevistudio.com"><span>Escríbenos</span></a>
            </div>
            <div class="RedesSociales">
                <div class="icon">
                    <i class="bi bi-tiktok"></i>
                </div>
                <strong>TikTok</strong>
                <a target="_blank" href=""><span>Siguenos</span></a>
            </div>
        </div>
    </div>
    <script src="../assets/js/about.js"></script>
    <script src="../assets/js/navbar.js"></script>

</body>

</html>