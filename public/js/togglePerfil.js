window.addEventListener("load", () => {
    new CircleType(document.getElementById("titulo-curvo")).radius(150).dir(-1);
});



document.addEventListener('DOMContentLoaded', function () {
    const avatar = document.querySelector('.avatar-dropdown img');
    const dropdown = document.getElementById('dropdownMenu');

    avatar.addEventListener('click', function (e) {
        e.stopPropagation(); // Evita que se cierre inmediatamente
        dropdown.classList.toggle('show-dropdown');
    });

    // Cierra el menú si haces clic fuera
    window.addEventListener('click', function () {
        dropdown.classList.remove('show-dropdown');
    });
});
