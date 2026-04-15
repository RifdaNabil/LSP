// AMBIL ELEMENT HTML
const form = document.getElementById("form"); 
// ambil form

const list = document.getElementById("list"); 
// ambil tempat tampil data

const nama = document.getElementById("nama"); 
// input nama

const kelas = document.getElementById("kelas"); 
// input kelas

const foto = document.getElementById("foto"); 
// input foto

const status = document.getElementById("status"); 
// dropdown status

//AMBIL DATA DARI LOCAL STORAGE
let data = JSON.parse(localStorage.getItem("siswa")) || [];
// ambil data dari localStorage
// jika kosong → jadi array []

// FUNCTION RENDER DATA
function render(filter = "Semua") {

    list.innerHTML = "";
    // kosongkan tampilan dulu

    data.forEach((item, index) => {

        // filter data
        if (filter !== "Semua" && item.status !== filter) return;

        //MENENTUKAN WARNA STATUS
        let warna =
            item.status === "Hadir" ? "success" :
            item.status === "Izin" ? "warning" :
            "danger";

        // TAMBAH HTML KE LIST
        list.innerHTML += `
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">

                    <!-- FOTO -->
                    <img src="${item.foto}" style="height:200px; object-fit:cover;">

                    <div class="card-body text-center">

                        <!-- NAMA -->
                        <h5>${item.nama}</h5>

                        <!-- KELAS -->
                        <p class="text-muted">${item.kelas}</p>

                        <!-- STATUS -->
                        <span class="badge bg-${warna}">
                            ${item.status}
                        </span>

                        <br>

                        <!-- HAPUS -->
                        <button class="btn btn-danger btn-sm mt-2" onclick="hapus(${index})">
                            Hapus
                        </button>

                    </div>

                </div>
            </div>
        `;
    });
}

// EVENT SUBMIT FORM
form.addEventListener("submit", function(e){

    e.preventDefault();
    // cegah reload halaman

    // validasi input
    if (!nama.value || !kelas.value || !foto.value || !status.value) {
        alert("Semua field wajib diisi!");
        return;
    }

    // TAMBAH DATA
    data.push({
        nama: nama.value,
        kelas: kelas.value,
        foto: foto.value,
        status: status.value
    });

    // simpan ke localStorage
    localStorage.setItem("siswa", JSON.stringify(data));

    // reset form
    form.reset();

    // render ulang
    render();
});

// FUNCTION HAPUS DATA
function hapus(index) {

    data.splice(index, 1);
    // hapus data berdasarkan index

    localStorage.setItem("siswa", JSON.stringify(data));
    // update storage

    render();
    // tampilkan ulang
}

// FILTER
document.querySelectorAll(".filter").forEach(btn => {

    btn.addEventListener("click", function(){

        let filter = this.dataset.filter;
        // ambil nilai filter

        render(filter);
        // tampilkan sesuai filter

    });

});

// RENDER AWAL
render();
// jalankan pertama kali