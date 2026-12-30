(function () {
    'use strict';

    // Menu mobile
    var bouton = document.querySelector('.menu-bouton');
    var menu = document.getElementById('menu-principal');

    function ouvrirMenu(ouvert) {
        menu.classList.toggle('ouvert', ouvert);
        bouton.setAttribute('aria-expanded', String(ouvert));
    }

    if (bouton && menu) {
        bouton.addEventListener('click', function () {
            ouvrirMenu(!menu.classList.contains('ouvert'));
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.classList.contains('ouvert')) {
                ouvrirMenu(false);
                bouton.focus();
            }
        });
    }

    // Diaporamas : <img data-diaporama="a.jpg|b.jpg">
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    document.querySelectorAll('img[data-diaporama]').forEach(function (cadre) {
        var photos = cadre.dataset.diaporama.split('|');
        var position = 0;

        setInterval(function () {
            position = (position + 1) % photos.length;

            // L'image n'est remplacée qu'une fois chargée, pour éviter un clignotement.
            var image = new Image();
            image.onload = function () {
                cadre.src = image.src;
            };
            image.src = photos[position];
        }, 4000);
    });
})();
