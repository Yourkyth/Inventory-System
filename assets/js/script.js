document.querySelectorAll("[data-confirm]").forEach(a => {
    a.addEventListener("click", e => {
        if (!confirm("Are you sure you want to delete this item?")) e.preventDefault();
    });
});

function filterTable(input, tableId) {
    const q = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    if (!table) return;
    [...table.rows].slice(1).forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? "" : "none";
    });
}