document.addEventListener("DOMContentLoaded", function() {
    console.log(":sadsad")
    /* Banner (START)*/
    const banner = document.getElementById("header-banner");
    const closeBtn = document.getElementById("close-banner");

    if (!banner || !closeBtn) return;

    // Close button click event
    closeBtn.addEventListener("click", function() {
        banner.style.display = "none";
    });
    /* Banner (END)*/


    /* Hamburger (START)*/
    const hamburger = document.querySelector('.hamburger')
    const navMenu = document.getElementById('menu-primary-menu')

    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active')
    })
    /* Hamburger (END)*/

    /* Spinning Featured Button (START)*/
    const container = document.getElementById('circular-container');
    if (!container) return;

    let text = container.getAttribute('data-text') || "";
    if (!text) return;

    text = text.trim();
    const letters = text.split('');
    const total = letters.length;
    const angleStep = 360 / total;

    letters.forEach((char, i) => {
        const span = document.createElement('span');
        span.textContent = char;

        // Each letter is rotated around the circle and tangentially
        const angle = angleStep * i+90;
        span.style.transform = `rotate(${angle}deg) translate(150px, 0) rotate(${90}deg)`; 

        container.appendChild(span);
    });

    const source = document.querySelector('.hero-image-container');
    const target = document.querySelector('.featured-button-container');
    const target2 = document.querySelector('.featured-button');
    
    const height = source.offsetHeight;
    target.style.top = `${height * 0.9}px`;
    target2.style.top = `${(height * 0.9) + 48}px`;
    /* Spinning Featured Button (END)*/
});
