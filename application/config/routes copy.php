<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'home';
// $route['default_controller'] = 'Maintenance';
// $route['default_controller'] = "Maintenance/maintenance";

$route['404_override'] = 'Errors/error404';
$route['translate_uri_dashes'] = FALSE;
$route['dashboard_landing'] = 'backend/DashboardLanding';
$route['backend/statistik'] = 'backend/StatistikController/index';
$route['backend/statistik/export-excel'] = 'backend/StatistikController/export_excel';
$route['backend/statistik/export-pdf'] = 'backend/StatistikController/export_pdf';

$route['update-data-oss/(:any)/(:any)'] = 'backend/Irtp/update_data_oss/$1/$2';

$route['uploader'] = 'backend/UploaderController/uploadFile';

//rynxdev
$route['rynxdev/redis_connection'] = 'rynxdev/cron/worker/test_connection';
$route['backend/log-activity'] = 'backend/log/index';
$route['backend/log-activity/get'] = 'backend/log/get_activity';

$route['login'] = 'AuthController';
$route['receive-token'] = 'AuthController/receive_token';
$route['receiveFileDS'] = 'AuthController/receive_file_ds';
$route['sertifikat/(:any)'] = 'AuthController/cetak/$1';
//$route['register'] = 'AuthController/cek_nib';
$route['action-cek-nib'] = 'AuthController/action_cek_nib';
$route['register/(:any)'] = 'AuthController/register/$1';
$route['cek-no-sppirt'] = 'AuthController/cek_no_sppirt';
$route['action-cek-no-sppirt'] = 'AuthController/action_cek_no_sppirt';
$route['forgot-password'] = 'AuthController/forgot_password';
$route['action-forgot-password'] = 'AuthController/action_forgot_password';
$route['forgot-password-sendmail'] = 'AuthController/forgot_password_sendmail';
$route['reset-password/(:any)'] = 'AuthController/reset_password/$1';
$route['action-reset-password/(:any)'] = 'AuthController/action_reset_password/$1';
$route['authentication'] = 'AuthController/doLogin';
// $route['action-register/(:any)'] = 'AuthController/doRegister/$1';
$route['action-register/(:any)'] = 'AuthController/actionRegister/$1';
$route['logout'] = 'AuthController/doLogout';
$route['load-kab-kota'] = 'AuthController/load_kab_kota';
$route['load-kab-kota-balai'] = 'AuthController/load_kab_kota_balai';
$route['load-kecamatan'] = 'AuthController/load_kecamatan';
$route['load-desa'] = 'AuthController/load_desa';
$route['notif/read/(:any)'] = 'AuthController/read/$1';
$route['aktivasi/(:any)'] = 'AuthController/activate/$1';
$route['resend-verification-email'] = 'AuthController/resend_verification_email';
$route['resend-verification-wa'] = 'AuthController/resend_verification_wa';

$route['account'] = 'AccountController/account';
$route['account/save-profile'] = 'AccountController/save_profil';
$route['account/ubah-password'] = 'AccountController/ubah_password';
$route['account/upload-picture'] = 'AccountController/upload_picture';
$route['account/hapus-profile/(:any)'] = 'AccountController/hapus_profile/$1';

$route['backend/user'] = 'backend/UserController/index';
$route['user'] = 'backend/UserController/index';
$route['user/add'] = 'backend/UserController/add';
$route['user/save'] = 'backend/UserController/save';
$route['user/edit/(:any)'] = 'backend/UserController/get/$1';
$route['user/update/(:any)'] = 'backend/UserController/update/$1';
$route['user/ubah-password/(:any)'] = 'backend/UserController/get_data/$1';
$route['user/change-password/(:any)'] = 'backend/UserController/change_password/$1';
$route['user/toggle-status/(:any)'] = 'backend/UserController/toggle_status/$1';
$route['user/resend-verif/(:any)'] = 'backend/UserController/resend_verif_email/$1';
$route['user/load-jenis-perseroan/(:any)'] = 'backend/UserController/load_jenis_perseroan/$1';
$route['user/delete/(:any)'] = 'backend/UserController/delete/$1';
$route['user/view/(:any)'] = 'backend/UserController/detail/$1';

$route['backend/kata-terlarang'] = 'backend/KataTerlarang/index';
$route['backend/kata-terlarang/getDataKataTerlarang'] = 'backend/KataTerlarang/getDataKataTerlarang';
$route['backend/kata-terlarang/getAllKataTerlarang'] = 'backend/KataTerlarang/getAllKataTerlarang';
$route['backend/kata-terlarang/getDataById/(:any)'] = 'backend/KataTerlarang/getDataById/$1';
$route['backend/kata-terlarang/tambahkataterlarang'] = 'backend/KataTerlarang/tambahkataterlarang';
$route['backend/kata-terlarang/ubahkataterlarang'] = 'backend/KataTerlarang/ubahkataterlarang';
$route['backend/kata-terlarang/delete/(:any)'] = 'backend/KataTerlarang/delete/$1';

$route['backend/pengajuan-perubahan-irtp'] = 'backend/PengajuanPerubahanIrtp/index';
$route['backend/pengajuan-perubahan-irtp/getDataPengajuanPerubahanIrtp'] = 'backend/PengajuanPerubahanIrtp/getDataPengajuanPerubahanIrtp';
$route['backend/pengajuan-perubahan-irtp/buat-pengajuan'] = 'backend/PengajuanPerubahanIrtp/create';
$route['backend/pengajuan-perubahan-irtp/tambah'] = 'backend/PengajuanPerubahanIrtp/store';
$route['backend/pengajuan-perubahan-irtp/edit/(:any)'] = 'backend/PengajuanPerubahanIrtp/edit/$1';
$route['backend/pengajuan-perubahan-irtp/detail/(:any)'] = 'backend/PengajuanPerubahanIrtp/detail/$1';
$route['backend/pengajuan-perubahan-irtp/verify/(:any)'] = 'backend/PengajuanPerubahanIrtp/verify/$1';
$route['backend/pengajuan-perubahan-irtp/update/(:any)'] = 'backend/PengajuanPerubahanIrtp/update/$1';
$route['backend/pengajuan-perubahan-irtp/delete/(:any)'] = 'backend/PengajuanPerubahanIrtp/delete/$1';
$route['backend/pengajuan-perubahan-irtp/approve/(:any)'] = 'backend/PengajuanPerubahanIrtp/approve/$1';
$route['backend/pengajuan-perubahan-irtp/reject/(:any)'] = 'backend/PengajuanPerubahanIrtp/reject/$1';

$route['backend/manage-popup'] = 'backend/PopUp/index';

$route['backend/faq-chatbot'] = 'backend/FaqChatbot/index';
$route['backend/faq-chatbot/getDataFaqChatbot'] = 'backend/FaqChatbot/getDataFaqChatbot';
$route['backend/faq-chatbot/getAllFaqChatbot'] = 'backend/FaqChatbot/getAllFaqChatbot';
$route['backend/faq-chatbot/getDataById/(:any)'] = 'backend/FaqChatbot/getDataById/$1';
$route['backend/faq-chatbot/tambahFaqChatbot'] = 'backend/FaqChatbot/tambahFaqChatbot';
$route['backend/faq-chatbot/ubahFaqChatbot'] = 'backend/FaqChatbot/ubahFaqChatbot';
$route['backend/faq-chatbot/delete/(:any)'] = 'backend/FaqChatbot/delete/$1';

$route['backend/verifikasi-produk'] = 'backend/VerifikasiProdukController/index';
$route['backend/verifikasi-produk'] = 'backend/VerifikasiProdukController/index';
$route['backend/verifikasi-produk/save'] = 'backend/VerifikasiProdukController/save';
$route['backend/verifikasi-produk/edit/(:any)'] = 'backend/VerifikasiProdukController/get/$1';
$route['backend/verifikasi-produk/view/(:any)'] = 'backend/VerifikasiProdukController/get/$1';
$route['backend/verifikasi-produk/update/(:any)'] = 'backend/VerifikasiProdukController/update/$1';
$route['backend/verifikasi-produk/delete/(:any)'] = 'backend/VerifikasiProdukController/delete/$1';

$route['backend/import-verifikasi'] = 'backend/ImportVerifikasiController/index';
$route['backend/import-verifikasi-product'] = 'backend/ImportVerifikasiController/import_verifikasi_product';
$route['backend/import-verifikasi-label'] = 'backend/ImportVerifikasiController/import_verifikasi_label';
$route['backend/import-verifikasi-pkp'] = 'backend/ImportVerifikasiController/import_verifikasi_pkp';
$route['backend/import-verifikasi-cara-pembuatan'] = 'backend/ImportVerifikasiController/import_verifikasi_cara_pembuatan';
$route['backend/download-template-verifikasi/(:any)'] = 'backend/ImportVerifikasiController/download_template_verifikasi/$1';

// $route['backend/permohonan-pembatalan'] = 'backend/PermohonanPembatalanController/index';
// $route['backend/permohonan-pembatalan/reset_permohonan/(:any)'] = 'backend/PermohonanPembatalanController/reset_permohonan/$1';
// $route['backend/pengajuan-pencabutan'] = 'backend/PermohonanPembatalanController/pengajuan_pencabutan';
// $route['backend/pengajuan-pencabutan-mandiri'] = 'backend/PermohonanPembatalanController/pengajuan_pencabutan_mandiri';
// $route['backend/pengajuan-pencabutan/search'] = 'backend/PermohonanPembatalanController/search';
// $route['backend/pengajuan-pencabutan/save-submission'] = 'backend/PermohonanPembatalanController/save_submission';

/// PELARANGAN PTSP ///
$route['backend/pelarangan/permohonan-pelarangan'] = 'backend/PelaranganController/index';
$route['backend/pelarangan/pelarangan-disetujui'] = 'backend/PelaranganController/pelarangan_disetujui';
$route['backend/pelarangan/pelarangan-ditolak'] = 'backend/PelaranganController/pelarangan_ditolak';
$route['backend/pelarangan/permohonan-pelarangan/approve/(:any)'] = 'backend/PelaranganController/approve/$1';
$route['backend/pelarangan/permohonan-pelarangan/cancel/(:any)'] = 'backend/PelaranganController/cancel/$1';
$route['backend/pelarangan/permohonan-pelarangan/export-excel'] = 'backend/PelaranganController/permohonan_pelarangan_export_excel';
$route['backend/pelarangan/pelarangan-disetujui/export-excel'] = 'backend/PelaranganController/pelarangan_disetujui_export_excel';
$route['backend/pelarangan/pelarangan-ditolak/export-excel'] = 'backend/PelaranganController/pelarangan_ditolak_export_excel';
$route['backend/pelarangan/view-surat-rekomendasi-pelarangan/(:any)'] = 'backend/PelaranganController/view_surat_rekomendasi_pelarangan/$1';
$route['backend/pelarangan/view-surat-resmi-pelarangan/(:any)'] = 'backend/PelaranganController/view_surat_resmi_pelarangan/$1';
/// PELARANGAN PTSP ///

/// PEMBEKUAN PTSP ///
$route['backend/pembekuan/permohonan-pembekuan'] = 'backend/PembekuanController/index';
$route['backend/pembekuan/pembekuan-disetujui'] = 'backend/PembekuanController/pembekuan_disetujui';
$route['backend/pembekuan/pembekuan-ditolak'] = 'backend/PembekuanController/pembekuan_ditolak';
$route['backend/pembekuan/permohonan-pembekuan/approve/(:any)'] = 'backend/PembekuanController/approve/$1';
$route['backend/pembekuan/permohonan-pembekuan/cancel/(:any)'] = 'backend/PembekuanController/cancel/$1';
$route['backend/pembekuan/permohonan-pembekuan/export-excel'] = 'backend/PembekuanController/permohonan_pembekuan_export_excel';
$route['backend/pembekuan/pembekuan-disetujui/export-excel'] = 'backend/PembekuanController/pembekuan_disetujui_export_excel';
$route['backend/pembekuan/pembekuan-ditolak/export-excel'] = 'backend/PembekuanController/pembekuan_ditolak_export_excel';
$route['backend/pembekuan/view-surat-rekomendasi-pembekuan/(:any)'] = 'backend/PembekuanController/view_surat_rekomendasi_pembekuan/$1';
$route['backend/pembekuan/view-surat-resmi-pembekuan/(:any)'] = 'backend/PembekuanController/view_surat_resmi_pembekuan/$1';
/// PEMBEKUAN PTSP ///

/// PEMBATALAN PTSP ///
$route['backend/pembatalan/permohonan-pembatalan'] = 'backend/PembatalanController/index';
$route['backend/pembatalan/pembatalan-disetujui'] = 'backend/PembatalanController/pembatalan_disetujui';
$route['backend/pembatalan/pembatalan-ditolak'] = 'backend/PembatalanController/pembatalan_ditolak';
$route['backend/pembatalan/permohonan-pembatalan/approve/(:any)'] = 'backend/PembatalanController/approve/$1';
$route['backend/pembatalan/permohonan-pembatalan/cancel/(:any)'] = 'backend/PembatalanController/cancel/$1';
$route['backend/pembatalan/permohonan-pembatalan/reset_permohonan/(:any)'] = 'backend/PembatalanController/reset_permohonan/$1';
$route['backend/pembatalan/view-surat-rekomendasi-pembatalan/(:any)'] = 'backend/PembatalanController/view_surat_rekomendasi_pembatalan/$1';
$route['backend/pembatalan/view-surat-resmi-pembatalan/(:any)'] = 'backend/PembatalanController/view_surat_resmi_pembatalan/$1';

/// PEMBATALAN PTSP ///

/// PENCABUTAN PTSP ///
$route['backend/pencabutan/permohonan-pencabutan'] = 'backend/PencabutanController/index';
$route['backend/pencabutan/pencabutan-disetujui'] = 'backend/PencabutanController/pencabutan_disetujui';
$route['backend/pencabutan/pencabutan-ditolak'] = 'backend/PencabutanController/pencabutan_ditolak';
$route['backend/pencabutan/permohonan-pencabutan/approve/(:any)'] = 'backend/PencabutanController/approve/$1';
$route['backend/pencabutan/permohonan-pencabutan/cancel/(:any)'] = 'backend/PencabutanController/cancel/$1';
$route['backend/pencabutan/permohonan-pencabutan/reset_permohonan/(:any)'] = 'backend/PencabutanController/reset_permohonan/$1';
$route['backend/pencabutan/view-surat-rekomendasi-pencabutan/(:any)'] = 'backend/PembatalanController/view_surat_rekomendasi_pencabutan/$1';
$route['backend/pencabutan/view-surat-resmi-pencabutan/(:any)'] = 'backend/PembatalanController/view_surat_resmi_pencabutan/$1';
/// PENCABUTAN PTSP ///

$route['backend/pembatalan-akun/pengajuan-peringatan'] = 'backend/PeringatanController/pengajuan_peringatan';
$route['backend/pembatalan-akun/pengajuan-peringatan-produk'] = 'backend/PeringatanController/pengajuan_peringatan_produk';
$route['backend/pembatalan-akun/permohonan-peringatan'] = 'backend/PeringatanController/index';
$route['backend/pembatalan-akun/tambahperingatan'] = 'backend/PeringatanController/tambahperingatan';
$route['backend/pembatalan-akun/ubahperingatan'] = 'backend/PeringatanController/ubahperingatan';

$route['backend/peringatan/search-nib'] = 'backend/PeringatanController/search_nib';
$route['backend/peringatan/getDataById/(:any)'] = 'backend/PeringatanController/getDataById/$1';
$route['backend/peringatan/delete/(:any)'] = 'backend/PeringatanController/delete/$1';
$route['backend/peringatan/read-warning/(:any)'] = 'backend/PeringatanController/read_warning/$1';
$route['backend/pembatalan-akun/permohonan-peringatan-pelaku'] = 'backend/PeringatanController/indexPelakuUsaha';

$route['backend/pembatalan-disetujui'] = 'backend/PermohonanPembatalanController/pembatalan_disetujui';
$route['backend/pembatalan-ditolak'] = 'backend/PermohonanPembatalanController/pembatalan_ditolak';
$route['backend/permohonan-pembatalan/approve/(:any)'] = 'backend/PermohonanPembatalanController/approve/$1';
$route['backend/permohonan-pembatalan/cancel/(:any)'] = 'backend/PermohonanPembatalanController/cancel/$1';

// $route['backend/pembatalan-akun/permohonan-pembatalan'] = 'backend/PembatalanCPPOBController/index';
// $route['backend/pembatalan-akun/pengajuan-pembatalan'] = 'backend/PembatalanCPPOBController/pengajuan_pembatalan';
// $route['backend/pembatalan-akun/pembatalan-disetujui'] = 'backend/PembatalanCPPOBController/pembatalan_disetujui';
// $route['backend/pembatalan-akun/pembatalan-ditolak'] = 'backend/PembatalanCPPOBController/pembatalan_ditolak';
// $route['backend/pembatalan-akun/approve/(:any)'] = 'backend/PembatalanCPPOBController/approve/$1';
// $route['backend/pembatalan-akun/cancel/(:any)'] = 'backend/PembatalanCPPOBController/cancel/$1';
// $route['backend/pembatalan-akun/search-nib'] = 'backend/PembatalanCPPOBController/search_nib';
// $route['backend/pembatalan-akun/save-submission'] = 'backend/PembatalanCPPOBController/save_submission';
// $route['backend/pembatalan-akun/permohonan-pembatalan/export-excel'] = 'backend/PembatalanCPPOBController/permohonan_pembatalan_export_excel';
// $route['backend/pembatalan-akun/pembatalan-disetujui/export-excel'] = 'backend/PembatalanCPPOBController/pembatalan_disetujui_export_excel';
// $route['backend/pembatalan-akun/pembatalan-ditolak/export-excel'] = 'backend/PembatalanCPPOBController/pembatalan_ditolak_export_excel';

// $route['backend/pembatalan-akun/reactivate-akun'] = 'backend/PembatalanCPPOBController/reactivate_akun';
// $route['backend/pembatalan-akun/process-reactivate/(:any)'] = 'backend/PembatalanCPPOBController/process_reactivate/$1';
// $route['backend/pembatalan-akun/rekomendasi-reactivate/(:any)'] = 'backend/PembatalanCPPOBController/rekomendasi_reactivate/$1';

$route['backend/verifikasi-produk/pengajuan-pembatalan'] = 'backend/VerifikasiProdukController/pengajuan_pembatalan';
$route['backend/verifikasi-produk/rekomendasi-kategori-jenis-pangan'] = 'backend/VerifikasiProdukController/rekomendasi_kategori_jenis_pangan';
$route['backend/verifikasi-produk/rekomendasi-jenis-pangan'] = 'backend/VerifikasiProdukController/rekomendasi_jenis_pangan';
$route['backend/verifikasi-produk/rekomendasi-jumlah-btp'] = 'backend/VerifikasiProdukController/rekomendasi_jumlah_btp';
$route['backend/verifikasi-produk/rekomendasi-jenis-kemasan'] = 'backend/VerifikasiProdukController/rekomendasi_jenis_kemasan';
$route['backend/verifikasi-produk/approve/(:any)'] = 'backend/VerifikasiProdukController/approve/$1';
$route['backend/verifikasi-produk/pemenuhan-komitmen/(:any)'] = 'backend/VerifikasiProdukController/pemenuhan_komitmen/$1';
$route['backend/verifikasi-produk/upload-rekomendasi-pembatalan'] = 'backend/VerifikasiProdukController/upload_rekomendasi_pembatalan';

$route['backend/verifikasi-produk/verifikasi/(:any)'] = 'backend/VerifikasiProdukController/verifikasi/$1';
$route['backend/verifikasi-produk/view-verifikasi/(:any)'] = 'backend/VerifikasiProdukController/view_verifikasi/$1';
$route['backend/verifikasi-produk/reset-verifikasi/(:any)'] = 'backend/VerifikasiProdukController/reset_verifikasi/$1';
$route['backend/verifikasi-produk/verifikasi-data/(:any)/(:any)'] = 'backend/VerifikasiProdukController/verifikasi_data/$1/$2';
$route['backend/verifikasi-produk/verifikasi-data/(:any)/(:any)/(:any)'] = 'backend/VerifikasiProdukController/verifikasi_data/$1/$2/$3';

$route['backend/ocrkategorilabel'] = 'backend/OcrKategoriLabel/index';
$route['backend/ocrkategorilabel/getDataOcrKategoriLabel'] = 'backend/OcrKategoriLabel/getDataOcrKategoriLabel';
$route['backend/ocrkategorilabel/getDataById/(:any)'] = 'backend/OcrKategoriLabel/getDataById/$1';
$route['backend/ocrkategorilabel/tambahocrkategorilabel'] = 'backend/OcrKategoriLabel/tambahocrkategorilabel';
$route['backend/ocrkategorilabel/ubahocrkategorilabel'] = 'backend/OcrKategoriLabel/ubahocrkategorilabel';
$route['backend/ocrkategorilabel/delete/(:any)'] = 'backend/OcrKategoriLabel/delete/$1';

$route['backend/ocrlabel'] = 'backend/OcrLabel/index';
$route['backend/ocrlabel/getDataOcrLabel'] = 'backend/OcrLabel/getDataOcrLabel';
$route['backend/ocrlabel/getDataById/(:any)'] = 'backend/OcrLabel/getDataById/$1';
$route['backend/ocrlabel/tambahocrlabel'] = 'backend/OcrLabel/tambahocrlabel';
$route['backend/ocrlabel/ubahocrlabel'] = 'backend/OcrLabel/ubahocrlabel';
$route['backend/ocrlabel/delete/(:any)'] = 'backend/OcrLabel/delete/$1';

$route['backend/ocrbtp'] = 'backend/OcrBtp/index';
$route['backend/ocrbtp'] = 'backend/OcrBtp/index';
$route['backend/ocrbtp/getDataOcrBtp'] = 'backend/OcrBtp/getDataOcrBtp';
$route['backend/ocrbtp/getDataById/(:any)'] = 'backend/OcrBtp/getDataById/$1';
$route['backend/ocrbtp/tambahocrbtp'] = 'backend/OcrBtp/tambahocrbtp';
$route['backend/ocrbtp/ubahocrbtp'] = 'backend/OcrBtp/ubahocrbtp';
$route['backend/ocrbtp/delete/(:any)'] = 'backend/OcrBtp/delete/$1';

$route['backend/verifikasi-label'] = 'backend/VerifikasiLabelController/index';
$route['backend/verifikasi-label'] = 'backend/VerifikasiLabelController/index';
$route['backend/verifikasi-label/add'] = 'backend/VerifikasiLabelController/add';
$route['backend/verifikasi-label/save'] = 'backend/VerifikasiLabelController/save';
$route['backend/verifikasi-label/edit/(:any)'] = 'backend/VerifikasiLabelController/get/$1';
$route['backend/verifikasi-label/update/(:any)'] = 'backend/VerifikasiLabelController/update/$1';
$route['backend/verifikasi-label/delete/(:any)'] = 'backend/VerifikasiLabelController/delete/$1';

$route['backend/verifikasi-label/verifikasi/(:any)'] = 'backend/VerifikasiLabelController/verifikasi/$1';
$route['backend/verifikasi-label/view-verifikasi/(:any)'] = 'backend/VerifikasiLabelController/view_verifikasi/$1';
$route['backend/verifikasi-label/verifikasi-data'] = 'backend/VerifikasiLabelController/prosesVerifikasi';
$route['backend/verifikasi-label/reset-verifikasi/(:any)'] = 'backend/VerifikasiLabelController/reset_verifikasi/$1';

$route['backend/verifikasi-btp'] = 'backend/VerifikasiBtpController/index';
$route['backend/verifikasi-btp'] = 'backend/VerifikasiBtpController/index';
$route['backend/verifikasi-btp/add'] = 'backend/VerifikasiBtpController/add';
$route['backend/verifikasi-btp/save'] = 'backend/VerifikasiBtpController/save';
$route['backend/verifikasi-btp/edit/(:any)'] = 'backend/VerifikasiBtpController/get/$1';
$route['backend/verifikasi-btp/update/(:any)'] = 'backend/VerifikasiBtpController/update/$1';
$route['backend/verifikasi-btp/delete/(:any)'] = 'backend/VerifikasiBtpController/delete/$1';
$route['backend/verifikasi-btp/verifikasi/(:any)'] = 'backend/VerifikasiBtpController/verifikasi/$1';
$route['backend/verifikasi-btp/verifikasi-data'] = 'backend/VerifikasiBtpController/prosesVerifikasi';
$route['backend/verifikasi-btp/reset-verifikasi/(:any)'] = 'backend/VerifikasiBtpController/reset_verifikasi/$1';

$route['backend/rekomendasi-label'] = 'backend/RekomendasiLabelController/index';
$route['backend/rekomendasi-label/verifikasi/(:any)'] = 'backend/RekomendasiLabelController/verifikasi/$1';
$route['backend/rekomendasi-label/verifikasi-data'] = 'backend/RekomendasiLabelController/prosesVerifikasi';

$route['backend/hasil-verifikasi/pirt-dibatalkan'] = 'backend/HasilVerifikasiController/pirt_dibatalkan';

$route['backend/verifikasi-pkp'] = 'backend/VerifikasiPkpController/index';
$route['backend/verifikasi-pkp'] = 'backend/VerifikasiPkpController/index';
$route['backend/verifikasi-pkp/add'] = 'backend/VerifikasiPkpController/add';
$route['backend/verifikasi-pkp/save'] = 'backend/VerifikasiPkpController/save';
$route['backend/verifikasi-pkp/edit/(:any)'] = 'backend/VerifikasiPkpController/get/$1';
$route['backend/verifikasi-pkp/update/(:any)'] = 'backend/VerifikasiPkpController/update/$1';
$route['backend/verifikasi-pkp/delete/(:any)'] = 'backend/VerifikasiPkpController/delete/$1';

$route['backend/verifikasi-pkp/verifikasi/(:any)'] = 'backend/VerifikasiPkpController/verifikasi/$1';
$route['backend/verifikasi-pkp/view-verifikasi/(:any)'] = 'backend/VerifikasiPkpController/view_verifikasi/$1';
$route['backend/verifikasi-pkp/verifikasi-data'] = 'backend/VerifikasiPkpController/prosesVerifikasi';
$route['backend/verifikasi-pkp/reset-verifikasi/(:any)'] = 'backend/VerifikasiPkpController/reset_verifikasi/$1';

$route['backend/sertifikat-pkp'] = 'backend/VerifikasiPkpController/sertifikat_pkp';
$route['backend/sertifikat-pkp/save'] = 'backend/VerifikasiPkpController/sertifikat_pkp_save';

$route['backend/verifikasi-cara-pembuatan'] = 'backend/VerifikasiCaraPembuatanController/index';
$route['backend/verifikasi-cara-pembuatan'] = 'backend/VerifikasiCaraPembuatanController/index';
$route['backend/verifikasi-cara-pembuatan/add'] = 'backend/VerifikasiCaraPembuatanController/add';
$route['backend/verifikasi-cara-pembuatan/save'] = 'backend/VerifikasiCaraPembuatanController/save';
$route['backend/verifikasi-cara-pembuatan/edit/(:any)'] = 'backend/VerifikasiCaraPembuatanController/get/$1';
$route['backend/verifikasi-cara-pembuatan/update/(:any)'] = 'backend/VerifikasiCaraPembuatanController/update/$1';
$route['backend/verifikasi-cara-pembuatan/delete/(:any)'] = 'backend/VerifikasiCaraPembuatanController/delete/$1';

$route['backend/verifikasi-cara-pembuatan/pengajuan-pembatalan'] = 'backend/VerifikasiCaraPembuatanController/pengajuan_pembatalan';
$route['backend/verifikasi-cara-pembuatan/verifikasi/(:any)'] = 'backend/VerifikasiCaraPembuatanController/verifikasi/$1';
$route['backend/verifikasi-cara-pembuatan/view-verifikasi/(:any)'] = 'backend/VerifikasiCaraPembuatanController/view_verifikasi/$1';
$route['backend/verifikasi-cara-pembuatan/verifikasi-data'] = 'backend/VerifikasiCaraPembuatanController/prosesVerifikasi';
$route['backend/verifikasi-cara-pembuatan/verifikasi-data/(:any)/(:any)'] = 'backend/VerifikasiCaraPembuatanController/verifikasi_data/$1/$2';
$route['backend/verifikasi-cara-pembuatan/verifikasi-data/(:any)/(:any)/(:any)'] = 'backend/VerifikasiCaraPembuatanController/verifikasi_data/$1/$2/$3';
$route['backend/verifikasi-cara-pembuatan/upload-rekomendasi-pembatalan'] = 'backend/VerifikasiCaraPembuatanController/upload_rekomendasi_pembatalan';
$route['backend/verifikasi-cara-pembuatan/reset-verifikasi/(:any)'] = 'backend/VerifikasiCaraPembuatanController/reset_verifikasi/$1';

$route['backend/status-pemenuhan-komitmen'] = 'backend/StatusPemenuhanKomitmenController/index';

$route['backend/balai'] = 'backend/BalaiController/index';
$route['backend/balai'] = 'backend/BalaiController/index';
$route['backend/balai/add'] = 'backend/BalaiController/add';
$route['backend/balai/save'] = 'backend/BalaiController/save';
$route['backend/balai/edit/(:any)'] = 'backend/BalaiController/get/$1';
$route['backend/balai/update/(:any)'] = 'backend/BalaiController/update/$1';
$route['backend/balai/delete/(:any)'] = 'backend/BalaiController/delete/$1';

$route['backend/penyelenggara-pkp'] = 'backend/PenyelenggaraPkpController/index';
$route['backend/penyelenggara-pkp-all'] = 'backend/PenyelenggaraPkpController/pengajuan_all';
$route['backend/penyelenggara-pkp-baru'] = 'backend/PenyelenggaraPkpController/pengajuan_baru';
$route['backend/penyelenggara-pkp-disetujui'] = 'backend/PenyelenggaraPkpController/pengajuan_disetujui';
$route['backend/penyelenggara-pkp-ditolak'] = 'backend/PenyelenggaraPkpController/pengajuan_ditolak';
$route['backend/penyelenggara-pkp/add'] = 'backend/PenyelenggaraPkpController/add';
$route['backend/penyelenggara-pkp/save'] = 'backend/PenyelenggaraPkpController/save';
$route['backend/penyelenggara-pkp/edit/(:any)'] = 'backend/PenyelenggaraPkpController/get/$1';
$route['backend/penyelenggara-pkp/perbaikan/(:any)'] = 'backend/PenyelenggaraPkpController/get/$1';
$route['backend/penyelenggara-pkp/view/(:any)'] = 'backend/PenyelenggaraPkpController/detail/$1';
$route['backend/penyelenggara-pkp/update/(:any)'] = 'backend/PenyelenggaraPkpController/update/$1';
$route['backend/penyelenggara-pkp/delete/(:any)'] = 'backend/PenyelenggaraPkpController/delete/$1';
$route['backend/penyelenggara-pkp/approve/(:any)'] = 'backend/PenyelenggaraPkpController/approve/$1';
$route['backend/penyelenggara-pkp/cancel'] = 'backend/PenyelenggaraPkpController/cancel';

$route['backend/pelatihan-pkp'] = 'backend/PelatihanPkpController/index';
$route['backend/pelatihan-pkp'] = 'backend/PelatihanPkpController/index';
$route['backend/pelatihan-pkp/add'] = 'backend/PelatihanPkpController/add';
$route['backend/pelatihan-pkp/save'] = 'backend/PelatihanPkpController/save';
$route['backend/pelatihan-pkp/edit/(:any)'] = 'backend/PelatihanPkpController/get/$1';
$route['backend/pelatihan-pkp/perbaikan/(:any)'] = 'backend/PelatihanPkpController/get/$1';
$route['backend/pelatihan-pkp/view/(:any)'] = 'backend/PelatihanPkpController/detail/$1';
$route['backend/pelatihan-pkp/update/(:any)'] = 'backend/PelatihanPkpController/update/$1';
$route['backend/pelatihan-pkp/delete/(:any)'] = 'backend/PelatihanPkpController/delete/$1';
$route['backend/pelatihan-pkp/approve/(:any)'] = 'backend/PelatihanPkpController/approve/$1';
$route['backend/pelatihan-pkp/cancel'] = 'backend/PelatihanPkpController/cancel';
$route['backend/pelatihan-pkp/load-pengajar/(:any)'] = 'backend/PelatihanPkpController/load_pengajar/$1';
$route['backend/pelatihan-pkp/load-peserta/(:any)'] = 'backend/PelatihanPkpController/load_peserta/$1';
$route['backend/pelatihan-pkp/update-pengajar'] = 'backend/PelatihanPkpController/update_pengajar';
$route['backend/pelatihan-pkp/import-peserta/(:any)'] = 'backend/PelatihanPkpController/import_peserta/$1';
$route['backend/pelatihan-pkp/update-peserta'] = 'backend/PelatihanPkpController/update_peserta';
$route['backend/download-template-peserta/peserta-pkp'] = 'backend/PelatihanPkpController/download_template_peserta_pkp';

$route['backend/pelaporan'] = 'backend/PelatihanPkpController/pelaporan';
$route['backend/pelaporan/view/(:any)'] = 'backend/PelatihanPkpController/detail_pelaporan/$1';
$route['backend/pelaporan/update-peserta'] = 'backend/PelatihanPkpController/update_peserta_pelaporan';

$route['backend/peserta-pkp'] = 'backend/PesertaPkpController/index';
$route['backend/peserta-pkp'] = 'backend/PesertaPkpController/index';
$route['backend/peserta-pkp/add'] = 'backend/PesertaPkpController/add';
$route['backend/peserta-pkp/save'] = 'backend/PesertaPkpController/save';
$route['backend/peserta-pkp/edit/(:any)'] = 'backend/PesertaPkpController/get/$1';
$route['backend/peserta-pkp/view/(:any)'] = 'backend/PesertaPkpController/detail/$1';
$route['backend/peserta-pkp/sertifikat/(:any)'] = 'backend/PesertaPkpController/sertifikat/$1';
$route['backend/peserta-pkp/update/(:any)'] = 'backend/PesertaPkpController/update/$1';
$route['backend/peserta-pkp/delete/(:any)'] = 'backend/PesertaPkpController/delete/$1';

$route['backend/pengajar-pkp'] = 'backend/PengajarPkpController/index';
$route['backend/pengajar-pkp'] = 'backend/PengajarPkpController/index';
$route['backend/pengajar-pkp/add'] = 'backend/PengajarPkpController/add';
$route['backend/pengajar-pkp/save'] = 'backend/PengajarPkpController/save';
$route['backend/pengajar-pkp/edit/(:any)'] = 'backend/PengajarPkpController/get/$1';
$route['backend/pengajar-pkp/view/(:any)'] = 'backend/PengajarPkpController/detail/$1';
$route['backend/pengajar-pkp/update/(:any)'] = 'backend/PengajarPkpController/update/$1';
$route['backend/pengajar-pkp/delete/(:any)'] = 'backend/PengajarPkpController/delete/$1';

$route['backend/komposisi'] = 'backend/KomposisiController/index';
$route['backend/komposisi'] = 'backend/KomposisiController/index';
$route['backend/komposisi/add'] = 'backend/KomposisiController/add';
$route['backend/komposisi/save'] = 'backend/KomposisiController/save';
$route['backend/komposisi/edit/(:any)'] = 'backend/KomposisiController/get/$1';
$route['backend/komposisi/view/(:any)'] = 'backend/KomposisiController/detail/$1';
$route['backend/komposisi/update/(:any)'] = 'backend/KomposisiController/update/$1';
$route['backend/komposisi/delete/(:any)'] = 'backend/KomposisiController/delete/$1';
$route['backend/komposisi/update-toggle'] = 'backend/KomposisiController/updateToggle';

$route['backend/survei'] = 'backend/SurveiController/index';
$route['backend/survei'] = 'backend/SurveiController/index';
$route['backend/survei/add'] = 'backend/SurveiController/add';
$route['backend/survei/save'] = 'backend/SurveiController/save';
$route['backend/survei/edit/(:any)'] = 'backend/SurveiController/get/$1';
$route['backend/survei/view/(:any)'] = 'backend/SurveiController/detail/$1';
$route['backend/survei/update/(:any)'] = 'backend/SurveiController/update/$1';
$route['backend/survei/update-status/(:any)'] = 'backend/SurveiController/update_status/$1';
$route['backend/survei/delete/(:any)'] = 'backend/SurveiController/delete/$1';

$route['backend/403'] = 'Errors/error403';

$route['backend/irtp/detail/(:any)'] = 'backend/Irtp/detail/$1';
$route['backend/irtp/(:any)'] = 'backend/Irtp/index/$1';
$route['export-excel'] = 'backend/Irtp/exportexcel';
$route['cekNamaProduk'] = 'backend/Irtp/cekNamaProduk';
$route['validateLabel'] = 'backend/Irtp/validateLabel';
$route['validateBtp'] = 'backend/Irtp/validateBtp';
$route['saveDraft'] = 'backend/Irtp/saveDraft';
$route['loadLatestDraft'] = 'backend/Irtp/loadLatestDraft';
$route['deleteOldDraft'] = 'backend/Irtp/deleteOldDraft';

$route['backend/pengawasan/(:any)'] = 'backend/Pengawasan/index/$1';
$route['backend/pengawasan/(:any)/(:any)'] = 'backend/Pengawasan/verifikasi/$1/$1';

$route['backend/hasil-pengawasan'] = 'backend/Pengawasan/hasilPengawasan';
$route['backend/hasil-pengawasan/(:any)'] = 'backend/Pengawasan/hasilPengawasan/$1';

$route['backend/monitoring/pemenuhan-komitmen'] = 'backend/MonitoringController/pemenuhan_komitmen';
$route['backend/monitoring/upload-rekomendasi-pembatalan'] = 'backend/MonitoringController/upload_rekomendasi_pembatalan';
$route['backend/monitoring/approve-pembatalan/(:any)'] = 'backend/MonitoringController/approve_pembatalan/$1';
$route['backend/monitoring/cancel-pembatalan/(:any)'] = 'backend/MonitoringController/cancel_pembatalan/$1';

$route['backend/monitoring/upload-rekomendasi-pembekuan-akun'] = 'backend/MonitoringController/upload_rekomendasi_pembekuan_akun';
$route['backend/monitoring/approve-pembekuan/(:any)'] = 'backend/MonitoringController/approve_pembekuan/$1';
$route['backend/monitoring/cancel-pembekuan/(:any)'] = 'backend/MonitoringController/cancel_pembekuan/$1';

$route['backend/monitoring/masa-berlaku-sppirt'] = 'backend/MonitoringController/masa_berlaku_sppirt';
$route['backend/monitoring/singkronisasi-oss'] = 'backend/MonitoringController/singkronisasi_oss';

$route['backend/monitoring/(:any)'] = 'backend/Monitoring/index/$1';

$route['backend/chat'] = 'backend/Chat';
$route['backend/chat/load-chat-history'] = 'backend/Chat/load_chat_history';
$route['backend/chat/new-chat'] = 'backend/Chat/new_chat';
$route['backend/chat/create-chat'] = 'backend/Chat/create_new_chat';
$route['backend/chat/send'] = 'backend/Chat/send';
$route['backend/chat/delete-chat-history/(:any)'] = 'backend/Chat/delete_chat/$1';
$route['backend/chat/(:any)'] = 'backend/Chat/load/$1';

$route['getRowDataIrtp/(:any)'] = 'backend/Pengawasan/getRowData/$1';

$route['loadTestimoni'] = 'General/loadTestimoni';
$route['loadBerita'] = 'General/loadBerita';
$route['loadData/(:any)'] = 'General/loadAccordion/$1';
$route['loadFaq'] = 'General/loadFaq';
$route['loadCounterDashboard'] = 'General/loadCouterDashboard';
$route['loadCounterDashBack'] = 'backend/Dashboard/loadCouterDashbBack';

$route['regulasi'] = 'Home/regulasi';
$route['view-file/(:any)/(:any)/(:any)'] = 'Home/view_file_upload/$1/$2/$3';
$route['view-file/(:any)/(:any)'] = 'Home/view_file_upload/$1/$2';

$route['panduan'] = 'Home/panduan';
$route['kontak'] = 'Home/kontak';
$route['berita'] = 'Home/berita';
$route['galeri'] = 'Home/galeri';
$route['faq'] = 'Home/faq';
$route['register'] = 'Home/error_register_oss';
$route['cek-sppirt'] = 'Home/cek_sppirt';
$route['cek-sppirt/(:any)'] = 'Home/show_sppirt/$1';
$route['kbli'] = 'Home/list_kbli';
$route['simulasi'] = 'Home/simulasi';
$route['getAllKataTerlarang'] = 'Home/getAllKataTerlarang';
$route['save_simulasi'] = 'Home/save_simulasi';
$route['get-popup'] = 'Home/getActivePopup';
$route['penyelenggara-pkp'] = 'Home/penyelenggara_pkp';
$route['save-penyelenggara-pkp'] = 'Home/save_penyelenggara_pkp';
$route['tracking-status'] = 'Home/tracking_status';
$route['sertifikat/verifikasi/(:any)'] = 'Home/verifikasi_sertifikat/$1';

$route['backend/rekap/pelaku-usaha'] = 'backend/RekapController/pelaku_usaha';
$route['backend/rekap/data-pirt'] = 'backend/RekapController/rekap_data_pirt';
$route['backend/rekap/verifikasi'] = 'backend/RekapController/verifikasi';
$route['backend/rekap/(:any)'] = 'backend/RekapController/detailProduk/$1';
$route['backend/log-oss'] = 'backend/RekapController/report_logs_oss';

$route['backend/rekap-verifikasi'] = 'backend/RekapVerifikasi/index';

$route['backend/notifikasi'] = 'backend/NotifikasiController/index';
$route['backend/notifikasi_pemenuhan_komitmen'] = 'backend/NotifikasiController/pemenuhan_komitmen';

$route['backend/pimpinan-instansi'] = 'backend/PimpinanInstansiController/index';
$route['backend/pimpinan-instansi'] = 'backend/PimpinanInstansiController/index';
$route['backend/pimpinan-instansi/add'] = 'backend/PimpinanInstansiController/add';
$route['backend/pimpinan-instansi/save'] = 'backend/PimpinanInstansiController/save';
$route['backend/pimpinan-instansi/edit/(:any)'] = 'backend/PimpinanInstansiController/get/$1';
$route['backend/pimpinan-instansi/update/(:any)'] = 'backend/PimpinanInstansiController/update/$1';
$route['backend/pimpinan-instansi/delete/(:any)'] = 'backend/PimpinanInstansiController/delete/$1';


$route['job/sum-pengunjung'] = 'Home/sumPengunjung';

$route['auth-by-token/check-token/(:any)'] = 'AuthByTokenController/check_token/$1';
$route['backend/report/polling'] = 'backend/RekapController/report_polling';

$route['dashboard_landing'] = 'backend/DashboardLanding';
$route['account'] = 'AccountController/account';
$route['logout'] = 'AuthController/doLogout';

$route['uploader'] = 'backend/UploaderController/uploadFile';
$route['sertifikat/(:any)'] = 'AuthController/cetak/$1';

if(!in_array($_SERVER['REMOTE_ADDR'], $this->config->item('maintenance_ips')) && $this->config->item('maintenance_mode')) {
    $route['default_controller'] = "Maintenance/maintenance";
    $route['(:any)'] = "Maintenance/maintenance";
    $route['register/(:any)'] = 'Maintenance/maintenance';
    $route['register'] = 'Maintenance/maintenance';
    $route['login'] = 'Maintenance/maintenance';
    $route['receive-token'] = 'Maintenance/maintenance';
    $route['generate-report-verifikasi'] = 'GenerateReportController/verifikasi';
}

