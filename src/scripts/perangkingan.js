$(document).ready(function () {
    const apiUrl = '../server/api/api-perangkingan.php';

    // Variabel untuk menyimpan referensi DataTable
    var table;

    // Inisialisasi DataTable untuk tabel perangkingan
    function initializeDataTable(id_user) {
        // Jika DataTable sudah ada, hancurkan terlebih dahulu
        if (table) {
            table.destroy();
        }

        table = $('#myTablePerangkingan').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: id_user ? apiUrl + '?action=list-perangkingan&id_user=' + id_user : '',
                type: 'GET',
                dataSrc: 'data',
                error: function (xhr, error, thrown) {
                    console.error('Gagal memuat data perangkingan:', error);
                    console.error('Response:', xhr.responseText);
                }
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
                {
                    data: 'kode_alternatif',
                    className: 'text-center'
                },
                {
                    data: 'nama_alternatif',
                    className: 'text-center'
                },
                {
                    data: 'nilai_akhir',
                    className: 'text-center',
                    render: function (data, type, row) {
                        return parseFloat(data).toFixed(4);
                    }
                },
                {
                    data: 'keterangan',
                    className: 'text-center',
                    render: function (data, type, row) {
                        // Memberikan warna badge berdasarkan ranking
                        let badgeClass = '';
                        if (row.no === 1) {
                            badgeClass = 'badge bg-success';
                        } else if (row.no === 2) {
                            badgeClass = 'badge bg-warning';
                        } else if (row.no === 3) {
                            badgeClass = 'badge bg-info';
                        } else {
                            badgeClass = 'badge bg-secondary';
                        }

                        return `<span class="${badgeClass}">${data}</span>`;
                    }
                }
            ],
            order: [[0, 'asc']], // Urutkan berdasarkan nomor ranking
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Tidak ada data perangkingan yang ditemukan",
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
    }

    // Fungsi untuk memuat daftar siswa ke dropdown
    function loadDaftarSiswa() {
        $.ajax({
            url: apiUrl + '?action=list-siswa',
            type: 'GET',
            success: function (response) {
                if (response.data && response.data.length > 0) {
                    let options = '<option value="" selected disabled>Pilih Siswa</option>';
                    response.data.forEach(function (siswa) {
                        options += `<option value="${siswa.id_user}">${siswa.nama_user} (NIS: ${siswa.nis})</option>`;
                    });
                    $('#pilihSiswa').html(options);
                } else {
                    $('#pilihSiswa').html('<option value="" selected disabled>Tidak ada siswa</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error('Gagal memuat daftar siswa:', error);
                $('#pilihSiswa').html('<option value="" selected disabled>Error loading data</option>');
            }
        });
    }

    // Fungsi untuk memuat statistik perangkingan berdasarkan id_user
    function loadStatistikPerangkingan(id_user) {
        if (!id_user) {
            $('#totalAlternatif').text('-');
            $('#nilaiTertinggi').text('-');
            $('#nilaiTerendah').text('-');
            $('#rataRata').text('-');
            return;
        }

        $.ajax({
            url: apiUrl + '?action=statistik&id_user=' + id_user,
            type: 'GET',
            success: function (response) {
                if (response.data) {
                    const stats = response.data;

                    // Update card statistik
                    $('#totalAlternatif').text(stats.total_alternatif);
                    $('#nilaiTertinggi').text(stats.nilai_tertinggi);
                    $('#nilaiTerendah').text(stats.nilai_terendah);
                    $('#rataRata').text(stats.rata_rata);
                } else {
                    $('#totalAlternatif').text('0');
                    $('#nilaiTertinggi').text('0');
                    $('#nilaiTerendah').text('0');
                    $('#rataRata').text('0');
                }
            },
            error: function (xhr, status, error) {
                console.error('Gagal memuat statistik:', error);
                $('#totalAlternatif').text('-');
                $('#nilaiTertinggi').text('-');
                $('#nilaiTerendah').text('-');
                $('#rataRata').text('-');
            }
        });
    }

    // Fungsi untuk mendapatkan alternatif terbaik berdasarkan id_user
    function loadAlternatifTerbaik(id_user) {
        if (!id_user) {
            $('#alternatifTerbaik').html('');
            return;
        }

        $.ajax({
            url: apiUrl + '?action=alternatif-terbaik&id_user=' + id_user,
            type: 'GET',
            success: function (response) {
                if (response.data) {
                    const terbaik = response.data;

                    // Update informasi alternatif terbaik
                    $('#alternatifTerbaik').html(`
                        <div class="alert alert-success">
                            <h5><i class="fas fa-trophy"></i> Alternatif Terbaik</h5>
                            <p class="fs-4 mt-3 text-black"><strong>Kode:</strong> ${terbaik.kode_alternatif}</p>
                            <p class="fs-4 text-black"><strong>Nama:</strong> ${terbaik.nama_alternatif}</p>
                            <p class="fs-4 text-black"><strong>Nilai Akhir:</strong> ${parseFloat(terbaik.nilai_akhir).toFixed(4)}</p>
                        </div>
                    `);
                } else {
                    $('#alternatifTerbaik').html('');
                }
            },
            error: function (xhr, status, error) {
                console.error('Gagal memuat alternatif terbaik:', error);
                $('#alternatifTerbaik').html('');
            }
        });
    }

    // Fungsi untuk memeriksa apakah ada data perangkingan berdasarkan id_user
    function checkDataPerangkingan(id_user) {
        if (!id_user) {
            $('#noDataMessage').show();
            $('#tableContainer').hide();
            $('#alternatifTerbaik').hide();
            return;
        }

        $.ajax({
            url: apiUrl + '?action=has-data&id_user=' + id_user,
            type: 'GET',
            success: function (response) {
                if (!response.has_data) {
                    // Tampilkan pesan jika tidak ada data
                    $('#noDataMessage').show();
                    $('#tableContainer').hide();
                    $('#alternatifTerbaik').hide();
                } else {
                    $('#noDataMessage').hide();
                    $('#tableContainer').show();
                    $('#alternatifTerbaik').show();
                    // Load data tambahan jika ada data
                    loadStatistikPerangkingan(id_user);
                    loadAlternatifTerbaik(id_user);
                }
            },
            error: function (xhr, status, error) {
                console.error('Gagal memeriksa data:', error);
                $('#noDataMessage').show();
                $('#tableContainer').hide();
                $('#alternatifTerbaik').hide();
            }
        });
    }

    // Event handler untuk dropdown Pilih Siswa
    $('#pilihSiswa').on('change', function () {
        const id_user = $(this).val();
        if (id_user) {
            // Reload DataTable dengan id_user yang dipilih
            initializeDataTable(id_user);
            checkDataPerangkingan(id_user);
        } else {
            // Jika tidak ada siswa yang dipilih, kosongkan tabel dan data
            initializeDataTable(null);
            $('#noDataMessage').show();
            $('#tableContainer').hide();
            $('#alternatifTerbaik').hide();
            loadStatistikPerangkingan(null);
            loadAlternatifTerbaik(null);
        }
    });

    // Event handler untuk tombol refresh data
    $('#refreshData').on('click', function () {
        const id_user = $('#pilihSiswa').val();
        if (!id_user) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Siswa Terlebih Dahulu',
                text: 'Silakan pilih siswa sebelum memuat ulang data.',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Memuat Ulang Data',
            text: 'Sedang memperbarui data perangkingan...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Reload tabel dan data lainnya
        initializeDataTable(id_user);
        loadStatistikPerangkingan(id_user);
        loadAlternatifTerbaik(id_user);
        checkDataPerangkingan(id_user);

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data perangkingan berhasil diperbarui',
            timer: 1500,
            showConfirmButton: false
        });
    });

    // Kode baru untuk ekspor PDF
    $('#eksporData').on('click', function () {
        const id_user = $('#pilihSiswa').val();
        const namaSiswa = $('#pilihSiswa option:selected').text();

        if (!id_user) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Siswa Terlebih Dahulu',
                text: 'Anda harus memilih siswa untuk mengekspor data perangkingan.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Ambil data langsung dari DataTable
        const tableData = table.rows().data().toArray();

        if (tableData.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Tidak Ada Data',
                text: 'Tidak ada data untuk diekspor.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Ambil info sekolah dari atribut data- di body
        const namaSekolah = $('body').data('nama-sekolah');
        const logoPath = $('body').data('logo-path');

        // Inisialisasi jsPDF
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Fungsi untuk menambahkan header di setiap halaman
        const addHeader = () => {
            // Tambahkan Logo
            // Parameter: path, format, x, y, width, height
            doc.addImage(logoPath, 'PNG', 15, 10, 20, 20);

            // Tambahkan Teks Header
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.text(namaSekolah, doc.internal.pageSize.getWidth() / 2, 18, { align: 'center' });

            doc.setFontSize(12);
            doc.setFont('helvetica', 'normal');
            doc.text('Laporan Hasil Perangkingan Rekomendasi Program Studi', doc.internal.pageSize.getWidth() / 2, 25, { align: 'center' });

            doc.setLineWidth(0.5);
            doc.line(15, 35, 195, 35); // Garis horizontal
        };

        addHeader();

        // Informasi Siswa
        doc.setFontSize(11);
        doc.setFont('helvetica', 'bold');
        doc.text('Nama Siswa:', 15, 45);
        doc.setFont('helvetica', 'normal');
        doc.text(namaSiswa, 45, 45);

        // Membuat tabel dengan autoTable
        doc.autoTable({
            startY: 55, // Posisi Y awal tabel
            head: [['No', 'Kode Alternatif', 'Nama Alternatif', 'Nilai Akhir', 'Keterangan']],
            body: tableData.map((row, index) => [
                index + 1,
                row.kode_alternatif,
                row.nama_alternatif,
                parseFloat(row.nilai_akhir).toFixed(4),
                row.keterangan
            ]),
            theme: 'grid',
            headStyles: {
                fillColor: [41, 128, 185], // Warna biru untuk header
                textColor: 255,
                fontStyle: 'bold'
            },
            didDrawPage: function (data) {
                // Tambahkan footer di setiap halaman jika perlu
                let footerStr = `Halaman ${doc.internal.getNumberOfPages()}`;
                doc.setFontSize(10);
                doc.text(footerStr, data.settings.margin.left, doc.internal.pageSize.height - 10);
            }
        });

        // Simpan PDF dengan nama file dinamis
        doc.save(`Laporan_Perangkingan_${namaSiswa.split(' (')[0]}.pdf`);
    });

    // Load daftar siswa saat halaman dimuat
    loadDaftarSiswa();

    // Inisialisasi DataTable tanpa id_user awalnya
    initializeDataTable(null);
});