<?php
// Memanggil konfigurasi koneksi database
require_once __DIR__ . '/config/database.php';

// Memanggil seluruh file Model
require_once __DIR__ . '/Models/PemilikModel.php';
require_once __DIR__ . '/Models/HewanModel.php';
require_once __DIR__ . '/Models/KamarModel.php';
require_once __DIR__ . '/Models/PenitipanModel.php';

// Memanggil seluruh file ViewModel
require_once __DIR__ . '/ViewModels/PemilikViewModel.php';
require_once __DIR__ . '/ViewModels/HewanViewModel.php';
require_once __DIR__ . '/ViewModels/KamarViewModel.php';
require_once __DIR__ . '/ViewModels/PenitipanViewModel.php';

// Membuat objek Model
$pemilikModel = new PemilikModel($pdo);
$hewanModel = new HewanModel($pdo);
$kamarModel = new KamarModel($pdo);
$penitipanModel = new PenitipanModel($pdo);

// Membuat objek ViewModel
$pemilikVM = new PemilikViewModel($pemilikModel);
$hewanVM = new HewanViewModel($hewanModel, $pemilikModel);
$kamarVM = new KamarViewModel($kamarModel);
$penitipanVM = new PenitipanViewModel($penitipanModel, $kamarModel, $hewanModel);

// Mengambil parameter entity dan action dari URL
$entity = $_GET['entity'] ?? 'pemilik';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Mengelola proses CRUD berdasarkan entity
if ($entity === 'pemilik') {
    // Menampilkan form tambah pemilik
    if ($action === 'create') {
        echo $pemilikVM->renderForm(__DIR__ . '/Views/pemilik_form.html');
    
        // Menampilkan form edit pemilik
    } else if ($action === 'edit' && $id !== null) {
        echo $pemilikVM->renderForm(__DIR__ . '/Views/pemilik_form.html', $id);
    
        // Menyimpan data pemilik baru
    } else if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $pemilikVM->addPemilik($nama_pemilik, $no_hp);
        header('Location: index.php?entity=pemilik');
        exit;

    // Mengubah data pemilik
    } else if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
        $nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $pemilikVM->updatePemilik($id, $nama_pemilik, $no_hp);
        header('Location: index.php?entity=pemilik');
        exit;

    // Menghapus data pemilik
    } else if ($action === 'delete' && $id !== null) {
        $pemilikVM->deletePemilik($id);
        header('Location: index.php?entity=pemilik');
        exit;

    // Menampilkan daftar pemilik
    } else {
        echo $pemilikVM->renderList(__DIR__ . '/Views/pemilik_list.html');
    }

} else if ($entity === 'hewan') {
    // Menampilkan form tambah hewan
    if ($action === 'create') {
        echo $hewanVM->renderForm(__DIR__ . '/Views/hewan_form.html');

    // Menampilkan form edit hewan
    } else if ($action === 'edit' && $id !== null) {
        echo $hewanVM->renderForm(__DIR__ . '/Views/hewan_form.html', $id);

    // Menyimpan data hewan baru
    } else if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_pemilik = (int) ($_POST['id_pemilik'] ?? 0);
        $nama_hewan = trim($_POST['nama_hewan'] ?? '');
        $jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
        $hewanVM->addHewan($id_pemilik, $nama_hewan, $jenis_hewan);
        header('Location: index.php?entity=hewan');
        exit;

    // Mengubah data hewan
    } else if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
        $id_pemilik = (int) ($_POST['id_pemilik'] ?? 0);
        $nama_hewan = trim($_POST['nama_hewan'] ?? '');
        $jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
        $hewanVM->updateHewan($id, $id_pemilik, $nama_hewan, $jenis_hewan);
        header('Location: index.php?entity=hewan');
        exit;

    // Menghapus data hewan
    } else if ($action === 'delete' && $id !== null) {
        $hewanVM->deleteHewan($id);
        header('Location: index.php?entity=hewan');
        exit;

    // Menampilkan daftar hewan
    } else {
        echo $hewanVM->renderList(__DIR__ . '/Views/hewan_list.html');
    }

} else if ($entity === 'kamar') {
    // Menampilkan form tambah kamar
    if ($action === 'create') {
        echo $kamarVM->renderForm(__DIR__ . '/Views/kamar_form.html');

    // Menampilkan form edit kamar
    } else if ($action === 'edit' && $id !== null) {
        echo $kamarVM->renderForm(__DIR__ . '/Views/kamar_form.html', $id);

    // Menyimpan data kamar baru
    } else if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $kode_kamar = trim($_POST['kode_kamar'] ?? '');
        $jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
        $harga_per_hari = (float) ($_POST['harga_per_hari'] ?? 0);
        $status_kamar = trim($_POST['status_kamar'] ?? '');

        $kamarVM->addKamar($kode_kamar, $jenis_hewan, $harga_per_hari, $status_kamar);

        header('Location: index.php?entity=kamar');
        exit;

    // Mengubah data kamar
    } else if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
        $kode_kamar = trim($_POST['kode_kamar'] ?? '');
        $jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
        $harga_per_hari = (float) ($_POST['harga_per_hari'] ?? 0);
        $status_kamar = trim($_POST['status_kamar'] ?? '');

        $kamarVM->updateKamar($id, $kode_kamar, $jenis_hewan, $harga_per_hari, $status_kamar);

        header('Location: index.php?entity=kamar');
        exit;

    // Menghapus data kamar
    } else if ($action === 'delete' && $id !== null) {
        $kamarVM->deleteKamar($id);

        header('Location: index.php?entity=kamar');
        exit;

    // Menampilkan daftar kamar
    } else {
        echo $kamarVM->renderList(__DIR__ . '/Views/kamar_list.html');
    }

} else if ($entity === 'penitipan') {

    // Menampilkan form tambah penitipan
    if ($action === 'create') {
        echo $penitipanVM->renderForm(__DIR__ . '/Views/penitipan_form.html');

    // Menampilkan form edit penitipan
    } else if ($action === 'edit' && $id !== null) {
        echo $penitipanVM->renderForm(__DIR__ . '/Views/penitipan_form.html', $id);

    // Menyimpan data penitipan baru
    } else if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_hewan = (int) ($_POST['id_hewan'] ?? 0);
        $id_kamar = (int) ($_POST['id_kamar'] ?? 0);
        $tanggal_masuk = trim($_POST['tanggal_masuk'] ?? '');
        $tanggal_keluar = trim($_POST['tanggal_keluar'] ?? '');
        $status_penitipan = trim($_POST['status_penitipan'] ?? '');
        $penitipanVM->addPenitipan($id_hewan, $id_kamar, $tanggal_masuk, $tanggal_keluar, $status_penitipan);
        header('Location: index.php?entity=penitipan');
        exit;

    // Mengubah data penitipan
    } else if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
        $id_hewan = (int) ($_POST['id_hewan'] ?? 0);
        $id_kamar = (int) ($_POST['id_kamar'] ?? 0);
        $tanggal_masuk = trim($_POST['tanggal_masuk'] ?? '');
        $tanggal_keluar = trim($_POST['tanggal_keluar'] ?? '');
        $status_penitipan = trim($_POST['status_penitipan'] ?? '');
        $penitipanVM->updatePenitipan($id, $id_hewan, $id_kamar, $tanggal_masuk, $tanggal_keluar, $status_penitipan);
        header('Location: index.php?entity=penitipan');
        exit;

    // Menghapus data penitipan
    } else if ($action === 'delete' && $id !== null) {
        $penitipanVM->deletePenitipan($id);
        header('Location: index.php?entity=penitipan');
        exit;

    // Menampilkan daftar penitipan
    } else {
        echo $penitipanVM->renderList(__DIR__ . '/Views/penitipan_list.html');
    }

} else {
    // Menampilkan pesan jika entity tidak ditemukan
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
}