<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$titulo;?></title>
    <link rel="stylesheet" href="<?=URL_BASE;?>assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <header>
        <div class="site">
            <nav>
                <a href="#" class="logo">Quelinails</a>
                <div class="hamburger-menu">
                    <i class="fas fa-bars"></i>
                </div>
                <ul class="nav-links">
                    <li><a href="<?=URL_BASE;?>">Página Inicial</a></li>
                    <li><a href="#about">Sobre</a></li>
                    <li><a href="#galeria">Nossa Galeria</a></li>
                </ul>
                <a href="<?=URL_BASE;?>auth" class="login-btn">Entrar</a>
            </nav>
        </div>
    </header>

    <main id="presentation">
        <!-- Floating decorative elements -->
        <div class="floating-element floating-1">
            <i class="fas fa-sparkles" style="font-size: 3rem; color: var(--secondary-color);"></i>
        </div>
        <div class="floating-element floating-2">
            <i class="fas fa-heart" style="font-size: 2rem; color: var(--accent-color);"></i>
        </div>
        <div class="floating-element floating-3">
            <i class="fas fa-gem" style="font-size: 2.5rem; color: var(--primary-color);"></i>
        </div>

        <div class="hero-content">
            <h1>Quelinails</h1>
            <p>No coração da beleza feminina, a Quelinails é mais do que um salão – é um espaço feito por mulheres e para mulheres, onde cada detalhe é pensado para você se sentir especial.</p>
            <div class="cta-buttons">
                <a href="<?=URL_BASE;?>auth" class="btn-primary interactive-bg">Agendar Horário</a>
                <a href="#about" class="btn-secondary">Conheça Mais</a>
            </div>
        </div>
        
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Salão Quelinails">
        </div>
    </main>

    <main id="about">
        <h2 class="subtitle">Sobre Nós</h2>
        <p class="description">
            A <strong>Quelinails</strong> é muito mais do que um salão de beleza — é um espaço de transformação, autoestima e cuidado. Aqui, cada detalhe é pensado para que você viva uma experiência única e renasça com uma beleza autêntica, confiante e inspiradora.
        </p>
    </main>

    <main id="galeria">
        <h2 class="subtitle">Nossa Galeria</h2>
        <div class="gallery-grid">
            <div class="gallery-item interactive-bg">
                <i class="fas fa-cut"></i>
                <h3>Unhas</h3>
                <p>Nail art exclusiva e cuidados especializados para suas unhas.</p>
            </div>
            <div class="gallery-item interactive-bg">
                <i class="fas fa-spa"></i>
                <h3>Cabelo</h3>
                <p>Cortes, coloração e tratamentos para todos os tipos de cabelo.</p>
            </div>
            <div class="gallery-item interactive-bg">
                <i class="fas fa-eye"></i>
                <h3>Sobrancelhas</h3>
                <p>Design perfeito para valorizar seu olhar único.</p>
            </div>
            <div class="gallery-item interactive-bg">
                <i class="fas fa-star"></i>
                <h3>Estética</h3>
                <p>Tratamentos faciais e corporais para sua pele radiante.</p>
            </div>
        </div>
    </main>

    <button class="whatsapp-button">
        <a href="#"><i class="fab fa-whatsapp"></i></a>
    </button>

    <footer>
        <div class="footer-content">
            <div>
                <h3>Quelinails</h3>
                <p style="color: var(--footer-text); margin-top: 1rem;">
                    Onde sua beleza é valorizada como merece.
                </p>
            </div>
            <div class="links-rapidos">
                <nav>
                    <ul>
                        <li><a href="<?=URL_BASE;?>">Página Inicial</a></li>
                        <li><a href="#about">Sobre</a></li>
                        <li><a href="#galeria">Nossa Galeria</a></li>
                        <li><a href="#">Espaço</a></li>
                        <li><a href="<?=URL_BASE;?>services">Serviços</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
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

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 2px 20px rgba(216, 27, 96, 0.1)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = 'none';
            }
        });

        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger-menu');
        const navLinks = document.querySelector('.nav-links');
        
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = hamburger.querySelector('i');
            if (navLinks.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
                const icon = hamburger.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all sections
        document.querySelectorAll('#about, #galeria, .gallery-item').forEach((el) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });

        // Add hover effects to interactive elements
        document.querySelectorAll('.interactive-bg').forEach(el => {
            el.addEventListener('mouseenter', () => {
                el.style.transform = 'scale(1.02)';
            });
            
            el.addEventListener('mouseleave', () => {
                el.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>