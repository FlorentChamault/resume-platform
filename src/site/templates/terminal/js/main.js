(function () {
  "use strict";

  // Toggle nav mobile
  var navToggle = document.querySelector('.term-nav-toggle');
  var tabs = document.querySelector('.term-tabs');
  if (navToggle && tabs) {
    navToggle.addEventListener('click', function () {
      tabs.classList.toggle('is-open');
    });
    tabs.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { tabs.classList.remove('is-open'); });
    });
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
    });
  });

  // Effet machine à écrire sur la ligne "whoami" du hero
  var typeEl = document.getElementById('hero-typewriter');
  if (typeEl) {
    var full = typeEl.textContent;
    typeEl.textContent = '';
    var i = 0;
    (function type() {
      if (i <= full.length) {
        typeEl.textContent = full.slice(0, i);
        i++;
        setTimeout(type, 35);
      }
    })();
  }

  // Formulaire de contact -> inc/sendEmail.php (même endpoint/champs que
  // les autres templates)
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

  // Modal projet — vanilla JS (pas de dépendance jQuery pour ce template)
  var overlay = document.getElementById('term-modal-overlay');
  var openModal = function (id) {
    var modal = document.getElementById(id);
    if (!modal) { return; }
    modal.classList.add('is-open');
    if (overlay) { overlay.classList.add('is-open'); }
    document.body.style.overflow = 'hidden';
  };
  var closeModals = function () {
    document.querySelectorAll('.project-modal.is-open').forEach(function (m) {
      m.classList.remove('is-open');
    });
    if (overlay) { overlay.classList.remove('is-open'); }
    document.body.style.overflow = '';
  };

  document.querySelectorAll('[data-open-modal]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      openModal(trigger.getAttribute('data-open-modal'));
    });
    trigger.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openModal(trigger.getAttribute('data-open-modal'));
      }
    });
  });
  document.querySelectorAll('.project-modal-close').forEach(function (btn) {
    btn.addEventListener('click', function (e) { e.preventDefault(); closeModals(); });
  });
  if (overlay) { overlay.addEventListener('click', closeModals); }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeModals(); }
  });
})();
