// ========== Sidebar Active ========== //
document.querySelectorAll(".sidebar-menu li").forEach(item => {
    item.addEventListener("click", function() {
        document.querySelectorAll(".sidebar-menu li").forEach(li => li.classList.remove("active"));
        this.classList.add("active");
    });
});
// ===== Jam Digital ===== //
function updateClock() {
    const now = new Date();
    const options = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
    const clock = document.getElementById("clock");
    const zone = document.getElementById("zone");

    if (clock && zone) {
        clock.textContent = now.toLocaleTimeString('id-ID', options);
        zone.textContent = Intl.DateTimeFormat().resolvedOptions().timeZone;
    }
}
setInterval(updateClock, 1000);
updateClock();

// ========== Efek Hover Stats Box ========== //
document.querySelectorAll(".stats-box").forEach(box => {
    box.addEventListener("mouseenter", () => {
        box.style.transform = "scale(1.05)";
        box.style.transition = "0.3s ease";
    });
    box.addEventListener("mouseleave", () => {
        box.style.transform = "scale(1)";
    });
});

// ========== Dark / Light Mode ========== //
const toggleBtn = document.createElement("button");
toggleBtn.innerText = "🌙 Dark Mode";
toggleBtn.style.cssText = "position:absolute;top:15px;right:20px;padding:8px 15px;border:none;border-radius:8px;cursor:pointer;background:#4e73df;color:white;font-weight:bold;";
document.body.appendChild(toggleBtn);

let dark = false;
toggleBtn.addEventListener("click", () => {
    dark = !dark;
    if(dark){
        document.body.style.background = "#14d8d8ff";
        document.body.style.color = "#fff";
        toggleBtn.innerText = "☀️ Light Mode";
    } else {
        document.body.style.background = "#f8f9fc";
        document.body.style.color = "#19af13ff";
        toggleBtn.innerText = "🌙 Dark Mode";
    }
});

// ========== Animasi Chart ========== //
window.addEventListener("load", () => {
    const chart = document.querySelector("#myChart");
    chart.style.opacity = 0;
    chart.style.transform = "translateY(30px)";
    setTimeout(() => {
        chart.style.transition = "all 1s ease";
        chart.style.opacity = 1;
        chart.style.transform = "translateY(0)";
    }, 500);
});
// ===== ChartJS ===== //
window.addEventListener("load", () => {
    const ctx = document.getElementById("myChart").getContext("2d");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["Total Resep", "Diambil", "Belum Diambil", "Stok Obat"],
            datasets: [{
                label: "Jumlah",
                data: [
                    parseInt(document.querySelector(".resep-box .number").textContent),
                    parseInt(document.querySelector(".diambil-box .number").textContent),
                    parseInt(document.querySelector(".belum-box .number").textContent),
                    parseInt(document.querySelector(".stok-box .number").textContent)
                ],
                backgroundColor: ["#36b9cc","#1cc88a","#e74a3b","#4e73df"],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: "#333" } } },
            scales: {
                x: { ticks: { color: "#333" } },
                y: { ticks: { color: "#333" } }
            }
        }
    });
});
