document.addEventListener('DOMContentLoaded', function () {
  // ===== CHART =====
  const canvas = document.getElementById('adminChart');
  if (canvas && window.Chart) {
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Admin', 'Dokter', 'Pasien', 'Loket', 'Apoteker'],
        datasets: [{
          label: 'Jumlah Pengguna',
          data: [5, 10, 30, 8, 7], // ganti dengan data PHP bila perlu
          backgroundColor: '#4e73df',
          borderRadius: 5
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          title: {
            display: true,
            text: 'Distribusi Pengguna Sistem',
            font: { size: 16 }
          }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  }

  // ===== CLOCK =====
  function updateClock() {
    const now = new Date();
    const pad = n => String(n).padStart(2, '0');

    const hours = pad(now.getHours());
    const minutes = pad(now.getMinutes());
    const seconds = pad(now.getSeconds());
    const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;

    const elClock = document.getElementById('clock');
    const elZone  = document.getElementById('zone');
    if (elClock) elClock.textContent = `${hours}:${minutes}:${seconds}`;
    if (elZone)  elZone.textContent  = timeZone;
  }

  updateClock();
  setInterval(updateClock, 1000);
});
