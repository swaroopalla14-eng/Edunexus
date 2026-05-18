// Import the main CSS file so Vite bundles it
import '../css/app.css';

console.log('Vite JS bundled and running successfully!');

// Scroll Event Logic for Transparent Header Transition
document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('mainHeader');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
});
