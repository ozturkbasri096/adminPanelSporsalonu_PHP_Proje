document.addEventListener("DOMContentLoaded", () => {
    // 1. Kayıtlı temayı localStorage'dan oku ve uygula
    const kayitliTema = localStorage.getItem("spor_salonu_tema");
    const temaButonu = document.getElementById("temaDegistir");

    if (kayitliTema === "dark") {
        document.body.classList.add("dark-theme");
        if (temaButonu) temaButonu.textContent = "☀️ Açık Tema";
    }

    if (temaButonu) {
        temaButonu.addEventListener("click", () => {
            document.body.classList.toggle("dark-theme");
            const aktifTema = document.body.classList.contains("dark-theme") ? "dark" : "light";
            localStorage.setItem("spor_salonu_tema", aktifTema);
            temaButonu.textContent = aktifTema === "dark" ? "☀️ Açık Tema" : "🌙 Koyu Tema";
        });
    }

    // 2. Durum filtresi tercihini localStorage'dan oku ve uygula
    const filtreSelect = document.getElementById("durumFiltre");
    if (filtreSelect) {
        const kayitliFiltre = localStorage.getItem("spor_salonu_filtre") || "Tümü";
        filtreSelect.value = kayitliFiltre;
        tabloyuFiltrele(kayitliFiltre);

        filtreSelect.addEventListener("change", (e) => {
            const secilen = e.target.value;
            localStorage.setItem("spor_salonu_filtre", secilen);
            tabloyuFiltrele(secilen);
        });
    }
});

function tabloyuFiltrele(durum) {
    const satirlar = document.querySelectorAll("#uyelerTablosu tbody tr.veri-satiri");
    const bosMesaj = document.getElementById("filtreBosMesaj");
    let gorunenSayisi = 0;

    satirlar.forEach(satir => {
        const satirDurum = satir.getAttribute("data-durum");
        if (durum === "Tümü" || satirDurum === durum) {
            satir.style.display = "";
            gorunenSayisi++;
        } else {
            satir.style.display = "none";
        }
    });

    if (bosMesaj) {
        bosMesaj.style.display = (satirlar.length > 0 && gorunenSayisi === 0) ? "block" : "none";
    }
}