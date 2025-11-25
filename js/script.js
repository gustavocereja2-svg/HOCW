document.addEventListener('DOMContentLoaded', function() {
    
    // 1. CARROSSEL AUTOMÁTICO
    const items = document.querySelectorAll('.carousel-item');
    let currentIndex = 0;

    if(items.length > 0) {
        items[0].classList.add('active');
        setInterval(() => {
            items[currentIndex].classList.remove('active');
            currentIndex = (currentIndex + 1) % items.length;
            items[currentIndex].classList.add('active');
        }, 6000); 
    }

    // 2. TOGGLE DARK/LIGHT MODE
    const toggleBtn = document.getElementById('theme-toggle');
    const body = document.body;
    
    // Verifica preferência salva
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        body.setAttribute('data-theme', savedTheme);
    }

    toggleBtn.addEventListener('click', () => {
        if (body.getAttribute('data-theme') === 'dark') {
            body.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
        } else {
            body.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
        }
    });

    // 3. ANIMAÇÃO AO SCROLL (INTERSECTION OBSERVER)
    const reveals = document.querySelectorAll('.reveal');

    const revealOnScroll = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.15 });

    reveals.forEach(el => revealOnScroll.observe(el));
});