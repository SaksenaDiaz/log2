<?php
require 'config.php';

// Get month and year from URL parameters, default to current month/year if not set
$months = [
    1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
    5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
    9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER'
];

$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$tgl_ttd = isset($_GET['tgl']) ? $_GET['tgl'] : date('d-m-Y');
$nama_petugas = isset($_GET['nama']) ? $_GET['nama'] : 'SUWANTO, S.T';
$nip_petugas = isset($_GET['nip']) ? $_GET['nip'] : '196807131989031007';
$signature_spacing = isset($_GET['signature_spacing']) ? (int)$_GET['signature_spacing'] : 40;

$month_name = $months[$month];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Logistik</title>
    <style>
        :root {
            --primary-color: #2C3E50;
            --secondary-color: #34495E;
            --accent-color: #3498DB;
            --border-color: #BDC3C7;
            --background-color: #ECF0F1;
            --text-color: #2C3E50;
            --signature-spacing: <?= $signature_spacing ?>px;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 8px;
            font-size: 10px;
            color: var(--text-color);
            background-color: white;
            line-height: 1.2;
            max-width: 215.9mm;
            min-height: 330.2mm;
            margin: 0 auto;
        }

        @page {
            size: 215.9mm 330.2mm;
            margin: 8mm;
        }

        @media print {
            body {
                width: 215.9mm;
                height: 330.2mm;
                padding: 8mm;
                margin: 0;
            }

            .no-print {
                display: none;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            .compact-table {
                font-size: 9px;
            }

            .compact-table th {
                font-size: 9px;
                padding: 3px;
                white-space: nowrap;
            }

            .compact-table td {
                font-size: 9px;
                padding: 3px;
            }
        }

        .header {
            text-align: center;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--primary-color);
            padding-bottom: 8px;
        }

        .header h2 {
            font-size: 16px;
            margin: 0 0 4px 0;
        }

        .header h3 {
            font-size: 12px;
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            background: white;
        }

        th, td {
            border: 0.5px solid var(--border-color);
            padding: 4px;
            text-align: left;
        }

        th {
            background-color: #f5f5f5;
            font-weight: bold;
            font-size: 10px;
        }

        td {
            font-size: 10px;
        }

        .compact-table th, .compact-table td {
            padding: 3px;
        }

        .signature-box {
            margin-top: 20px;
            text-align: right;
            page-break-inside: avoid;
            padding-right: 20px;
        }

        .signature-content {
            display: inline-block;
            text-align: center;
            margin-right: 40px;
        }

        .signature-content p {
            margin: 4px 0;
            font-size: 11px;
        }

        .signature-line {
            margin: 25px 0 4px 0;
            border-bottom: 1px solid #000;
            width: 200px;
        }

        .section-title {
            margin: 10px 0 8px 0;
            font-size: 12px;
            font-weight: 600;
            background-color: var(--background-color);
            padding: 6px 10px;
            border-left: 3px solid var(--accent-color);
            border-radius: 0 4px 4px 0;
            color: var(--primary-color);
        }

        .date-controls {
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .date-controls select,
        .date-controls input {
            padding: 6px 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 12px;
            color: var(--text-color);
            background-color: white;
            transition: all 0.3s ease;
        }

        .date-controls select {
            min-width: 120px;
            cursor: pointer;
        }

        .date-controls input[type="number"] {
            width: 80px;
        }

        .date-controls input[type="date"] {
            width: 140px;
        }

        .date-controls input[type="text"] {
            width: 180px;
        }

        .date-controls input[name="nip"] {
            width: 140px;
            font-family: monospace;
        }

        .date-controls select:hover,
        .date-controls input:hover {
            border-color: var(--accent-color);
        }

        .date-controls select:focus,
        .date-controls input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .date-controls label {
            font-weight: 500;
            color: var(--text-color);
            font-size: 12px;
            margin-right: 6px;
        }

        .control-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .date-controls button {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .date-controls button:hover {
            background: #2980B9;
            transform: translateY(-1px);
        }

        .date-controls button i {
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .date-controls {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .control-group {
                flex-direction: column;
                align-items: stretch;
            }

            .date-controls select,
            .date-controls input {
                width: 100%;
            }
        }

        .no-print button {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 10px;
            margin-left: 6px;
            transition: background 0.3s ease;
        }

        .no-print button:hover {
            background: #2980B9;
        }

        .total-row td {
            font-weight: 600;
            background-color: var(--background-color);
            border-top: 2px solid var(--border-color);
        }

        @media print {
            @page {
                margin: 15mm;
                size: A4;
                marks: none;
            }
            
            body { 
                margin: 0 auto;
                padding: 15mm;
                background: white;
                max-width: 210mm;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .no-print { 
                display: none !important;
            }

            .page-break { 
                page-break-before: always; 
            }

            table { 
                box-shadow: none;
                page-break-inside: auto;
            }

            tr { 
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .header:after {
                display: none;
            }

            .signature-box {
                page-break-inside: avoid;
                break-inside: avoid;
                position: relative;
                margin-top: var(--signature-spacing) !important;
                break-before: avoid !important;
                page-break-before: avoid !important;
            }

            .signature-content {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            /* Memastikan tabel tidak terlalu dekat dengan tanda tangan */
            .compact-table {
                margin-bottom: 35px;
            }

            .signature-box {
                margin-top: 25px;
            }

            .signature-content p {
                font-size: 11px;
            }

            .signature-line {
                margin: 30px 0 5px 0;
            }
        }

        /* Hide URL and date from browser print header/footer */
        @page {
            size: auto;
            margin: 0mm;
        }

        @media print {
            html {
                display: flex;
                justify-content: center;
            }
            body {
                width: 210mm;
                margin: 0 auto;
                padding: 15mm;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div class="date-controls">
            <form id="dateForm" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center; width: 100%;">
                <div class="control-group">
                    <label>Tanggal TTD:</label>
                    <input type="date" name="tgl" value="<?= date('Y-m-d', strtotime($tgl_ttd)) ?>" onchange="this.form.submit()">
                </div>

                <div class="control-group">
                    <label>Bulan:</label>
                    <select name="month" onchange="this.form.submit()">
                        <?php foreach ($months as $num => $name): ?>
                        <option value="<?= $num ?>" <?= $month == $num ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="control-group">
                    <label>Tahun:</label>
                    <input type="number" name="year" value="<?= $year ?>" min="2000" max="2100" onchange="this.form.submit()">
                </div>

                <div class="control-group">
                    <label>Nama Petugas:</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($nama_petugas) ?>" onchange="this.form.submit()">
                </div>

                <div class="control-group">
                    <label>NIP:</label>
                    <input type="text" name="nip" value="<?= htmlspecialchars($nip_petugas) ?>" onchange="this.form.submit()">
                </div>

                <div class="control-group">
                    <label>Jarak Tanda Tangan (px):</label>
                    <input type="number" name="signature_spacing" min="0" max="200" value="<?= $signature_spacing ?>" style="width: 80px;" onchange="this.form.submit()">
                </div>

                <div style="margin-left: auto; display: flex; gap: 10px;">
                    <button type="button" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </button>
                    <button type="button" onclick="window.location.href='index.php'" style="background-color: #95A5A6;">
                        <i class="bi bi-x-lg"></i> Tutup
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="header">
        <h2 style="margin: 0;">DATA MUTASI KELUAR MASUK BARANG LOGISTIK</h2>
        <h3 style="margin: 5px 0;">BPBD KABUPATEN SUKOHARJO</h3>
        <h3 style="margin: 5px 0;"><?= $month_name ?> <?= $year ?></h3>
    </div>

    <!-- Data Inventaris -->
    <div class="section-title">A. DATA INVENTARIS BARANG</div>
    <table class="compact-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Tgl</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok Awal</th>
                <th>Berkurang</th>
                <th>Stok</th>
                <th>Jumlah Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT *, (stok_awal - stok) as berkurang FROM barang ORDER BY jenis_barang, kode ASC";
            $result = mysqli_query($conn, $query);
            $no = 1;
            $total_nilai = 0;
            $current_jenis = '';
            
            while ($row = mysqli_fetch_assoc($result)) {
                if ($current_jenis != $row['jenis_barang']) {
                    echo '<tr class="table-secondary">';
                    echo '<td colspan="10" style="font-weight: bold; background-color: #f2f2f2;">' . htmlspecialchars($row['jenis_barang']) . '</td>';
                    echo '</tr>';
                    $current_jenis = $row['jenis_barang'];
                }
                
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                echo "<td>" . date('d/m/y', strtotime($row['tanggal'])) . "</td>";
                echo "<td>" . htmlspecialchars($row['satuan']) . "</td>";
                echo "<td>" . number_format($row['harga'], 0, ',', '.') . "</td>";
                echo "<td>" . $row['stok_awal'] . "</td>";
                echo "<td>" . $row['berkurang'] . "</td>";
                echo "<td>" . $row['stok'] . "</td>";
                echo "<td>" . number_format($row['jumlah_harga'], 0, ',', '.') . "</td>";
                echo "</tr>";
                $total_nilai += $row['jumlah_harga'];
            }
            ?>
            <tr class="total-row">
                <td colspan="9" style="text-align: right;"><strong>Total Nilai Inventaris:</strong></td>
                <td><strong><?= number_format($total_nilai, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Data Barang Keluar -->
    <div class="section-title">B. DATA BARANG KELUAR</div>
    <table class="compact-table">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Surat</th>
                <th>Tanggal</th>
                <th>Jenis Bencana</th>
                <th>Jenis Penanganan</th>
                <th>Lokasi</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "
                SELECT 
                    bk.no_surat,
                    bk.tanggal,
                    bk.jenis_bencana,
                    bk.jenis_penanganan,
                    bk.lokasi,
                    b.nama as nama_barang,
                    d.jumlah,
                    b.satuan
                FROM barang_keluar bk
                JOIN detail_barang_keluar d ON bk.id = d.barang_keluar_id
                JOIN barang b ON d.barang_id = b.id
                ORDER BY bk.tanggal DESC, bk.no_surat DESC
            ";
            $result = mysqli_query($conn, $query);
            $no = 1;
            $current_surat = '';
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                if ($current_surat != $row['no_surat']) {
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . str_pad($row['no_surat'], 4, '0', STR_PAD_LEFT) . "/BK/" . date('Y') . "</td>";
                    echo "<td>" . date('d/m/y H:i', strtotime($row['tanggal'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_bencana']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_penanganan']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['lokasi']) . "</td>";
                    $current_surat = $row['no_surat'];
                } else {
                    echo "<td></td><td></td><td></td><td></td><td></td><td></td>";
                }
                echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                echo "<td>" . $row['jumlah'] . "</td>";
                echo "<td>" . htmlspecialchars($row['satuan']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="signature-box">
        <div class="signature-content">
            <p>Sukoharjo, <?= date('d-m-Y', strtotime($tgl_ttd)) ?></p>
            <p>PETUGAS</p>
            <div class="signature-line"></div>
            <p style="margin: 5px 0; font-weight: bold;"><?= htmlspecialchars($nama_petugas) ?></p>
            <p style="margin: 0;">NIP <?= htmlspecialchars($nip_petugas) ?></p>
        </div>
    </div>

    <script>
        window.onbeforeprint = function() {
            document.title = "";
        };
    </script>
</body>
</html>
