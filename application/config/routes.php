<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Autentikasi
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['register'] = 'auth/register';

// Dashboard
$route['dashboard'] = 'dashboard/index';

// Pengguna & RBAC
$route['users'] = 'users/index';
$route['users/pending'] = 'users/pending';
$route['users/roles'] = 'users/roles';
$route['users/profile'] = 'users/profile';
$route['users/approve/(:num)'] = 'users/approve/$1';

// Data Akademik: rombel, mata pelajaran, akun siswa
$route['academic/rombels'] = 'academic/rombels';
$route['academic/store_rombel'] = 'academic/store_rombel';
$route['academic/update_rombel/(:num)'] = 'academic/update_rombel/$1';
$route['academic/delete_rombel/(:num)'] = 'academic/delete_rombel/$1';
$route['academic/subjects'] = 'academic/subjects';
$route['academic/store_subject'] = 'academic/store_subject';
$route['academic/update_subject/(:num)'] = 'academic/update_subject/$1';
$route['academic/delete_subject/(:num)'] = 'academic/delete_subject/$1';
$route['academic/students'] = 'academic/students';
$route['academic/store_student'] = 'academic/store_student';
$route['academic/update_student/(:num)'] = 'academic/update_student/$1';
$route['academic/delete_student/(:num)'] = 'academic/delete_student/$1';

// Pengaturan & Branding
$route['settings'] = 'settings/index';
$route['settings/test-smtp'] = 'settings/test_smtp';
$route['branding'] = 'settings/branding';

// Audit Trail Logs
$route['logs'] = 'logs/index';

// Formulir & Builder
$route['forms'] = 'forms/index';
$route['forms/create'] = 'forms/create';
$route['forms/builder/(:num)'] = 'forms/builder/$1';
$route['forms/preview/(:num)'] = 'forms/preview/$1';
$route['forms/word_template']  = 'forms/word_template';
$route['forms/import_word/(:num)'] = 'forms/import_word/$1';

// Portal Publik — Form Submit (Public_Controller, no auth)
$route['f/(:any)/submit']               = 'form_submit/submit/$1';
$route['f/(:any)/draft']                = 'form_submit/save_draft/$1';
$route['f/(:any)/confirmation/(:num)']  = 'form_submit/confirmation/$1/$2';
$route['f/(:any)']                      = 'public_portal/form/$1';

// Respons Admin
$route['responses']                     = 'responses/index';
$route['responses/detail/(:num)']       = 'responses/detail/$1';
$route['responses/delete/(:num)']       = 'responses/delete/$1';
$route['responses/restore/(:num)']      = 'responses/restore/$1';
$route['responses/trash']               = 'responses/trash';
$route['responses/add_tag/(:num)']      = 'responses/add_tag/$1';
$route['responses/remove_tag/(:num)']   = 'responses/remove_tag/$1';
$route['responses/add_note/(:num)']     = 'responses/add_note/$1';
$route['responses/delete_note/(:num)']  = 'responses/delete_note/$1';
$route['responses/export_csv/(:num)']   = 'responses/export_csv/$1';

// Survei & Analitik
$route['surveys']                       = 'surveys/index';
$route['surveys/analytics/(:num)']      = 'surveys/analytics/$1';
$route['surveys/crosstab_ajax/(:num)']  = 'surveys/crosstab_ajax/$1';
$route['surveys/export_csv/(:num)']     = 'surveys/export_csv/$1';

// Pengaduan Layanan — Admin & Petugas
$route['complaints']                       = 'complaints/index';
$route['complaints/form-settings']         = 'complaints/form_settings';
$route['complaints/detail/(:num)']         = 'complaints/detail/$1';
$route['complaints/update_status/(:num)']  = 'complaints/update_status/$1';
$route['complaints/assign/(:num)']         = 'complaints/assign/$1';
$route['complaints/add_reply/(:num)']      = 'complaints/add_reply/$1';
$route['complaints/add_note/(:num)']       = 'complaints/add_note/$1';
$route['complaints/delete/(:num)']         = 'complaints/delete/$1';
$route['complaints/export_csv']            = 'complaints/export_csv';

// Pengaduan & Tracking Publik (Tanpa Login)
$route['pengaduan']                        = 'complaint_portal/index';
$route['pengaduan/form/(:any)']            = 'complaint_portal/index/$1';
$route['aduan']                            = 'complaint_portal/index';
$route['pengaduan/bapadah']                = 'complaint_portal/bapadah';
$route['bapadah']                          = 'complaint_portal/bapadah';

// Modul KINDAI (aktif jika Mode KINDAI diaktifkan admin)
$route['kindai']                           = 'kindai/index';
$route['kindai/belajar']                   = 'kindai/belajar';
$route['kindai/mangarti']                  = 'kindai/mangarti';
$route['kindai/bubuhan']                   = 'kindai/bubuhan';
$route['kindai/bapadah']                   = 'kindai/bapadah';
$route['kindai/bapandir']                  = 'kindai/bapandir';
$route['kindai/badamai']                   = 'kindai/badamai';
$route['kindai/permainan']                 = 'kindai/permainan';
$route['k1nd4i-lk1r']                      = 'kindai_vault/index';
$route['k1nd4i-lk1r/logout']               = 'kindai_vault/logout';
$route['pengaduan/submit']                 = 'complaint_portal/submit';
$route['pengaduan/sukses/(:any)']          = 'complaint_portal/sukses/$1';
$route['pengaduan/reply/(:any)']           = 'complaint_portal/reply/$1';
$route['track']                            = 'complaint_portal/track_search';
$route['track/(:any)']                     = 'complaint_portal/track/$1';

// Kuis & Ujian — Admin & Pengajar
$route['quizzes']                          = 'quizzes/index';
$route['quizzes/create']                   = 'quizzes/create';
$route['quizzes/store']                    = 'quizzes/store';
$route['quizzes/edit/(:num)']              = 'quizzes/edit/$1';
$route['quizzes/update/(:num)']            = 'quizzes/update/$1';
$route['quizzes/questions/(:num)']         = 'quizzes/questions/$1';
$route['quizzes/add_question/(:num)']      = 'quizzes/add_question/$1';
$route['quizzes/delete_question/(:num)']   = 'quizzes/delete_question/$1';
$route['quizzes/bank']                     = 'quizzes/bank';
$route['quizzes/add_bank']                 = 'quizzes/add_bank';
$route['quizzes/import_bank/(:num)']       = 'quizzes/import_bank/$1';
$route['quizzes/word_template']             = 'quizzes/word_template';
$route['quizzes/import_word_bank']          = 'quizzes/import_word_bank';
$route['quizzes/import_word/(:num)']        = 'quizzes/import_word/$1';
$route['quizzes/results/(:num)']           = 'quizzes/results/$1';
$route['quizzes/grade_session/(:num)']     = 'quizzes/grade_session/$1';
$route['quizzes/save_grade']               = 'quizzes/save_grade';
$route['quizzes/delete/(:num)']            = 'quizzes/delete/$1';
$route['quizzes/export_results/(:num)']    = 'quizzes/export_results/$1';

// Portal Ujian Peserta
$route['ujian/(:any)']                     = 'quiz_portal/landing/$1';
$route['quiz']                           = 'quiz_portal/student';         // /form/quiz → login + assigned
$route['quiz/login']                     = 'quiz_portal/student_login';
$route['quiz/logout']                    = 'quiz_portal/student_logout';
$route['quiz/start/(:any)']                = 'quiz_portal/start/$1';
$route['quiz/take/(:any)']                 = 'quiz_portal/take/$1';
$route['quiz/save_answer/(:any)']          = 'quiz_portal/save_answer_ajax/$1';
$route['quiz/focus_loss/(:any)']           = 'quiz_portal/focus_loss_ajax/$1';
$route['quiz/submit/(:any)']               = 'quiz_portal/submit/$1';
$route['quiz/result/(:any)']               = 'quiz_portal/result/$1';
$route['quiz/certificate/(:any)']          = 'quiz_portal/certificate/$1';
$route['quiz/(:any)']                      = 'quiz_portal/landing/$1';

// Laporan & Analitik Terpadu — Admin
$route['reports']                         = 'reports/index';
$route['reports/list_reports']            = 'reports/list_reports';
$route['reports/track']                   = 'reports/track';
$route['reports/create']                  = 'reports/create';
$route['reports/detail/(:num)']           = 'reports/detail/$1';
$route['reports/verify/(:num)']           = 'reports/verify/$1';
$route['reports/assign_pic/(:num)']       = 'reports/assign_pic/$1';
$route['reports/export_pdf/(:num)']       = 'reports/export_pdf/$1';
$route['reports/export_csv']              = 'reports/export_csv';

// Halaman Form Publik (tanpa perlu tahu link)
$route['form-publik']                  = 'public_portal/public_forms';
$route['public-forms']                 = 'public_portal/public_forms';

// Routing §23 alias (tidak mengganti rute yang sudah ada)
$route['forms/responses/(:num)']        = 'responses/detail/$1';   // §23 /forms/responses/{id}
$route['survey/(:any)']                 = 'public_portal/form/$1'; // §23 /survey/{slug}
$route['q/(:any)']                      = 'quiz_portal/landing/$1';// §23 /q/{slug}
$route['quizzes/builder/(:num)']        = 'quizzes/edit/$1';       // §23 /quizzes/builder/{id}
$route['complaints/tickets/(:any)']     = 'complaints/detail/$1';  // §23 /complaints/tickets/{ticket}
// /track/{token} sudah ada (§23); /f/{slug} sudah ada; /qr/{id} menunggu controller Qr (Fase 9)

// Custom Direct Link Sharing (misal: http://domain.batakun.tes/{slug_kustom})
// Rute catch-all di baris terakhir: jika tidak cocok rute admin di atas, diarahkan ke form publik
$route['batakun/(:any)']                = 'public_portal/form/$1';
$route['(:any)']                        = 'public_portal/form/$1';
