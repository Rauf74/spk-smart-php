$(document).ready(function () {
    const apiUrl = '../server/api/api-perhitungan.php';

    // Variabel untuk menyimpan referensi DataTable
    var tableCombinedKriteria, tableNilaiKriteria, tableNilaiUtility, tableNilaiAkhir;

    // Flag untuk memastikan drawCallback hanya menjalankan penambahan total sekali
    let isTotalAdded = false;

    // Fungsi untuk memuat daftar siswa
    function loadSiswaDropdown() {
        $.ajax({
            url: '../server/api/api-user.php?action=list-siswa',
            type: 'GET',
            success: function(response) {
                if (response.data && response.data.length > 0) {
                    let dropdown = $('#siswaDropdown');
                    dropdown.empty();
                    dropdown.append('<option value="">Pilih Siswa</option>');
                    response.data.forEach(function(siswa) {
                        dropdown.append('<option value="' + siswa.id_user + '">' + siswa.nama_user + ' (NIS: ' + siswa.nis + ')</option>');
                    });
                } else {
                    console.warn('Tidak ada data siswa ditemukan');
                }
            },
            error: function(xhr, status, error) {
                console.error('Gagal memuat daftar siswa:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
            }
        });
    }

    // Event handler untuk perubahan dropdown siswa
    $('#siswaDropdown').on('change', function() {
        const id_user = $(this).val();
        reloadDataTables(id_user);
    });

    // Fungsi untuk memuat ulang semua DataTable berdasarkan id_user
    function reloadDataTables(id_user) {
        let urlNilaiKriteria = apiUrl + '?action=list-nilai-kriteria';
        let urlNilaiUtility = apiUrl + '?action=list-nilai-utility';
        let urlNilaiAkhir = apiUrl + '?action=list-nilai-akhir';

        if (id_user) {
            urlNilaiKriteria += '&id_user=' + id_user;
            urlNilaiUtility += '&id_user=' + id_user;
            urlNilaiAkhir += '&id_user=' + id_user;
        }

        if (tableNilaiKriteria) {
            tableNilaiKriteria.ajax.url(urlNilaiKriteria).load(null, function() {
                console.log('DataTable Nilai Kriteria dimuat ulang:', urlNilaiKriteria);
            });
        }
        if (tableNilaiUtility) {
            tableNilaiUtility.ajax.url(urlNilaiUtility).load(null, function() {
                console.log('DataTable Nilai Utility dimuat ulang:', urlNilaiUtility);
            });
        }
        if (tableNilaiAkhir) {
            tableNilaiAkhir.ajax.url(urlNilaiAkhir).load(null, function() {
                console.log('DataTable Nilai Akhir dimuat ulang:', urlNilaiAkhir);
            });
        }
    }

    // DataTable untuk Kriteria, Bobot, dan Normalisasi
    tableCombinedKriteria = $('#myTableCombinedKriteria').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: apiUrl + '?action=list-combined-kriteria',
            type: 'GET',
            dataSrc: 'data',
            error: function(xhr, error, thrown) {
                console.error('Gagal memuat data Combined Kriteria:', error);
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
            { data: 'kode_kriteria', className: 'text-center' },
            { data: 'nama_kriteria', className: 'text-center' },
            { data: 'jenis', className: 'text-center' },
            { data: 'bobot', className: 'text-center' },
            { data: 'normalisasi', className: 'text-center' }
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
        drawCallback: function(settings) {
            // Hapus semua baris total sebelum menambahkan yang baru
            $('#myTableCombinedKriteria tbody tr.table-warning, #myTableCombinedKriteria tbody tr.table-success').remove();

            // Reset flag setiap kali drawCallback dipanggil
            isTotalAdded = false;

            // Tambahkan baris total hanya jika data sudah dimuat
            if (!isTotalAdded && settings.json) {
                $.when(
                    $.ajax({
                        url: apiUrl + '?action=total-bobot',
                        type: 'GET'
                    }),
                    $.ajax({
                        url: apiUrl + '?action=total-normalisasi',
                        type: 'GET'
                    })
                ).done(function(totalBobotResponse, totalNormalisasiResponse) {
                    // Proses Total Bobot
                    const totalBobot = totalBobotResponse[0].total_bobot || 0;
                    $('#totalBobotDisplay').text(totalBobot);
                    var totalBobotRow = '<tr class="table-warning fw-bold">' +
                                       '<td colspan="4" class="text-center">Total Bobot</td>' +
                                       '<td class="text-center">' + totalBobot + '</td>' +
                                       '<td></td>' +
                                       '</tr>';

                    // Proses Total Normalisasi
                    const totalNormalisasi = totalNormalisasiResponse[0].total_normalisasi || 0;
                    $('#totalNormalisasiDisplay').text(totalNormalisasi);
                    var totalNormalisasiRow = '<tr class="table-success fw-bold">' +
                                             '<td colspan="5" class="text-center">Total Normalisasi</td>' +
                                             '<td class="text-center">' + totalNormalisasi + '</td>' +
                                             '</tr>';

                    // Tambahkan baris dalam urutan yang benar
                    $('#myTableCombinedKriteria tbody').append(totalBobotRow).append(totalNormalisasiRow);

                    // Set flag menjadi true setelah penambahan
                    isTotalAdded = true;
                }).fail(function(xhr, status, error) {
                    console.error('Gagal memuat total bobot atau normalisasi:', error);
                    console.error('Response:', xhr.responseText);
                    $('#totalBobotDisplay').text('0');
                    $('#totalNormalisasiDisplay').text('0');
                });
            }
        }
    });

    // Inisialisasi DataTable untuk Nilai Kriteria
    function initializeNilaiKriteriaTable() {
        $.ajax({
            url: apiUrl + '?action=list-kriteria-header',
            type: 'GET',
            success: function(response) {
                if (response.data && response.data.length > 0) {
                    var kriteriaList = response.data;
                    var headerHtml = '<tr><th>No</th><th>Nama Alternatif</th>';
                    kriteriaList.forEach(function(kriteria) {
                        headerHtml += '<th>' + kriteria.kode_kriteria + '</th>';
                    });
                    headerHtml += '</tr>';
                    
                    $('#myTableNilaiKriteria thead').html(headerHtml);
                    
                    var columns = [
                        {
                            data: null,
                            className: 'text-center',
                            render: function (data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        { data: 'nama_alternatif', className: 'text-center' }
                    ];
                    
                    kriteriaList.forEach(function(kriteria) {
                        columns.push({
                            data: kriteria.kode_kriteria,
                            className: 'text-center',
                            render: function(data, type, row) {
                                return data || 0;
                            }
                        });
                    });
                    
                    tableNilaiKriteria = $('#myTableNilaiKriteria').DataTable({
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: apiUrl + '?action=list-nilai-kriteria',
                            type: 'GET',
                            dataSrc: 'data',
                            error: function(xhr, error, thrown) {
                                console.error('Gagal memuat data Nilai Kriteria:', error);
                                console.error('Response:', xhr.responseText);
                            }
                        },
                        columns: columns,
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
                } else {
                    createEmptyTable('#myTableNilaiKriteria', 'Tidak ada kriteria');
                }
            },
            error: function(xhr, status, error) {
                console.error('Gagal memuat header kriteria:', error);
                console.error('Response:', xhr.responseText);
                createEmptyTable('#myTableNilaiKriteria', 'Error loading data');
            }
        });
    }

    // Inisialisasi DataTable untuk Nilai Utility
    function initializeNilaiUtilityTable() {
        $.ajax({
            url: apiUrl + '?action=list-kriteria-header',
            type: 'GET',
            success: function(response) {
                if (response.data && response.data.length > 0) {
                    var kriteriaList = response.data;
                    var headerHtml = '<tr><th>No</th><th>Nama Alternatif</th>';
                    kriteriaList.forEach(function(kriteria) {
                        headerHtml += '<th>Nilai Utility ' + kriteria.kode_kriteria + '</th>';
                    });
                    headerHtml += '</tr>';
                    
                    $('#myTableNilaiUtility thead').html(headerHtml);
                    
                    var columns = [
                        {
                            data: null,
                            className: 'text-center',
                            render: function (data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        { data: 'nama_alternatif', className: 'text-center' }
                    ];
                    
                    kriteriaList.forEach(function(kriteria) {
                        columns.push({
                            data: kriteria.kode_kriteria,
                            className: 'text-center',
                            render: function(data, type, row) {
                                return data || 0;
                            }
                        });
                    });
                    
                    tableNilaiUtility = $('#myTableNilaiUtility').DataTable({
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: apiUrl + '?action=list-nilai-utility',
                            type: 'GET',
                            dataSrc: 'data',
                            error: function(xhr, error, thrown) {
                                console.error('Gagal memuat data Nilai Utility:', error);
                                console.error('Response:', xhr.responseText);
                            }
                        },
                        columns: columns,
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
                } else {
                    createEmptyTable('#myTableNilaiUtility', 'Tidak ada kriteria');
                }
            },
            error: function(xhr, status, error) {
                console.error('Gagal memuat header kriteria untuk utility:', error);
                console.error('Response:', xhr.responseText);
                createEmptyTable('#myTableNilaiUtility', 'Error loading data');
            }
        });
    }

    // Inisialisasi DataTable untuk Nilai Akhir
    function initializeNilaiAkhirTable() {
        $.ajax({
            url: apiUrl + '?action=list-kriteria-header',
            type: 'GET',
            success: function(response) {
                if (response.data && response.data.length > 0) {
                    var kriteriaList = response.data;
                    var headerHtml = '<tr><th>No</th><th>Nama Alternatif</th>';
                    kriteriaList.forEach(function(kriteria) {
                        headerHtml += '<th>' + kriteria.kode_kriteria + '</th>';
                    });
                    headerHtml += '<th>Nilai Akhir</th></tr>';
                    
                    $('#myTableNilaiAkhir thead').html(headerHtml);
                    
                    var columns = [
                        {
                            data: null,
                            className: 'text-center',
                            render: function (data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        { data: 'nama_alternatif', className: 'text-center' }
                    ];
                    
                    kriteriaList.forEach(function(kriteria) {
                        columns.push({
                            data: kriteria.kode_kriteria,
                            className: 'text-center',
                            render: function(data, type, row) {
                                return data || 0;
                            }
                        });
                    });
                    
                    columns.push({
                        data: 'nilai_akhir',
                        className: 'text-center fw-bold',
                        render: function(data, type, row) {
                            return '<span class="badge bg-primary">' + (data || 0) + '</span>';
                        }
                    });
                    
                    tableNilaiAkhir = $('#myTableNilaiAkhir').DataTable({
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: apiUrl + '?action=list-nilai-akhir',
                            type: 'GET',
                            dataSrc: 'data',
                            error: function(xhr, error, thrown) {
                                console.error('Gagal memuat data Nilai Akhir:', error);
                                console.error('Response:', xhr.responseText);
                            }
                        },
                        columns: columns,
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
                } else {
                    createEmptyTable('#myTableNilaiAkhir', 'Tidak ada kriteria');
                }
            },
            error: function(xhr, status, error) {
                console.error('Gagal memuat header kriteria untuk nilai akhir:', error);
                console.error('Response:', xhr.responseText);
                createEmptyTable('#myTableNilaiAkhir', 'Error loading data');
            }
        });
    }

    // Fungsi helper untuk membuat tabel kosong
    function createEmptyTable(tableId, message) {
        $(tableId + ' thead').html('<tr><th>No</th><th>Nama Alternatif</th><th>' + message + '</th></tr>');
        
        $(tableId).DataTable({
            processing: true,
            serverSide: false,
            data: [],
            columns: [
                {
                    data: null,
                    className: 'text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'nama_alternatif', className: 'text-center' },
                { 
                    data: null, 
                    className: 'text-center',
                    render: function() {
                        return message === 'Tidak ada kriteria' ? '-' : message;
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
    }

    // Fungsi untuk mendapatkan total kriteria
    function loadTotalKriteria() {
        $.ajax({
            url: apiUrl + '?action=total-kriteria',
            type: 'GET',
            success: function (response) {
                $('#totalKriteria').text(response.total || 0);
            },
            error: function (xhr, status, error) {
                console.error('Gagal memuat total kriteria:', error);
                console.error('Response:', xhr.responseText);
                $('#totalKriteria').text('0');
            }
        });
    }

    // Fungsi untuk mendapatkan total alternatif
    function loadTotalAlternatif() {
        $.ajax({
            url: apiUrl + '?action=total-alternatif',
            type: 'GET',
            success: function (response) {
                $('#totalAlternatif').text(response.total || 0);
            },
            error: function (xhr, status, error) {
                console.error('Gagal memuat total alternatif:', error);
                console.error('Response:', xhr.responseText);
                $('#totalAlternatif').text('0');
            }
        });
    }

    // Inisialisasi semua komponen
    loadSiswaDropdown();
    initializeNilaiKriteriaTable();
    initializeNilaiUtilityTable();
    initializeNilaiAkhirTable();
    loadTotalKriteria();
    loadTotalAlternatif();
});