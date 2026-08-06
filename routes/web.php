<?php
/**
 * Daftar Route Aplikasi.
 * Format: 'pattern' => [Controller, method]
 * Parameter dinamis ditulis {param}.
 */
return [
    'GET' => [
        'login'                            => ['AuthController', 'showLogin'],
        'logout'                           => ['AuthController', 'logout'],

        ''                                 => ['DashboardController', 'index'],
        'dashboard'                        => ['DashboardController', 'index'],

        // ===== Anggota =====
        'anggota'                          => ['AnggotaController', 'index'],
        'anggota/create'                   => ['AnggotaController', 'create'],
        'anggota/store'                    => ['AnggotaController', 'store'],
        'anggota/{id}'                     => ['AnggotaController', 'show'],
        'anggota/edit/{id}'                => ['AnggotaController', 'edit'],
        'anggota/update/{id}'              => ['AnggotaController', 'update'],
        'anggota/delete/{id}'              => ['AnggotaController', 'destroy'],

        // ===== Struktur Organisasi =====
        'struktur'                         => ['StrukturController', 'index'],
        'struktur/bagan'                   => ['StrukturController', 'bagan'],
        'struktur/simpan'                  => ['StrukturController', 'save'],

        // ===== Program Kerja =====
        'program'                          => ['ProgramKerjaController', 'index'],
        'program/create'                   => ['ProgramKerjaController', 'create'],
        'program/store'                    => ['ProgramKerjaController', 'store'],
        'program/edit/{id}'                => ['ProgramKerjaController', 'edit'],
        'program/update/{id}'              => ['ProgramKerjaController', 'update'],
        'program/delete/{id}'              => ['ProgramKerjaController', 'destroy'],

        // ===== Agenda =====
        'agenda'                           => ['AgendaController', 'index'],
        'agenda/kalender'                  => ['AgendaController', 'kalender'],
        'agenda/create'                    => ['AgendaController', 'create'],
        'agenda/store'                     => ['AgendaController', 'store'],
        'agenda/edit/{id}'                 => ['AgendaController', 'edit'],
        'agenda/update/{id}'               => ['AgendaController', 'update'],
        'agenda/delete/{id}'               => ['AgendaController', 'destroy'],

        // ===== Keuangan =====
        'keuangan'                         => ['KeuanganController', 'index'],
        'keuangan/create'                  => ['KeuanganController', 'create'],
        'keuangan/store'                   => ['KeuanganController', 'store'],
        'keuangan/edit/{id}'               => ['KeuanganController', 'edit'],
        'keuangan/update/{id}'             => ['KeuanganController', 'update'],
        'keuangan/delete/{id}'             => ['KeuanganController', 'destroy'],
        'keuangan/laporan'                 => ['KeuanganController', 'laporan'],
        'keuangan/export-pdf'              => ['KeuanganController', 'exportPdf'],
        'keuangan/export-excel'            => ['KeuanganController', 'exportExcel'],

        // ===== Inventaris =====
        'inventaris'                       => ['InventarisController', 'index'],
        'inventaris/create'                => ['InventarisController', 'create'],
        'inventaris/store'                 => ['InventarisController', 'store'],
        'inventaris/edit/{id}'             => ['InventarisController', 'edit'],
        'inventaris/update/{id}'           => ['InventarisController', 'update'],
        'inventaris/delete/{id}'           => ['InventarisController', 'destroy'],

        // ===== Surat =====
        'surat'                            => ['SuratController', 'index'],
        'surat/masuk'                      => ['SuratController', 'masuk'],
        'surat/keluar'                     => ['SuratController', 'keluar'],
        'surat/nomor'                      => ['SuratController', 'nomorAjax'],
        'surat/create'                     => ['SuratController', 'create'],
        'surat/store'                      => ['SuratController', 'store'],
        'surat/edit/{id}'                  => ['SuratController', 'edit'],
        'surat/update/{id}'                => ['SuratController', 'update'],
        'surat/delete/{id}'                => ['SuratController', 'destroy'],
        'surat/unduh/{id}'                 => ['SuratController', 'download'],

        // ===== Proposal & LPJ =====
        'proposal'                         => ['DokumenController', 'index'],
        'proposal/create'                  => ['DokumenController', 'create'],
        'proposal/store'                   => ['DokumenController', 'store'],
        'proposal/edit/{id}'               => ['DokumenController', 'edit'],
        'proposal/update/{id}'             => ['DokumenController', 'update'],
        'proposal/delete/{id}'             => ['DokumenController', 'destroy'],
        'proposal/unduh/{id}'              => ['DokumenController', 'download'],

        // ===== Dokumentasi =====
        'dokumentasi'                      => ['DokumentasiController', 'index'],
        'dokumentasi/create'               => ['DokumentasiController', 'create'],
        'dokumentasi/store'                => ['DokumentasiController', 'store'],
        'dokumentasi/{id}'                 => ['DokumentasiController', 'show'],
        'dokumentasi/edit/{id}'            => ['DokumentasiController', 'edit'],
        'dokumentasi/update/{id}'          => ['DokumentasiController', 'update'],
        'dokumentasi/delete/{id}'          => ['DokumentasiController', 'destroy'],
        'dokumentasi/foto/delete/{id}'     => ['DokumentasiController', 'deleteFoto'],
        'dokumentasi/video/store'          => ['DokumentasiController', 'storeVideo'],
        'dokumentasi/video/delete/{id}'    => ['DokumentasiController', 'deleteVideo'],

        // ===== Pengumuman =====
        'pengumuman'                       => ['PengumumanController', 'index'],
        'pengumuman/create'                => ['PengumumanController', 'create'],
        'pengumuman/store'                 => ['PengumumanController', 'store'],
        'pengumuman/edit/{id}'             => ['PengumumanController', 'edit'],
        'pengumuman/update/{id}'           => ['PengumumanController', 'update'],
        'pengumuman/delete/{id}'           => ['PengumumanController', 'destroy'],
        'pengumuman/unduh/{id}'            => ['PengumumanController', 'download'],

        // ===== Arsip =====
        'arsip'                            => ['ArsipController', 'index'],
        'arsip/create'                     => ['ArsipController', 'create'],
        'arsip/store'                      => ['ArsipController', 'store'],
        'arsip/edit/{id}'                  => ['ArsipController', 'edit'],
        'arsip/update/{id}'                => ['ArsipController', 'update'],
        'arsip/delete/{id}'                => ['ArsipController', 'destroy'],
        'arsip/unduh/{id}'                 => ['ArsipController', 'download'],

        // ===== Pengguna =====
        'user'                             => ['UserController', 'index'],
        'user/create'                      => ['UserController', 'create'],
        'user/store'                       => ['UserController', 'store'],
        'user/edit/{id}'                   => ['UserController', 'edit'],
        'user/update/{id}'                 => ['UserController', 'update'],
        'user/delete/{id}'                 => ['UserController', 'destroy'],
        'profil'                           => ['UserController', 'profil'],
        'profil/update'                    => ['UserController', 'updateProfil'],

        // ===== Pengaturan =====
        'pengaturan'                       => ['PengaturanController', 'index'],
        'pengaturan/profil'                => ['PengaturanController', 'profil'],
        'pengaturan/profil/save'           => ['PengaturanController', 'saveProfil'],
        'pengaturan/periode'               => ['PengaturanController', 'periode'],
        'pengaturan/periode/store'         => ['PengaturanController', 'storePeriode'],
        'pengaturan/periode/update/{id}'   => ['PengaturanController', 'updatePeriode'],
        'pengaturan/periode/delete/{id}'   => ['PengaturanController', 'deletePeriode'],
        'pengaturan/surat'                 => ['PengaturanController', 'surat'],
        'pengaturan/surat/save'            => ['PengaturanController', 'saveSurat'],
        'pengaturan/backup'                => ['PengaturanController', 'backup'],
        'pengaturan/backup/download/{file}' => ['PengaturanController', 'downloadBackup'],

        // ===== Pencarian & Laporan =====
        'search'                           => ['SearchController', 'index'],
        'laporan'                          => ['LaporanController', 'index'],
        'laporan/anggota'                  => ['LaporanController', 'anggota'],
        'laporan/program'                  => ['LaporanController', 'program'],
        'laporan/keuangan'                 => ['LaporanController', 'keuangan'],
        'laporan/inventaris'               => ['LaporanController', 'inventaris'],
        'laporan/anggota/pdf'              => ['LaporanController', 'anggotaPdf'],
        'laporan/program/pdf'              => ['LaporanController', 'programPdf'],
        'laporan/inventaris/pdf'           => ['LaporanController', 'inventarisPdf'],
        'laporan/anggota/excel'            => ['LaporanController', 'anggotaExcel'],
        'laporan/program/excel'            => ['LaporanController', 'programExcel'],
        'laporan/inventaris/excel'         => ['LaporanController', 'inventarisExcel'],
    ],

    'POST' => [
        'login'                            => ['AuthController', 'login'],
        'logout'                           => ['AuthController', 'logout'],

        'anggota/store'                    => ['AnggotaController', 'store'],
        'anggota/update/{id}'              => ['AnggotaController', 'update'],
        'anggota/delete/{id}'              => ['AnggotaController', 'destroy'],

        'struktur/simpan'                  => ['StrukturController', 'save'],

        'program/store'                    => ['ProgramKerjaController', 'store'],
        'program/update/{id}'              => ['ProgramKerjaController', 'update'],
        'program/delete/{id}'              => ['ProgramKerjaController', 'destroy'],

        'agenda/store'                     => ['AgendaController', 'store'],
        'agenda/update/{id}'               => ['AgendaController', 'update'],
        'agenda/delete/{id}'               => ['AgendaController', 'destroy'],

        'keuangan/store'                   => ['KeuanganController', 'store'],
        'keuangan/update/{id}'             => ['KeuanganController', 'update'],
        'keuangan/delete/{id}'             => ['KeuanganController', 'destroy'],

        'inventaris/store'                 => ['InventarisController', 'store'],
        'inventaris/update/{id}'           => ['InventarisController', 'update'],
        'inventaris/delete/{id}'           => ['InventarisController', 'destroy'],

        'surat/store'                      => ['SuratController', 'store'],
        'surat/update/{id}'                => ['SuratController', 'update'],
        'surat/delete/{id}'                => ['SuratController', 'destroy'],

        'proposal/store'                   => ['DokumenController', 'store'],
        'proposal/update/{id}'             => ['DokumenController', 'update'],
        'proposal/delete/{id}'             => ['DokumenController', 'destroy'],

        'dokumentasi/store'                => ['DokumentasiController', 'store'],
        'dokumentasi/update/{id}'          => ['DokumentasiController', 'update'],
        'dokumentasi/delete/{id}'          => ['DokumentasiController', 'destroy'],
        'dokumentasi/foto/delete/{id}'     => ['DokumentasiController', 'deleteFoto'],
        'dokumentasi/video/store'          => ['DokumentasiController', 'storeVideo'],
        'dokumentasi/video/delete/{id}'    => ['DokumentasiController', 'deleteVideo'],

        'pengumuman/store'                 => ['PengumumanController', 'store'],
        'pengumuman/update/{id}'           => ['PengumumanController', 'update'],
        'pengumuman/delete/{id}'           => ['PengumumanController', 'destroy'],

        'arsip/store'                      => ['ArsipController', 'store'],
        'arsip/update/{id}'                => ['ArsipController', 'update'],
        'arsip/delete/{id}'                => ['ArsipController', 'destroy'],

        'user/store'                       => ['UserController', 'store'],
        'user/update/{id}'                 => ['UserController', 'update'],
        'user/delete/{id}'                 => ['UserController', 'destroy'],
        'profil/update'                    => ['UserController', 'updateProfil'],

        'pengaturan/profil/save'           => ['PengaturanController', 'saveProfil'],
        'pengaturan/periode/store'         => ['PengaturanController', 'storePeriode'],
        'pengaturan/periode/update/{id}'   => ['PengaturanController', 'updatePeriode'],
        'pengaturan/periode/delete/{id}'   => ['PengaturanController', 'deletePeriode'],
        'pengaturan/surat/save'            => ['PengaturanController', 'saveSurat'],
        'pengaturan/backup'                => ['PengaturanController', 'createBackup'],
    ],
];
