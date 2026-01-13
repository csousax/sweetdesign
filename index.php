<?php
/*include 'conexao_bd.php';*/
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Design | Lisete Sousa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400&family=Playfair+Display:ital@0;1&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar">
        <div class="logo-wrapper">
            <img src="logo_liza_maninhas.jpg" alt="Sweet Design Logo" class="logo-principal">
        </div>
        <ul class="nav-links">
            <li><a href="#home">Início</a></li>
            <li><a href="#sobre">Sobre</a></li>
            <li><a href="#fazemos">Fazemos?</a></li>
            <li><a href="#projetos">Projetos</a></li>
            <li><a href="#contato">Contato</a></li>
        </ul>
    </nav>

    <section id="home" class="about-section">
        <div class="about-container">
            <div class="about-text">
                <span>A Alma por trás do Design</span>
                <h2>Lisete Sousa</h2>
                <p>Com um olhar atento aos detalhes e uma paixão profunda por transformar espaços, acredito que uma casa deve contar a história de quem nela habita. O meu trabalho foca-se no equilíbrio entre a estética moderna e o conforto absoluto.</p>
                <p>Cada projeto é tratado com o "coração", como o nosso logo sugere, garantindo que o resultado final seja não apenas um design, mas um refúgio pessoal.</p>
            </div>
            <div class="about-image">
                <img src="logo_liza_maninhas.jpg" alt="Lisete Sousa">
            </div>
        </div>
    </section>



    <section id="sobre" class="hero">
        <div class="hero-content">
            <h1>Quem Somos</h1>
            <p>Apaixonados por transformar espaços em experiências únicas. Acreditamos que o design de interiores vai muito além da estética - é sobre criar ambientes que 
            refletem personalidade, bem-estar e propósito.</p>
            <p>Combinamos criatividade, técnica e atenção ao detalhe para conceber projetos personalizados, harmoniosos e funcionais. Cada ambiente que desenhamos conta uma história: a sua.</p>
            <p>Da conceção à execução, acompanhamos cada etapado processo com profissionalismo e dedicação, garantindo resultados que inspiram e elevam o seu dia a dia.</p>
            <p>Transformando espaços em lares com alma e suavidade.</p>
            <!--<a href="#contato" class="btn">Solicitar Orçamento</a>-->
        </div>
    </section>





    <section id="fazemos" class="about-section">
        <div class="about-container">
            <div class="about-text">
                <span>O que fazemos?</span>

                <ul class="servicos">
                  <li>
                    <h3>Projetos de Interiores 3D</h3>
                    <p></p>
                  </li>

                  <li>
                    <h3>Consultoria de Design</h3>
                    <p></p>
                  </li>

                  <li>
                    <h3>Home Staging</h3>
                    <p></p>
                  </li>

                  <li>
                    <h3>Decoração de Interiores</h3>
                    <p></p>
                  </li>
                </ul>
            </div>
            <div class="about-image">
                <img src="logo_liza_maninhas.jpg" alt="Lisete Sousa">
            </div>
        </div>
    </section>







    <!--<section id="sobre" class="hero">
        <div class="hero-content">
            <h1>Design de Interiores</h1>
            <img src="logo_liza_maninhas.jpg" alt="Sweet Design Logo" class="logo-principal" onclick="openLightbox(this.style.backgroundImage)">
            <!--<div class="item" style="src=logo_liza_maninhas.jpg" onclick="openLightbox(this.style.backgroundImage)"></div>-->
            <!--<p>Transformando espaços em lares com alma e suavidade.</p>
            <a href="#contato" class="btn">Solicitar Orçamento</a>
        </div>
    </section>-->

    <section id="projetos" class="grid-section">
        <h2>Nossos Projetos</h2>
        <div class="gallery">
            <div class="item" style="background-image: url('https://images.unsplash.com/photo-1616489953149-75a17446e7f7?q=80&w=1200');" onclick="openLightbox(this.style.backgroundImage)"></div>
            <div class="item" style="background-image: url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1200');" onclick="openLightbox(this.style.backgroundImage)"></div>
            <div class="item" style="background-image: url('https://images.unsplash.com/photo-1615874959474-d609969a20ed?q=80&w=1200');" onclick="openLightbox(this.style.backgroundImage)"></div>
        </div>
    </section>

    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="close-btn">&times;</span>
        <img id="lightbox-img" src="" alt="Projeto Ampliado">
    </div>



    <!--<section id="sobre" class="about-section">
        <div class="about-container">
            <div class="about-text">
                <span>A Alma por trás do Design</span>
                <h2>Lisete Sousa</h2>
                <p>Com um olhar atento aos detalhes e uma paixão profunda por transformar espaços, acredito que uma casa deve contar a história de quem nela habita. O meu trabalho foca-se no equilíbrio entre a estética moderna e o conforto absoluto.</p>
                <p>Cada projeto é tratado com o "coração", como o nosso logo sugere, garantindo que o resultado final seja não apenas um design, mas um refúgio pessoal.</p>
            </div>
            <div class="about-image">
                <img src="logo_liza_maninhas.jpg" alt="Lisete Sousa">
            </div>
        </div>
    </section>-->

    <section id="contato" class="contact-section">
        <div class="contact-card">
            <h2>Criamos harmonia juntos?</h2>
            <p>Conte-me sobre o seu sonho e vamos torná-lo realidade.</p>
            
            <form id="contact-form">
                <div class="input-group">
                    <input type="text" placeholder="Nome Completo" required>
                </div>
                <div class="input-group">
                    <input type="email" placeholder="E-mail" required>
                </div>
                <div class="input-group">
                    <textarea placeholder="Fale um pouco sobre o seu projeto..." rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Enviar Mensagem</button>
            </form>
        </div>
    </section>




    <footer id="contato">
        <div class="footer-content">
            <p>Design de Interiores by Lisete Sousa</p>
            <div class="social-links">
                <a href="https://instagram.com/teu-perfil" target="_blank" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://pinterest.com/teu-perfil" target="_blank" aria-label="Pinterest">
                    <i class="fab fa-pinterest"></i>
                </a>
                <a href="https://wa.me/+351964331680" target="_blank" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
            <div>
                <p>+351 96 433 1680</p>
                <p>sweetdesign.interiores@gmail.com</p>
            </div>
            <p class="copyright">© 2026 Sweet Design. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>