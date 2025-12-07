$(document).ready(function () {
    const apiUrl = '../server/api/api-kriteria.php';

    var table = $('#myTableKriteria').DataTable({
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
            { data: 'kode_kriteria', className: 'text-center' },
            { data: 'nama_kriteria', className: 'text-center' },
            { data: 'jenis', className: 'text-center' },
            { data: 'bobot', className: 'text-center' },
            {
                data: null,
                className: 'text-center',
                render: function (data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm edit-btn" data-id="${row.id_kriteria}">Edit</button>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="${row.id_kriteria}">Hapus</button>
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
        },
        // Callback setelah tabel di-render untuk memperbarui model card dan infografis
        drawCallback: function () {
            let data = this.api().rows().data().toArray();
            updateModelCardAndInfografis(data);
        }
    });

    // Fungsi untuk memperbarui model card dan infografis
    function updateModelCardAndInfografis(data) {
        // Hitung total bobot
        let totalBobot = data.reduce((sum, item) => sum + parseFloat(item.bobot || 0), 0).toFixed(2);
        $('#totalBobot').text(totalBobot + '%');
        $('#bobotProgress').css('width', totalBobot + '%').attr('aria-valuenow', totalBobot);
        if (totalBobot > 100) {
            $('#bobotProgress').removeClass('bg-success').addClass('bg-danger');
            $('#totalBobot').removeClass('text-success').addClass('text-danger');
        } else {
            $('#bobotProgress').removeClass('bg-danger').addClass('bg-success');
            $('#totalBobot').removeClass('text-danger').addClass('text-success');
        }

        // Hitung jumlah kriteria
        let jumlahKriteria = data.length;
        $('#jumlahKriteria').text(jumlahKriteria);

        // Hitung jumlah kriteria Benefit dan Cost
        let jumlahBenefit = data.filter(item => item.jenis === 'Benefit').length;
        let jumlahCost = data.filter(item => item.jenis === 'Cost').length;
        $('#jumlahBenefit').text(jumlahBenefit);
        $('#jumlahCost').text(jumlahCost);
    }

    $('#tambah').on('click', function () {
        $('#modalTitle').text('Tambah Kriteria');
        $('#kriteriaForm')[0].reset();
        $('#formAction').val('add');
        $('#id_kriteria').val('');
        $('#kriteriaModal').modal('show');
    });

    $('#myTableKriteria').on('click', '.edit-btn', function () {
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
                const result = data.data.find(item => item.id_kriteria == id);
                Swal.close();

                if (result) {
                    $('#modalTitle').text('Edit Kriteria');
                    $('#id_kriteria').val(result.id_kriteria);
                    $('#kode_kriteria').val(result.kode_kriteria);
                    $('#nama_kriteria').val(result.nama_kriteria);
                    $('#jenis').val(result.jenis);
                    $('#bobot').val(result.bobot);
                    $('#formAction').val('edit');
                    $('#kriteriaModal').modal('show');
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

    $('#myTableKriteria').on('click', '.delete-btn', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus kriteria ini?',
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
                            text: 'Kriteria berhasil dihapus',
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

    $('#kriteriaForm').on('submit', function (e) {
        e.preventDefault();

        var formData = {
            kode_kriteria: $('#kode_kriteria').val(),
            nama_kriteria: $('#nama_kriteria').val(),
            jenis: $('#jenis').val(),
            bobot: parseFloat($('#bobot').val())
        };

        // Validasi input bobot
        if (isNaN(formData.bobot) || formData.bobot < 0 || formData.bobot > 100) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal ' + ($('#formAction').val() === 'add' ? 'Menambahkan' : 'Mengedit') + ' Kriteria',
                text: 'Bobot harus berupa angka antara 0 dan 100 dengan titik sebagai desimal (contoh: 25.5).',
                confirmButtonText: 'Tutup'
            });
            return;
        }

        let action = $('#formAction').val();
        let id = $('#id_kriteria').val();

        // Validasi bobot sebelum melanjutkan
        let isValid = true;
        $.ajax({
            url: `${apiUrl}?action=list`,
            type: 'GET',
            async: false, // Sinkron untuk memastikan data sudah tersedia
            success: function (data) {
                let currentTotalBobot = 0;
                data.data.forEach(item => {
                    if (action === 'edit' && item.id_kriteria == id) {
                        // Kurangi bobot lama jika sedang edit
                        currentTotalBobot -= parseFloat(item.bobot) || 0;
                    }
                    currentTotalBobot += parseFloat(item.bobot) || 0;
                });
                currentTotalBobot += formData.bobot;

                if (currentTotalBobot > 100) {
                    isValid = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal ' + (action === 'add' ? 'Menambahkan' : 'Mengedit') + ' Kriteria',
                        text: 'Total bobot melebihi 100%.',
                        confirmButtonText: 'Tutup'
                    });
                }
            },
            error: function (xhr, status, error) {
                isValid = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal memuat data: ' + error,
                    confirmButtonText: 'Tutup'
                });
            }
        });

        if (!isValid) {
            return; // Hentikan proses jika validasi gagal
        }

        let confirmText = (action === 'add') ? 'menambahkan data kriteria ini?' : 'mengedit data kriteria ini?';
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
                    contentType: 'application/json',
                    success: function (response) {
                        if (response.success === false && response.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal ' + (action === 'add' ? 'Menambahkan' : 'Mengedit') + ' Kriteria',
                                text: response.error,
                                confirmButtonText: 'Tutup'
                            });
                            return;
                        }
                        $('#kriteriaModal').modal('hide');
                        table.ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: `Data kriteria berhasil ${(action === 'add') ? 'ditambahkan' : 'diperbarui'}`,
                            timer: 1500,
                            showConfirmButton: false
                        });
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

                if (action === 'add') {
                    ajaxOptions.url = `${apiUrl}?action=add`;
                    ajaxOptions.type = 'POST';
                    ajaxOptions.data = JSON.stringify(formData);
                } else if (action === 'edit') {
                    ajaxOptions.url = `${apiUrl}?action=edit`;
                    ajaxOptions.type = 'PUT';
                    ajaxOptions.data = JSON.stringify({ ...formData, id_kriteria: id });
                }

                $.ajax(ajaxOptions);
            }
        });
    });
});