(function () {
    const tbody = document.getElementById("activity-rows");
    const btnTambah = document.getElementById("btn-tambah-baris");
    const template = document.getElementById("activity-template");

    function waktu() {
        const time = new Date();
        return (
            String(time.getHours()).padStart(2, "0") +
            ":" +
            String(time.getMinutes()).padStart(2, "0")
        );
    }

    function defaultTanggal(input) {
        const date = new Date();
        const iso =
            date.getFullYear() +
            "-" +
            String(date.getMonth() + 1).padStart(2, "0") +
            "-" +
            String(date.getDate()).padStart(2, "0");
        if (input.min && iso < input.min) return input.min;
        if (input.max && iso > input.max) return input.max;
        return iso;
    }

    function updateRowNumbers() {
        const rows = tbody.querySelectorAll(".activity-row");
        rows.forEach((row, i) => {
            row.querySelector(".row-num").textContent = i + 1;
            const btn = row.querySelector(".btn-hapus-baris");
            if (btn) btn.classList.toggle("hidden", rows.length === 1);
        });
    }

    function attachHapus(row) {
        const btn = row.querySelector(".btn-hapus-baris");
        if (!btn) return;
        btn.addEventListener("click", function () {
            if (tbody.querySelectorAll(".activity-row").length > 1) {
                row.remove();
                updateRowNumbers();
            }
        });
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

    function addRow() {
        const row = template.content
            .querySelector(".activity-row")
            .cloneNode(true);

        row.querySelectorAll("input").forEach((el) => (el.value = ""));
        row.querySelectorAll("select").forEach((el) => (el.selectedIndex = 0));
        const statusSelect = row.querySelector('select[name="status[]"]');
        if (statusSelect) statusSelect.value = statusSelect.dataset.default;
        const dateInput = row.querySelector('input[name="tanggal[]"]');
        if (dateInput) dateInput.value = defaultTanggal(dateInput);
        tbody.appendChild(row);
        attachWaktuRealtime(row);
        attachHapus(row);
        updateRowNumbers();
    }

    btnTambah.addEventListener("click", addRow);

    updateRowNumbers();
    if (!tbody.querySelector(".activity-row")) addRow();
})();
