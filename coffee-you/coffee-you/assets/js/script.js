function toggleMenu() {
    var menu = document.getElementById('navbarMenu');
    if (!menu) return;
    if (menu.style.display === 'flex') {
        menu.style.display = 'none';
    } else {
        menu.style.display = 'flex';
        menu.style.flexDirection = 'column';
    }
}
