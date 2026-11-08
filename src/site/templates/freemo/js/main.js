(function () {
  "use strict";

  // Sticky header au scroll (remplace waypoints.js du thème d'origine)
  var header = document.getElementById('header');
  var hero = document.getElementById('hero1');
  if (header && hero) {
    var toggleStick = function () {
      var stuck = window.scrollY > hero.offsetHeight - 20;
      header.classList.toggle('header-stick', stuck);
    };
    window.addEventListener('scroll', toggleStick);
    toggleStick();
  }

  // Smooth scroll sur les ancres internes
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var hash = link.getAttribute('href');
      if (hash.length < 2) { return; }
      var target = document.querySelector(hash);
      if (!target) { return; }
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      var collapse = document.querySelector('.navbar-collapse.in');
      if (collapse && window.jQuery) { window.jQuery(collapse).collapse('hide'); }
    });
  });

  // Formulaire de contact -> inc/sendEmail.php (même endpoint que Kards,
  // mêmes noms de champs -> aucune modification serveur nécessaire).
  var form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }

      var loader = document.getElementById('submit-loader');
      var warning = document.getElementById('message-warning');
      var success = document.getElementById('message-success');
      if (loader) { loader.style.display = 'block'; }
      if (warning) { warning.style.display = 'none'; }

      fetch('inc/sendEmail.php', { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.text(); })
        .then(function (msg) {
          if (loader) { loader.style.display = 'none'; }
          if (msg.trim() === 'OK') {
            form.style.display = 'none';
            if (success) { success.style.display = 'block'; }
          } else if (warning) {
            warning.innerHTML = msg;
            warning.style.display = 'block';
          }
        })
        .catch(function () {
          if (loader) { loader.style.display = 'none'; }
          if (warning) {
            warning.innerHTML = 'Something went wrong. Please try again.';
            warning.style.display = 'block';
          }
        });
    });
  }

  // Modal projet (Magnific Popup, jQuery) — même pattern que Kards
  if (window.jQuery) {
    window.jQuery(function ($) {
      $('.portfolio-thumbnail').magnificPopup({
        type: 'inline',
        fixedContentPos: false,
        removalDelay: 300,
        showCloseBtn: false,
        mainClass: 'mfp-fade'
      });
      $(document).on('click', '.popup-modal-dismiss', function (e) {
        e.preventDefault();
        $.magnificPopup.close();
      });
    });
  }
})();
