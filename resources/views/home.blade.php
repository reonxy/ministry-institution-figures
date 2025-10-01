<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokoh Kementerian / Lembaga</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        h2 {
            font-weight: 600;
            color: #333;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: #fff;
            border-bottom: none;
            padding: 1.2rem 1.5rem;
        }

        .card-header h5 {
            font-weight: 600;
            margin: 0;
            color: #444;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 6px 16px;
            background: #0b5ed7;
            border: none;
        }

        table.dataTable {
            border-collapse: separate !important;
            border-spacing: 0 8px !important;
        }

        table.dataTable thead th {
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            background-color: #f8f9fc;
            font-weight: 500;
            color: #555;
            border: none;
            text-align: center;
        }

        table.dataTable tbody tr {
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        table.dataTable tbody td {
            border: none;
            padding: 12px 16px;
            white-space: normal !important;
            word-wrap: break-word;
            max-width: 190px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 12px;
            padding: 6px 12px;
            border: 1px solid #ddd;
            margin-left: 0.5em;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 12px;
            padding: 5px 8px;
            border: 1px solid #ddd;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            margin: 0 2px;
            border: none !important;
            background: #f1f3f5 !important;
            margin-top: 20px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #0b5ed7 !important;
            color: #fff !important;
            margin-top: 20px !important;
            border-radius: 0 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin: 0 !important;
            border-radius: 0 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.previous {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-top-left-radius: 8px !important;
            border-bottom-left-radius: 8px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-top-right-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
        }

        .dataTables_wrapper .dataTables_info {
            margin-top: 20px !important;
            padding-top: 10px;
        }

        .btn-warning {
            background: #f6c23e;
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
        }

        .btn-danger {
            background: #e74a3b;
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
        }

        #figure-table tbody td:nth-child(8) {
            font-size: 12px;
            line-height: 1.5;
        }

        #btnFilter, #btnReset {
            border-radius: 10px;
            padding: 6px 16px;
            width: 120px;
        }

        td:contains('-') {
            text-align: center !important;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <h2 class="mb-4 text-center">Tokoh Kementerian Lembaga</h2>
        
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Data Tokoh</h5>
                <div>
                    <a href="{{ route('figure.create') }}" class="btn btn-primary">+ Tambah Data</a>
                    <a href="{{ route('import.data') }}" class="btn btn-primary">Import Data</a>
                </div>
            </div>

            <div class="card-body">
                <div>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="filterMinistry" class="form-label small fw-semibold">Kementerian Lembaga</label>
                        <select id="filterMinistry" class="form-select select2">
                            <option value="">Semua Kementerian</option>
                            @foreach(\App\Models\MinistryInstitution::all() as $ministry)
                                <option value="{{ $ministry->name }}">{{ $ministry->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterPath" class="form-label small fw-semibold">Jalur</label>
                        <select id="filterPath" class="form-select select2">
                            <option value="">Semua Jalur</option>
                            <option value="Partai Politik">Partai Politik</option>
                            <option value="Independen">Independen</option>
                            <option value="Polri">Polri</option>
                            <option value="TNI">TNI</option>
                            <option value="Organisasi Masyarakat">Organisasi Masyarakat</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterCategory" class="form-label small fw-semibold">Kategori</label>
                        <select id="filterCategory" class="form-select select2">
                            <option value="">Semua Kategori</option>
                            @foreach(\App\Models\Category::all() as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex justify-content-end align-items-end gap-2">
                        <button id="btnFilter" class="btn btn-primary">Filter</button>
                        <button id="btnReset" class="btn btn-secondary">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="figure-table" class="table table-hover align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kementerian Lembaga</th>
                                <th>Jabatan</th>
                                <th>Afiliasi</th>
                                <th>Jalur</th>
                                <th>Golongan</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="my-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: "bootstrap-5",
                width: '100%'
            }) 

            function dashColumn(data, name) {
                return {
                    data: data,
                    name: name,
                    render: function(d) {
                        return d ? d : '-';
                    },
                    createdCell: function(td, cellData) {
                        if (!cellData) $(td).addClass('text-center');
                    }
                }
            }

            const table = $('#figure-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('figure.data') }}",
                    data: function (d) {
                        d.ministry = $('#filterMinistry').val();
                        d.path = $('#filterPath').val();
                        d.category = $('#filterCategory').val();
                    }
                },
                responsive: true,
                autoWidth: false,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari data...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoFiltered: "(difilter dari total _MAX_ data)",
                    emptyTable: "Tidak ada data yang tersedia",
                    zeroRecords: "Tidak ada data yang cocok dengan filter",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'name', name: 'figures.name' },
                    { data: 'ministry_name', name: 'ministry_institutions.name' },
                    { data: 'position', name: 'figures.position' },
                    dashColumn('affiliation_name', 'figures.affiliation_name'),
                    dashColumn('path', 'figures.path'),
                    dashColumn('faction_name', 'factions.name'),
                    dashColumn('category_name', 'categories.name'),
                    { data: 'actions', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            $('#btnFilter').click(function() {
                table.ajax.reload();
            });

            $('#btnReset').click(function() {
                $('#filterMinistry').val('').trigger('change');  
                $('#filterPath').val('').trigger('change');  
                $('#filterCategory').val('').trigger('change');  

                table.ajax.reload();
            });
        });
    </script>
</html>
