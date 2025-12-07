$(document).ready(function () {
    const apiUrl = '../server/api/api-login.php';

    // Enhanced form submission
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        var formData = {
            username: $('#username').val().trim(),
            password: $('#password').val()
        };

        // Client-side validation
        if (!validateForm(formData)) {
            return;
        }

        // Process login
        processLogin(formData);
    });

    // Process login function
    function processLogin(formData) {
        // Show enhanced loading
        Swal.fire({
            title: '<div class="spinner-border text-primary mb-3" role="status"></div>',
            html: `
                <h5 class="mb-3">Memverifikasi Login</h5>
                <div class="progress mb-3">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         role="progressbar" style="width: 0%"></div>
                </div>
                <p class="text-muted mb-0">Sedang memeriksa kredensial...</p>
            `,
            allowOutsideClick: false,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-4'
            },
            didOpen: function () {
                // Simulate progress
                let progress = 0;
                const progressBar = document.querySelector('.progress-bar');
                const interval = setInterval(() => {
                    progress += 15;
                    progressBar.style.width = progress + '%';
                    if (progress >= 90) {
                        clearInterval(interval);
                    }
                }, 150);
            }
        });

        // AJAX request
        $.ajax({
            url: `${apiUrl}?action=login`,
            type: 'POST',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            timeout: 8000, // 8 seconds timeout
            success: function (response) {
                if (response.success) {
                    // Success with user info
                    showLoginSuccess(response);
                } else {
                    showLoginError(response.error || 'Username atau password salah');
                }
            },
            error: function (xhr, status, error) {
                let errorMessage = 'Terjadi kesalahan sistem.';
                
                if (status === 'timeout') {
                    errorMessage = 'Koneksi timeout. Periksa koneksi internet Anda.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Tidak dapat menghubungi server. Periksa koneksi internet.';
                } else if (xhr.status === 401) {
                    errorMessage = 'Username atau password salah.';
                } else if (xhr.status >= 500) {
                    errorMessage = 'Server sedang bermasalah. Coba lagi nanti.';
                }

                showLoginError(errorMessage);
            }
        });
    }

    // Show login success
    function showLoginSuccess(response) {
        const userRole = response.user.role || 'Pengguna';
        const userName = response.user.nama_user || 'User';
        
        Swal.fire({
            icon: 'success',
            title: '<i class="bi bi-check-circle-fill text-success animate-check"></i><br>Login Berhasil!',
            html: `
                <div class="alert alert-success mt-3 text-center">
                    Selamat datang kembali, <strong>${userName}</strong>!
                </div>
                <div class="bg-light rounded-3 p-3 mt-3 text-center">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-badge me-2 text-primary"></i>
                        <span class="fw-semibold">Role: ${userRole}</span>
                    </div>
                </div>
                <p class="text-muted mt-3 text-center">Anda akan diarahkan ke dashboard...</p>
            `,
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-4'
            },
            didOpen: function () {
                // Animasi ceklis
                const checkIcon = document.querySelector('.animate-check');
                checkIcon.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
                checkIcon.style.transform = 'scale(1.2)';
                checkIcon.style.opacity = '0.8';
                setTimeout(() => {
                    checkIcon.style.transform = 'scale(1)';
                    checkIcon.style.opacity = '1';
                }, 500);
            }
        }).then(() => {
            // Redirect to dashboard
            window.location.href = '../views/index.php';
        });
    }

    // Show login error
    function showLoginError(errorMessage) {
        Swal.fire({
            icon: 'error',
            title: '<i class="bi bi-shield-x text-danger"></i><br>Login Gagal',
            html: `
                <div class="alert alert-danger mt-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${errorMessage}
                </div>
                <div class="mt-3">
                    <p class="text-muted mb-2">Tips untuk login berhasil:</p>
                    <ul class="text-start text-muted small">
                        <li>Pastikan username dan password benar</li>
                        <li>Periksa koneksi internet Anda</li>
                        <li>Hubungi administrator jika masalah berlanjut</li>
                    </ul>
                </div>
            `,
            confirmButtonText: '<i class="bi bi-arrow-clockwise me-1"></i>Coba Lagi',
            confirmButtonColor: '#dc3545',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'rounded-3'
            }
        }).then(() => {
            // Focus back to username field
            $('#username').focus();
            // Reset submit button state
            resetSubmitButton();
        });
    }

    // Client-side validation
    function validateForm(data) {
        let isValid = true;
        let errors = [];

        // Username validation
        if (!data.username || data.username.length < 3) {
            errors.push('Username minimal 3 karakter');
            $('#username').addClass('is-invalid');
            isValid = false;
        } else {
            $('#username').removeClass('is-invalid').addClass('is-valid');
        }

        // Password validation
        if (!data.password || data.password.length < 1) {
            errors.push('Password wajib diisi');
            $('#password').addClass('is-invalid');
            isValid = false;
        } else {
            $('#password').removeClass('is-invalid').addClass('is-valid');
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

    // Reset submit button state
    function resetSubmitButton() {
        const submitBtn = $('#loginSubmit');
        submitBtn.html('<i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem');
        submitBtn.prop('disabled', false);
    }

    // Real-time validation
    $('#loginForm').on('input', 'input', function () {
        const $input = $(this);
        const value = $input.val().trim();
        
        // Remove previous validation classes
        $input.removeClass('is-invalid is-valid');
        
        // Add success class for valid input
        if (value && value.length >= 3) {
            setTimeout(() => {
                $input.addClass('is-valid');
            }, 200);
        }
    });

    // Enhanced input effects
    $('.form-control').on('focus', function() {
        $(this).closest('.input-group').addClass('shadow-sm border-primary');
    }).on('blur', function() {
        $(this).closest('.input-group').removeClass('shadow-sm border-primary');
    });

    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        // Ctrl + Enter to submit
        if (e.ctrlKey && e.key === 'Enter') {
            e.preventDefault();
            $('#loginForm').trigger('submit');
        }
        
        // Escape to clear form
        if (e.key === 'Escape') {
            clearForm();
        }
    });

    // Clear form function
    function clearForm() {
        $('#loginForm')[0].reset();
        $('.form-control').removeClass('is-valid is-invalid');
        $('#username').focus();
    }

    // Auto-capitalize username (optional)
    $('#username').on('input', function() {
        // Remove spaces and convert to lowercase for consistency
        let value = $(this).val().replace(/\s/g, '').toLowerCase();
        $(this).val(value);
    });

    // Show/hide password with enhanced animation
    $('#togglePassword').on('click', function() {
        const passwordField = $('#password');
        const icon = $(this).find('i');
        const currentType = passwordField.attr('type');
        
        // Add click animation
        $(this).addClass('active');
        setTimeout(() => {
            $(this).removeClass('active');
        }, 150);
        
        if (currentType === 'password') {
            passwordField.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            passwordField.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // Auto-focus on page load
    setTimeout(() => {
        $('#username').focus();
    }, 100);

    // Login attempt counter (security feature)
    let loginAttempts = 0;
    const maxAttempts = 5;

    $('#loginForm').on('submit', function() {
        loginAttempts++;
        
        if (loginAttempts >= maxAttempts) {
            Swal.fire({
                icon: 'warning',
                title: 'Terlalu Banyak Percobaan',
                html: `
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-shield-exclamation me-2"></i>
                        Anda telah mencoba login ${maxAttempts} kali. 
                        Untuk keamanan, silakan tunggu beberapa saat sebelum mencoba lagi.
                    </div>
                `,
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-4'
                }
            });
            
            // Reset counter after 5 minutes
            setTimeout(() => {
                loginAttempts = 0;
            }, 300000); // 5 minutes
            
            return false;
        }
    });

    // Connection status indicator
    function checkConnection() {
        if (!navigator.onLine) {
            showAlert('warning', 'Tidak ada koneksi internet. Periksa koneksi Anda.');
        }
    }

    // Check connection on page load and when online status changes
    $(window).on('load', checkConnection);
    $(window).on('online offline', checkConnection);

    // Show alert function
    function showAlert(type, message) {
        const alertClass = type === 'warning' ? 'alert-warning' : 'alert-info';
        const iconClass = type === 'warning' ? 'bi-wifi-off' : 'bi-info-circle';
        
        $('#alertContainer').html(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="${iconClass} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }

    // Initialize tooltips if needed
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});