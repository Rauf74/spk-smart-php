$(document).ready(function () {
    const apiSubUrl = '../server/api/api-subkriteria.php';
    const apiKriteriaUrl = '../server/api/api-kriteria.php';

    // Ambil semua kriteria untuk membuat tabel subkriteria masing-masing
    $.getJSON(`${apiKriteriaUrl}?action=list`, function (response) {
        response.data.forEach(kriteria => {
            const tableId = `tableSubkriteria_${kriteria.id_kriteria}`;

            // Buat elemen tabel dinamis
            const tableHtml = `
                <h5 class="mt-4">Kriteria: ${kriteria.nama_kriteria}</h5>
                <button type="button" class="btn btn-primary m-1 mt-3 tambahSubkriteria" data-id-kriteria="${kriteria.id_kriteria}">Tambah Subkriteria</button>
                <table id="${tableId}" class="table table-striped" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Subkriteria</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `;
            $('#container-subkriteria').append(tableHtml);

            // Inisialisasi DataTable untuk subkriteria per kriteria
            $(`#${tableId}`).DataTable({
                ajax: {
                    url: `${apiSubUrl}?action=list&id_kriteria=${kriteria.id_kriteria}`,
                    dataSrc: 'data'
                },
                order: [[2, 'asc']], // kolom "nilai"
                scrollX: true,
                columns: [
                    {
                        data: null,
                        className: 'text-center'
                    },
                    { data: 'nama_subkriteria', className: 'text-center' },
                    { data: 'nilai', className: 'text-center' },
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return `
                    <button class="btn btn-warning btn-sm edit-sub-btn" data-id="${row.id_subkriteria}" data-idk="${row.id_kriteria}">Edit</button>
                    <button class="btn btn-danger btn-sm delete-sub-btn" data-id="${row.id_subkriteria}" data-idk="${row.id_kriteria}">Hapus</button>
                `;
                        }
                    }
                ],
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
                    this.api()
                        .column(0, { search: 'applied', order: 'applied' })
                        .nodes()
                        .each((cell, i) => (cell.innerHTML = i + 1));
                }
            });
        });
    });

    // Tambah Subkriteria
    $(document).on('click', '.tambahSubkriteria', function () {
        const idKriteria = $(this).data('id-kriteria');

        $('#modalTitleSub').text('Tambah Subkriteria');
        $('#subkriteriaForm')[0].reset();
        $('#formActionSub').val('add');
        $('#id_subkriteria').val('');
        $('#id_kriteria').val(idKriteria);
        $('#subkriteriaModal').modal('show');

        // Isi select dropdown dan pilih default kriteria
        $.getJSON(`${apiKriteriaUrl}?action=list`, function (response) {
            let options = '';
            response.data.forEach(k => {
                const selected = k.id_kriteria == idKriteria ? 'selected' : '';
                options += `<option value="${k.id_kriteria}" ${selected}>${k.nama_kriteria}</option>`;
            });
            $('#id_kriteria').html(options);
        });
    });

    // Edit Subkriteria
    $(document).on('click', '.edit-sub-btn', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Memuat Data',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        // Ambil data subkriteria yang akan diedit
        $.getJSON(`${apiSubUrl}?action=single&id=${id}`, function (data) {
            if (data.success) {
                const sub = data.data;

                // Ambil dan isi dropdown kriteria terlebih dahulu
                $.getJSON(`${apiKriteriaUrl}?action=list`, function (response) {
                    let options = '';
                    response.data.forEach(k => {
                        const selected = k.id_kriteria == sub.id_kriteria ? 'selected' : '';
                        options += `<option value="${k.id_kriteria}" ${selected}>${k.nama_kriteria}</option>`;
                    });
                    $('#id_kriteria').html(options);

                    // Setelah dropdown terisi, isi field lain dan tampilkan modal
                    $('#modalTitleSub').text('Edit Subkriteria');
                    $('#id_subkriteria').val(sub.id_subkriteria);
                    $('#nama_subkriteria').val(sub.nama_subkriteria);
                    $('#nilai').val(sub.nilai);
                    $('#formActionSub').val('edit');

                    Swal.close(); // Tutup loading
                    $('#subkriteriaModal').modal('show'); // Tampilkan modal
                });
            } else {
                Swal.fire('Error', 'Data tidak ditemukan', 'error');
            }
        });
    });

    // Delete Subkriteria
    $(document).on('click', '.delete-sub-btn', function () {
        const id = $(this).data('id');
        const idKriteria = $(this).data('idk');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus subkriteria ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `${apiSubUrl}?action=delete`,
                    type: 'POST',
                    data: JSON.stringify({ id: id }),
                    contentType: 'application/json',
                    success: function () {
                        $(`#tableSubkriteria_${idKriteria}`).DataTable().ajax.reload();
                        Swal.fire('Berhasil', 'Subkriteria berhasil dihapus', 'success');
                    },
                    error: function () {
                        Swal.fire('Gagal', 'Gagal menghapus data', 'error');
                    }
                });
            }
        });
    });

    // Submit form subkriteria
    $('#subkriteriaForm').on('submit', function (e) {
        e.preventDefault();

        const formData = {
            id_kriteria: $('#id_kriteria').val(),
            nama_subkriteria: $('#nama_subkriteria').val(),
            nilai: parseFloat($('#nilai').val())
        };

        const action = $('#formActionSub').val();
        const idSub = $('#id_subkriteria').val();

        // Validasi duplikat nilai sebelum melanjutkan
        let isValid = true;
        $.ajax({
            url: `${apiSubUrl}?action=by_kriteria&id_kriteria=${formData.id_kriteria}`,
            type: 'GET',
            async: false, // Sinkron untuk memastikan data sudah tersedia
            success: function (data) {
                const existingValues = data.data.map(item => parseFloat(item.nilai));
                if (action === 'edit') {
                    // Hapus nilai asli dari perbandingan saat edit
                    const oldValue = data.data.find(item => item.id_subkriteria == idSub);
                    if (oldValue) {
                        const index = existingValues.indexOf(parseFloat(oldValue.nilai));
                        if (index > -1) existingValues.splice(index, 1);
                    }
                }
                if (existingValues.includes(formData.nilai)) {
                    isValid = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal ' + (action === 'add' ? 'Menambahkan' : 'Mengedit') + ' Subkriteria',
                        text: 'Nilai sudah ada untuk kriteria ini.',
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

        Swal.fire({
            title: 'Konfirmasi',
            text: action === 'add' ? 'Tambah subkriteria ini?' : 'Edit subkriteria ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                let ajaxOptions = {
                    url: `${apiSubUrl}?action=${action}`,
                    type: action === 'add' ? 'POST' : 'PUT',
                    contentType: 'application/json',
                    data: JSON.stringify(
                        action === 'add' ? formData : { ...formData, id_subkriteria: idSub }
                    ),
                    success: function (response) {
                        if (response.success === false && response.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal ' + (action === 'add' ? 'Menambahkan' : 'Mengedit') + ' Subkriteria',
                                text: response.error,
                                confirmButtonText: 'Tutup'
                            });
                            return;
                        }
                        $('#subkriteriaModal').modal('hide');
                        $(`#tableSubkriteria_${formData.id_kriteria}`).DataTable().ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: `Subkriteria berhasil ${action === 'add' ? 'ditambahkan' : 'diedit'}`,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function () {
                        Swal.fire('Gagal', 'Gagal menyimpan data', 'error');
                    }
                };
                $.ajax(ajaxOptions);
            }
        });
    });
});