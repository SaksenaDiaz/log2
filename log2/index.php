<?php
require_once 'config.php';

// Get all barang
$query_barang = "SELECT * FROM barang ORDER BY jenis_barang, id DESC";
$result_barang = mysqli_query($conn, $query_barang);

// Get all barang keluar
$query_keluar = "SELECT * FROM barang_keluar ORDER BY id DESC";
$result_keluar = mysqli_query($conn, $query_keluar);

// Get next surat number
$query_next_surat = "SELECT COALESCE(MAX(no_surat), 0) + 1 as next_surat FROM barang_keluar";
$result_next_surat = mysqli_query($conn, $query_next_surat);
$next_surat = mysqli_fetch_assoc($result_next_surat)['next_surat'];

// Get all jenis barang
$query_jenis = "SELECT * FROM jenis_barang ORDER BY id DESC";
$result_jenis = mysqli_query($conn, $query_jenis);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Logistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), #224abe);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 1.5rem;
            border-radius: 0.75rem;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), #224abe);
            color: white !important;
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
            padding: 1rem 1.5rem;
        }

        .card-header.bg-success {
            background: linear-gradient(135deg, var(--success-color), #169b6b) !important;
        }

        .card-header.bg-info {
            background: linear-gradient(135deg, var(--info-color), #2a8ea1) !important;
        }

        .card-header.bg-secondary {
            background: linear-gradient(135deg, var(--secondary-color), #60616f) !important;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fc;
            border-bottom: 2px solid #e3e6f0;
            font-weight: 600;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0,123,255,.05);
        }

        .btn {
            border-radius: 0.5rem;
            padding: 0.375rem 1rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin: 0 0.125rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            border: 1px solid #d1d3e2;
        }

        .form-control:focus, .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }

        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .btn-action {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
                margin-bottom: 0.25rem;
            }
            
            .table-responsive {
                max-height: 300px;
            }
        }
        
        .search-box {
            position: relative;
            min-width: 300px;
        }
        .search-box input {
            padding-right: 30px;
            border-radius: 20px;
        }
        .search-box input:focus {
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
            border-color: #80bdff;
        }
        .search-box::after {
            content: '\F52A';
            font-family: "bootstrap-icons";
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            pointer-events: none;
        }
        #noResults {
            background-color: transparent !important;
        }
        #noResults:hover {
            background-color: transparent !important;
        }
        
        mark {
            background-color: #fff3cd;
            padding: 0.1em 0.2em;
            border-radius: 2px;
            color: #856404;
        }
        
        /* Tab styling */
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }
        .nav-tabs .nav-link {
            margin-bottom: -2px;
            border: none;
            color: #6c757d;
            padding: 0.75rem 1.25rem;
            font-weight: 500;
        }
        .nav-tabs .nav-link:hover {
            border: none;
            color: #0d6efd;
        }
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border: none;
            border-bottom: 2px solid #0d6efd;
            background: transparent;
        }
        .nav-tabs .nav-link i {
            margin-right: 0.5rem;
        }
        
        /* Card styling */
        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 0.5rem;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            padding: 1rem;
        }
        .tab-content {
            padding: 1rem 0;
        }
        
        /* Table styling */
        .table {
            font-size: 0.875rem;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: none;
            padding: 0.5rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .table td {
            padding: 0.5rem;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0,123,255,.05);
        }
        .table-secondary {
            --bs-table-bg: #f8f9fa;
        }
        .table-secondary td {
            padding: 0.4rem 0.5rem !important;
        }
        
        /* Button styling */
        .btn-action {
            padding: 0.2rem 0.4rem;
            font-size: 0.8rem;
            margin: 0 0.125rem;
            line-height: 1;
        }
        .btn-action i {
            font-size: 0.875rem;
        }

        /* Card styling */
        .card-body {
            padding: 0.75rem;
        }
        .card-header {
            padding: 0.75rem;
        }

        /* Form control */
        .form-control {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
        
        /* Numbers alignment */
        .text-number {
            text-align: right;
            font-family: monospace;
            white-space: nowrap;
        }
        
        .navbar-brand img {
            height: 40px;
            width: auto;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="Logo_bpbd.png" alt="BPBD Logo">
                Sistem Manajemen Logistik
            </a>
        </div>
    </nav>

    <div class="loading">
        <div class="spinner"></div>
    </div>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="barang-tab" data-bs-toggle="tab" data-bs-target="#barang-content" type="button" role="tab">
                            <i class="bi bi-box"></i> Data Barang
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="keluar-tab" data-bs-toggle="tab" data-bs-target="#keluar-content" type="button" role="tab">
                            <i class="bi bi-box-arrow-right"></i> Data Barang Keluar
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="mainTabContent">
                    <!-- Tab Data Barang -->
                    <div class="tab-pane fade show active" id="barang-content" role="tabpanel">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="mb-0">Daftar Barang</h5>
                                    <select id="filterJenis" class="form-select" style="width: 200px;">
                                        <option value="">Semua Jenis Barang</option>
                                        <?php 
                                        mysqli_data_seek($result_jenis, 0);
                                        while($jenis = mysqli_fetch_assoc($result_jenis)): 
                                            $nama_jenis = htmlspecialchars($jenis['nama']); 
                                        ?>
                                            <option value="<?= $nama_jenis ?>"><?= $nama_jenis ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#jenisBarangModal">
                                        <i class="bi bi-gear"></i> Kelola Jenis
                                    </button>
                                    <button type="button" class="btn btn-info text-white" onclick="window.location.href='print_barang.php'">
                                        <i class="bi bi-printer"></i> Print
                                    </button>
                                    <div class="search-box">
                                        <input type="text" id="searchBarang" class="form-control" placeholder="Cari barang...">
                                    </div>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inputBarangModal">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="barangTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Nama Barang</th>
                                                <th>Jenis Barang</th>
                                                <th>Tgl</th>
                                                <th>Satuan</th>
                                                <th>Harga</th>
                                                <th>Stok Awal</th>
                                                <th>Jumlah Harga Awal</th>
                                                <th>Stok</th>
                                                <th>Berkurang</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            $current_jenis = '';
                                            while($row = mysqli_fetch_assoc($result_barang)): 
                                                $berkurang = $row['stok_awal'] - $row['stok'];
                                                if ($current_jenis != $row['jenis_barang']) {
                                                    echo '<tr class="table-secondary">';
                                                    echo '<td colspan="12" style="font-weight: bold;">' . htmlspecialchars($row['jenis_barang']) . '</td>';
                                                    echo '</tr>';
                                                    $current_jenis = $row['jenis_barang'];
                                                }
                                            ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo htmlspecialchars($row['kode']); ?></td>
                                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                                <td><?php echo htmlspecialchars($row['jenis_barang']); ?></td>
                                                <td class="text-center"><?php echo date('d/m/y', strtotime($row['tanggal'])); ?></td>
                                                <td><?php echo htmlspecialchars($row['satuan']); ?></td>
                                                <td class="text-number"><?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                                <td class="text-number"><?php echo number_format($row['stok_awal'], 0, ',', '.'); ?></td>
                                                <td class="text-number"><?php echo number_format($row['harga'] * $row['stok_awal'], 0, ',', '.'); ?></td>
                                                <td class="text-number"><?php echo number_format($row['stok'], 0, ',', '.'); ?></td>
                                                <td class="text-number"><?php echo number_format($berkurang, 0, ',', '.'); ?></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <button class="btn btn-warning btn-action btn-edit-barang" data-bs-toggle="tooltip" title="Edit" 
                                                                data-id="<?php echo $row['id']; ?>"
                                                                data-kode="<?php echo htmlspecialchars($row['kode']); ?>"
                                                                data-nama="<?php echo htmlspecialchars($row['nama']); ?>"
                                                                data-jenis="<?php echo htmlspecialchars($row['jenis_barang']); ?>"
                                                                data-stok="<?php echo $row['stok']; ?>">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-success btn-action btn-add-stock" data-bs-toggle="tooltip" title="Tambah Stok" 
                                                                data-id="<?php echo $row['id']; ?>"
                                                                data-nama="<?php echo htmlspecialchars($row['nama']); ?>"
                                                                data-stok="<?php echo $row['stok']; ?>">
                                                            <i class="bi bi-plus-lg"></i>
                                                        </button>
                                                        <button class="btn btn-danger btn-action btn-delete-barang" data-bs-toggle="tooltip" title="Hapus" 
                                                                data-id="<?php echo $row['id']; ?>">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Barang Keluar -->
                    <div class="tab-pane fade" id="keluar-content" role="tabpanel">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Daftar Barang Keluar</h5>
                                <div class="d-flex gap-2">
                                    <div class="search-box">
                                        <input type="text" id="searchKeluar" class="form-control" placeholder="Cari barang keluar...">
                                    </div>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inputBarangKeluarModal">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="keluarTable">
                                        <thead>
                                            <tr>
                                                <th>No. Surat</th>
                                                <th>Tanggal</th>
                                                <th>Jenis Bencana</th>
                                                <th>Jenis Penanganan</th>
                                                <th>Lokasi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = mysqli_fetch_assoc($result_keluar)): ?>
                                            <tr>
                                                <td><?php echo $row['no_surat']; ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                                                <td><?php echo htmlspecialchars($row['jenis_bencana']); ?></td>
                                                <td><?php echo htmlspecialchars($row['jenis_penanganan']); ?></td>
                                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                                <td>
                                                    <button class="btn btn-info btn-action btn-view-detail" data-bs-toggle="tooltip" title="Lihat Detail" 
                                                            data-id="<?php echo $row['id']; ?>">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-action btn-delete-keluar" data-bs-toggle="tooltip" title="Hapus" 
                                                            data-id="<?php echo $row['id']; ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Input Barang Modal -->
    <div class="modal fade" id="inputBarangModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formBarang" method="post" action="process.php">
                        <input type="hidden" name="action" value="add_barang">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Jenis Barang</label>
                                <select class="form-select" name="jenis_barang" id="jenisBarangSelect" required>
                                    <option value="">Pilih Jenis Barang</option>
                                    <?php 
                                    mysqli_data_seek($result_jenis, 0);
                                    while($jenis = mysqli_fetch_assoc($result_jenis)): 
                                    ?>
                                    <option value="<?php echo htmlspecialchars($jenis['nama']); ?>" 
                                            data-kode="<?php echo htmlspecialchars($jenis['kode']); ?>">
                                        <?php echo htmlspecialchars($jenis['kode']); ?> - <?php echo htmlspecialchars($jenis['nama']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div id="barangInputContainer">
                            <div class="barang-input-group mb-3">
                                <div class="row g-3 mt-1">
                                    <div class="col-md-2">
                                        <label class="form-label">Kode</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control kode-prefix" style="width: 45px; min-width: 45px; flex: 0 0 45px;" readonly>
                                            <input type="number" class="form-control kode-number" name="kode_number[]" min="1" max="999" style="flex: 1;" required>
                                            <input type="hidden" class="kode-full" name="kode[]">
                                        </div>
                                        <small class="text-muted">Format: X999</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Nama Barang</label>
                                        <input type="text" class="form-control" name="nama[]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Satuan</label>
                                        <input type="text" class="form-control" name="satuan[]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Harga</label>
                                        <input type="text" class="form-control harga-input" name="harga[]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Stok</label>
                                        <input type="number" class="form-control" name="stok[]" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-info" id="addMoreBarang">
                                    <i class="bi bi-plus-circle"></i> Tambah Barang
                                </button>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label class="form-label">Tanggal</label>
                                <input type="datetime-local" class="form-control" name="tanggal" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Simpan Semua Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Barang Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editId" name="id">
                        <div class="mb-3">
                            <label for="editKode" class="form-label">Kode Barang</label>
                            <div class="input-group">
                                <span class="input-group-text kode-huruf"></span>
                                <input type="number" class="form-control kode-angka" min="1" max="999">
                            </div>
                            <small class="form-text text-muted">Hanya angka yang dapat diubah (1-999)</small>
                        </div>
                        <div class="mb-3">
                            <label for="editNama" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="editNama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="editJenis" class="form-label">Jenis Barang</label>
                            <select class="form-control" id="editJenis" name="jenis" required>
                                <?php 
                                mysqli_data_seek($result_jenis, 0);
                                while($jenis = mysqli_fetch_assoc($result_jenis)): 
                                ?>
                                <option value="<?php echo htmlspecialchars($jenis['nama']); ?>">
                                    <?php echo htmlspecialchars($jenis['nama']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editStok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="editStok" name="stok" required min="0">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveEdit">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambah Stok Modal -->
    <div class="modal fade" id="addStockModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Stok Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formAddStock" method="post" action="process.php">
                        <input type="hidden" name="action" value="add_stock">
                        <input type="hidden" name="id" id="stock_id">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="stock_nama" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stok Saat Ini</label>
                                <input type="number" class="form-control" id="stock_current" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tambah Stok</label>
                                <input type="number" class="form-control" name="tambah_stok" required min="1">
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-success">Tambah Stok</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Barang Keluar Modal -->
    <div class="modal fade" id="detailBarangKeluarModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Barang Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="detailContent"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Input Barang Keluar Modal -->
    <div class="modal fade" id="inputBarangKeluarModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Barang Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formBarangKeluar" method="post" action="process.php">
                        <input type="hidden" name="action" value="add_barang_keluar">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">No. Surat</label>
                                <input type="number" class="form-control" name="no_surat" value="<?php echo $next_surat; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal</label>
                                <input type="datetime-local" class="form-control" name="tanggal" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Bencana</label>
                                <input type="text" class="form-control" name="jenis_bencana" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Penanganan</label>
                                <input type="text" class="form-control" name="jenis_penanganan" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Lokasi</label>
                                <input type="text" class="form-control" name="lokasi" required>
                            </div>
                            <div class="col-12">
                                <div id="barangKeluarItems">
                                    <div class="row mb-2 barang-item">
                                        <div class="col-md-5">
                                            <select class="form-select barang-select select2-barang" name="barang_id[]" required>
                                                <option value="">Pilih Barang</option>
                                                <?php 
                                                mysqli_data_seek($result_barang, 0);
                                                while($barang = mysqli_fetch_assoc($result_barang)): 
                                                ?>
                                                <option value="<?php echo $barang['id']; ?>" 
                                                        data-stok="<?php echo $barang['stok']; ?>">
                                                    <?php echo htmlspecialchars($barang['nama']); ?>
                                                </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="number" class="form-control jumlah-input" 
                                                   name="jumlah[]" placeholder="Jumlah" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger btn-remove-item">X</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-info" id="addMoreItems">+ Tambah Item</button>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">Simpan Barang Keluar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Jenis Barang Modal -->
    <div class="modal fade" id="jenisBarangModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kelola Jenis Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formJenisBarang" method="post" action="process.php" class="mb-3">
                        <input type="hidden" name="action" value="add_jenis_barang">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <input type="text" class="form-control" name="kode" placeholder="Kode" required maxlength="1" pattern="[A-Z]" title="Satu huruf kapital">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="nama" placeholder="Nama Jenis Barang" required>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Jenis</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                mysqli_data_seek($result_jenis, 0);
                                while($row = mysqli_fetch_assoc($result_jenis)): 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['kode']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <button class="btn btn-danger btn-sm btn-delete-jenis" data-id="<?php echo $row['id']; ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Show loading on form submit
            $('form').on('submit', function() {
                $('.loading').css('display', 'flex');
            });

            // Handle multiple barang inputs
            $('#addMoreBarang').click(function() {
                const container = $('#barangInputContainer');
                const newGroup = $('.barang-input-group').first().clone();
                
                // Clear input values except labels
                newGroup.find('input').val('');
                
                // Add remove button if more than one group
                if ($('.barang-input-group').length > 0) {
                    const removeBtn = $('<div class="col-md-12 mt-2"><button type="button" class="btn btn-danger btn-remove-group"><i class="bi bi-trash"></i> Hapus</button></div>');
                    newGroup.find('.row').append(removeBtn);
                }
                
                container.append(newGroup);
                
                // Update kode for the new input
                updateNextKode();
            });

            // Remove barang input group
            $(document).on('click', '.btn-remove-group', function() {
                $(this).closest('.barang-input-group').remove();
                updateNextKode();
            });

            // Format harga for all inputs
            $(document).on('input', '.harga-input', function() {
                let value = formatNumber($(this).val());
                $(this).val(value);
            });

            // Update kode when jenis barang changes
            $('#jenisBarangSelect').change(function() {
                updateNextKode();
            });

            function updateNextKode() {
                const selectedOption = $('#jenisBarangSelect option:selected');
                const kodeJenis = selectedOption.data('kode');
                
                if (!kodeJenis) return;

                // Get the last kode for this jenis
                $.ajax({
                    url: 'process.php',
                    method: 'POST',
                    data: {
                        action: 'get_last_kode',
                        kode_jenis: kodeJenis,
                        count: $('.barang-input-group').length
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        $('.barang-input-group').each(function(index) {
                            const group = $(this);
                            const nextNum = data.next_kode + index;
                            
                            // Set prefix
                            group.find('.kode-prefix').val(kodeJenis);
                            
                            // Only set number if it's empty
                            const numberInput = group.find('.kode-number');
                            if (!numberInput.val()) {
                                numberInput.val(nextNum);
                            }
                            
                            // Update full kode
                            const paddedNumber = numberInput.val().toString().padStart(3, '0');
                            group.find('.kode-full').val(kodeJenis + paddedNumber);
                        });
                    }
                });
            }

            // Format price input
            function formatNumber(num) {
                return num.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, "");
            }

            // Handle kode number input
            $(document).on('input', '.kode-number', function() {
                let value = $(this).val();
                // Ensure the value is between 1 and 999
                if (value < 1) value = 1;
                if (value > 999) value = 999;
                $(this).val(value);
                
                // Update the full kode
                const prefix = $(this).closest('.input-group').find('.kode-prefix').val();
                const paddedNumber = value.toString().padStart(3, '0');
                $(this).closest('.input-group').find('.kode-full').val(prefix + paddedNumber);
            });

            // Add more items to barang keluar
            $('#addMoreItems').click(function() {
                const newItem = $('.barang-item').first().clone();
                newItem.find('select').val('');
                newItem.find('input').val('');
                $('#barangKeluarItems').append(newItem);
                newItem.slideDown();
                newItem[0].scrollIntoView({ behavior: 'smooth' });
            });

            // Remove item from barang keluar
            $(document).on('click', '.btn-remove-item', function() {
                if ($('.barang-item').length > 1) {
                    $(this).closest('.barang-item').remove();
                }
            });

            // Edit barang
            $('.btn-edit-barang').click(function() {
                const id = $(this).data('id');
                const kode = $(this).data('kode');
                const nama = $(this).data('nama');
                const jenis = $(this).data('jenis');
                const stok = $(this).data('stok');

                $('#editId').val(id);
                $('.kode-huruf').text(kode.charAt(0));
                $('.kode-angka').val(parseInt(kode.substring(1)));
                $('#editNama').val(nama);
                $('#editJenis').val(jenis);
                $('#editStok').val(stok);

                $('#editModal').modal('show');
            });

            // Save edit
            $('#saveEdit').click(function() {
                const id = $('#editId').val();
                const huruf = $('.kode-huruf').text();
                const angka = $('.kode-angka').val();
                const newKode = huruf + angka.toString().padStart(3, '0');
                const nama = $('#editNama').val();
                const jenis = $('#editJenis').val();
                const stok = $('#editStok').val();

                // Validate angka
                if (!angka || angka < 1 || angka > 999) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Angka kode harus antara 1-999!'
                    });
                    return;
                }

                // Check if new kode exists (only if kode changed)
                const currentKode = $('.kode-huruf').text() + $('.kode-angka').val().toString().padStart(3, '0');
                if (currentKode !== $(this).data('kode')) {
                    $.ajax({
                        url: 'process.php',
                        type: 'POST',
                        data: {
                            action: 'check_kode_exists',
                            kode: newKode,
                            id: id
                        },
                        success: function(response) {
                            const data = JSON.parse(response);
                            if (data.exists) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: `Kode ${newKode} sudah digunakan!`
                                });
                            } else {
                                updateBarang(id, newKode, nama, jenis, stok);
                            }
                        }
                    });
                } else {
                    updateBarang(id, newKode, nama, jenis, stok);
                }
            });

            function updateBarang(id, kode, nama, jenis, stok) {
                $.ajax({
                    url: 'process.php',
                    type: 'POST',
                    data: {
                        action: 'update_barang',
                        id: id,
                        kode: kode,
                        nama: nama,
                        jenis: jenis,
                        stok: stok
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        Swal.fire({
                            icon: data.success ? 'success' : 'error',
                            title: data.success ? 'Berhasil!' : 'Gagal!',
                            text: data.message
                        }).then(() => {
                            if (data.success) {
                                location.reload();
                            }
                        });
                    }
                });
            }

            // Add stock
            $('.btn-add-stock').click(function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                const stok = $(this).data('stok');

                $('#stock_id').val(id);
                $('#stock_nama').val(nama);
                $('#stock_current').val(stok);

                $('#addStockModal').modal('show');
            });

            // View detail barang keluar
            $('.btn-view-detail').click(function() {
                const id = $(this).data('id');
                $.get('get_detail.php', {id: id}, function(response) {
                    $('#detailContent').html(response);
                    $('#detailBarangKeluarModal').modal('show');
                });
            });

            // Delete barang
            $('.btn-delete-barang').click(function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Konfirmasi',
                    text: "Apakah Anda yakin ingin menghapus barang ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `process.php?action=delete_barang&id=${id}`;
                    }
                });
            });

            // Delete barang keluar
            $('.btn-delete-keluar').click(function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Konfirmasi',
                    html: `
                        <p>Apakah Anda yakin ingin menghapus data barang keluar ini?</p>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="keepReduceStock" checked>
                            <label class="form-check-label" for="keepReduceStock">
                                Tetap kurangi stok pada data barang
                            </label>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        const keepReduce = document.getElementById('keepReduceStock').checked;
                        return { keepReduce };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `process.php?action=delete_barang_keluar&id=${id}&keep_reduce=${result.value.keepReduce}`;
                    }
                });
            });

            // Delete all barang keluar
            $('#deleteAllBarangKeluar').click(function() {
                Swal.fire({
                    title: 'Konfirmasi',
                    html: `
                        <p>Apakah Anda yakin ingin menghapus semua data barang keluar? Tindakan ini tidak dapat dibatalkan!</p>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="keepReduceStockAll" checked>
                            <label class="form-check-label" for="keepReduceStockAll">
                                Tetap kurangi stok pada data barang
                            </label>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Semua!',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        const keepReduce = document.getElementById('keepReduceStockAll').checked;
                        return { keepReduce };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `process.php?action=delete_all_barang_keluar&keep_reduce=${result.value.keepReduce}`;
                    }
                });
            });

            // Delete jenis barang
            $('.btn-delete-jenis').click(function() {
                const id = $(this).data('id');
                const nama = $(this).closest('tr').find('td:eq(2)').text();
                
                // First, check if jenis has items
                $.ajax({
                    url: 'process.php',
                    type: 'POST',
                    data: {
                        action: 'check_jenis_items',
                        id: id
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        if (data.hasItems) {
                            Swal.fire({
                                title: 'Peringatan!',
                                html: `Jenis barang <b>${nama}</b> memiliki ${data.itemCount} barang di dalamnya.<br><br>
                                      Apa yang ingin Anda lakukan?`,
                                icon: 'warning',
                                showDenyButton: true,
                                showCancelButton: true,
                                confirmButtonText: 'Hapus Semua',
                                denyButtonText: 'Batal',
                                cancelButtonText: 'Tutup',
                                confirmButtonColor: '#d33',
                                denyButtonColor: '#3085d6',
                                cancelButtonColor: '#6c757d'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Double confirm for deleting all
                                    Swal.fire({
                                        title: 'Konfirmasi Penghapusan',
                                        html: `<div class="text-danger">
                                                <b>PERINGATAN!</b><br><br>
                                                Anda akan menghapus:<br>
                                                - Jenis barang: <b>${nama}</b><br>
                                                - Semua barang (${data.itemCount} item)<br><br>
                                                Tindakan ini tidak dapat dibatalkan!
                                              </div>`,
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#d33',
                                        cancelButtonColor: '#3085d6',
                                        confirmButtonText: 'Ya, Hapus Semua!',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            deleteJenisBarang(id, true);
                                        }
                                    });
                                }
                            });
                        } else {
                            // No items, proceed with normal delete
                            Swal.fire({
                                title: 'Konfirmasi',
                                text: `Apakah Anda yakin ingin menghapus jenis barang "${nama}"?`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#3085d6',
                                confirmButtonText: 'Ya, Hapus!',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    deleteJenisBarang(id, false);
                                }
                            });
                        }
                    }
                });
            });

            function deleteJenisBarang(id, deleteAll) {
                $.ajax({
                    url: 'process.php',
                    type: 'POST',
                    data: {
                        action: 'delete_jenis_barang',
                        id: id,
                        delete_all: deleteAll
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        Swal.fire({
                            icon: data.success ? 'success' : 'error',
                            title: data.success ? 'Berhasil!' : 'Gagal!',
                            text: data.message,
                            showConfirmButton: true
                        }).then(() => {
                            if (data.reload) {
                                location.reload();
                            }
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat menghapus jenis barang.',
                            showConfirmButton: true
                        });
                    }
                });
            }

            // Validate stock before submit
            $('.jumlah-input').on('input', function() {
                const select = $(this).closest('.barang-item').find('.barang-select');
                const maxStok = select.find(':selected').data('stok');
                const value = parseInt($(this).val());
                
                if (value > maxStok) {
                    $(this).val(maxStok);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Jumlah melebihi stok yang tersedia!'
                    });
                }
            });

            // Auto generate kode barang
            $('select[name="jenis_barang"]').change(function() {
                const selectedOption = $(this).find('option:selected');
                const kodeJenis = selectedOption.data('kode');
                
                // Get the last kode for this jenis
                $.ajax({
                    url: 'process.php',
                    method: 'POST',
                    data: {
                        action: 'get_last_kode',
                        kode_jenis: kodeJenis
                    },
                    success: function(response) {
                        const data = JSON.parse(response);
                        $('input[name="kode"]').val(data.next_kode);
                    }
                });
            });

            // Initialize Select2 for filter
            $('#filterJenis').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih Jenis Barang',
                allowClear: true
            });

            // Filter functionality
            $('#filterJenis').on('change', function() {
                const selectedJenis = $(this).val();
                const rows = $('.table tbody tr');
                
                if (!selectedJenis) {
                    rows.show();
                    return;
                }

                rows.each(function() {
                    // Skip header rows (jenis_barang headers)
                    if ($(this).hasClass('table-secondary')) {
                        const headerText = $(this).find('td').text().trim();
                        if (headerText === selectedJenis) {
                            $(this).show();
                        } else {
                            $(this).hide();
                        }
                        return;
                    }

                    // Check the jenis_barang column (index 3)
                    const jenisBarang = $(this).find('td:eq(3)').text().trim();
                    if (jenisBarang === selectedJenis) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            // Search functionality
            function highlightText(text, search) {
                if (!search) return text;
                const pattern = new RegExp(`(${search})`, 'gi');
                return text.replace(pattern, '<mark>$1</mark>');
            }

            $('#searchBarang').on('keyup', function() {
                const searchText = $(this).val().toLowerCase();
                let found = false;
                
                $('#barangTable tbody tr').each(function() {
                    const $row = $(this);
                    const $kodeCell = $row.find('td:eq(1)');
                    const $namaCell = $row.find('td:eq(2)');
                    const $jenisCell = $row.find('td:eq(3)');
                    
                    const kode = $kodeCell.text();
                    const nama = $namaCell.text();
                    const jenis = $jenisCell.text();
                    
                    if (kode.toLowerCase().includes(searchText) || 
                        nama.toLowerCase().includes(searchText) || 
                        jenis.toLowerCase().includes(searchText)) {
                        
                        // Highlight matching text
                        $kodeCell.html(highlightText(kode, searchText));
                        $namaCell.html(highlightText(nama, searchText));
                        $jenisCell.html(highlightText(jenis, searchText));
                        
                        $row.show();
                        found = true;
                    } else {
                        // Reset original text
                        $kodeCell.text(kode);
                        $namaCell.text(nama);
                        $jenisCell.text(jenis);
                        
                        $row.hide();
                    }
                });

                // Show/hide no results message
                if (!found && searchText !== '') {
                    if ($('#noResults').length === 0) {
                        $('#barangTable tbody').append(`
                            <tr id="noResults">
                                <td colspan="7" class="text-center text-muted">
                                    <div class="p-3">
                                        <i class="bi bi-search fs-4 d-block mb-2"></i>
                                        Tidak ada hasil untuk pencarian "${searchText}"
                                    </div>
                                </td>
                            </tr>
                        `);
                    } else {
                        $('#noResults td div').html(`
                            <i class="bi bi-search fs-4 d-block mb-2"></i>
                            Tidak ada hasil untuk pencarian "${searchText}"
                        `);
                    }
                } else {
                    $('#noResults').remove();
                }
            });

            // Clear search and reset highlights
            $('#searchBarang').on('search', function() {
                if ($(this).val() === '') {
                    $('#barangTable tbody tr').each(function() {
                        const $row = $(this);
                        // Reset all cells to original text
                        $row.find('td').each(function() {
                            const $cell = $(this);
                            $cell.text($cell.text());
                        });
                        $row.show();
                    });
                    $('#noResults').remove();
                }
            });

            // Initialize Select2 for barang dropdowns
            function initSelect2() {
                $('.select2-barang').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Cari dan pilih barang...',
                    dropdownParent: $('#inputBarangKeluarModal')
                });
            }
            
            initSelect2();

            // Re-initialize Select2 when adding new items
            $('#addMoreItems').click(function() {
                const newItem = $('.barang-item:first').clone();
                newItem.find('input').val('');
                newItem.find('select').val('');
                $('#barangKeluarItems').append(newItem);
                
                // Initialize Select2 for the new dropdown
                newItem.find('.barang-select').addClass('select2-barang');
                initSelect2();
            });

            // Clean up Select2 when modal is closed
            $('#inputBarangKeluarModal').on('hidden.bs.modal', function () {
                $('.select2-barang').select2('destroy');
            });

            // Re-initialize Select2 when modal is shown
            $('#inputBarangKeluarModal').on('shown.bs.modal', function () {
                initSelect2();
            });

            // Validate form before submit
            $('#formBarang').on('submit', function(e) {
                e.preventDefault();
                
                // Check for duplicate kode numbers
                const kodeNumbers = [];
                let hasDuplicate = false;
                
                $('.kode-number').each(function() {
                    const num = $(this).val();
                    if (kodeNumbers.includes(num)) {
                        hasDuplicate = true;
                        return false;
                    }
                    kodeNumbers.push(num);
                });
                
                if (hasDuplicate) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Nomor kode tidak boleh duplikat!'
                    });
                    return false;
                }
                
                this.submit();
            });
        });
    </script>
</body>
</html>
