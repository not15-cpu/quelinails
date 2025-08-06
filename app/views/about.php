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
                <ul class="nav-links">
                    <li><a href="<?=URL_BASE;?>">Página Inicial</a></li>
                    <li><a href="<?=URL_BASE;?>home/about">Sobre</a></li>
                    <li><a href="#galeria">Nossa Galeria</a></li>
                    <li><a href="#">Espaço</a></li>
                    <li><a href="<?=URL_BASE;?>services">Serviços</a></li>
                </ul>
                <a href="<?=URL_BASE;?>auth" class="login-btn">Entrar</a>
            </nav>
        </div>
    </header>

    <main id="about">
    <h2 class="subtitle">Sobre Nós</h2>
    <p class="description">
        A <strong>Quelinails</strong> é muito mais do que um salão de beleza — é um verdadeiro refúgio dedicado ao bem-estar, à autoestima e à expressão da sua individualidade. Fundada com a missão de realçar a beleza única de cada cliente, nossa equipe é formada por profissionais apaixonadas, comprometidas em oferecer um atendimento acolhedor, personalizado e de alta qualidade.
        <br><br>
        Em um ambiente cuidadosamente pensado para proporcionar conforto e tranquilidade, você encontra serviços que vão além da estética: aqui, cada sessão é um momento de autocuidado e renovação. Utilizamos produtos de excelência, técnicas modernas e prezamos por cada detalhe para garantir resultados impecáveis.
        <br><br>
        Na Quelinails, acreditamos que cuidar de si mesma é um ato de amor-próprio. Por isso, valorizamos a escuta atenta, o respeito às suas preferências e o desejo de fazer com que você se sinta ainda mais confiante, empoderada e feliz ao sair daqui.
        <br><br>
        Seja bem-vinda ao seu novo lugar favorito — onde beleza e carinho andam de mãos dadas.
    </p>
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