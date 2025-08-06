document.addEventListener('DOMContentLoaded', function () {
const sidebar = document.querySelector('#sidebar');
const hamburgerMenu = document.querySelector('#hamburgerMenu');
const closeMenu = document.querySelector('.close-sidebar'); // Ajuste o seletor conforme necessário
const mainContent = document.querySelector('#mainContent'); // se houver

    if (hamburgerMenu && sidebar) {
        hamburgerMenu.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            hamburgerMenu.setAttribute('aria-expanded', sidebar.classList.contains('active'));
            // Optional: Add a class to the main content to push it when sidebar is open
            if (mainContent) {
                mainContent.classList.toggle('sidebar-active');
            }
        });
    }
// Declaração dos elementos (ajuste os seletores conforme necessário)


// ✅ Fecha a sidebar ao clicar fora (somente se for mobile)
document.addEventListener('click', function(event) {
    // Só ativa essa funcionalidade em telas de até 920px
    if (
        window.innerWidth <= 920 && // ✅ Só funciona em mobile
        sidebar &&
        sidebar.style.display === 'flex'
    ) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnHamburger = hamburgerMenu.contains(event.target);

        if (!isClickInsideSidebar && !isClickOnHamburger) {
            sidebar.style.display = 'none';
            closeMenu.style.display = 'none';
            hamburgerMenu.style.display = 'block';
            localStorage.setItem('sidebarClosed', 'true');
            if (mainContent) {
                mainContent.classList.remove('sidebar-active');
            }
        }
    }
});

// ✅ Ao carregar a página, aplica a decisão salva
window.addEventListener('DOMContentLoaded', function () {
    const isSidebarClosed = localStorage.getItem('sidebarClosed');

    if (isSidebarClosed === 'true') {
        sidebar.style.display = 'none';
        closeMenu.style.display = 'none';
        hamburgerMenu.style.display = 'block';
    } else {
        sidebar.style.display = 'flex';
        closeMenu.style.display = 'block';
        hamburgerMenu.style.display = 'none';
    }
});

// ✅ Fecha pelo botão "X"
closeMenu.addEventListener('click', function () {
    sidebar.style.display = 'none';
    closeMenu.style.display = 'none';
    hamburgerMenu.style.display = 'block';
    localStorage.setItem('sidebarClosed', 'true');
});

// ✅ Abre pelo botão de menu
hamburgerMenu.addEventListener('click', function () {
    sidebar.style.display = 'flex';
    closeMenu.style.display = 'block';
    hamburgerMenu.style.display = 'none';
    localStorage.removeItem('sidebarClosed');
});
});