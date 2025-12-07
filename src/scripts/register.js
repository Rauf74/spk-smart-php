$(document).ready(function () {
    var apiUrl = '../server/api/api-register.php';

    // Enhanced form submission
    $('#registerForm').on('submit', function (e) {
        e.preventDefault();

        var formData = {
            nama_user: $('#nama_user').val().trim(),
            username: $('#username').val().trim(),
            password: $('#password').val(),
            nis: $('#nis').val().trim(),
            jenis_kelamin: $('#jenis_kelamin').val()
        };

        // Client-side validation
        if (!validateForm(formData)) {
            return;
        }

        // Enhanced confirmation dialog
        Swal.fire({
            title: '<i class="bi bi-person-check text-primary"></i><br>Konfirmasi Pendaftaran',
            html: `
                <div class="text-start mt-3">
                    <p class="mb-2"><strong>Nama:</strong> ${formData.nama_user}</p>
                    <p class="mb-2"><strong>Username:</strong> ${formData.username}</p>
                    <p class="mb-2"><strong>Jenis Kelamin:</strong> ${formData.jenis_kelamin || 'Tidak Dipilih'}</p>
                    <p class="mb-2"><strong>NIS:</strong> ${formData.nis}</p>
                </div>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Pastikan data yang Anda masukkan sudah benar.
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-check-circle me-1"></i>Ya, Daftar Sekarang!',
            cancelButtonText: '<i class="bi bi-x-circle me-1"></i>Periksa Kembali',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'rounded-3',
                cancelButton: 'rounded-3'
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                processRegistration(formData);
            }
        });
    });

    // Process registration function
    function processRegistration(formData) {
        // Show loading with modern design
        Swal.fire({
            title: '<div class="spinner-border text-primary mb-3" role="status"></div>',
            html: `
                <h5 class="mb-3">Sedang Memproses Pendaftaran</h5>
                <div class="progress mb-3">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         role="progressbar" style="width: 0%"></div>
                </div>
                <p class="text-muted mb-0">Mohon tunggu sebentar...</p>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-4'
            },
            didOpen: function () {
                // Animate progress bar
                let progress = 0;
                const progressBar = document.querySelector('.progress-bar');
                const interval = setInterval(() => {
                    progress += 10;
                    progressBar.style.width = progress + '%';
                    if (progress >= 90) {
                        clearInterval(interval);
                    }
                }, 100);
            }
        });

        // AJAX request
        $.ajax({
            url: apiUrl + '?action=register',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            timeout: 10000, // 10 seconds timeout
            success: function (response) {
                if (response.success) {
                    // Success animation
                    Swal.fire({
                        icon: 'success',
                        title: '<i class="bi bi-check-circle-fill text-success"></i><br>Pendaftaran Berhasil!',
                        html: `
                            <div class="alert alert-success mt-3">
                                <i class="bi bi-shield-check me-2"></i>
                                Akun siswa berhasil didaftarkan dalam sistem SPK.
                            </div>
                            <p class="mb-3">Selamat datang, <strong>${formData.nama_user}</strong>!</p>
                            <p class="text-muted">Anda akan dialihkan ke halaman login...</p>
                        `,
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'rounded-4'
                        },
                        didOpen: function () {
                            // Confetti animation
                            confetti({
                                particleCount: 100,
                                spread: 70,
                                origin: { y: 0.6 }
                            });
                        }
                    }).then(function () {
                        window.location.href = 'login.php';
                    });
                } else if (response.error) {
                    showErrorMessage(response.error);
                }
            },
            error: function (xhr, status, error) {
                let errorMessage = 'Terjadi kesalahan sistem.';
                
                if (status === 'timeout') {
                    errorMessage = 'Koneksi timeout. Periksa koneksi internet Anda.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Tidak dapat menghubungi server. Periksa koneksi internet.';
                } else if (xhr.status >= 500) {
                    errorMessage = 'Terjadi kesalahan pada server. Coba lagi nanti.';
                }

                showErrorMessage(errorMessage + ' (' + error + ')');
            }
        });
    }

    // Show error message function
    function showErrorMessage(message) {
        Swal.fire({
            icon: 'error',
            title: '<i class="bi bi-exclamation-triangle text-danger"></i><br>Pendaftaran Gagal',
            html: `
                <div class="alert alert-danger mt-3">
                    <i class="bi bi-x-circle me-2"></i>
                    ${message}
                </div>
                <p class="text-muted">Silakan periksa data Anda dan coba lagi.</p>
            `,
            confirmButtonText: '<i class="bi bi-arrow-clockwise me-1"></i>Coba Lagi',
            confirmButtonColor: '#dc3545',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'rounded-3'
            }
        });
    }

    // Client-side validation
    function validateForm(data) {
        let isValid = true;
        let errors = [];

        // Name validation
        if (!data.nama_user || data.nama_user.length < 3) {
            errors.push('Nama lengkap minimal 3 karakter');
            $('#nama_user').addClass('is-invalid');
            isValid = false;
        } else {
            $('#nama_user').removeClass('is-invalid').addClass('is-valid');
        }

        // Username validation
        if (!data.username || data.username.length < 4) {
            errors.push('Username minimal 4 karakter');
            $('#username').addClass('is-invalid');
            isValid = false;
        } else if (!/^[a-zA-Z0-9_]+$/.test(data.username)) {
            errors.push('Username hanya boleh mengandung huruf, angka, dan underscore');
            $('#username').addClass('is-invalid');
            isValid = false;
        } else {
            $('#username').removeClass('is-invalid').addClass('is-valid');
        }

        // Password validation
        if (!data.password || data.password.length < 6) {
            errors.push('Password minimal 6 karakter');
            $('#password').addClass('is-invalid');
            isValid = false;
        } else {
            $('#password').removeClass('is-invalid').addClass('is-valid');
        }

        // NIS validation
        if (!data.nis || !/^[0-9]+$/.test(data.nis)) {
            errors.push('NIS harus berupa angka');
            $('#nis').addClass('is-invalid');
            isValid = false;
        } else if (data.nis.length < 4) {
            errors.push('NIS minimal 4 digit');
            $('#nis').addClass('is-invalid');
            isValid = false;
        } else {
            $('#nis').removeClass('is-invalid').addClass('is-valid');
        }

        // Jenis Kelamin validation
        if (!data.jenis_kelamin || data.jenis_kelamin === '') {
            errors.push('Jenis kelamin wajib dipilih');
            $('#jenis_kelamin').addClass('is-invalid');
            isValid = false;
        } else {
            $('#jenis_kelamin').removeClass('is-invalid').addClass('is-valid');
        }

        // Show validation errors
        if (!isValid) {
            Swal.fire({
                icon: 'warning',
                title: '<i class="bi bi-exclamation-triangle text-warning"></i><br>Data Tidak Valid',
                html: `
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Silakan perbaiki kesalahan berikut:
                    </div>
                    <ul class="text-start mt-3">
                        ${errors.map(error => `<li>${error}</li>`).join('')}
                    </ul>
                `,
                confirmButtonText: '<i class="bi bi-pencil me-1"></i>Perbaiki Data',
                confirmButtonColor: '#ffc107',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'rounded-3'
                }
            });
        }

        return isValid;
    }

    // Real-time validation on input
    $('#registerForm').on('input', 'input', function () {
        const $input = $(this);
        const value = $input.val().trim();
        
        // Remove previous validation classes
        $input.removeClass('is-invalid is-valid');
        
        // Add success animation on valid input
        if (value && $input[0].checkValidity()) {
            setTimeout(() => {
                $input.addClass('is-valid');
            }, 300);
        }
    });

    // Enhanced input focus effects
    $('.form-control').on('focus', function() {
        $(this).closest('.input-group').addClass('shadow-sm border-primary');
    }).on('blur', function() {
        $(this).closest('.input-group').removeClass('shadow-sm border-primary');
    });

    // Auto-format NIS input (numbers only)
    $('#nis').on('input', function() {
        let value = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(value);
    });

    // Username format (alphanumeric and underscore)
    $('#username').on('input', function() {
        let value = $(this).val().replace(/[^a-zA-Z0-9_]/g, '').toLowerCase();
        $(this).val(value);
    });

    // Show/hide password strength indicator
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = getPasswordStrength(password);
        
        // Remove existing feedback
        $('#registerForm .password-strength').remove();
        
        if (password.length > 0) {
            const strengthHtml = `
                <div class="password-strength mt-2">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar ${strength.class}" role="progressbar" 
                             style="width: ${strength.width}%"></div>
                    </div>
                    <small class="text-muted">${strength.text}</small>
                </div>
            `;
            $(this).closest('.mb-4').append(strengthHtml);
        }
    });

    // Password strength calculator
    function getPasswordStrength(password) {
        let score = 0;
        if (password.length >= 6) score += 1;
        if (password.length >= 8) score += 1;
        if (/[A-Z]/.test(password)) score += 1;
        if (/[0-9]/.test(password)) score += 1;
        if (/[^A-Za-z0-9]/.test(password)) score += 1;

        switch (score) {
            case 0:
            case 1:
                return { width: 20, class: 'bg-danger', text: 'Sangat Lemah' };
            case 2:
                return { width: 40, class: 'bg-warning', text: 'Lemah' };
            case 3:
                return { width: 60, class: 'bg-info', text: 'Sedang' };
            case 4:
                return { width: 80, class: 'bg-primary', text: 'Kuat' };
            case 5:
                return { width: 100, class: 'bg-success', text: 'Sangat Kuat' };
            default:
                return { width: 0, class: '', text: '' };
        }
    }

    // Initialize tooltips if available
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});