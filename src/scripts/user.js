$(document).ready(function () {
    const apiUrl = '../server/api/api-user.php';
    const currentUserId = $('#current-user-id').val();

    var table = $('#myTableUser').DataTable({
        processing: false, // Nonaktifkan animasi loading bawaan DataTables secara default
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
            { data: 'nama_user', className: 'text-center' },
            { 
                data: 'jenis_kelamin', 
                className: 'text-center',
                render: function (data) {
                    return data ? data : '-';
                }
            },
            { data: 'username', className: 'text-center' },
            { 
                data: 'password', 
                className: 'text-center',
                render: function () {
                    return '********';
                }
            },
            { 
                data: 'role', 
                className: 'text-center',
                render: function (data) {
                    return data === 'Guru BK' ? 'Guru BK' : 'Siswa';
                }
            },
            { 
                data: 'nis', 
                className: 'text-center',
                render: function (data) {
                    return data || '-';
                }
            },
            {
                data: 'is_logged_in',
                className: 'text-center',
                render: function (data) {
                    const status = parseInt(data, 10);
                    return status === 1 ? '<span class="badge bg-success">Online</span>' : '<span class="badge bg-secondary">Offline</span>';
                }
            },
            {
                data: null,
                className: 'text-center',
                render: function (data, type, row) {
                    let deleteButton = `<button class="btn btn-danger btn-sm delete-btn" data-id="${row.id_user}"`;
                    if (row.id_user === currentUserId) {
                        deleteButton += ' disabled data-bs-toggle="tooltip" data-bs-placement="top" title="Tidak dapat menghapus user yang sedang login"';
                    }
                    deleteButton += `>Hapus</button>`;
                    return `
                        <button class="btn btn-warning btn-sm edit-btn" data-id="${row.id_user}">Edit</button>
                        ${deleteButton}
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
        drawCallback: function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });

    // Auto-refresh DataTables setiap 10 detik tanpa animasi loading
    setInterval(function () {
        table.ajax.reload(null, false); // Parameter kedua false agar paging tidak direset
    }, 10000);

    // Tombol Refresh manual dengan animasi loading
    $('#refreshTable').on('click', function () {
        Swal.fire({
            title: 'Memperbarui Data',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        table.ajax.reload(function () {
            Swal.close();
        }, false);
    });

    $('#tambah').on('click', function () {
        $('#modalTitle').text('Tambah User');
        $('#userForm')[0].reset();
        $('#formAction').val('add');
        $('#id_user').val('');
        $('#password').attr('required', true);
        $('#passwordHelp').text('Masukkan password untuk user baru');
        $('#role').val('Siswa');
        $('#nis').val('');
        $('#jenis_kelamin').val(''); // Reset jenis kelamin
        $('#userModal').modal('show');
    });

    $('#myTableUser').on('click', '.edit-btn', function () {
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
                const result = data.data.find(item => item.id_user == id);
                Swal.close();

                if (result) {
                    $('#modalTitle').text('Edit User');
                    $('#id_user').val(result.id_user);
                    $('#nama_user').val(result.nama_user);
                    $('#jenis_kelamin').val(result.jenis_kelamin || ''); // Isi jenis kelamin
                    $('#username').val(result.username);
                    $('#password').val('').attr('required', false);
                    $('#passwordHelp').text('Kosongkan jika tidak ingin mengubah password');
                    $('#role').val(result.role);
                    $('#nis').val(result.nis || '');
                    $('#formAction').val('edit');
                    $('#userModal').modal('show');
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

    $('#myTableUser').on('click', '.delete-btn', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus user ini?',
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
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data user berhasil dihapus',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.error || 'Terjadi kesalahan saat menghapus data',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal menghapus data: ' + error,
                            confirmButtonText: 'Tutup'
                        });
                        table.ajax.reload();
                    }
                });
            }
        });
    });

    $('#userForm').on('submit', function (e) {
        e.preventDefault();

        var formData = {
            nama_user: $('#nama_user').val(),
            jenis_kelamin: $('#jenis_kelamin').val() || null, // Tambahkan jenis kelamin
            username: $('#username').val(),
            password: $('#password').val(),
            role: $('#role').val(),
            nis: $('#nis').val() || null
        };

        let action = $('#formAction').val();
        let id = $('#id_user').val();

        let confirmText = (action === 'add') ? 'menambahkan data user ini?' : 'mengedit data user ini?';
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
                        if (response.success) {
                            $('#userModal').modal('hide');
                            table.ajax.reload();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: `Data user berhasil ${(action === 'add') ? 'ditambahkan' : 'diperbarui'}`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.error || 'Terjadi kesalahan saat menyimpan data',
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

                if (action === 'add') {
                    ajaxOptions.url = `${apiUrl}?action=add`;
                    ajaxOptions.type = 'POST';
                    ajaxOptions.data = JSON.stringify(formData);
                } else if (action === 'edit') {
                    ajaxOptions.url = `${apiUrl}?action=edit`;
                    ajaxOptions.type = 'PUT';
                    ajaxOptions.data = JSON.stringify({ ...formData, id_user: id });
                }

                $.ajax(ajaxOptions);
            }
        });
    });
});