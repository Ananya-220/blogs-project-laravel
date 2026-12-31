document.addEventListener('DOMContentLoaded', function () {

    const dropdown = document.querySelector('.user-dropdown');

    if (!dropdown) return;

    const button = dropdown.querySelector('.user-btn');

    button.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
    });

    document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });

});
