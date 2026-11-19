document.addEventListener("DOMContentLoaded", () => {
    const inputSaldo = document.getElementById("saldo_awal");
    if (inputSaldo) {
        const formatRupiah = (val) => {
            const raw = val.replace(/\D/g, "");
            if (!raw) return "";
            return new Intl.NumberFormat("id-ID").format(raw);
        };

        inputSaldo.addEventListener("input", (t) => {
            const cursorposisi = t.target.selectionStart;
            const original = t.target.value.length;

            t.target.value = formatRupiah(t.target.value);

            const newpanjang = t.target.value.length;
            const tff = newpanjang - original;
            t.target.setSelectionRange(cursorposisi + tff, cursorposisi + tff);
        });

        if (inputSaldo.value) {
            inputSaldo.value = formatRupiah(inputSaldo.value);
        }
    }
});
