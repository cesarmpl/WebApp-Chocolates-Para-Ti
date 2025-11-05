<?php
session_start();
include 'bd.php'; // o require 'conexion.php';
include 'proteger.php';
// consulta a la base
$statement = $pdo->query("SELECT * FROM Producto");
$productos = $statement->fetchAll();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chocolates Para Ti - Dulzura Artesanal</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.chocolatesparati.net/wp-content/themes/masterbip/inc/favicon/favicon-32x32.png">
    <script src="https://kit.fontawesome.com/b8acfdf6d0.js" crossorigin="anonymous"></script>
</head>
<body>
     
    <!-- Header -->
    <header>
        <nav>
            <!-- Si es admin, muestra el botón de menú -->
             <div class="nav-left">
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <i class="fas fa-bars menu-btn" id="menuToggle"></i>
                    <?php endif; ?>
                <div class="logo"> 
                    <img src="/images/paratilogo.png" alt="logoparati" style="width:100px;">
                <p>Chocolates Para Ti</p>
                </div>
            </div>
            <ul class="nav-links">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#nosotros">Nosotros</a></li>
                <li><a href="#productos">Productos</a></li>
                <li><a href="#galeria">Galería</a></li>
                <li><a href="#contacto">Contacto</a></li>
                <li><a href="cerrar.php">
                    <i class="fa-regular fa-circle-user fa-2x" style="color: #744016;"></i>
                </a></li>
            </ul>
        </nav>
    </header>
    <!-- ✅ Sidebar visible solo para ADMIN -->
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <div id="sidebar" class="sidebar">
            <a href="form-insertar.php"><i class="fa-solid fa-cart-plus" style="color: #fcfcfcff;"></i>    Añadir Nuevo Producto</a>
            <a href="manage-products.php"><i class="fa-solid fa-dolly" style="color: #ffffff;"></i>    Gestionar Productos</a>
            <a href="manage-users.php"><i class="fa-solid fa-users-gear" style="color: #ffffff;"></i>    Gestionar Usuarios</a>
        </div>
    <?php endif; ?>
     

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        <div class="chocolate-float"></div>
        
        <div class="hero-content">
            <h1>Chocolates Para Ti</h1>
            <p>Donde cada bocado es una experiencia inolvidable</p>
            <a href="#productos" class="cta-button">Descubre Nuestros Chocolates</a>
        </div>
    </section>

    <!-- Sobre Nosotros -->
    <section class="about" id="nosotros">
        <div class="about-container">
            <div class="about-image"></div>
            <div class="about-text">
                <h2>Nuestra Pasión por el Chocolate</h2>
                <p>Desde 1995, Chocolates Para Ti ha sido sinónimo de excelencia y tradición en la elaboración de chocolates artesanales. Cada pieza es creada con amor y dedicación por nuestros maestros chocolateros.</p>
                <p>Utilizamos únicamente cacao de origen seleccionado y ingredientes naturales de la más alta calidad. Nuestro compromiso es ofrecerte momentos dulces e inolvidables.</p>
                <p>Cada chocolate cuenta una historia, cada sabor es una experiencia única que hemos perfeccionado durante más de 25 años de trayectoria.</p>
            </div>
        </div>
    </section>

    <!-- Productos -->
    <section class="products" id="productos">
    <h2 class="section-title">Nuestros Chocolates Exclusivos</h2>
    <div class="products-grid">
        <?php foreach ($productos as $p): ?>
    <div class="product-card">
        <div class="product-image" 
            style="background: linear-gradient(135deg, rgba(0,0,0,0.1), rgba(0,0,0,0.1)), url('<?= htmlspecialchars($p['imagen']) ?>') center/cover;">
        </div>
        <div class="product-info">
            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
            <p><?= htmlspecialchars($p['descripcion']) ?></p>
            <div class="product-price">$<?= number_format($p['precio'], 2) ?></div>
            <button class="buy-button">Agregar al Carrito</button>
        </div>
    </div>
<?php endforeach; ?>

    </div>
</section>


    <!-- Galería -->
    <section class="gallery" id="galeria">
        <h2 class="section-title">Galería de Delicias</h2>
        <div class="gallery-grid">
            <div class="gallery-item"></div>
            <div class="gallery-item"></div>
            <div class="gallery-item"></div>
            <div class="gallery-item"></div>
            <div class="gallery-item"></div>
            <div class="gallery-item"></div>
        </div>
    </section>

    <!-- Testimonios -->
    <section class="testimonials">
        <h2 class="section-title">Lo Que Dicen Nuestros Clientes</h2>
        <div class="testimonials-container">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">Los mejores chocolates que he probado en mi vida. La calidad es excepcional y el sabor es simplemente divino. Totalmente recomendados.</p>
                <p class="testimonial-author">- María González</p>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">Perfectos para regalar. La presentación es hermosa y el chocolate es de primera calidad. Mis amigos quedaron encantados.</p>
                <p class="testimonial-author">- Carlos Méndez</p>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="testimonial-text">Una experiencia única en cada bocado. Se nota el cariño y dedicación con la que elaboran cada chocolate. Son arte comestible.</p>
                <p class="testimonial-author">- Ana Rodríguez</p>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section class="contact" id="contacto">
        <div class="contact-container">
            <h2>¡Contáctanos!</h2>
            <p style="font-size: 1.3rem; margin-bottom: 2rem;">Estamos aquí para endulzar tu día</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot" style="color: #ffffff;"></i></div>
                    <h3>Ubicación</h3>
                    <p>Agencia Principal Chocolates Para Ti - Calle Arenales Nº 7<br>Sucre, Bolivia</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-phone-volume" style="color: #ffffff;"></i></div>
                    <h3>Teléfono</h3>
                    <p>+591 71163789<br>+591 7654321</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-envelope-circle-check" style="color: #ffffff;"></i></div>
                    <h3>Email</h3>
                    <p>info@chocolatesparati.com<br>ventas@chocolatesparati.com</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-alarm-clock" style="color: #ffffff;"></i></div>
                    <h3>Horario</h3>
                    <p>Lun - Sáb: 9:00 - 20:00<br>Dom: 10:00 - 18:00</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div style="font-size: 2.5rem; margin-bottom: 1rem;"> Chocolates Para Ti</div>
            <p style="font-size: 1.1rem; margin-bottom: 1rem;">Endulzando vidas desde 1995</p>
            
            <div class="social-links">
                <a href="https://www.facebook.com/paratichocolates/"><i class="fa-brands fa-facebook" style="color: #ffffff;"></i></a>
                <a href="https://www.instagram.com/chocolatesparatibolivia"><i class="fa-brands fa-instagram" style="color: #ffffff;"></i></a>
                <a href="#"><i class="fa-brands fa-twitter" style="color: #ffffff;"></i></a>
                <a href="#"><i class="fa-solid fa-mobile-screen-button" style="color: #ffffff;"></i></a>
            </div>

            <p style="margin-top: 2rem; opacity: 0.8;">&copy; 2025 Chocolates Para Ti. Todos los derechos reservados.</p>
            <p style="opacity: 0.8;">Hecho con chocolate y <i class="fa-solid fa-heart" style="color: #ffffff;"></i></p>
        </div>
    </footer>
    <script>
        // ==== SCRIPT PARA ABRIR/CERRAR SIDEBAR ====
        // JavaScript mejorado
console.log("Script cargado"); // Debug
        
        document.addEventListener("DOMContentLoaded", function() {
            console.log("DOM Cargado"); // Debug
            
            const sidebar = document.getElementById("sidebar");
            const toggle = document.getElementById("menuToggle");
            
            console.log("Sidebar:", sidebar); // Debug
            console.log("Toggle:", toggle); // Debug
            
            if (!sidebar) {
                console.error("❌ NO SE ENCONTRÓ EL SIDEBAR - ¿Eres admin?");
                return;
            }
            
            if (!toggle) {
                console.error("❌ NO SE ENCONTRÓ EL BOTÓN TOGGLE");
                return;
            }
            
            // Crear overlay
            const overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            overlay.id = 'sidebarOverlay';
            document.body.appendChild(overlay);
            console.log("Overlay creado"); // Debug
            
            // Abrir/cerrar con el botón
            toggle.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log("🔥 CLICK EN TOGGLE"); // Debug
                
                sidebar.classList.toggle("open");
                overlay.classList.toggle("active");
                
                console.log("Sidebar classes:", sidebar.className); // Debug
                console.log("Overlay classes:", overlay.className); // Debug
            });
            
            // Cerrar al hacer clic en el overlay
            overlay.addEventListener("click", function() {
                console.log("Click en overlay"); // Debug
                sidebar.classList.remove("open");
                overlay.classList.remove("active");
            });
            
            console.log("✅ Event listeners agregados correctamente");
        });
    </script>
</body>
</html>