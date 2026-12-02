
const slider = document.querySelectorAll('.slider');

const btnPrev = document.getElementById('prev-button');
const btnNext = document.getElementById('next-button');

const dots = document.querySelectorAll('.slider-dot');

const container = document.querySelector('.container-slider');

let currentSlide = 0;
let autoplay = null;
let touchStart = 0;


// Exibe o banner selecionado
function showSlider(index) {

    currentSlide = (index + slider.length) % slider.length;

    slider.forEach((item, i) => {

        item.classList.toggle('on', i === currentSlide);

    });

    dots.forEach((dot, i) => {

        dot.classList.toggle('active', i === currentSlide);

        dot.setAttribute(
            'aria-pressed',
            i === currentSlide
        );

    });

}


// Avança um banner
function nextSlider() {

    showSlider(currentSlide + 1);

}


// Volta um banner
function prevSlider() {

    showSlider(currentSlide - 1);

}


// Interrompe a reprodução automática
function stopAutoplay() {

    clearInterval(autoplay);
    autoplay = null;

}


// Reprodução automática
function startAutoplay() {

    stopAutoplay();

    if (
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches
    ) {
        return;
    }

    autoplay = setInterval(nextSlider, 7000);

}


// Botão próximo
btnNext.addEventListener('click', () => {

    nextSlider();
    startAutoplay();

});


// Botão anterior
btnPrev.addEventListener('click', () => {

    prevSlider();
    startAutoplay();

});


// Indicadores clicáveis
dots.forEach((dot, index) => {

    dot.addEventListener('click', () => {

        showSlider(index);
        startAutoplay();

    });

});


// Pausa ao passar o mouse
container.addEventListener('mouseenter', stopAutoplay);

container.addEventListener('mouseleave', startAutoplay);


// Gestos no celular
container.addEventListener('touchstart', (event) => {

    touchStart = event.changedTouches[0].screenX;

}, { passive: true });


container.addEventListener('touchend', (event) => {

    const touchEnd = event.changedTouches[0].screenX;

    const distancia = touchStart - touchEnd;

    if (distancia > 50) {

        nextSlider();
        startAutoplay();

    } else if (distancia < -50) {

        prevSlider();
        startAutoplay();

    }

}, { passive: true });


// Inicialização
showSlider(0);
startAutoplay();
