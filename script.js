window.addEventListener('scroll', function() {
    const nav = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        nav.style.padding = '0.5rem 5%';
        nav.style.background = 'rgba(255, 255, 255, 0.95)';
    } else {
        nav.style.padding = '1rem 5%';
        nav.style.background = 'white';
    }
});


document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Obrigada, Lisete recebeu a sua mensagem e entrará em contacto em breve!');
    this.reset();
});


function openLightbox(backgroundImage) {
    // Extrai a URL da imagem do estilo background-image
    const url = backgroundImage.replace('url("', '').replace('")', '');
    
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    
    lightboxImg.src = url;
    lightbox.style.display = 'flex';
    
    // Impede o scroll do corpo da página enquanto o lightbox está aberto
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    
    // Devolve o scroll ao corpo da página
    document.body.style.overflow = 'auto';
}






window.addEventListener('scroll', function() {
    const nav = document.querySelector('.navbar');
    const logo = document.querySelector('.logo-principal');
    
    if (window.scrollY > 50) {
        nav.style.padding = '0.8rem 8%'; // Diminui o padding da barra
        nav.style.boxShadow = '0 4px 20px rgba(0,0,0,0.05)';
        logo.style.height = '80px'; // Encolhe o logo para não atrapalhar a leitura
    } else {
        nav.style.padding = '1.5rem 8%';
        nav.style.boxShadow = 'none';
        logo.style.height = '120px'; // Volta ao tamanho de destaque original
    }
});