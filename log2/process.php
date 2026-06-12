<?php
require_once 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_last_kode':
        $kode_jenis = $_POST['kode_jenis'];
        $count = isset($_POST['count']) ? (int)$_POST['count'] : 1;
        
        // Get the last number for this kode_jenis
        $query = "SELECT MAX(SUBSTRING(kode, 2)) as last_num 
                 FROM barang 
                 WHERE kode LIKE ?";
        $stmt = mysqli_prepare($conn, $query);
        $pattern = $kode_jenis . '%';
        mysqli_stmt_bind_param($stmt, "s", $pattern);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        $last_num = $row['last_num'] ? (int)$row['last_num'] : 0;
        $next_num = $last_num + 1;
        
        echo json_encode([
            'next_kode' => $next_num
        ]);
        break;

    case 'add_barang':
        $jenis_barang = mysqli_real_escape_string($conn, $_POST['jenis_barang']);
        $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $kode_array = $_POST['kode'];
        $nama_array = $_POST['nama'];
        $satuan_array = $_POST['satuan'];
        $harga_array = $_POST['harga'];
        $stok_array = $_POST['stok'];
        
        // Begin transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Loop through all the inputs
            for($i = 0; $i < count($kode_array); $i++) {
                $kode = mysqli_real_escape_string($conn, $kode_array[$i]);
                $nama = mysqli_real_escape_string($conn, $nama_array[$i]);
                $satuan = mysqli_real_escape_string($conn, $satuan_array[$i]);
                $harga = str_replace('.', '', $harga_array[$i]); // Remove thousand separator
                $stok = mysqli_real_escape_string($conn, $stok_array[$i]);
                
                // Validate kode format
                if (!preg_match('/^[A-Z]\d{3}$/', $kode)) {
                    throw new Exception("Format kode barang tidak valid untuk barang: " . $nama);
                }
                
                // Check if kode already exists
                $check_query = "SELECT COUNT(*) as count FROM barang WHERE kode = ?";
                $check_stmt = mysqli_prepare($conn, $check_query);
                mysqli_stmt_bind_param($check_stmt, "s", $kode);
                mysqli_stmt_execute($check_stmt);
                $result = mysqli_stmt_get_result($check_stmt);
                $row = mysqli_fetch_assoc($result);
                
                if ($row['count'] > 0) {
                    throw new Exception("Kode $kode sudah digunakan!");
                }
                
                // Insert the barang
                $query = "INSERT INTO barang (kode, nama, jenis_barang, tanggal, satuan, harga, stok, stok_awal) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "sssssddd", 
                    $kode, $nama, $jenis_barang, $tanggal, $satuan, $harga, $stok, $stok);
                
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Gagal menambahkan barang: " . $nama);
                }
            }
            
            // If all successful, commit transaction
            mysqli_commit($conn);
            $_SESSION['success'] = "Berhasil menambahkan " . count($kode_array) . " barang baru!";
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = $e->getMessage();
        }
        
        header('Location: index.php');
        break;

    case 'update_barang':
        if (!isset($_POST['id']) || !isset($_POST['kode']) || !isset($_POST['nama']) || !isset($_POST['jenis']) || !isset($_POST['stok'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap!'
            ]);
            break;
        }

        $id = (int)$_POST['id'];
        $kode = mysqli_real_escape_string($conn, $_POST['kode']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
        $stok = (int)$_POST['stok'];

        // Validate kode format
        if (!preg_match('/^[A-Z][0-9]{3}$/', $kode)) {
            echo json_encode([
                'success' => false,
                'message' => 'Format kode tidak valid!'
            ]);
            break;
        }

        // Check if kode exists (but not for this item)
        $check_query = "SELECT COUNT(*) as count FROM barang WHERE kode = ? AND id != ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "si", $kode, $id);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row['count'] > 0) {
            echo json_encode([
                'success' => false,
                'message' => "Kode $kode sudah digunakan!"
            ]);
            break;
        }

        // Update barang
        $query = "UPDATE barang SET kode = ?, nama = ?, jenis_barang = ?, stok = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssii", $kode, $nama, $jenis, $stok, $id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                'success' => true,
                'message' => 'Data barang berhasil diperbarui!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui data barang!'
            ]);
        }
        break;

    case 'edit_barang':
        $id = $_POST['id'];
        $kode = mysqli_real_escape_string($conn, $_POST['kode']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $jenis_barang = $_POST['jenis_barang'];
        $satuan = $_POST['satuan'];
        $harga = (int)str_replace([',', '.'], '', $_POST['harga']);

        // Get current stock for jumlah_harga calculation
        $query_current = "SELECT stok FROM barang WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query_current);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $barang = mysqli_fetch_assoc($result);
        
        $jumlah_harga = $harga * $barang['stok'];

        $query = "UPDATE barang SET 
                    kode = '$kode',
                    nama = '$nama',
                    jenis_barang = '$jenis_barang',
                    satuan = '$satuan', 
                    harga = $harga,
                    jumlah_harga = $jumlah_harga
                 WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Data barang berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate data barang!";
        }
        
        header("Location: index.php");
        break;

    case 'add_stock':
        $id = $_POST['id'];
        $tambah_stok = str_replace(',', '', $_POST['tambah_stok']); // Remove any thousand separators

        // Get current stock and price
        $query_current = "SELECT stok, stok_awal, harga FROM barang WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query_current);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $barang = mysqli_fetch_assoc($result);

        $new_stok = $barang['stok'] + $tambah_stok;
        $new_stok_awal = $barang['stok_awal'] + $tambah_stok;
        $new_jumlah_harga = $new_stok * $barang['harga'];

        $query = "UPDATE barang SET 
                    stok = ?, 
                    stok_awal = ?,
                    jumlah_harga = ?
                 WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "dddi", $new_stok, $new_stok_awal, $new_jumlah_harga, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Stok barang berhasil ditambah!";
        } else {
            $_SESSION['error'] = "Gagal menambah stok barang!";
        }
        
        header("Location: index.php");
        break;

    case 'delete_barang':
        $id = $_GET['id'];

        $query = "DELETE FROM barang WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?success=barang_deleted");
        } else {
            header("Location: index.php?error=delete_barang_failed");
        }
        break;

    case 'add_barang_keluar':
        $no_surat = $_POST['no_surat'];
        $tanggal = $_POST['tanggal'];
        $jenis_bencana = $_POST['jenis_bencana'];
        $jenis_penanganan = $_POST['jenis_penanganan'];
        $lokasi = $_POST['lokasi'];
        $barang_ids = $_POST['barang_id'];
        $jumlah_array = $_POST['jumlah'];

        mysqli_begin_transaction($conn);

        try {
            // Insert barang_keluar
            $query_keluar = "INSERT INTO barang_keluar (no_surat, tanggal, jenis_bencana, jenis_penanganan, lokasi) 
                            VALUES (?, ?, ?, ?, ?)";
            $stmt_keluar = mysqli_prepare($conn, $query_keluar);
            mysqli_stmt_bind_param($stmt_keluar, "issss", $no_surat, $tanggal, $jenis_bencana, $jenis_penanganan, $lokasi);
            mysqli_stmt_execute($stmt_keluar);
            
            $barang_keluar_id = mysqli_insert_id($conn);

            // Insert detail_barang_keluar and update stock
            foreach ($barang_ids as $key => $barang_id) {
                $jumlah = str_replace(',', '', $jumlah_array[$key]); // Remove any thousand separators

                // Insert detail
                $query_detail = "INSERT INTO detail_barang_keluar (barang_keluar_id, barang_id, jumlah) 
                                VALUES (?, ?, ?)";
                $stmt_detail = mysqli_prepare($conn, $query_detail);
                mysqli_stmt_bind_param($stmt_detail, "iii", $barang_keluar_id, $barang_id, $jumlah);
                mysqli_stmt_execute($stmt_detail);

                // Update stock
                $query_update = "UPDATE barang SET stok = stok - ?, 
                                jumlah_harga = harga * (stok - ?) 
                                WHERE id = ?";
                $stmt_update = mysqli_prepare($conn, $query_update);
                mysqli_stmt_bind_param($stmt_update, "iii", $jumlah, $jumlah, $barang_id);
                mysqli_stmt_execute($stmt_update);
            }

            mysqli_commit($conn);
            header("Location: index.php?success=barang_keluar_added");
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: index.php?error=add_barang_keluar_failed");
        }
        break;

    case 'delete_barang_keluar':
        $id = $_GET['id'];
        $keep_reduce = isset($_GET['keep_reduce']) ? $_GET['keep_reduce'] === 'true' : true;

        mysqli_begin_transaction($conn);

        try {
            // Get details before deletion
            $query_details = "SELECT barang_id, jumlah FROM detail_barang_keluar WHERE barang_keluar_id = ?";
            $stmt_details = mysqli_prepare($conn, $query_details);
            mysqli_stmt_bind_param($stmt_details, "i", $id);
            mysqli_stmt_execute($stmt_details);
            $result_details = mysqli_stmt_get_result($stmt_details);

            // Restore stock for each item if keep_reduce is false
            if (!$keep_reduce) {
                while ($detail = mysqli_fetch_assoc($result_details)) {
                    $query_restore = "UPDATE barang SET stok = stok + ?, 
                                     jumlah_harga = harga * (stok + ?) 
                                     WHERE id = ?";
                    $stmt_restore = mysqli_prepare($conn, $query_restore);
                    mysqli_stmt_bind_param($stmt_restore, "iii", 
                                         $detail['jumlah'], 
                                         $detail['jumlah'], 
                                         $detail['barang_id']);
                    mysqli_stmt_execute($stmt_restore);
                }
            }

            // Delete barang_keluar (will cascade delete detail_barang_keluar)
            $query_delete = "DELETE FROM barang_keluar WHERE id = ?";
            $stmt_delete = mysqli_prepare($conn, $query_delete);
            mysqli_stmt_bind_param($stmt_delete, "i", $id);
            mysqli_stmt_execute($stmt_delete);

            mysqli_commit($conn);
            header("Location: index.php?success=barang_keluar_deleted");
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: index.php?error=delete_barang_keluar_failed");
        }
        break;

    case 'delete_all_barang_keluar':
        $keep_reduce = isset($_GET['keep_reduce']) ? $_GET['keep_reduce'] === 'true' : true;

        mysqli_begin_transaction($conn);

        try {
            if (!$keep_reduce) {
                // Get all details before deletion
                $query_details = "SELECT d.barang_id, d.jumlah 
                                FROM detail_barang_keluar d 
                                JOIN barang_keluar bk ON d.barang_keluar_id = bk.id";
                $result_details = mysqli_query($conn, $query_details);

                // Restore stock for each item
                while ($detail = mysqli_fetch_assoc($result_details)) {
                    $query_restore = "UPDATE barang SET stok = stok + ?, 
                                     jumlah_harga = harga * (stok + ?) 
                                     WHERE id = ?";
                    $stmt_restore = mysqli_prepare($conn, $query_restore);
                    mysqli_stmt_bind_param($stmt_restore, "iii", 
                                         $detail['jumlah'], 
                                         $detail['jumlah'], 
                                         $detail['barang_id']);
                    mysqli_stmt_execute($stmt_restore);
                }
            }

            // Delete all barang_keluar (will cascade delete detail_barang_keluar)
            mysqli_query($conn, "DELETE FROM barang_keluar");

            mysqli_commit($conn);
            header("Location: index.php?success=all_barang_keluar_deleted");
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: index.php?error=delete_all_barang_keluar_failed");
        }
        break;

    case 'add_jenis_barang':
        $kode = strtoupper(mysqli_real_escape_string($conn, $_POST['kode']));
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);

        // Validate kode format (single uppercase letter)
        if (!preg_match('/^[A-Z]$/', $kode)) {
            $_SESSION['error'] = "Kode harus berupa satu huruf kapital!";
            header('Location: index.php');
            break;
        }

        // Check if kode already exists
        $check_query = "SELECT COUNT(*) as count FROM jenis_barang WHERE kode = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "s", $kode);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row['count'] > 0) {
            $_SESSION['error'] = "Kode $kode sudah digunakan!";
            header('Location: index.php');
            break;
        }

        // Insert new jenis barang
        $query = "INSERT INTO jenis_barang (kode, nama) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $kode, $nama);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Berhasil menambahkan jenis barang baru!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan jenis barang!";
        }

        header('Location: index.php');
        break;

    case 'check_jenis_items':
        if (!isset($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'ID jenis barang tidak ditemukan!'
            ]);
            break;
        }

        $id = (int)$_POST['id'];
        
        // Get jenis barang name
        $query = "SELECT nama FROM jenis_barang WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $jenis = mysqli_fetch_assoc($result);

        if (!$jenis) {
            echo json_encode([
                'success' => false,
                'message' => 'Jenis barang tidak ditemukan!'
            ]);
            break;
        }

        // Check if items exist
        $check_query = "SELECT COUNT(*) as count FROM barang WHERE jenis_barang = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "s", $jenis['nama']);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);

        echo json_encode([
            'success' => true,
            'hasItems' => $row['count'] > 0,
            'itemCount' => $row['count']
        ]);
        break;

    case 'delete_jenis_barang':
        if (!isset($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'ID jenis barang tidak ditemukan!',
                'reload' => false
            ]);
            break;
        }

        $id = (int)$_POST['id'];
        $delete_all = isset($_POST['delete_all']) ? (bool)$_POST['delete_all'] : false;
        
        // Get jenis barang name first
        $query = "SELECT nama FROM jenis_barang WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $jenis = mysqli_fetch_assoc($result);

        if (!$jenis) {
            echo json_encode([
                'success' => false,
                'message' => 'Jenis barang tidak ditemukan!',
                'reload' => false
            ]);
            break;
        }

        // Check if items exist
        $check_query = "SELECT COUNT(*) as count FROM barang WHERE jenis_barang = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "s", $jenis['nama']);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row['count'] > 0 && !$delete_all) {
            echo json_encode([
                'success' => false,
                'message' => 'Jenis barang ini memiliki ' . $row['count'] . ' barang. Pilih "Hapus Semua" untuk menghapus jenis barang beserta semua barangnya.',
                'reload' => false
            ]);
            break;
        }

        mysqli_begin_transaction($conn);
        
        try {
            if ($delete_all) {
                // Delete all items first
                $delete_items = "DELETE FROM barang WHERE jenis_barang = ?";
                $stmt_items = mysqli_prepare($conn, $delete_items);
                mysqli_stmt_bind_param($stmt_items, "s", $jenis['nama']);
                mysqli_stmt_execute($stmt_items);
            }

            // Delete jenis barang
            $delete_jenis = "DELETE FROM jenis_barang WHERE id = ?";
            $stmt_jenis = mysqli_prepare($conn, $delete_jenis);
            mysqli_stmt_bind_param($stmt_jenis, "i", $id);
            mysqli_stmt_execute($stmt_jenis);

            mysqli_commit($conn);
            
            echo json_encode([
                'success' => true,
                'message' => $delete_all ? 
                    'Berhasil menghapus jenis barang dan ' . $row['count'] . ' barang di dalamnya!' :
                    'Berhasil menghapus jenis barang!',
                'reload' => true
            ]);
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus jenis barang: ' . $e->getMessage(),
                'reload' => false
            ]);
        }
        break;

    case 'check_kode_exists':
        if (!isset($_POST['kode']) || !isset($_POST['id'])) {
            echo json_encode([
                'success' => false,
                'exists' => true,
                'message' => 'Data tidak lengkap!'
            ]);
            break;
        }

        $kode = mysqli_real_escape_string($conn, $_POST['kode']);
        $id = (int)$_POST['id'];

        // Check if kode exists but not for current item
        $query = "SELECT COUNT(*) as count FROM barang WHERE kode = ? AND id != ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $kode, $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        echo json_encode([
            'success' => true,
            'exists' => $row['count'] > 0
        ]);
        break;

    case 'update_kode':
        if (!isset($_POST['id']) || !isset($_POST['kode'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Data tidak lengkap!'
            ]);
            break;
        }

        $id = (int)$_POST['id'];
        $kode = mysqli_real_escape_string($conn, $_POST['kode']);

        // Validate kode format (letter followed by 3 digits)
        if (!preg_match('/^[A-Z][0-9]{3}$/', $kode)) {
            echo json_encode([
                'success' => false,
                'message' => 'Format kode tidak valid!'
            ]);
            break;
        }

        // Check if new kode already exists
        $check_query = "SELECT COUNT(*) as count FROM barang WHERE kode = ? AND id != ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "si", $kode, $id);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);

        if ($row['count'] > 0) {
            echo json_encode([
                'success' => false,
                'message' => "Kode $kode sudah digunakan!"
            ]);
            break;
        }

        // Update kode
        $query = "UPDATE barang SET kode = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $kode, $id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode([
                'success' => true,
                'message' => 'Kode barang berhasil diperbarui!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui kode barang!'
            ]);
        }
        break;

    default:
        header("Location: index.php");
        break;
}
