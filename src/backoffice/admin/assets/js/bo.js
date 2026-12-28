// Back-office ResumePlatform. Les pages fonctionnent côté serveur ; ce script
// ajoute la recherche, les confirmations, les raccourcis et les aperçus.
(function () {
  'use strict';
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const page = document.body.dataset.page;

  // ---------- Message court ----------
  const avis = $('#avis');
  let avisTimer;
  function dire(text, ms = 4000) {
    clearTimeout(avisTimer);
    avis.textContent = text;
    avisTimer = setTimeout(() => { avis.textContent = ''; }, ms);
  }
  // Le message du serveur est réécrit après coup, sinon un lecteur d'écran ne
  // l'annonce pas.
  const serverMessage = avis.textContent.trim();
  if (serverMessage) {
    avis.textContent = '';
    setTimeout(() => dire(serverMessage), 80);
  }

  // ---------- Saisie non enregistrée ----------
  let dirty = !!$('.f[data-dirty]') || !!$('.err + h1 ~ .f, .err ~ .deux .f');
  const touch = () => { dirty = true; };
  $$('#detail .f').forEach((form) => {
    form.addEventListener('input', touch);
    form.addEventListener('reset', () => { dirty = false; });
  });
  document.addEventListener('submit', (e) => { if (!e.defaultPrevented) dirty = false; });
  addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });

  // La session expire après 24 min sans requête : on la garde ouverte tant
  // qu'une saisie est en cours, sinon l'enregistrement renverrait au login.
  setInterval(() => {
    if (!dirty) return;
    fetch('search.php').then((r) => {
      if (r.status === 401) dire("Ta session a expiré. Reconnecte-toi dans un autre onglet, puis reviens enregistrer ici.", 60000);
    }).catch(() => {});
  }, 5 * 60 * 1000);

  // ---------- Confirmations ----------
  const conf = $('#conf');
  let pending = null;
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.dataset.confirm) return;
    e.preventDefault();
    pending = form;
    $('#conft').textContent = form.dataset.confirm;
    $('#confp').textContent = form.dataset.detail;
    $('#confo').textContent = form.dataset.ok || 'Supprimer';
    conf.showModal();
    $('[data-ferme]', conf).focus();
  }, true);
  $('#confo').addEventListener('click', () => { dirty = false; pending.submit(); });

  // ---------- Recherche ----------
  const pal = $('#pal'), q = $('#q'), res = $('#res');
  let searchTimer, searchId = 0;
  function search() {
    const id = ++searchId;
    fetch('search.php?q=' + encodeURIComponent(q.value.trim())).then((r) => {
      if (!r.ok) throw new Error(r.status);
      return r.json();
    }).then((rows) => {
      if (id !== searchId) return;
      res.replaceChildren(...rows.map((row) => {
        const a = document.createElement('a');
        a.className = 'l';
        a.href = row.url;
        for (const [tag, text] of [['strong', row.title], ['span', row.kind], ['span', row.sub]]) {
          const el = document.createElement(tag);
          el.textContent = text || '';
          if (tag === 'strong' || text) a.append(el);
        }
        return a;
      }));
      if (!rows.length) note('Aucun résultat.');
    }).catch(() => { if (id === searchId) note('La recherche ne répond pas. Recharge la page.'); });
  }
  function note(text) {
    const p = document.createElement('p');
    p.className = 'vide';
    p.textContent = text;
    res.replaceChildren(p);
  }
  function openSearch() {
    q.value = '';
    pal.showModal();
    q.focus();
    search();
  }
  q.addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(search, 150); });
  pal.addEventListener('keydown', (e) => {
    const links = $$('a', res), i = links.indexOf(document.activeElement);
    if (e.key === 'ArrowDown') { e.preventDefault(); (links[i + 1] || links[0])?.focus(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); (i > 0 ? links[i - 1] : q).focus(); }
    else if (e.key === 'Enter' && document.activeElement === q) { e.preventDefault(); links[0]?.click(); }
  });

  // ---------- Clics ----------
  document.addEventListener('click', (e) => {
    const b = e.target.closest('button, a');
    if (!b) return;
    const d = b.dataset;
    if ('pal' in d) { closeMenu(); openSearch(); }
    else if ('menu' in d) setMenu(!document.body.classList.contains('menu'));
    else if ('ferme' in d) b.closest('dialog').close();
    else if (d.ote) { b.closest(d.ote).remove(); touch(); }
    else if ('pdf' in d) openPdf(e, b);
    else if ('tache' in d) addFrom('#m-tache', b, b.closest('.rg').dataset.g);
    else if ('rgt' in d) addFrom('#m-groupe', b, nextGroup++);
    else if ('icone' in d) openIcons(b.closest('.iconf'));
    else if ('favori' in d) { e.preventDefault(); dire('Glisse ce bouton dans ta barre de favoris.'); }
    else if (d.copie) copy($('#' + d.copie));
  });
  // Aperçu du PDF dans la page. Sur téléphone, ou sans lecteur PDF intégré, le
  // lien s'ouvre normalement dans un onglet.
  function openPdf(e, link) {
    if (innerWidth <= 900 || !navigator.pdfViewerEnabled || e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    if (dirty) dire("L'aperçu montre la dernière version enregistrée.");
    const box = $('#pdf');
    $('iframe', box).src = link.href;
    $('a', box).href = link.href;
    box.showModal();
  }
  function setMenu(open) {
    document.body.classList.toggle('menu', open);
    $('[data-menu]').setAttribute('aria-expanded', open);
  }
  const closeMenu = () => setMenu(false);
  function copy(input) {
    input.select();
    const done = () => dire('Code copié.');
    if (navigator.clipboard) navigator.clipboard.writeText(input.value).then(done, () => { document.execCommand('copy'); done(); });
    else { document.execCommand('copy'); done(); }
  }

  // ---------- Réalisations d'une expérience ----------
  let nextGroup = $$('.rg').length;
  function addFrom(template, before, group) {
    const html = $(template).innerHTML.replaceAll('__g__', group);
    before.insertAdjacentHTML('beforebegin', html);
    $('input', before.previousElementSibling).focus();
    touch();
  }
  const current = $('#current_job');
  if (current) {
    const end = $('#end_date'), pinned = $('#pinned_top');
    const sync = () => {
      end.disabled = current.checked;
      end.required = !current.checked;
      pinned.disabled = !current.checked;
    };
    current.addEventListener('change', sync);
    sync();
  }

  // ---------- Icônes ----------
  const ico = $('#ico');
  let iconTarget;
  const setIcon = (field, icon) => { $('.fa', field).className = 'fa ' + icon; };
  function drawIcons() {
    const query = $('#iq').value.trim().toLowerCase();
    const found = FA4_ICONS.filter((i) => i.includes(query));
    $('#ig').innerHTML = found.map((i) => `<button type="button" data-ic="${i}"><i class="fa ${i}" aria-hidden="true"></i>${i.slice(3)}</button>`).join('') || '<p class="aide">Aucune icône ne correspond.</p>';
  }
  function openIcons(field) {
    iconTarget = field;
    $('#iq').value = '';
    drawIcons();
    ico.showModal();
  }
  if (ico) {
    $('#iq').addEventListener('input', drawIcons);
    $('#ig').addEventListener('click', (e) => {
      const b = e.target.closest('[data-ic]');
      if (!b) return;
      $('input', iconTarget).value = b.dataset.ic;
      setIcon(iconTarget, b.dataset.ic);
      touch();
      ico.close();
    });
    $('#icon')?.addEventListener('input', (e) => setIcon(e.target.closest('.iconf'), e.target.value));
  }

  // ---------- Champs ----------
  $$('input[type=range]').forEach((input) => input.addEventListener('input', () => { $('output', input.parentElement).textContent = input.value; }));
  $$('[data-envoi]').forEach((select) => select.addEventListener('change', () => select.form.submit()));

  // Une vraie photo (3 à 15 Mo) dépasse la limite du proxy en amont : elle est
  // réduite ici avant l'envoi, ce qui retire aussi ses données GPS.
  $$('[data-reduire]').forEach((input) => {
    const help = $('#aide_' + input.name);
    input.addEventListener('change', async () => {
      const file = input.files[0];
      if (!file) return;
      help.textContent = 'Réduction en cours…';
      try {
        const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const scale = Math.min(1, input.dataset.reduire / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
        const blob = await new Promise((ok, ko) => canvas.toBlob((b) => (b ? ok(b) : ko(new Error('vide'))), 'image/jpeg', 0.85));
        const transfer = new DataTransfer();
        transfer.items.add(new File([blob], input.name + '.jpg', { type: 'image/jpeg' }));
        input.files = transfer.files;
        help.textContent = `Prête (${Math.round(blob.size / 1024)} Ko). Enregistre pour l'envoyer.`;
      } catch {
        help.textContent = "Réduction impossible : la photo d'origine sera envoyée. Si elle est refusée, choisis un JPEG plus léger.";
      }
    });
  });

  // ---------- Aperçus du site ----------
  const scaleViews = () => $$('.vue').forEach((v) => v.style.setProperty('--k', v.clientWidth / 1280));
  if ($('.vue')) {
    scaleViews();
    addEventListener('resize', scaleViews);
  }
  const colors = $('#couleurs');
  if (colors) {
    const frame = $('#apercu');
    const send = () => {
      const values = Object.fromEntries($$('[data-cle]', colors).map((i) => [i.dataset.cle, i.value]));
      frame.contentWindow.postMessage({ type: 'cv-color-preview', colors: values }, frame.dataset.origine);
    };
    colors.addEventListener('input', send);
    colors.addEventListener('reset', () => setTimeout(send));
    // Un rechargement de l'aperçu repart des couleurs enregistrées : on renvoie.
    frame.addEventListener('load', send);
  }
  const serp = $('#serp');
  if (serp) $('#seo_meta_description').addEventListener('input', (e) => { serp.textContent = e.target.value || serp.dataset.defaut; });

  // ---------- Graphique ----------
  const graph = $('.graph');
  if (graph) {
    const bars = $$('button', graph);
    const read = (e) => { const b = e.target.closest('button'); if (b) $('#lec').textContent = b.getAttribute('aria-label'); };
    graph.addEventListener('mouseover', read);
    graph.addEventListener('focusin', read);
    graph.addEventListener('click', read);
    graph.addEventListener('keydown', (e) => {
      const step = { ArrowLeft: -1, ArrowRight: 1 }[e.key], next = bars[bars.indexOf(document.activeElement) + step];
      if (!next) return;
      e.preventDefault();
      bars.forEach((b) => { b.tabIndex = -1; });
      next.tabIndex = 0;
      next.focus();
    });
  }

  // ---------- Liste : position gardée d'une page à l'autre ----------
  const list = $('#liste');
  if (list) {
    const key = 'liste:' + page;
    list.scrollTop = +sessionStorage.getItem(key) || 0;
    const here = $('.l[aria-current]', list);
    if (here) {
      const head = $('.tete', list).offsetHeight, top = here.offsetTop - list.offsetTop;
      if (top < list.scrollTop + head) list.scrollTop = top - head;
      else if (top + here.offsetHeight > list.scrollTop + list.clientHeight) list.scrollTop = top + here.offsetHeight - list.clientHeight;
    }
    addEventListener('pagehide', () => sessionStorage.setItem(key, list.scrollTop));
  }

  // ---------- Clavier : Ctrl K, J et K dans la liste, N pour ajouter ----------
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (!$('dialog[open]')) openSearch();
      return;
    }
    if (e.key === 'Escape') closeMenu();
    if (e.target.closest('input, textarea, select') || e.ctrlKey || e.metaKey || e.altKey || $('dialog[open]')) return;
    if (e.key === 'n') $('[data-add]')?.click();
    if ((e.key === 'j' || e.key === 'k') && list) {
      const links = $$('.l', list), i = links.findIndex((l) => l.hasAttribute('aria-current'));
      (i < 0 ? links[0] : links[i + (e.key === 'j' ? 1 : -1)])?.click();
    }
  });
})();
