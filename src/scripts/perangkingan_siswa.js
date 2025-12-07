$(document).ready(function () {
    const apiUrl = '../server/api/api-perangkingan_siswa.php';

    // Variabel untuk menyimpan referensi DataTable
    var table;

    // Inisialisasi DataTable untuk tabel perangkingan
    function initializeDataTable(id_user) {
        // Jika DataTable sudah ada, hancurkan terlebih dahulu
        if (table) {
            table.destroy();
        }

        // Jika id_user tidak ada, inisialisasi tabel kosong
        if (!id_user) {
            table = $('#myTablePerangkingan').DataTable({
                processing: true,
                serverSide: false,
                data: [],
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
                        className: 'text-center',
                        defaultContent: '-'
                    },
                    {
                        data: 'nama_alternatif',
                        className: 'text-center',
                        defaultContent: '-'
                    },
                    {
                        data: 'nilai_akhir',
                        className: 'text-center',
                        defaultContent: '-'
                    },
                    {
                        data: 'keterangan',
                        className: 'text-center',
                        defaultContent: '-'
                    }
                ],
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
            return;
        }

        table = $('#myTablePerangkingan').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: apiUrl + '?action=datatables&id_user=' + id_user,
                type: 'GET',
                dataSrc: 'data',
                error: function (xhr, error, thrown) {
                    console.error('Gagal memuat data perangkingan:', error);
                    console.error('Response:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Data',
                        text: 'Terjadi kesalahan saat memuat data. Silakan login kembali.',
                        confirmButtonText: 'OK'
                    });
                }
            },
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

    // Fungsi untuk memuat statistik perangkingan berdasarkan id_user dari sesi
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

    // Fungsi untuk mendapatkan alternatif terbaik berdasarkan id_user dari sesi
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

    // Fungsi untuk memeriksa apakah ada data perangkingan berdasarkan id_user dari sesi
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

    // Event handler untuk tombol refresh data
    $('#refreshData').on('click', function () {
        const id_user = window.id_user;
        if (!id_user) {
            Swal.fire({
                icon: 'warning',
                title: 'Sesi Tidak Valid',
                text: 'Silakan login kembali.',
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

    // Event handler untuk tombol ekspor data
    $('#eksporData').on('click', function () {
        const id_user = window.id_user;
        if (!id_user) {
            Swal.fire({ icon: 'warning', title: 'Sesi Tidak Valid', text: 'Anda harus login untuk mengekspor data.' });
            return;
        }

        const tableData = table.rows().data().toArray();
        if (tableData.length === 0) {
            Swal.fire({ icon: 'info', title: 'Tidak Ada Data', text: 'Tidak ada data untuk diekspor.' });
            return;
        }

        // Ambil data siswa (nama) via AJAX
        $.ajax({
            url: `../server/api/api-perangkingan_siswa.php?action=get-user-info&id_user=${id_user}`,
            type: 'GET',
            beforeSend: function () {
                Swal.fire({
                    title: 'Mempersiapkan PDF...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
            },
            success: function (response) {
                if (response.success) {
                    // Jika data siswa berhasil didapat, lanjutkan buat PDF
                    const namaSiswa = response.data.nama_user;
                    const namaSekolah = $('body').data('nama-sekolah');
                    const logoPath = $('body').data('logo-path');

                    const doc = new window.jspdf.jsPDF();

                    // --- BAGIAN HEADER PDF (Sama seperti Guru BK) ---
                    doc.addImage(logoPath, 'PNG', 15, 10, 20, 20);
                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(16);
                    doc.text(namaSekolah, doc.internal.pageSize.getWidth() / 2, 18, { align: 'center' });
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(12);
                    doc.text('Laporan Hasil Perangkingan Rekomendasi Program Studi', doc.internal.pageSize.getWidth() / 2, 25, { align: 'center' });
                    doc.setLineWidth(0.5);
                    doc.line(15, 35, 195, 35);
                    doc.setFontSize(11);
                    doc.setFont('helvetica', 'bold');
                    doc.text('Nama Siswa:', 15, 45);
                    doc.setFont('helvetica', 'normal');
                    doc.text(namaSiswa, 45, 45);

                    // --- BAGIAN TABEL PDF (Disamakan dengan Guru BK) ---
                    doc.autoTable({
                        startY: 55,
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
                        // FUNGSI INI DITAMBAHKAN AGAR ADA FOOTER HALAMAN, SAMA SEPERTI GURU BK
                        didDrawPage: function (data) {
                            let footerStr = `Halaman ${doc.internal.getNumberOfPages()}`;
                            doc.setFontSize(10);
                            doc.text(
                                footerStr,
                                data.settings.margin.left,
                                doc.internal.pageSize.height - 10
                            );
                        }
                    });

                    Swal.close(); // Tutup loading
                    doc.save(`Laporan_Perangkingan_${namaSiswa}.pdf`);

                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: response.error });
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Gagal mengambil data siswa dari server!' });
            }
        });
    });

    // Load data awal dengan id_user dari sesi
    const id_user = window.id_user;
    if (id_user) {
        initializeDataTable(id_user);
        checkDataPerangkingan(id_user);
    } else {
        $('#noDataMessage').show().html('<h4><i class="fas fa-exclamation-triangle"></i> Sesi Tidak Valid</h4><p>Silakan login kembali.</p>');
        $('#tableContainer').hide();
        $('#alternatifTerbaik').hide();
        initializeDataTable(null); // Inisialisasi tabel kosong
    }
});