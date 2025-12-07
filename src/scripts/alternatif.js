$(document).ready(function () {
    const apiUrl = '../server/api/api-alternatif.php';

    var table = $('#myTableAlternatif').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: apiUrl + '?action=list',
            type: 'GET',
            dataSrc: 'data'
        },
        scrollX: true,
        columns: [
            {
                data: null,
                className: 'text-center',
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'kode_alternatif', className: 'text-center' },
            { data: 'nama_alternatif', className: 'text-center' },
            {
                data: null,
                className: 'text-center',
                render: function (data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm edit-btn" data-id="${row.id_alternatif}">Edit</button>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="${row.id_alternatif}">Hapus</button>
                    `;
                }
            }
        ],
        responsive: true,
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
        }
    });

    $('#tambah').on('click', function () {
        $('#modalTitle').text('Tambah Alternatif');
        $('#alternatifForm')[0].reset();
        $('#formAction').val('add');
        $('#alternatifModal').modal('show');
    });

    $('#myTableAlternatif').on('click', '.edit-btn', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Memuat Data',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: `${apiUrl}?action=list`,
            type: 'GET',
            success: function (data) {
                const result = data.data.find(item => item.id_alternatif == id);
                Swal.close();

                if (result) {
                    $('#modalTitle').text('Edit Alternatif');
                    $('#id_alternatif').val(result.id_alternatif);
                    $('#kode_alternatif').val(result.kode_alternatif);
                    $('#nama_alternatif').val(result.nama_alternatif);
                    $('#formAction').val('edit');
                    $('#alternatifModal').modal('show');
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal memuat data: ' + error,
                    confirmButtonText: 'Tutup'
                });
            }
        });
    });

    $('#myTableAlternatif').on('click', '.delete-btn', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus alternatif ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses',
                    text: 'Sedang menghapus data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: `${apiUrl}?action=delete`,
                    type: 'POST',
                    data: JSON.stringify({ id: id }),
                    contentType: 'application/json',
                    success: function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data Alternatif berhasil dihapus',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        table.ajax.reload();
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal menghapus data: ' + error,
                            confirmButtonText: 'Tutup'
                        });
                    }
                });
            }
        });
    });

    $('#alternatifForm').on('submit', function (e) {
        e.preventDefault();

        var formData = {
            kode_alternatif: $('#kode_alternatif').val(),
            nama_alternatif: $('#nama_alternatif').val()
        };

        let action = $('#formAction').val();
        let id = $('#id_alternatif').val();

        let confirmText = (action === 'add') ? 'menambahkan alternatif ini?' : 'mengedit alternatif ini?';
        let confirmButtonText = (action === 'add') ? 'Ya, Tambahkan!' : 'Ya, Simpan!';

        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${confirmText}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses',
                    text: 'Sedang menyimpan data...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let ajaxOptions = {
                    url: `${apiUrl}?action=${action}`,
                    type: (action === 'add') ? 'POST' : 'PUT',
                    contentType: 'application/json',
                    data: JSON.stringify(
                        (action === 'edit')
                            ? { ...formData, id_alternatif: id }
                            : formData
                    ),
                    success: function (response) {
                        if (response.success === false) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.error || 'Kode Alternatif atau Nama Alternatif sudah digunakan.\nperubahan tidak tersimpan.',
                                confirmButtonText: 'Tutup'
                            });
                        } else if (response.success === true) {
                            $('#alternatifModal').modal('hide');
                            table.ajax.reload();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `Data Alternatif berhasil ${(action === 'add') ? 'ditambahkan' : 'diperbarui'}`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Respons server tidak valid.',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal menyimpan data: ' + error,
                            confirmButtonText: 'Tutup'
                        });
                    }
                };

                $.ajax(ajaxOptions);
            }
        });
    });
});