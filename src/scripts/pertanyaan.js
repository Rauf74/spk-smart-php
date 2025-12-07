$(document).ready(function () {
    const apiUrl = '../server/api/api-pertanyaan.php';

    // Ambil semua alternatif untuk membuat tabel pertanyaan masing-masing
    $.getJSON(`${apiUrl}?action=alternatif-options`, function (response) {
        response.data.forEach(alternatif => {
            const tableId = `tablePertanyaan_${alternatif.id_alternatif}`;

            // Buat elemen tabel dinamis
            const tableHtml = `
                <h5 class="mt-4">Prodi: ${alternatif.nama_alternatif}</h5>
                <button type="button" class="btn btn-primary m-1 mt-3 tambahPertanyaan" data-id-alternatif="${alternatif.id_alternatif}">Tambah Pertanyaan</button>
                <table id="${tableId}" class="table table-striped" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kriteria</th>
                            <th>Teks Pertanyaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `;
            $('#container-pertanyaan').append(tableHtml);

            // Inisialisasi DataTable untuk pertanyaan per alternatif
            $(`#${tableId}`).DataTable({
                ajax: {
                    url: `${apiUrl}?action=list&id_alternatif=${alternatif.id_alternatif}`,
                    dataSrc: 'data'
                },
                order: [[1, 'asc']], // Urutkan berdasarkan kriteria
                scrollX: true,
                columns: [
                    {
                        data: null,
                        className: 'text-center'
                    },
                    { data: 'nama_kriteria', className: 'text-center' },
                    { data: 'teks_pertanyaan', className: 'text-center' },
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return `
                                <button class="btn btn-warning btn-sm edit-pert-btn" data-id="${row.id_pertanyaan}" data-ida="${row.id_alternatif}">Edit</button>
                                <button class="btn btn-danger btn-sm delete-pert-btn" data-id="${row.id_pertanyaan}" data-ida="${row.id_alternatif}">Hapus</button>
                            `;
                        }
                    }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                    infoEmpty: "Tidak ada data yang tersedia",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
                drawCallback: function () {
                    this.api()
                        .column(0, { search: 'applied', order: 'applied' })
                        .nodes()
                        .each((cell, i) => (cell.innerHTML = i + 1));
                }
            });
        });
    });

    // Variabel untuk menyimpan opsi kriteria
    let kriteriaOptions = [];
    $.getJSON(`${apiUrl}?action=kriteria-options`, function (response) {
        kriteriaOptions = response.data;
    });

    // Tambah Pertanyaan
    $(document).on('click', '.tambahPertanyaan', function () {
        const idAlternatif = $(this).data('id-alternatif');

        $('#modalTitlePert').text('Tambah Pertanyaan');
        $('#pertanyaanForm')[0].reset();
        $('#formActionPert').val('add');
        $('#id_pertanyaan').val('');
        $('#id_alternatif').val(idAlternatif);
        $('#id_kriteria').empty();

        // Isi dropdown kriteria
        kriteriaOptions.forEach(option => {
            $('#id_kriteria').append(`<option value="${option.id_kriteria}">${option.nama_kriteria}</option>`);
        });

        $('#pertanyaanModal').modal('show');
    });

    // Edit Pertanyaan
    $(document).on('click', '.edit-pert-btn', function () {
        const id = $(this).data('id');
        const idAlternatif = $(this).data('ida');

        Swal.fire({
            title: 'Memuat Data',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.getJSON(`${apiUrl}?action=single&id=${id}`, function (data) {
            if (data.success) {
                const pert = data.data;

                $('#modalTitlePert').text('Edit Pertanyaan');
                $('#id_pertanyaan').val(pert.id_pertanyaan);
                $('#teks_pertanyaan').val(pert.teks_pertanyaan);
                $('#id_alternatif').val(pert.id_alternatif);
                $('#id_kriteria').empty();

                // Isi dropdown kriteria
                kriteriaOptions.forEach(option => {
                    $('#id_kriteria').append(`<option value="${option.id_kriteria}" ${option.id_kriteria == pert.id_kriteria ? 'selected' : ''}>${option.nama_kriteria}</option>`);
                });

                $('#formActionPert').val('edit');
                Swal.close();
                $('#pertanyaanModal').modal('show');
            } else {
                Swal.fire('Error', 'Data tidak ditemukan', 'error');
            }
        });
    });

    // Delete Pertanyaan
    $(document).on('click', '.delete-pert-btn', function () {
        const id = $(this).data('id');
        const idAlternatif = $(this).data('ida');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus pertanyaan ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${apiUrl}?action=delete`,
                    type: 'POST',
                    data: JSON.stringify({ id: id }),
                    contentType: 'application/json',
                    success: function () {
                        $(`#tablePertanyaan_${idAlternatif}`).DataTable().ajax.reload();
                        Swal.fire('Berhasil', 'Pertanyaan berhasil dihapus', 'success');
                    },
                    error: function () {
                        Swal.fire('Gagal', 'Gagal menghapus data', 'error');
                    }
                });
            }
        });
    });

    // Submit form pertanyaan
    $('#pertanyaanForm').on('submit', function (e) {
        e.preventDefault();

        const formData = {
            id_kriteria: $('#id_kriteria').val(),
            id_alternatif: $('#id_alternatif').val(),
            teks_pertanyaan: $('#teks_pertanyaan').val()
        };

        const action = $('#formActionPert').val();
        const idPert = $('#id_pertanyaan').val();

        Swal.fire({
            title: 'Konfirmasi',
            text: action === 'add' ? 'Tambah pertanyaan ini?' : 'Edit pertanyaan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                let ajaxOptions = {
                    url: `${apiUrl}?action=${action}`,
                    type: action === 'add' ? 'POST' : 'PUT',
                    contentType: 'application/json',
                    data: JSON.stringify(
                        action === 'add' ? formData : { ...formData, id_pertanyaan: idPert }
                    ),
                    success: function (response) {
                        if (response.success === false) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.error + '\nperubahan tidak tersimpan.',
                                confirmButtonText: 'Tutup'
                            });
                        } else if (response.success === true) {
                            $('#pertanyaanModal').modal('hide');
                            $(`#tablePertanyaan_${formData.id_alternatif}`).DataTable().ajax.reload();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: `Pertanyaan berhasil ${action === 'add' ? 'ditambahkan' : 'diedit'}`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Respons server tidak valid.\nperubahan tidak tersimpan.',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal menyimpan data: ' + error + '\nperubahan tidak tersimpan.',
                            confirmButtonText: 'Tutup'
                        });
                    }
                };
                $.ajax(ajaxOptions);
            }
        });
    });
});