$(document).ready(function () {
    var apiUrl = '../server/api/api-penilaian.php';
    var kuesionerData = {};
    var pertanyaanData = {};
    var subkriteriaData = {};
    var activeAlternatifId = null; // Variabel untuk menyimpan id_alternatif yang sedang aktif

    // Fungsi untuk memuat daftar siswa
    function loadSiswa() {
        $.ajax({
            url: apiUrl + '?action=getSiswa',
            type: 'GET',
            success: function (response) {
                var siswaList = response.data;
                var siswaDropdown = $('#siswaDropdown');
                siswaDropdown.empty();
                siswaDropdown.append('<option value="">Pilih Siswa</option>');

                siswaList.forEach(function (siswa) {
                    siswaDropdown.append('<option value="' + siswa.id_user + '">' + siswa.nama_user + ' (NIS: ' + siswa.nis + ')</option>');
                });
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal memuat daftar siswa: ' + error,
                    confirmButtonText: 'Tutup'
                });
            }
        });
    }

    // Event untuk perubahan dropdown siswa
    $('#siswaDropdown').on('change', function () {
        var id_user = $(this).val();
        var kuesionerContainer = $('#kuesionerContainer');
        kuesionerContainer.empty();
        activeAlternatifId = null; // Reset activeAlternatifId saat memilih siswa baru

        if (!id_user) {
            return;
        }

        loadKuesionerData(id_user);
    });

    // Fungsi untuk memuat data kuesioner berdasarkan id_user
    function loadKuesionerData(id_user) {
        $.ajax({
            url: apiUrl + '?action=listByUser&id_user=' + id_user,
            type: 'GET',
            success: function (response) {
                var alternatifList = response.data;
                kuesionerData = {};
                pertanyaanData = {};
                subkriteriaData = {};

                if (alternatifList.length === 0) {
                    $('#kuesionerContainer').html('<p class="text-muted">Tidak ada penilaian untuk siswa ini.</p>');
                    return;
                }

                alternatifList.forEach(function (alt) {
                    $.when(
                        $.ajax({
                            url: apiUrl + '?action=getPertanyaanByAlternatif&id_alternatif=' + alt.id_alternatif,
                            type: 'GET'
                        }),
                        $.ajax({
                            url: apiUrl + '?action=getByAlternatifAndUser&id_alternatif=' + alt.id_alternatif + '&id_user=' + id_user,
                            type: 'GET'
                        })
                    ).done(function (pertanyaanResponse, penilaianResponse) {
                        pertanyaanData[alt.id_alternatif] = pertanyaanResponse[0].data || [];
                        kuesionerData[alt.id_alternatif] = {
                            nama: alt.nama_alternatif,
                            penilaian: penilaianResponse[0].data || []
                        };

                        if (pertanyaanData[alt.id_alternatif] && Array.isArray(pertanyaanData[alt.id_alternatif])) {
                            pertanyaanData[alt.id_alternatif].forEach(function (p) {
                                if (!subkriteriaData[p.id_kriteria]) {
                                    $.ajax({
                                        url: apiUrl + '?action=getSubkriteriaByKriteria&id_kriteria=' + p.id_kriteria,
                                        type: 'GET',
                                        async: false,
                                        success: function (subResponse) {
                                            subkriteriaData[p.id_kriteria] = subResponse.data || [];
                                        }
                                    });
                                }
                            });
                        }

                        renderKuesioner(id_user);
                    }).fail(function (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal memuat data untuk ' + alt.nama_alternatif + ': ' + error.statusText,
                            confirmButtonText: 'Tutup'
                        });
                    });
                });
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal memuat data kuesioner: ' + error,
                    confirmButtonText: 'Tutup'
                });
            }
        });
    }

    // Fungsi untuk menghitung progres pengisian
    function calculateProgress(formElement, totalPertanyaan) {
        var answered = $(formElement).find('input[type="radio"]:checked').length;
        var percentage = (answered / totalPertanyaan) * 100;
        return Math.round(percentage);
    }

    // Fungsi untuk merender kuesioner dengan tampilan responsif
    function renderKuesioner(id_user) {
        var kuesionerContainer = $('#kuesionerContainer');
        kuesionerContainer.empty();

        Object.keys(kuesionerData).forEach(function (id_alternatif, index) {
            var alt = kuesionerData[id_alternatif];
            var pertanyaanList = pertanyaanData[id_alternatif] || [];
            var totalPertanyaan = pertanyaanList.length;

            var cardHtml = `
                <div class="card mb-3 shadow-sm">
                    <div class="card-header bg-light" id="heading_${id_alternatif}">
                        <h5 class="mb-0">
                            <button class="btn btn-link text-decoration-none text-dark w-100 text-start" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapse_${id_alternatif}" 
                                    aria-expanded="true" aria-controls="collapse_${id_alternatif}">
                                Penilaian untuk ${alt.nama}
                            </button>
                        </h5>
                    </div>
                    <div id="collapse_${id_alternatif}" class="collapse ${activeAlternatifId === id_alternatif ? 'show' : (activeAlternatifId === null && index === 0 ? 'show' : '')}" 
                         aria-labelledby="heading_${id_alternatif}" data-bs-parent="#kuesionerContainer">
                        <div class="card-body">
                            <form class="kuesioner-form" data-id-alternatif="${id_alternatif}" data-id-user="${id_user}">
                                <!-- Progress Bar -->
                                <div class="mb-4">
                                    <label class="form-label">Progres Pengisian:</label>
                                    <div class="progress">
                                        <div class="progress-bar bg-success progress-bar-striped" 
                                             role="progressbar" 
                                             style="width: 0%" 
                                             aria-valuenow="0" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                             0%
                                        </div>
                                    </div>
                                </div>
                                <!-- Daftar Pertanyaan -->
                                <div class="list-group list-group-flush">
            `;

            pertanyaanList.forEach(function (item, idx) {
                var penilaian = alt.penilaian.find(function (p) { return p.id_kriteria === item.id_kriteria; });
                var selectedJawaban = penilaian ? penilaian.jawaban_list.find(function (j) { return j.id_pertanyaan === item.id_pertanyaan; }) : null;
                var selectedSubkriteria = selectedJawaban ? selectedJawaban.id_subkriteria : null;
                var subkriteriaOptions = subkriteriaData[item.id_kriteria] || [];

                cardHtml += `
                    <div class="list-group-item py-4">
                        <h5 class="mb-3">
                            <span class="badge bg-primary me-2">${idx + 1}</span> 
                            (${item.nama_kriteria}) ${item.teks_pertanyaan}
                        </h5>
                        <div class="fs-3 d-flex flex-wrap gap-2">
                `;

                subkriteriaOptions.forEach(function (sub) {
                    cardHtml += `
                        <div class="form-check form-check-inline">
                            <input class="form-check-input kuesioner-radio" type="radio" 
                                   name="pertanyaan_${item.id_pertanyaan}" 
                                   data-kriteria="${item.id_kriteria}" 
                                   data-pertanyaan="${item.id_pertanyaan}" 
                                   value="${sub.id_subkriteria}" 
                                   data-nilai="${sub.nilai}" 
                                   ${selectedSubkriteria === sub.id_subkriteria ? 'checked' : ''} required>
                            <label class="form-check-label">${sub.nama_subkriteria} (Nilai: ${sub.nilai})</label>
                        </div>
                    `;
                });

                cardHtml += `
                        </div>
                    </div>
                `;
            });

            if (alt.penilaian.length > 0) {
                cardHtml += `
                    <div class="mt-4">
                        <h6>Hasil Penilaian:</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kriteria</th>
                                        <th>Jawaban per Pertanyaan</th>
                                        <th>Rata-rata</th>
                                        <th>Kategori</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;
                alt.penilaian.forEach(function (p) {
                    var jawabanDetails = p.jawaban_list.map(function (j) { return j.teks_pertanyaan + ': ' + j.nama_subkriteria + ' (' + j.jawaban + ')'; }).join('<br>');
                    cardHtml += `
                        <tr>
                            <td>${p.nama_kriteria}</td>
                            <td>${jawabanDetails}</td>
                            <td>${p.rata_rata.toFixed(2)}</td>
                            <td>${p.nama_subkriteria}</td>
                        </tr>
                    `;
                });
                cardHtml += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }

            cardHtml += `
                                <!-- Tombol Edit dan Hapus -->
                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-primary btn-responsive">Edit</button>
                                    <button type="button" class="btn btn-danger btn-responsive delete-btn" data-id-alternatif="${id_alternatif}" data-id-user="${id_user}">Hapus Penilaian</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            `;

            kuesionerContainer.append(cardHtml);

            var formElement = $('form[data-id-alternatif="' + id_alternatif + '"]');
            var progress = calculateProgress(formElement, totalPertanyaan);
            formElement.find('.progress-bar').css('width', progress + '%').text(progress + '%');
        });

        $(document).on('change', '.kuesioner-radio', function () {
            var formElement = $(this).closest('form');
            var totalPertanyaan = formElement.find('.list-group-item').length;
            var progress = calculateProgress(formElement, totalPertanyaan);
            formElement.find('.progress-bar').css('width', progress + '%').text(progress + '%');
        });
    }

    // Event untuk menyimpan kuesioner
    $(document).on('submit', '.kuesioner-form', function (e) {
        e.preventDefault();

        var $form = $(this); // Simpan referensi ke form yang disubmit
        var id_alternatif = $form.data('id-alternatif');
        var id_user = $form.data('id-user');

        // 1. VALIDASI
        var pertanyaanList = pertanyaanData[id_alternatif] || [];
        var totalPertanyaan = pertanyaanList.length;
        var answeredInputs = $form.find('.kuesioner-radio:checked'); // Ambil semua radio button yang tercentang di form ini

        if (answeredInputs.length < totalPertanyaan) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Harap isi semua pertanyaan sebelum menyimpan!',
                confirmButtonText: 'OK'
            });
            return; // Hentikan proses jika ada pertanyaan yang belum dijawab
        }

        // 2. KUMPULKAN DATA (HANYA JIKA VALIDASI LOLOS)
        activeAlternatifId = id_alternatif;
        var penilaianData = [];
        answeredInputs.each(function () {
            var $radio = $(this);
            penilaianData.push({
                id_alternatif: id_alternatif,
                id_kriteria: $radio.data('kriteria'),
                id_pertanyaan: $radio.data('pertanyaan'),
                id_subkriteria: $radio.val(), // .val() untuk mendapatkan value dari radio button
                jawaban: $radio.data('nilai')
            });
        });

        // 3. KIRIM DATA KE SERVER (AJAX call)
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menyimpan perubahan penilaian ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses',
                    text: 'Sedang menyimpan data...',
                    allowOutsideClick: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: apiUrl + '?action=save',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ penilaian: penilaianData, id_user: id_user }),
                    success: function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Penilaian berhasil disimpan',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadKuesionerData(id_user); // Refresh data
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal menyimpan data: ' + error,
                            confirmButtonText: 'Tutup'
                        });
                    }
                });
            }
        });
    });

    // Event untuk menghapus penilaian
    $(document).on('click', '.delete-btn', function () {
        var id_alternatif = $(this).data('id-alternatif');
        var id_user = $(this).data('id-user');

        activeAlternatifId = id_alternatif;

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus penilaian ini untuk alternatif tersebut?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses',
                    text: 'Sedang menghapus data...',
                    allowOutsideClick: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: apiUrl + '?action=delete',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ id_alternatif: id_alternatif, id_user: id_user }),
                    success: function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Penilaian berhasil dihapus',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadKuesionerData(id_user); // Refresh data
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

    // Load daftar siswa saat halaman dimuat
    loadSiswa();
});