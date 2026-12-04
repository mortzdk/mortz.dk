(function () {
  'use strict';

  function viewportBucket() {
    var w = window.innerWidth;
    if (w < 768) return 'mobile';
    if (w < 1024) return 'tablet';
    return 'desktop';
  }

  function dprBucket() {
    var dpr = window.devicePixelRatio || 1;
    if (dpr < 1.5) return '1x';
    if (dpr < 2) return '1.5x';
    if (dpr < 3) return '2x';
    return '3x+';
  }

  function timezone() {
    try {
      return Intl.DateTimeFormat().resolvedOptions().timeZone;
    } catch (e) {
      return 'unknown';
    }
  }

  function connectionType() {
    return (navigator.connection && navigator.connection.effectiveType) || 'unknown';
  }

  function send(payload) {
    if (navigator.sendBeacon) {
      navigator.sendBeacon('/track.php', JSON.stringify(payload));
    }
  }

  send({
    event: 'pageview',
    path: location.pathname,
    tz: timezone(),
    viewport: viewportBucket(),
    dpr: dprBucket(),
    connection: connectionType(),
    lang: navigator.language
  });

  // Engagement: max scroll depth percentage + time-on-page, sent once on hide/pagehide.
  var maxScrollPct = 0;
  var scrollTicking = false;

  function updateMaxScroll() {
    var doc = document.documentElement;
    var scrollable = doc.scrollHeight - doc.clientHeight;
    var pct = scrollable > 0 ? Math.min(100, Math.round((window.scrollY / scrollable) * 100)) : 100;
    if (pct > maxScrollPct) {
      maxScrollPct = pct;
    }
    scrollTicking = false;
  }

  window.addEventListener('scroll', function () {
    if (!scrollTicking) {
      scrollTicking = true;
      window.requestAnimationFrame(updateMaxScroll);
    }
  }, { passive: true });

  var loadTime = performance.now();
  var engagementSent = false;

  function sendEngagement() {
    if (engagementSent) return;
    engagementSent = true;
    send({
      event: 'engagement',
      path: location.pathname,
      scrollPct: maxScrollPct,
      timeOnPageMs: Math.round(performance.now() - loadTime)
    });
  }

  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'hidden') {
      sendEngagement();
    }
  });
  window.addEventListener('pagehide', sendEngagement);
})();
