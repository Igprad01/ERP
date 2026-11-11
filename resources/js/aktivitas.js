(function () {
    const tbody = document.getElementById("activity-rows");
    const btnTambah = document.getElementById("btn-tambah-baris");
    const templateRow = tbody.querySelector(".activity-row");

    function updateRowNumbers() {
        const rows = tbody.querySelectorAll(".activity-row");
        rows.forEach((row, i) => {
            row.querySelector(".row-num").textContent = i + 1;
            row.querySelector(".btn-hapus-baris").classList.toggle(
                "hidden",
                rows.length === 1,
            );
        });
    }

    function attachHapus(row) {
        row.querySelector(".btn-hapus-baris").addEventListener(
            "click",
            function () {
                if (tbody.querySelectorAll(".activity-row").length > 1) {
                    row.remove();
                    updateRowNumbers();
                }
            },
        );
    }

    btnTambah.addEventListener("click", function () {
        const clone = templateRow.cloneNode(true);
        clone.querySelectorAll("input").forEach((el) => (el.value = ""));
        clone.querySelector('input[type="time"]').value = new Date()
            .toTimeString()
            .slice(0, 5);
        clone
            .querySelectorAll("select")
            .forEach((el) => (el.selectedIndex = 0));
        tbody.appendChild(clone);
        updateRowNumbers();
        attachHapus(clone);
    });

    attachHapus(templateRow);
    updateRowNumbers();
})();
