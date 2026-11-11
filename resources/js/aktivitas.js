(function () {
    const tbody = document.getElementById("activity-rows");
    const btnTambah = document.getElementById("btn-tambah-baris");
    const templateRow = tbody.querySelector(".activity-row");

    function waktu() {
        const time = new Date();
        return (
            String(time.getHours()).padStart(2, "0") +
            ":" +
            String(time.getMinutes()).padStart(2, "0")
        );
    }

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

    function attachWaktuRealtime(row) {
        const input = row.querySelector('input[type="time"]');
        input.value = waktu();
        input.dataset.realtime = "1";
        input.addEventListener("input", function () {
            input.dataset.realtime = "0";
        });
    }

    setInterval(function () {
        tbody.querySelectorAll('input[type="time"]').forEach(function (input) {
            if (input.dataset.realtime === "1") {
                input.value = waktu();
            }
        });
    }, 1000);

    btnTambah.addEventListener("click", function () {
        const clone = templateRow.cloneNode(true);
        clone.querySelectorAll("input").forEach((el) => (el.value = ""));
        clone
            .querySelectorAll("select")
            .forEach((el) => (el.selectedIndex = 0));
        const statusSelect = clone.querySelector('select[name="status[]"]');
        if (statusSelect) statusSelect.value = statusSelect.dataset.default;
        tbody.appendChild(clone);
        attachWaktuRealtime(clone);
        updateRowNumbers();
        attachHapus(clone);
    });

    attachWaktuRealtime(templateRow);
    attachHapus(templateRow);
    updateRowNumbers();
})();
