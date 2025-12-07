$(document).ready(function () {
    const apiUrl = '../server/api/api-penilaian.php';
    let kuesionerData = {};
    let pertanyaanData = {};
    let subkriteriaData = {};

    // Ambil id_user dari variabel global
    const id_user = window.id_user;

    // Pastikan id_user tersedia
    if (!id_user) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: 'ID Pengguna tidak ditemukan. Silakan login kembali.',
            confirmButtonText: 'Tutup'
        });
        return;
    }

    // Fungsi untuk memuat data kuesioner berdasarkan id_user
    function loadKuesionerData(id_user) {
        $.ajax({
            url: `${apiUrl}?action=listByUser&id_user=${id_user}`,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                const alternatifList = response.data;
                kuesionerData = {};
                pertanyaanData = {};
                subkriteriaData = {};

                if (alternatifList.length === 0) {
                    $('#kuesionerContainer').html('<p class="text-muted">Tidak ada penilaian untuk Anda.</p>');
                    return;
                }

                alternatifList.forEach(alt => {
                    $.when(
                        $.ajax({
                            url: `${apiUrl}?action=getPertanyaanByAlternatif&id_alternatif=${alt.id_alternatif}`,
                            type: 'GET',
                            dataType: 'json'
                        }),
                        $.ajax({
                            url: `${apiUrl}?action=getByAlternatifAndUser&id_alternatif=${alt.id_alternatif}&id_user=${id_user}`,
                            type: 'GET',
                            dataType: 'json'
                        })
                    ).done(function (pertanyaanResponse, penilaianResponse) {
                        pertanyaanData[alt.id_alternatif] = pertanyaanResponse[0].data;
                        kuesionerData[alt.id_alternatif] = {
                            nama: alt.nama_alternatif,
                            penilaian: penilaianResponse[0].data
                        };

                        // Ambil subkriteria untuk setiap kriteria
                        pertanyaanData[alt.id_alternatif].forEach(p => {
                            if (!subkriteriaData[p.id_kriteria]) {
                                $.ajax({
                                    url: `${apiUrl}?action=getSubkriteriaByKriteria&id_kriteria=${p.id_kriteria}`,
                                    type: 'GET',
                                    dataType: 'json',
                                    async: false,
                                    success: function (subResponse) {
                                        subkriteriaData[p.id_kriteria] = subResponse.data;
                                    },
                                    error: function () {
                                        subkriteriaData[p.id_kriteria] = []; // Fallback jika gagal
                                    }
                                });
                            }
                        });

                        renderKuesioner(id_user);
                    }).fail(function (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: `Gagal memuat data untuk ${alt.nama_alternatif}: ${error.statusText}`,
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

    // Fungsi untuk mengacak array (Fisher-Yates Shuffle)
    function shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    // Fungsi untuk menghitung progres pengisian keseluruhan
    function calculateProgress(formElement, totalPertanyaan) {
        const answered = $(formElement).find('input[type="radio"]:checked').length;
        const percentage = (answered / totalPertanyaan) * 100;
        return Math.round(percentage);
    }

    // Fungsi untuk merender kuesioner dengan pertanyaan acak
    function renderKuesioner(id_user) {
        const kuesionerContainer = $('#kuesionerContainer');
        kuesionerContainer.empty();

        if (!Object.keys(kuesionerData).length) return;

        // Kumpulkan semua pertanyaan dari semua alternatif ke dalam satu array
        let allQuestions = [];
        Object.keys(pertanyaanData).forEach(id_alternatif => {
            const pertanyaanList = pertanyaanData[id_alternatif] || [];
            pertanyaanList.forEach(item => {
                const penilaian = kuesionerData[id_alternatif].penilaian.find(p => p.id_kriteria === item.id_kriteria);
                const selectedJawaban = penilaian ? penilaian.jawaban_list.find(j => j.id_pertanyaan === item.id_pertanyaan) : null;
                const selectedSubkriteria = selectedJawaban ? selectedJawaban.id_subkriteria : null;
                allQuestions.push({
                    id_alternatif: id_alternatif,
                    item: item,
                    selectedSubkriteria: selectedSubkriteria
                });
            });
        });

        // Acak urutan pertanyaan
        allQuestions = shuffleArray(allQuestions);

        // Hitung total pertanyaan untuk progress bar
        const totalPertanyaan = allQuestions.length;

        let formHtml = `
            <form class="kuesioner-form" data-id-user="${id_user}">
                <!-- Progress Bar Keseluruhan -->
                <div class="mb-4">
                    <label class="form-label">Progres Pengisian Keseluruhan:</label>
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

        // Render pertanyaan dalam urutan acak dengan nomor urut global
        allQuestions.forEach((question, idx) => {
            const id_alternatif = question.id_alternatif;
            const item = question.item;
            const selectedSubkriteria = question.selectedSubkriteria;
            const subkriteriaOptions = subkriteriaData[item.id_kriteria] || [];

            formHtml += `
                <div class="list-group-item py-4">
                    <h6 class="mb-3">
                        <span class="badge bg-primary me-2">${idx + 1}</span> 
                        (${item.nama_kriteria}) ${item.teks_pertanyaan}
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
            `;

            subkriteriaOptions.forEach(sub => {
                formHtml += `
                    <div class="form-check form-check-inline">
                        <input class="form-check-input kuesioner-radio" type="radio" 
                               name="pertanyaan_${idx + 1}" 
                               data-kriteria="${item.id_kriteria}" 
                               data-pertanyaan="${item.id_pertanyaan}" 
                               data-alternatif="${id_alternatif}" 
                               value="${sub.id_subkriteria}" 
                               data-nilai="${sub.nilai}" 
                               ${selectedSubkriteria === sub.id_subkriteria ? 'checked' : ''} required>
                        <label class="form-check-label">${sub.nama_subkriteria} (Nilai: ${sub.nilai})</label>
                    </div>
                `;
            });

            formHtml += `
                    </div>
                </div>
            `;
        });

        formHtml += `
                </div>
                <!-- Tombol Simpan -->
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary btn-sm btn-responsive">Simpan Semua</button>
                </div>
            </form>
        `;

        kuesionerContainer.append(formHtml);

        // Update progress bar saat pertama kali dirender
        const formElement = $('.kuesioner-form');
        const progress = calculateProgress(formElement, totalPertanyaan);
        formElement.find('.progress-bar').css('width', `${progress}%`).text(`${progress}%`);

        // Event untuk update progress bar saat radio button dipilih
        $(document).on('change', '.kuesioner-radio', function () {
            const progress = calculateProgress(formElement, totalPertanyaan);
            formElement.find('.progress-bar').css('width', `${progress}%`).text(`${progress}%`);
        });
    }

    // Event untuk menyimpan kuesioner
    $(document).on('submit', '.kuesioner-form', function (e) {
        e.preventDefault();

        const id_user = $(this).data('id-user');
        const penilaianData = [];
        let allAnswered = true;

        // Kumpulkan semua jawaban berdasarkan urutan saat ini
        $('.kuesioner-radio').each(function (index) {
            const selectedRadio = $(`input[name="pertanyaan_${index + 1}"]:checked`, this.form);
            if (selectedRadio.length > 0) {
                const id_alternatif = selectedRadio.data('alternatif');
                const id_kriteria = selectedRadio.data('kriteria');
                const id_pertanyaan = selectedRadio.data('pertanyaan');
                const id_subkriteria = selectedRadio.val();
                const jawaban = selectedRadio.data('nilai');
                penilaianData.push({
                    id_alternatif: id_alternatif,
                    id_kriteria: id_kriteria,
                    id_pertanyaan: id_pertanyaan,
                    id_subkriteria: id_subkriteria,
                    jawaban: jawaban
                });
            } else {
                allAnswered = false;
            }
        });

        if (!allAnswered) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Harap isi semua pertanyaan sebelum menyimpan!',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menyimpan semua perubahan penilaian ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses',
                    text: 'Sedang menyimpan data...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: `${apiUrl}?action=save`,
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ penilaian: penilaianData, id_user: id_user }),
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Penilaian berhasil disimpan',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadKuesionerData(id_user); // Refresh data
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Gagal menyimpan data.',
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
                });
            }
        });
    });

    // Load data kuesioner saat halaman dimuat
    loadKuesionerData(id_user);
});