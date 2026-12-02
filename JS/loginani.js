
/* Verifica se a animação já foi executada */

if (!sessionStorage.getItem('animacaoBloco17')) {

    sessionStorage.setItem('animacaoBloco17', 'true');

    const tl = gsap.timeline({});


    /* Anima o centro */

    tl.fromTo(
        '.login_content',
        {
            y: -800,
            scaleX: .2,
            scaleY: .5,
            opacity: 0
        },
        {
            y: 0,
            scaleX: .2,
            scaleY: .5,
            opacity: 1,
            duration: 1.5,
            ease: 'power3.out'
        }
    );


    /* Expande verticalmente */

    tl.to(
        '.login_content',
        {
            scaleY: 1,
            duration: .6,
            ease: 'power3.out'
        },
        '-=0.3'
    );


    /* Expande horizontalmente */

    tl.to(
        '.login_content',
        {
            scaleX: 1,
            duration: .7,
            ease: 'power3.out'
        },
        '-=0.2'
    );


    /* Anima o formulário */

    gsap.from('.login_title', {
        opacity: 0,
        y: -60,
        ease: 'power2.out',
        duration: 1.2,
        delay: 2.5
    });


    gsap.from('.login_form > *', {
        opacity: 0,
        y: -60,
        ease: 'power2.out',
        duration: 1.2,
        delay: 2.7,
        stagger: .2
    });


    gsap.from('.login_img', {
        opacity: 0,
        x: 100,
        duration: 1.2,
        delay: 3.2,
        ease: 'elastic.out(1,0.6)'
    });

}
