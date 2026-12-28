document.addEventListener('DOMContentLoaded', () => {

    const offcanvasElement = document.getElementById('addPostOffcanvas');

    if (!offcanvasElement) return;

    if (offcanvasElement.dataset.show === 'true') {

        const offcanvas = coreui.OffCanvas.getOrCreateInstance(offcanvasElement);

        offcanvas.show();

    }

});
