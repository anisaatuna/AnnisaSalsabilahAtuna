<?php
@$page = $_GET['q'];
if (!empty($page)) {
    switch ($page) {


        case 'beranda':
            include './pages/beranda/beranda.php';
            break;

        case 'profile':
            include './pages/profile/profile.php';
            break;

        case 'up_profile':
            include './pages/profile/up_profile/up_profile.php';
            break;

        case 'edit_profile':
            include './pages/profile/edit_profile/edit_profile.php';
            break;

        case 'user_account':
            include './pages/user_account/user_account.php';
            break;

        case 'add_user_account':
            include './pages/user_account/add_user_account/add_user_account.php';
            break;

        case 'edit_user_account':
            include './pages/user_account/edit_user_account/edit_user_account.php';
            break;

        case 'delete_user_account':
            include './pages/user_account/delete_user_account/delete_user_account.php';
            break;

        case 'surat_tugas':
            include './pages/surat_tugas/surat_tugas.php';
            break;

        case 'monitoring':
            include './pages/monitoring/monitoring.php';
            break;

        case 'edit_monitoring':
            include './pages/monitoring/edit_monitoring/edit_monitoring.php';
            break;

        case 'delete_monitoring':
            include './pages/monitoring/delete_monitoring/delete_monitoring.php';
            break;

        case 'data_petugas':
            include './pages/data_petugas/data_petugas.php';
            break;

        case 'add_data_petugas':
            include './pages/data_petugas/add_data_petugas/add_data_petugas.php';
            break;

        case 'edit_data_petugas':
            include './pages/data_petugas/edit_data_petugas/edit_data_petugas.php';
            break;

        case 'delete_data_petugas':
            include './pages/data_petugas/delete_data_petugas/delete_data_petugas.php';
            break;

        case 'kehadiran':
            include './pages/kehadiran/kehadiran.php';
            break;

        // PEGAWAI
        case 'tugas_pegawai':
            include './pages/tugas_pegawai/tugas_pegawai.php';
            break;

        case 'proses_kehadiran_pegawai':
            include './pages/tugas_pegawai/proses_kehadiran_pegawai/proses_kehadiran_pegawai.php';
            break;
    }
} else {
    include './pages/beranda/beranda.php';
}
