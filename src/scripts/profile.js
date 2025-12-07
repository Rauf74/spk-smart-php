$(document).ready(function () {
    const apiUrl = '../server/api/api-user.php';  // Path yang benar ke API untuk mengambil data user

    // Fungsi untuk memuat data profil
    function loadProfileData() {
        const userId = $('.card').data('user-id');
        $.ajax({
            url: apiUrl + '?action=list',
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                const user = response.data.find(item => item.id_user == userId);
                if (user) {
                    $('#nama_lengkap').text(user.nama_user);
                    $('#username_display').text('@' + user.username);
                    $('#user_id_display').text('#' + String(user.id_user).padStart(4, '0'));
                    $('#status_akun').html(user.is_logged_in == 1 ? '<span class="badge bg-success rounded-3 fw-semibold">Online</span>' : '<span class="badge bg-secondary rounded-3 fw-semibold">Offline</span>');
                    $('#jenis_kelamin_display').text(user.jenis_kelamin || '-');
                    $('#nis_display').text(user.nis || '-');
                    $('#edit_nama_user').val(user.nama_user);
                    $('#edit_username').val(user.username);
                    $('#edit_jenis_kelamin').val(user.jenis_kelamin || '');
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat memuat data profil',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    // Muat data profil saat halaman dibuka
    loadProfileData();

    // Handle edit profile form
    $('#editProfileForm').on('submit', function (e) {
        e.preventDefault();

        // Tampilkan konfirmasi sebelum submit
        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menyimpan perubahan profil?',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../server/api/api-profile.php',  // Menggunakan apiUrl yang benar
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#editProfileModal').modal('hide');
                                setTimeout(function () {
                                    location.reload();
                                }, 500);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat memproses permintaan',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Handle change password form
    $('#changePasswordForm').on('submit', function (e) {
        e.preventDefault();

        var newPassword = $('#new_password').val();
        var confirmPassword = $('#confirm_password').val();

        if (newPassword !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Konfirmasi password tidak cocok!',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Tampilkan konfirmasi sebelum submit
        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin mengubah password?',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../server/api/api-profile.php',  // Menggunakan apiUrl yang benar
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#changePasswordModal').modal('hide');
                                $('#changePasswordForm')[0].reset();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat memproses permintaan',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Reset forms when modals are hidden
    $('#editProfileModal').on('hidden.bs.modal', function () {
        $('#editProfileForm')[0].reset();
    });

    $('#changePasswordModal').on('hidden.bs.modal', function () {
        $('#changePasswordForm')[0].reset();
    });

    // Password strength indicator with SweetAlert2
    $(document).on('input', '#new_password', function () {
        const password = $(this).val();
        let strength = 0;
        let strengthText = '';
        let strengthClass = '';

        if (password.length >= 6) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        switch (strength) {
            case 0:
            case 1:
                strengthText = 'Lemah';
                strengthClass = 'text-danger';
                break;
            case 2:
            case 3:
                strengthText = 'Sedang';
                strengthClass = 'text-warning';
                break;
            case 4:
            case 5:
                strengthText = 'Kuat';
                strengthClass = 'text-success';
                break;
        }

        // Remove existing indicator if any
        $('.password-strength').remove();
        $(this).after(`<div class="password-strength mt-1"><small class="${strengthClass}">Kekuatan Password: ${strengthText}</small></div>`);
    });
});