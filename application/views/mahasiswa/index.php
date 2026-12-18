
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - CI3 Auth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f5f1ef;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            color: #393333;
        }

        .navbar {
            background: rgba(255,255,255,.95);
            border-bottom: 1px solid #e9dfdc;
            padding: 15px 0;
        }

        .brand {
            color: #762d3c;
            font-weight: 800;
            font-size: 21px;
            letter-spacing: -.5px;
        }

        .nav-link {
            color: #77706f;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #762d3c;
        }

        .page-container {
            max-width: 1050px;
            margin: 38px auto;
            padding: 0 15px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .small-heading {
            color: #a17b7c;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #632938;
            font-weight: 700;
            margin: 8px 0;
        }

        .page-description {
            color: #898180;
            font-size: 13px;
            margin: 0;
        }

        .content-card {
            position: relative;
            background: #fff;
            padding: 27px;
            border: 1px solid #eee4e1;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(87,48,48,.045);
            overflow: hidden;
        }

        .content-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #762d3c, #d6b1b2, #f1e5e1);
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            color: #63313e;
            margin-bottom: 7px;
        }

        .section-description {
            font-size: 13px;
            color: #918582;
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #665a58;
            margin-bottom: 7px;
        }

        .form-control {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            padding: 11px 13px;
            border: 1px solid #e6dcda;
            border-radius: 9px;
            background: #fdfcfc;
        }

        .form-control:focus {
            background: #fff;
            border-color: #a66b7a;
            box-shadow: 0 0 0 .2rem rgba(118,45,60,.09);
        }

        .btn-maroon {
            background: #762d3c;
            color: white;
            border: 1px solid #762d3c;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 18px;
            transition: .2s;
        }

        .btn-maroon:hover {
            background: #5e202e;
            border-color: #5e202e;
            color: white;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            font-size: 12px;
            border-radius: 8px;
        }

        .status-box {
            font-size: 12px;
            font-weight: 500;
        }

        .table {
            font-size: 13px;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: #f6eeee;
            color: #713746;
            font-weight: 800;
            padding: 13px;
            border-color: #eadfdd;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 13px;
            color: #625957;
            border-color: #eee7e5;
        }

        .table tbody tr:hover td {
            background: #fcf7f6;
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #fdfafa;
        }

        .table-responsive {
            border: 1px solid #eee4e1;
            border-radius: 10px;
        }

        .btn-edit,
        .btn-hapus {
            border: none;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-edit {
            background: #f3e8e9;
            color: #762d3c;
        }

        .btn-edit:hover {
            background: #762d3c;
            color: white;
        }

        .btn-hapus {
            background: #fce9e7;
            color: #b33b3b;
        }

        .btn-hapus:hover {
            background: #b33b3b;
            color: white;
        }

        .footer-note {
            color: #a69b98;
            font-size: 11px;
            text-align: center;
            margin: 23px 0;
        }

        @media (max-width: 768px) {
            .navbar .container {
                flex-wrap: wrap;
                gap: 12px;
            }

            .navbar .container > div {
                flex-wrap: wrap;
                gap: 12px !important;
            }

            .page-container {
                margin: 27px auto;
            }

            .content-card {
                padding: 22px 17px;
            }

            .page-title {
                font-size: 27px;
            }

            .section-title {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a href="<?= site_url('dashboard') ?>" class="brand text-decoration-none">
            CI3 Auth.
        </a>

        <div class="d-flex align-items-center gap-4">
            <a href="<?= site_url('dashboard') ?>" class="nav-link">
                Dashboard
            </a>

            <a href="<?= site_url('mahasiswa') ?>" class="nav-link active">
                Data Mahasiswa
            </a>

            <a href="<?= site_url('auth/logout') ?>"
               class="btn btn-outline-secondary btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container page-container">

    <div class="page-heading">
        <div class="small-heading">Student Information System</div>
        <h1 class="page-title">Data Mahasiswa</h1>
        <p class="page-description">
            Kelola informasi mahasiswa dengan mudah dan praktis.
        </p>
    </div>

    <!-- CARI DAN UPDATE DATA -->
    <div class="content-card mb-4" id="bagianEdit">

        <h4 class="section-title">Cari & Perbarui Data</h4>

        <p class="section-description">
            Cari mahasiswa berdasarkan ID dan perbarui informasinya tanpa reload halaman.
        </p>

        <div class="input-group mb-3">
            <input type="number" id="mhsId"
                   class="form-control" value="1" min="1">

            <button type="button" id="btnCari" class="btn btn-maroon">
                Cari Data
            </button>
        </div>

        <div id="mhsStatus" class="status-box mb-3"></div>

        <form id="formMahasiswa">

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" id="mhsNim"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" id="mhsNama"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="mhsEmail"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-maroon w-100">
                Simpan Perubahan
            </button>

        </form>

    </div>

    <!-- TAMBAH MAHASISWA -->
    <div class="content-card mb-4">

        <h4 class="section-title">Tambah Mahasiswa Baru</h4>

        <p class="section-description">
            Masukkan informasi mahasiswa baru ke dalam database.
        </p>

        <form id="formTambah">

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" id="tambahNim"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" id="tambahNama"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="tambahEmail"
                       class="form-control" required>
            </div>

            <div id="tambahStatus" class="status-box mb-3"></div>

            <button type="submit" class="btn btn-maroon w-100">
                + Tambah Mahasiswa
            </button>

        </form>

    </div>

    <!-- DAFTAR MAHASISWA -->
    <div class="content-card">

        <h4 class="section-title">Daftar Mahasiswa</h4>

        <p class="section-description">
            Seluruh data mahasiswa yang tersimpan di database.
        </p>

        <div id="daftarStatus" class="status-box mb-3"></div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelMahasiswa">
                    <tr>
                        <td colspan="5" class="text-center">
                            Memuat data...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

    </div>

    <div class="footer-note">
        © 2026 CI3 Auth · Student Information System
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    const baseUrl = "<?= site_url('mahasiswa') ?>";

    // MEMUAT SELURUH DATA MAHASISWA
    function loadMahasiswa() {

        $.ajax({
            url: baseUrl + '/daftar',
            type: 'GET',
            dataType: 'json',

            success: function(res) {

                $('#tabelMahasiswa').empty();

                if (!res || res.length === 0) {
                    $('#tabelMahasiswa').append(
                        '<tr><td colspan="5" class="text-center">Belum ada data mahasiswa</td></tr>'
                    );
                    return;
                }

                $.each(res, function(index, mhs) {

                    var row = $('<tr>');

                    row.append($('<td>').text(mhs.id));
                    row.append($('<td>').text(mhs.nim));
                    row.append($('<td>').text(mhs.nama));
                    row.append($('<td>').text(mhs.email));

                    // TOMBOL EDIT
                    var btnEdit = $('<button>')
                        .attr('type', 'button')
                        .addClass('btn-edit me-1')
                        .text('Edit')
                        .on('click', function() {
                            editMahasiswa(mhs.id);
                        });

                    // TOMBOL HAPUS
                    var btnHapus = $('<button>')
                        .attr('type', 'button')
                        .addClass('btn-hapus')
                        .text('Hapus')
                        .on('click', function() {
                            hapusMahasiswa(mhs.id, mhs.nama);
                        });

                    var kolomAksi = $('<td>')
                        .addClass('text-center text-nowrap')
                        .append(btnEdit, btnHapus);

                    row.append(kolomAksi);

                    $('#tabelMahasiswa').append(row);
                });

                $('#daftarStatus').text('');
            },

            error: function() {
                $('#daftarStatus')
                    .removeClass('text-success')
                    .addClass('text-danger')
                    .text('Gagal memuat daftar mahasiswa');
            }
        });
    }

    // MEMANGGIL DATA SAAT HALAMAN DIBUKA
    loadMahasiswa();

    // FUNGSI EDIT DATA MAHASISWA
    function editMahasiswa(id) {

        $('#mhsId').val(id);

        $.ajax({
            url: baseUrl + '/get_mahasiswa/' + id,
            type: 'GET',
            dataType: 'json',

            success: function(res) {

                if (res.error) {
                    $('#mhsStatus')
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text(res.error);
                    return;
                }

                $('#mhsNim').val(res.nim);
                $('#mhsNama').val(res.nama);
                $('#mhsEmail').val(res.email);

                $('#mhsStatus')
                    .removeClass('text-danger')
                    .addClass('text-success')
                    .text('Data mahasiswa berhasil dimuat. Silakan perbarui data.');

                $('html, body').animate({
                    scrollTop: $('#bagianEdit').offset().top - 20
                }, 400);
            },

            error: function() {
                $('#mhsStatus')
                    .removeClass('text-success')
                    .addClass('text-danger')
                    .text('Gagal mengambil data mahasiswa');
            }
        });
    }

    // FUNGSI HAPUS DATA MAHASISWA
    function hapusMahasiswa(id, nama) {

        if (!confirm('Apakah kamu yakin ingin menghapus data mahasiswa ' + nama + '?')) {
            return;
        }

        $.ajax({
            url: baseUrl + '/hapus',
            type: 'POST',
            dataType: 'json',
            data: {
                id: id
            },

            success: function(res) {

                if (res.status) {

                    $('#daftarStatus')
                        .removeClass('text-danger')
                        .addClass('text-success')
                        .text(res.pesan);

                    // MEMUAT ULANG TABEL TANPA RELOAD HALAMAN
                    loadMahasiswa();

                    // KOSONGKAN FORM JIKA DATA YANG DIHAPUS SEDANG DIEDIT
                    if ($('#mhsId').val() == id) {
                        $('#formMahasiswa')[0].reset();
                        $('#mhsId').val('');
                        $('#mhsStatus').text('');
                    }

                } else {

                    $('#daftarStatus')
                        .removeClass('text-success')
                        .addClass('text-danger')
                        .text(res.pesan);
                }
            },

            error: function() {
                $('#daftarStatus')
                    .removeClass('text-success')
                    .addClass('text-danger')
                    .text('Gagal menghapus data mahasiswa');
            }
        });
    }

    // AJAX MENCARI DATA MAHASISWA
    $('#btnCari').click(function() {

        var id = $('#mhsId').val();

        if (!id) {
            $('#mhsStatus')
                .removeClass('text-success')
                .addClass('text-danger')
                .text('Masukkan ID mahasiswa terlebih dahulu.');
            return;
        }

        $('#mhsStatus')
            .removeClass('text-danger text-success')
            .addClass('text-muted')
            .text('Mencari data...');

        $.ajax({
            url: baseUrl + '/get_mahasiswa/' + id,
            type: 'GET',
            dataType: 'json',

            success: function(res) {

                if (res.error) {
                    $('#mhsStatus')
                        .removeClass('text-muted')
                        .addClass('text-danger')
                        .text(res.error);
                    return;
                }

                $('#mhsNim').val(res.nim);
                $('#mhsNama').val(res.nama);
                $('#mhsEmail').val(res.email);

                $('#mhsStatus').text('');
            },

            error: function() {
                $('#mhsStatus')
                    .removeClass('text-muted')
                    .addClass('text-danger')
                    .text('Gagal memuat data');
            }
        });
    });

    // AJAX MEMPERBARUI DATA MAHASISWA
    $('#formMahasiswa').submit(function(e) {

        e.preventDefault();

        $('#mhsStatus')
            .removeClass('text-danger text-success')
            .addClass('text-muted')
            .text('Menyimpan...');

        $.ajax({
            url: baseUrl + '/update',
            type: 'POST',
            dataType: 'json',

            data: {
                id: $('#mhsId').val(),
                nim: $('#mhsNim').val(),
                nama: $('#mhsNama').val(),
                email: $('#mhsEmail').val()
            },

            success: function(res) {

                if (res.status) {
                    $('#mhsStatus')
                        .removeClass('text-muted text-danger')
                        .addClass('text-success')
                        .text(res.pesan);

                    loadMahasiswa();

                } else {
                    $('#mhsStatus')
                        .removeClass('text-muted text-success')
                        .addClass('text-danger')
                        .text(res.pesan);
                }
            },

            error: function() {
                $('#mhsStatus')
                    .removeClass('text-muted')
                    .addClass('text-danger')
                    .text('Gagal memperbarui data');
            }
        });
    });

    // AJAX MENAMBAHKAN DATA MAHASISWA
    $('#formTambah').submit(function(e) {

        e.preventDefault();

        $('#tambahStatus')
            .removeClass('text-danger text-success')
            .addClass('text-muted')
            .text('Menambahkan data...');

        $.ajax({
            url: baseUrl + '/tambah',
            type: 'POST',
            dataType: 'json',

            data: {
                nim: $('#tambahNim').val(),
                nama: $('#tambahNama').val(),
                email: $('#tambahEmail').val()
            },

            success: function(res) {

                if (res.status) {
                    $('#tambahStatus')
                        .removeClass('text-muted text-danger')
                        .addClass('text-success')
                        .text(res.pesan);

                    $('#formTambah')[0].reset();

                    loadMahasiswa();

                } else {
                    $('#tambahStatus')
                        .removeClass('text-muted text-success')
                        .addClass('text-danger')
                        .text(res.pesan);
                }
            },

            error: function() {
                $('#tambahStatus')
                    .removeClass('text-muted')
                    .addClass('text-danger')
                    .text('Gagal menambahkan data');
            }
        });
    });

});
</script>

</body>
</html>
