// pasien.js - jam digital + counter + chart (tahan error)
(function () {
  // Helper safe-get element
  const $ = (sel) => document.querySelector(sel);

  // ===== Jam Digital =====
  function updateClock() {
    const clockEl = $('#clock');
    const zoneEl = $('#zone');
    if (!clockEl) return;
    const now = new Date();
    const opts = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
    clockEl.textContent = now.toLocaleTimeString('id-ID', opts);
    if (zoneEl) zoneEl.textContent = 'Asia/Jakarta';
  }
  // start immediately
  document.addEventListener('DOMContentLoaded', () => {
    updateClock();
    setInterval(updateClock, 1000);
  });

  // ===== Counter animation =====
  function animateCounter(el, target, duration = 900) {
    if (!el) return;
    target = Number(target) || 0;
    const start = 0;
    const startTime = performance.now();
    function step(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      el.textContent = Math.floor(start + (target - start) * progress);
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  function initCounters() {
    document.querySelectorAll('.counter').forEach(el => {
      const t = el.dataset.target ?? el.getAttribute('data-target') ?? el.textContent;
      animateCounter(el, Number(t));
    });
  }

  // ===== Chart (Chart.js) =====
  function initChart() {
    const canvas = document.getElementById('resepChart');
    if (!canvas) return;
    if (typeof Chart === 'undefined') {
      console.warn('Chart.js tidak ditemukan — pastikan CDN Chart.js dimuat sebelum pasien.js');
      return;
    }

    // ambil data dari data-* attributes atau fallback
    let labels, values;
    try {
      labels = JSON.parse(canvas.dataset.labels || '[]');
    } catch { labels = []; }
    try {
      values = JSON.parse(canvas.dataset.values || '[]');
    } catch { values = []; }

    if (!labels.length || !values.length) {
      // fallback example
      labels = ['Jan','Feb','Mar','Apr','Mei','Jun'];
      values = [3,2,5,4,6,3];
    }

    const ctx = canvas.getContext('2d');

    // gradient fill
    const grad = ctx.createLinearGradient(0, 0, 0, canvas.height);
    grad.addColorStop(0, 'rgba(28,200,138,0.95)');
    grad.addColorStop(1, 'rgba(78,115,223,0.85)');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Resep',
          data: values,
          backgroundColor: grad,
          borderRadius: 12,
          maxBarThickness: 60
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        animation: {
          duration: 1000,
          easing: 'easeOutQuart'
        },
        scales: {
          x: { ticks: { color: '#333' } },
          y: { beginAtZero: true, ticks: { color: '#333', stepSize: 1 } }
        }
      }
    });
  }

  // ===== Init on DOM ready =====
  document.addEventListener('DOMContentLoaded', function () {
    // Run counters after slight delay so PHP-rendered numbers are present
    setTimeout(initCounters, 200);
    initChart();
  });
})();
