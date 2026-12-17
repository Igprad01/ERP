import Alpine from "alpinejs";
import persist from "@alpinejs/persist";
import rincianKeuangan from "./keuangan-detail";

Alpine.plugin(persist);
Alpine.data("rincianKeuangan", rincianKeuangan);
window.Alpine = Alpine;
Alpine.start();
