export default function rincianKeuangan(nominalAwal, estimasi, realisasi) {
    return {
        nominal: nominalAwal,
        get total() {
            return Object.values(this.nominal).reduce(
                (sum, v) =>
                    sum + (parseFloat(String(v).replace(/\D/g, "")) || 0),
                0,
            );
        },
        get sisa() {
            return Math.max(0, estimasi - realisasi - this.total);
        },
        alokasiSisa(id) {
            if (this.sisa <= 0) {
                return;
            }

            const current =
                parseFloat(
                    String(this.nominal[id] ?? "0").replace(/\D/g, ""),
                ) || 0;
            this.nominal[id] = String(current + this.sisa).replace(
                /\B(?=(\d{3})+(?!\d))/g,
                ",",
            );
        },
        formatRupiah(value) {
            return "Rp " + (value || 0).toLocaleString("id-ID");
        },
    };
}
