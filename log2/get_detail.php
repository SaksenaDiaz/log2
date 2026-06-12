<?php
require_once 'config.php';

function tampilkan_detail_barang_keluar($id) {
    global $conn;
    // Get header information
    $query_header = "SELECT * FROM barang_keluar WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query_header);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result_header = mysqli_stmt_get_result($stmt);
    $header = mysqli_fetch_assoc($result_header);
    
    if ($header) {
        // Get detail items
        $query_detail = "
            SELECT 
                b.nama as nama_barang,
                b.satuan,
                d.jumlah
            FROM detail_barang_keluar d
            JOIN barang b ON d.barang_id = b.id
            WHERE d.barang_keluar_id = ?
        ";
        $stmt = mysqli_prepare($conn, $query_detail);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result_detail = mysqli_stmt_get_result($stmt);
        
        // Display header information
        echo '<div class="mb-4">';
        echo '<h6 class="mb-3">Informasi Surat Barang Keluar:</h6>';
        echo '<table class="table table-bordered">';
        echo '<tr><td style="width: 150px;"><strong>No. Surat</strong></td><td>' . str_pad($header['no_surat'], 4, '0', STR_PAD_LEFT) . '/BK/' . date('Y') . '</td></tr>';
        echo '<tr><td><strong>Tanggal</strong></td><td>' . date('d/m/Y H:i', strtotime($header['tanggal'])) . '</td></tr>';
        echo '<tr><td><strong>Jenis Bencana</strong></td><td>' . htmlspecialchars($header['jenis_bencana']) . '</td></tr>';
        echo '<tr><td><strong>Jenis Penanganan</strong></td><td>' . htmlspecialchars($header['jenis_penanganan']) . '</td></tr>';
        echo '<tr><td><strong>Lokasi</strong></td><td>' . htmlspecialchars($header['lokasi']) . '</td></tr>';
        echo '</table>';
        echo '</div>';
        
        // Display items
        echo '<div>';
        echo '<h6 class="mb-3">Detail Barang:</h6>';
        echo '<table class="table table-striped table-bordered">';
        echo '<thead><tr><th>No</th><th>Nama Barang</th><th>Jumlah</th><th>Satuan</th></tr></thead>';
        echo '<tbody>';
        
        $no = 1;
        while ($row = mysqli_fetch_assoc($result_detail)) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . htmlspecialchars($row['nama_barang']) . '</td>';
            echo '<td>' . $row['jumlah'] . '</td>';
            echo '<td>' . htmlspecialchars($row['satuan']) . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody></table>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger">Data tidak ditemukan</div>';
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    tampilkan_detail_barang_keluar($id);
} else {
    echo '<div class="alert alert-danger">ID tidak valid</div>';
}
?>
