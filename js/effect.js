// Detecting scroll direction and applying the "crumpled" effect to navbar
let lastScrollTop = 0; // Track the last scroll position
const navbar = document.querySelector('.navbar'); // Get the navbar element

window.addEventListener('scroll', function() {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop; // Get the current scroll position

    if (scrollTop > lastScrollTop) {
        // Scrolling down
        navbar.classList.add('crumpled'); // Add the 'crumpled' class
    } else {
        // Scrolling up
        navbar.classList.remove('crumpled'); // Remove the 'crumpled' class
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // Update last scroll position
});
