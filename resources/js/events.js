function parseTanggal(teks) {
    var tanggalSaja = String(teks).trim().split(/[ T]/)[0];
    var bagian = tanggalSaja.split("-");

    return new Date(
        Number(bagian[0]),
        Number(bagian[1]) - 1,
        Number(bagian[2])
    );
}

function hitungSisaHari(deadlineTeks) {
    var hariIni = new Date();
    hariIni.setHours(0, 0, 0, 0);

    var selisih = parseTanggal(deadlineTeks) - hariIni;
    return Math.round(selisih / (1000 * 60 * 60 * 24));
}

class EventItem {
    constructor(judul, deadlineTeks) {
        this.judul = judul;
        this.deadlineTeks = deadlineTeks;
        this.sisaHari = hitungSisaHari(deadlineTeks);
    }

    // Notes: teks sisa hari dari JS hanya informasi tambahan.
    // Status resmi event tetap mengikuti hasil dari server (PHP).
    kodeStatus() {
        if (this.sisaHari < 0) {
            return "closed";
        } else if (this.sisaHari <= 3) {
            return "closing";
        }

        return "open";
    }

    teksSisa() {
        if (this.sisaHari < 0) {
            return "Pendaftaran sudah ditutup";
        }

        if (this.sisaHari === 0) {
            return "Deadline hari ini";
        }

        return "Sisa " + this.sisaHari + " hari lagi";
    }
}

class ClosingEventItem extends EventItem {
    constructor(judul, deadlineTeks) {
        super(judul, deadlineTeks);
        this.peringatan = true;
    }

    teksSisa() {
        return "Segera ditutup! " + super.teksSisa();
    }
}

function buatEventItem(judul, deadlineTeks) {
    var sisa = hitungSisaHari(deadlineTeks);

    if (sisa >= 0 && sisa <= 3) {
        return new ClosingEventItem(judul, deadlineTeks);
    }

    return new EventItem(judul, deadlineTeks);
}

function hitungSisaSemuaKartu() {
    var kartu = document.querySelectorAll("article[data-deadline]");

    for (var i = 0; i < kartu.length; i++) {
        var deadline = kartu[i].getAttribute("data-deadline");

        if (!deadline) {
            continue;
        }

        var target = kartu[i].querySelector("[data-sisa-hari]");

        if (!target) {
            continue;
        }

        var elJudul = kartu[i].querySelector("h2, h3");
        var judul = elJudul ? elJudul.textContent.trim() : "Event";

        var item = buatEventItem(judul, deadline);

        target.textContent = item.teksSisa();
        target.setAttribute("data-status", item.kodeStatus());
    }
}


function setPesanError(form, namaField, pesan) {
    var kolom = form.elements[namaField];

    if (!kolom) {
        return;
    }

    var span = kolom.parentNode.querySelector(
        ".form-error[data-for='" + namaField + "']"
    );

    if (!span) {
        span = document.createElement("span");
        span.className = "form-error mt-1.5 block text-xs font-medium text-red-600";
        span.setAttribute("data-for", namaField);
        kolom.parentNode.appendChild(span);
    }

    span.textContent = pesan;
}

function validasiFormEvent(form) {
    var valid = true;

    var wajib = {
        title: "Judul wajib diisi",
        category: "Kategori wajib dipilih",
        description: "Deskripsi wajib diisi",
        location: "Lokasi wajib diisi",
        event_date: "Tanggal pelaksanaan wajib diisi",
        registration_deadline: "Deadline pendaftaran wajib diisi",
        registration_url: "Tautan pendaftaran wajib diisi"
    };

    for (var nama in wajib) {
        var kolom = form.elements[nama];

        var kosong = !kolom || kolom.value.trim() === "";

        setPesanError(
            form,
            nama,
            kosong ? wajib[nama] : ""
        );

        if (kosong) {
            valid = false;
        }
    }

    var tglAcara = form.elements["event_date"];
    var tglDeadline = form.elements["registration_deadline"];

    if (
        tglAcara &&
        tglDeadline &&
        tglAcara.value !== "" &&
        tglDeadline.value !== "" &&
        parseTanggal(tglDeadline.value) > parseTanggal(tglAcara.value)
    ) {
        setPesanError(
            form,
            "registration_deadline",
            "Deadline tidak boleh setelah tanggal acara"
        );

        valid = false;
    }

    var kolomURL = form.elements["registration_url"];

    if (kolomURL && kolomURL.value.trim() !== "") {
        var url = kolomURL.value.trim();

        if (!/^https?:\/\/.+/i.test(url)) {
            setPesanError(
                form,
                "registration_url",
                "Tautan harus diawali http:// atau https://"
            );

            valid = false;
        }
    }

    var poster = form.elements["poster"];

    if (poster && poster.files.length > 0) {
        var berkas = poster.files[0];

        if (["image/jpeg", "image/png", "image/webp"].indexOf(berkas.type) === -1) {
            setPesanError(
                form,
                "poster",
                "Poster harus berformat JPG, PNG, atau WEBP"
            );

            valid = false;
        } else if (berkas.size > 2 * 1024 * 1024) {
            setPesanError(
                form,
                "poster",
                "Ukuran poster maksimal 2 MB"
            );

            valid = false;
        } else {
            setPesanError(form, "poster", "");
        }
    }

    return valid;
}

var urlPratinjauSementara = null;

function previewPosterTerpilih(inputPoster) {
    if (!inputPoster.files || inputPoster.files.length === 0) {
        alert("Pilih poster terlebih dahulu!");
        return;
    }

    var berkas = inputPoster.files[0];

    if (["image/jpeg", "image/png", "image/webp"].indexOf(berkas.type) === -1) {
        alert("Poster harus berformat JPG, PNG, atau WEBP");
        return;
    }

    if (berkas.size > 2 * 1024 * 1024) {
        alert("Ukuran poster maksimal 2 MB!");
        return;
    }

    if (urlPratinjauSementara) {
        URL.revokeObjectURL(urlPratinjauSementara);
    }

    urlPratinjauSementara = URL.createObjectURL(berkas);

    var gambarPreview = document.getElementById("preview-poster");

    if (!gambarPreview) {
        gambarPreview = document.createElement("img");
        gambarPreview.id = "preview-poster";
        gambarPreview.alt = "Pratinjau poster";
        gambarPreview.className = "mt-3 max-w-xs rounded border";

        var tombolPreview = document.getElementById("btn-preview-poster");
        (tombolPreview || inputPoster).insertAdjacentElement("afterend", gambarPreview);    
    }

    gambarPreview.src = urlPratinjauSementara;
    gambarPreview.classList.remove("hidden");
    
}

function pasangKonfirmasiHapus() {
    var formHapus = document.querySelectorAll("form.form-hapus");

    for (var i = 0; i < formHapus.length; i++) {
        formHapus[i].addEventListener("submit", function (event) {
            var pesan = event.currentTarget.getAttribute("data-pesan")
                || "Yakin ingin menghapus data ini?";

            if (!confirm(pesan)) {
                event.preventDefault();
            }
        });
    }
}

function pasangTogglePassword() {
    var tombol = document.getElementById("toggle-password");
    var input = document.getElementById("password");

    if (!tombol || !input) {
        return;
    }

    var ikon = tombol.querySelector("svg");
    var ikonMata = ikon ? ikon.innerHTML : "";
    var ikonMataCoret = ikonMata +
        '<path stroke-linecap="round" stroke-linejoin="round" d="M4 4l16 16"/>';

    tombol.addEventListener("click", function () {
        var tampil = input.type === "password";

        input.type = tampil ? "text" : "password";

        tombol.setAttribute(
            "aria-label",
            tampil ? "Sembunyikan password" : "Tampilkan password"
        );
        tombol.setAttribute("aria-pressed", tampil ? "true" : "false");

        if (ikon) {
            ikon.innerHTML = tampil ? ikonMataCoret : ikonMata;
        }
    });
}

function pasangPosterDialog() {
    var dialog = document.getElementById("poster-dialog");
    var tombolBuka = document.getElementById("open-poster");
    var tombolTutup = document.getElementById("close-poster");

    if (!dialog || !tombolBuka) {
        return;
    }

    tombolBuka.addEventListener("click", function () {
        dialog.showModal();
    });

    if (tombolTutup) {
        tombolTutup.addEventListener("click", function () {
            dialog.close();
        });
    }
}

function inisialisasi() {
    pasangKonfirmasiHapus();
    hitungSisaSemuaKartu();
    pasangTogglePassword();
    pasangPosterDialog();

    var formEvent = document.getElementById("form-event");

    if (formEvent) {
        formEvent.addEventListener("submit", function (event) {
            if (!validasiFormEvent(formEvent)) {
                event.preventDefault();
            }
        });
    }

    var inputPoster = document.getElementById("poster");
    var tombolPreview = document.getElementById("btn-preview-poster");

    if (inputPoster && tombolPreview) {
        tombolPreview.addEventListener("click", function () {
            previewPosterTerpilih(inputPoster);
        });
    }

    if (inputPoster && inputPoster.form) {
        inputPoster.addEventListener("change", function () {
            setPesanError(inputPoster.form, "poster", "");

            var gambar = document.getElementById("preview-poster");

            if (gambar) {
                gambar.classList.add("hidden");
            }

            if (urlPratinjauSementara) {
                URL.revokeObjectURL(urlPratinjauSementara);
                urlPratinjauSementara = null;
            }
        });
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", inisialisasi);
} else {
    inisialisasi();
}