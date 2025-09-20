// Animasi notifikasi ketika tambah resep
document.addEventListener("DOMContentLoaded", function () {
    const btn = document.querySelector(".btn");
    if (btn) {
        btn.addEventListener("click", () => {
            setTimeout(() => {
                alert("✅ Resep berhasil ditambahkan!");
            }, 200);
        });
    }
});

// Highlight baris tabel saat diklik
document.querySelectorAll("tbody tr").forEach(row => {
    row.addEventListener("click", () => {
        row.classList.toggle("highlight");
    });
});

// Tambahkan style untuk highlight
const style = document.createElement("style");
style.innerHTML = `
    tr.highlight { 
        background-color: #d1e7ff !important; 
        font-weight: bold; 
    }
`;
document.head.appendChild(style);
