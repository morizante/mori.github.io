/* Dinçler Hafriyat - küçük, bağımlılıksız betik */
(function () {
  'use strict';
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('ana-menu');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A' && nav.classList.contains('open')) {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  }
  document.querySelectorAll('.sub-toggle').forEach(function (b) {
    b.addEventListener('click', function () {
      var li = b.parentElement;
      var open = li.classList.toggle('sub-open');
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  // Arama / WhatsApp tıklamalarını ölç (Google Analytics 4 veya Tag Manager kuruluysa)
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('[data-ev]') : null;
    if (!a) return;
    var ev = a.getAttribute('data-ev') === 'call' ? 'telefon_arama' : 'whatsapp_tiklama';
    if (typeof window.gtag === 'function') window.gtag('event', ev, { link_url: a.href, page_path: location.pathname });
    if (window.dataLayer && typeof window.dataLayer.push === 'function') window.dataLayer.push({ event: ev, link_url: a.href });
  });

  // Formda çift gönderimi engelle
  document.querySelectorAll('form.quote').forEach(function (f) {
    f.addEventListener('submit', function () {
      var btn = f.querySelector('button[type=submit]');
      if (btn) { btn.disabled = true; btn.textContent = 'Gönderiliyor…'; }
    });
  });
})();
