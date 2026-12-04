(function () {
  'use strict';

  function track(eventName) {
    if (navigator.sendBeacon) {
      navigator.sendBeacon('/track.php', JSON.stringify({ event: eventName, path: location.pathname }));
    }
  }

  var ICONS = {
    dark: '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg>',
    light: '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',
    navClosed: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
    navOpen: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>'
  };

  document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('[data-theme]');
    var themeToggle = document.getElementById('theme-toggle');
    var themeAnnouncement = document.getElementById('theme-announcement');
    var navToggle = document.getElementById('nav-toggle');
    var siteNav = document.getElementById('site-nav');
    var cvDownload = document.getElementById('cv-download');
    var copyEmail = document.getElementById('copy-email');

    // 1. Theme toggle
    if (themeToggle && root) {
      themeToggle.addEventListener('click', function () {
        var current = root.getAttribute('data-theme');
        var next = current === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        themeToggle.innerHTML = next === 'dark' ? ICONS.dark : ICONS.light;
        if (themeAnnouncement) {
          themeAnnouncement.textContent = next === 'dark' ? 'Dark mode enabled' : 'Light mode enabled';
        }
        track('theme_toggle');
      });
    }

    // 2. Mobile nav toggle
    function closeNav() {
      if (siteNav) siteNav.classList.remove('open');
      if (navToggle) {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.innerHTML = ICONS.navClosed;
      }
    }

    if (navToggle && siteNav) {
      navToggle.addEventListener('click', function () {
        var isOpen = siteNav.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        navToggle.innerHTML = isOpen ? ICONS.navOpen : ICONS.navClosed;
      });

      var navLinks = siteNav.querySelectorAll('a');
      navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          closeNav();
          var section = (link.getAttribute('href') || '').replace('#', '');
          track('nav_' + section);
        });
      });
    }

    // 3. Vim-style keyboard nav
    if (root) {
      root.addEventListener('keydown', function (e) {
        if (e.ctrlKey || e.metaKey || e.altKey) {
          return;
        }
        if (e.target && e.target.closest && e.target.closest('input, textarea, select, [contenteditable]')) {
          return;
        }
        var key = e.key;
        if (key !== 'j' && key !== 'k' && key !== 'g' && key !== 'G') {
          return;
        }
        e.preventDefault();
        track('vim_nav');

        var sectionIds = ['top', 'cv', 'skills', 'projects', 'homelab', 'contact'];
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function go(id) {
          var el = document.getElementById(id);
          if (el) {
            el.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
          }
        }

        if (key === 'g') {
          go('top');
          return;
        }
        if (key === 'G') {
          go('contact');
          return;
        }

        var tops = sectionIds.map(function (id) {
          var el = document.getElementById(id);
          return { id: id, top: el ? el.getBoundingClientRect().top : null };
        });

        if (key === 'j') {
          var next = tops.find(function (s) { return s.top !== null && s.top > 80; });
          if (next) go(next.id);
        } else if (key === 'k') {
          var behind = tops.filter(function (s) { return s.top !== null && s.top < -80; });
          if (behind.length) {
            go(behind[behind.length - 1].id);
          } else {
            go('top');
          }
        }
      });
    }

    // 4. CV download -- a real <a href="/cv.txt" download>, this just records the click;
    // the browser handles the actual download natively, no Blob needed.
    if (cvDownload) {
      cvDownload.addEventListener('click', function () {
        track('cv_download');
      });
    }

    // 5. Copy email
    if (copyEmail) {
      copyEmail.addEventListener('click', function () {
        track('copy_email');
        navigator.clipboard.writeText('contact@mortz.dk').then(function () {
          copyEmail.textContent = 'copied!';
          setTimeout(function () {
            copyEmail.textContent = 'copy email';
          }, 1500);
        });
      });
    }
  });
})();
