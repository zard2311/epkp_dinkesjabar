<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Admins;
use App\Dinkes\PartSubAssessment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;
use App\Dinkes\Assessment;
use App\Dinkes\PerizinanIdentity;
use App\Dinkes\PerizinanProvValidation;
use App\Dinkes\PerizinanInstrument1;
use App\Dinkes\PerizinanInstrument2;
use App\Dinkes\PerizinanInstrument3;
use App\Dinkes\PerizinanInstrument4;
use App\Dinkes\PerizinanInstrument4Answer;
use App\Dinkes\PerizinanInstrument5;
use App\Dinkes\PerizinanInstrument6;
use App\Dinkes\PerizinanKelengkapanDocument;
use App\Dinkes\Performance;
use App\Dinkes\Management;
use App\Dinkes\SubAssessment;
use Alert;
use Auth;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PerizinanController extends Controller
{
    public $title = 'Perizinan Puskesmas';

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-user|perizinan-dpmptsp', [
            'only' =>
                [
                    'index',
                    'CreateAssessment',
                    'StoreAssessment',
                    'EditAssessment',
                    'UpdateAssessment',
                    'DeleteAssessment',
                    'report'
                ]
        ]);

        $this->middleware('permission:assessment-kabupaten', [
            'only' =>
                [
                    'StoreReport',
                ]
        ]);
    }

    public function index(Request $request)
    {
        $title = $this->title;

        // KHUSUS USER PUSKESMAS: tampilkan daftar instrumen perizinan (bukan langsung redirect)
        if (Auth::user()->hasRole('Puskesmas')) {
            $year = (int) Carbon::now()->format('Y');

            $identity = PerizinanIdentity::where('admin_id', Auth::user()->id)
                ->where('year', $year)
                ->with(['provValidations'])
                ->first();

            $instrument1 = null;
            $instrument2 = null;
            $instrument3 = null;
            $instrument4 = null;
            $instrument5 = null;
            $instrument6 = null;
            $instrument4Complete = false;
            $instrument5Complete = false;
            $instrument6Complete = false;
            $kelengkapanComplete = false;

            if ($identity) {
                $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();
                $instrument2 = PerizinanInstrument2::where('identity_id', $identity->id)->first();
                $instrument3 = PerizinanInstrument3::where('identity_id', $identity->id)->first();
                $instrument4 = PerizinanInstrument4::where('identity_id', $identity->id)->first();
                $instrument4Complete = $this->isInstrument4Complete($identity->id);
                $instrument5 = PerizinanInstrument5::where('identity_id', $identity->id)->first();
                $instrument5Complete = $this->isInstrument5Complete($identity->id);
                $instrument6 = PerizinanInstrument6::where('identity_id', $identity->id)->first();
                $instrument6Complete = $this->isInstrument6Complete($identity->id);
                $kelengkapanComplete = $instrument6Complete && $this->isKelengkapanComplete($identity);
            }

            $kelengkapanValidasiStatus = '—';
            $kelengkapanDokumenActionLabel = null;
            if ($identity) {
                if (!$instrument6Complete) {
                    $kelengkapanValidasiStatus = 'Instrumen 7 belum selesai';
                } elseif ($identity->kabkota_kel_status === 'perlu_perbaikan') {
                    $kelengkapanValidasiStatus = 'Perlu perbaikan dokumen';
                    $kelengkapanDokumenActionLabel = 'Upload ulang dokumen perbaikan';
                } elseif ($identity->kabkota_kel_status === 'menunggu_validasi_ulang') {
                    $kelengkapanValidasiStatus = 'Menunggu pemeriksaan ulang Kab/Kota';
                    $kelengkapanDokumenActionLabel = 'Kelola unggahan';
                } elseif (!$kelengkapanComplete) {
                    $kelengkapanValidasiStatus = 'Menunggu unggahan lengkap';
                } elseif ($identity->kabkota_kel_status === 'lengkap' && $this->isKabKelDocAllOk($identity)) {
                    $kelengkapanValidasiStatus = 'Lengkap — sudah divalidasi Kab/Kota';
                } elseif ($this->isKabKelDocAllOk($identity)) {
                    $kelengkapanValidasiStatus = 'Lengkap — sudah divalidasi Kab/Kota';
                } else {
                    $kelengkapanValidasiStatus = 'Menunggu validasi Kab/Kota';
                }
            }

            $canOpenInstrumenBangunan = $identity && $this->isInstrument1OrganisasiLokasiComplete($identity->id);
            $canOpenInstrumenPrasarana = $identity && $this->isInstrument2BangunanComplete($identity->id);
            $canOpenInstrumenObat = $identity && $this->isInstrument4Complete($identity->id);
            $canOpenInstrumenSdm = $identity && $this->isInstrument5Complete($identity->id);
            $canOpenKelengkapanDokumen = $identity && $instrument6Complete;
            $prasaranaButirLengkap = $identity ? $this->prasaranaExpectedTotalTerisi($identity->id) : 66;

            // Auto detect late RTL uploads
            // Logika ini bertugas mendeteksi jika puskesmas terlambat mengunggah perbaikan RTL.
            // Sistem akan mengecek batas waktu (deadline) dari setiap RTL, dan jika waktu saat ini (time()) melebihi batas waktu 
            // namun file belum diunggah ($rtlUploads->count() === 0), maka sistem menandainya sebagai terlambat ($isLateAny = true).
            $lateRtlReminder = null;
            if ($identity && !empty($identity->prov_validation_data['ba_published_at'])) {
                $rtls = $identity->prov_validation_data['rtls'] ?? [];
                $uploads = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $identity->id)
                    ->get()
                    ->groupBy('rtl_index');
                
                $isLateAny = false;
                $lateDetails = [];
                foreach ($rtls as $idx => $rtl) {
                    $deadline = $rtl['date'] ?? null;
                    if ($deadline && strtotime($deadline) !== false) {
                        $deadlineTime = strtotime($deadline . ' 23:59:59');
                        $rtlUploads = $uploads->get($idx) ?? collect();
                        if (time() > $deadlineTime && $rtlUploads->count() === 0) {
                            $isLateAny = true;
                            $lateDetails[] = "RTL " . ($idx + 1) . " (Batas waktu: " . \Carbon\Carbon::parse($deadline)->translatedFormat('d F Y') . ")";
                        }
                    }
                }

                if ($isLateAny) {
                    $lateRtlReminder = 'Pengingat Sistem: Segera lengkapi bukti perbaikan RTL yang telah melewati batas waktu: ' . implode(', ', $lateDetails) . '.';
                } else {
                    $reminderData = $identity->prov_validation_data['rtl_reminder'] ?? null;
                    if ($reminderData) {
                        $lateRtlReminder = $reminderData['message'] ?? null;
                    }
                }
            }

            return view('admin.dinkes.main.perizinan.index-puskesmas',
                compact(
                    'title',
                    'year',
                    'identity',
                    'instrument1',
                    'instrument2',
                    'instrument3',
                    'instrument4',
                    'instrument5',
                    'instrument6',
                    'instrument4Complete',
                    'instrument5Complete',
                    'instrument6Complete',
                    'kelengkapanComplete',
                    'canOpenInstrumenBangunan',
                    'canOpenInstrumenPrasarana',
                    'canOpenInstrumenObat',
                    'canOpenInstrumenSdm',
                    'canOpenKelengkapanDokumen',
                    'prasaranaButirLengkap',
                    'kelengkapanValidasiStatus',
                    'kelengkapanDokumenActionLabel',
                    'lateRtlReminder'
                ));
        }

        if (Auth::user()->hasRole('Kabupaten')) {
            return $this->kabIndex($request);
        }

        if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('PTSP')) {
            return $this->provSuratPermohonanIndex($request);
        }

        $search = $request->get('search');
        $data = Assessment::query();
        if (!Auth::user()->hasPermissionTo('assessment-admin')) {
            if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                $data = $data->join('admins', 'assessments.user_id', 'admins.id')->select('assessments.*',
                    'admins.region_id');
                $data = $data->where('admins.region_id', Auth::user()->region_id);
            } else {
                $data = $data->where('user_id', Auth::user()->id);
            }
        }
        $data = $data->where(function ($query) use ($search) {
            $query->Orwhere('assessments.id', 'like', '%'.$search.'%')
                ->OrwhereHas('admins', function ($query) use ($search) {
                    return $query->where('name', 'like', '%'.$search.'%');
                });
        });
        $data = $data->with('admins', 'subAssessment')->latest()->paginate(10)->withPath('?search='.$search);
        // dd($data);
        return view('admin.dinkes.main.perizinan.index', compact('data', 'title'));
    }

    public function storeIdentity(Request $request)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $year = (int) Carbon::now()->format('Y');

        $validator = Validator::make($request->all(), [
            'nama_pengisi' => 'required|string|max:255',
            'no_hp_pengisi' => 'nullable|string|max:50',
            'tanggal_pengisian' => 'required|date',
            'nama_puskesmas' => 'required|string|max:255',
            'nomor_registrasi' => 'nullable|string|max:100',
            'tanggal_pendirian' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten_kota' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'telepon_puskesmas' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'is_terakreditasi' => 'required|in:1,0',
            'tanggal_akreditasi' => 'required_if:is_terakreditasi,1|nullable|date',
            'tanggal_berakhir_akreditasi' => 'required_if:is_terakreditasi,1|nullable|date|after_or_equal:tanggal_akreditasi',
            'strata_akreditasi' => 'required_if:is_terakreditasi,1|nullable|in:Dasar,Madya,Utama,Paripurna',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $identity = PerizinanIdentity::updateOrCreate(
            [
                'admin_id' => Auth::user()->id,
                'year' => $year,
            ],
            [
                'nama_pengisi' => $request->nama_pengisi,
                'no_hp_pengisi' => $request->no_hp_pengisi,
                'tanggal_pengisian' => $request->tanggal_pengisian,
                'nama_puskesmas' => $request->nama_puskesmas,
                'nomor_registrasi' => $request->nomor_registrasi,
                'tanggal_pendirian' => $request->tanggal_pendirian,
                'alamat' => $request->alamat,
                'kecamatan' => $request->kecamatan,
                'kabupaten_kota' => $request->kabupaten_kota,
                'provinsi' => $request->provinsi,
                'telepon_puskesmas' => $request->telepon_puskesmas,
                'email' => $request->email,
                'website' => $request->website,
                'is_terakreditasi' => (int) $request->is_terakreditasi,
                'tanggal_akreditasi' => ((int) $request->is_terakreditasi === 1) ? $request->tanggal_akreditasi : null,
                'tanggal_berakhir_akreditasi' => ((int) $request->is_terakreditasi === 1) ? $request->tanggal_berakhir_akreditasi : null,
                'strata_akreditasi' => ((int) $request->is_terakreditasi === 1) ? $request->strata_akreditasi : null,
            ]
        );

        alert()->success('Success', 'Identitas berhasil disimpan');
        return redirect()->route('admin.main.perizinan.identity.edit');
    }

    public function editIdentity()
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title;
        $year = (int) Carbon::now()->format('Y');

        $identity = PerizinanIdentity::where('admin_id', Auth::user()->id)
            ->where('year', $year)
            ->first();

        // If no identity yet, show blank form so they can fill for the first time
        // If identity exists, show the edit form pre-filled

        return view('admin.dinkes.main.perizinan.identity-form', compact('title', 'year', 'identity'));
    }

    public function selfAssessment($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $instrument2 = PerizinanInstrument2::where('identity_id', $identity->id)->first();
        $canLanjutKeBangunan = $this->isInstrument1OrganisasiLokasiComplete($identity->id);
        $organisasiLokasiJumpLinks = ($instrument1 && !$canLanjutKeBangunan) ? $this->getInstrument1OrganisasiLokasiJumpLinks($identity->id) : [];

        return view('admin.dinkes.main.perizinan.self-assessment', compact('title', 'identity', 'instrument1', 'instrument2', 'canLanjutKeBangunan', 'organisasiLokasiJumpLinks'));
    }

    public function selfAssessmentInstrument2($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument1OrganisasiLokasiComplete($identity->id)) {
            alert()->error(
                'Lengkapi Instrumen 2 — Organisasi dan Lokasi (termasuk semua butir III.B) sebelum mengisi Bangunan Puskesmas.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment', $identity->id);
        }

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $instrument2 = PerizinanInstrument2::where('identity_id', $identity->id)->first();

        $instrument2BangunanComplete = $this->isInstrument2BangunanComplete($identity->id);
        $bangunanJumpLinks = [];
        if ($instrument2 && !$instrument2BangunanComplete) {
            $bangunanJumpLinks = $this->getBangunanMissingJumpLinks($identity->id);
        }

        return view('admin.dinkes.main.perizinan.self-assessment-instrumen2', compact('title', 'identity', 'instrument1', 'instrument2', 'bangunanJumpLinks'));
    }

    public function selfAssessmentInstrument3($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument2BangunanComplete($identity->id)) {
            alert()->error(
                'Lengkapi Instrumen 3 — Bangunan Puskesmas sebelum mengisi Prasarana.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen2.view', $identity->id);
        }

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();

        $instrument3 = PerizinanInstrument3::where('identity_id', $identity->id)->first();

        $lainnyaColumnsReady = Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')
            && Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya');

        $canLanjutKePeralatan = $this->isInstrument3PrasaranaComplete($identity->id);
        $prasaranaButirLengkap = $this->prasaranaExpectedTotalTerisi($identity->id);
        $prasaranaNomorBelumTerisi = $instrument3
            ? $this->getPrasaranaMissingButirNos($instrument3)
            : [];

        // KODE PENTING: Fitur ini digunakan untuk membuat penomoran dinamis (Jump Links) 
        // pada instrumen self assessment. Kode akan melewati nomor pertanyaan yang tidak relevan (seperti 16, 19, 29) 
        // berdasarkan kategori puskesmas (misalnya bukan rawat inap) agar nomor urut di UI tetap berurutan dan sesuai.
        $prasaranaJumpLinks = [];
        if ($instrument3 && !$canLanjutKePeralatan && !empty($prasaranaNomorBelumTerisi)) {
            $isRawatInap = $this->isPuskesmasRawatInapByIdentityId($identity->id);
            foreach ($prasaranaNomorBelumTerisi as $no) {
                $visualNo = 0;
                for ($i = 1; $i <= $no; $i++) {
                    if ($i === 16) continue;
                    if (!$isRawatInap && ($i === 19 || $i === 29)) continue;
                    $visualNo++;
                }
                $prasaranaJumpLinks[] = [
                    'href' => '#prasarana-q-'.(int) $no,
                    'label' => (string) $visualNo,
                ];
            }
        }

        return view('admin.dinkes.main.perizinan.self-assessment-instrumen3', compact('title', 'identity', 'instrument1', 'instrument3', 'lainnyaColumnsReady', 'canLanjutKePeralatan', 'prasaranaButirLengkap', 'prasaranaNomorBelumTerisi', 'prasaranaJumpLinks'));
    }

    public function storeInstrument3(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument2BangunanComplete($identity->id)) {
            alert()->error('Lengkapi Instrumen 3 — Bangunan Puskesmas terlebih dahulu.', 'Opps!');

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen2.view', $identity->id);
        }

        $rules = [];

        // Validasi prasarana_q* yang biner (Ya=1, Tidak=0).
        // Catatan: q16 tidak dipakai di form resmi; q20 (sumber air multi); q31–q34 dari field listrik.
        for ($i = 1; $i <= 67; $i++) {
            if (in_array($i, [16, 20, 31, 32, 33, 34], true)) {
                continue;
            }
            $rules['prasarana_q'.$i] = 'nullable|integer|in:0,1';
        }

        // Sumber air bersih (no. 20): satu pilihan (radio) + teks jika "Lainnya"
        $rules['sumber_air_bersih'] = 'nullable|integer|in:1,2,3';
        $rules['sumber_air_bersih_lainnya'] = 'nullable|string|max:500';
        $rules['sumber_listrik_utama'] = 'nullable|integer|in:1,2,3,4,5,6';
        $rules['sumber_listrik_utama_lainnya'] = 'nullable|string|max:500';
        $rules['kekuatan_daya_pln'] = 'nullable|integer|min:0';
        $rules['sumber_listrik_cadangan'] = 'nullable|integer|in:1,2';
        $rules['kekuatan_daya_cadangan'] = 'nullable|integer|min:0';

        $rules['prasarana_mobil_jenazah_jumlah'] = 'nullable|integer|min:1';
        $rules['prasarana_roda2_jumlah'] = 'nullable|integer|min:1';

        $existingInstrument3 = PerizinanInstrument3::where('identity_id', $identity->id)->first();

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $existingInstrument3) {
            $input = $request->all();
            $airPilih = array_key_exists('sumber_air_bersih', $input)
                ? $input['sumber_air_bersih']
                : ($existingInstrument3 ? $existingInstrument3->prasarana_sumber_air_bersih : null);
            if ((int) $airPilih === 3) {
                $airLain = array_key_exists('sumber_air_bersih_lainnya', $input)
                    ? trim((string) $request->input('sumber_air_bersih_lainnya', ''))
                    : trim((string) ($existingInstrument3 && $existingInstrument3->prasarana_sumber_air_lainnya ? $existingInstrument3->prasarana_sumber_air_lainnya : ''));
                if ($airLain === '') {
                    $validator->errors()->add(
                        'sumber_air_bersih_lainnya',
                        'Isi keterangan untuk pilihan Lainnya.'
                    );
                }
            }
            $utama = array_key_exists('sumber_listrik_utama', $input)
                ? $input['sumber_listrik_utama']
                : ($existingInstrument3 ? $existingInstrument3->prasarana_sumber_listrik_utama : null);
            if ((int) $utama === 6) {
                $listrikLain = array_key_exists('sumber_listrik_utama_lainnya', $input)
                    ? trim((string) $request->input('sumber_listrik_utama_lainnya', ''))
                    : trim((string) ($existingInstrument3 && $existingInstrument3->prasarana_sumber_listrik_utama_lainnya ? $existingInstrument3->prasarana_sumber_listrik_utama_lainnya : ''));
                if ($listrikLain === '') {
                    $validator->errors()->add(
                        'sumber_listrik_utama_lainnya',
                        'Isi keterangan untuk pilihan Lainnya (sumber listrik utama).'
                    );
                }
            }
        });

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        /*
         * Agregat Instrumen 3: satu butir penilaian = maksimal 1 poin (memenuhi).
         * - Ya/Tidak, Ada/Tidak, Sesuai/Tidak sesuai: 1 atau 0.
         * - Multi-pilihan (sumber air, sumber listrik utama, cadangan Generator vs UPS): 1 jika
         *   jawaban lengkap (termasuk teks Lainnya bila wajib); opsi sah tidak dibedakan bobotnya.
         * - Isian angka (VA): jika relevan (PLN / generator cadangan), memenuhi = nilai numerik > 0;
         *   0 atau kosong = tidak memenuhi (0). Jika tidak relevan (bukan PLN / UPS cadangan),
         *   butir terkait = 1 tanpa mengisi angka.
         */
        $q = $this->mergePrasaranaQScoresFromRequest($existingInstrument3, $request);

        $isRawatInap = $this->isPuskesmasRawatInapByIdentityId($identity->id);
        if (!$isRawatInap) {
            $q[19] = null;
            $q[29] = null;
        }

        $totalYa = 0;
        $totalTerisi = 0;
        for ($i = 1; $i <= 67; $i++) {
            $value = $q[$i];
            if ($value !== null && $value !== '') {
                $totalTerisi++;
            }
            $totalYa += (int) $value;
        }

        $persentase = $totalTerisi > 0 ? round(($totalYa / $totalTerisi) * 100, 2) : 0;

        // Parameter prasarana (sama seperti instrumen sebelumnya)
        if ($persentase >= 80) {
            $skor = 10;
        } elseif ($persentase >= 60) {
            $skor = 5;
        } else {
            $skor = 0;
        }

        $input = $request->all();
        $sumberAirPilih = array_key_exists('sumber_air_bersih', $input)
            ? ($input['sumber_air_bersih'] !== '' && $input['sumber_air_bersih'] !== null ? (int) $input['sumber_air_bersih'] : null)
            : ($existingInstrument3 ? $existingInstrument3->prasarana_sumber_air_bersih : null);

        $sumberAirLainnyaTrim = array_key_exists('sumber_air_bersih_lainnya', $input)
            ? trim((string) $request->input('sumber_air_bersih_lainnya', ''))
            : trim((string) ($existingInstrument3 && $existingInstrument3->prasarana_sumber_air_lainnya ? $existingInstrument3->prasarana_sumber_air_lainnya : ''));

        $listrikLainnyaTrim = array_key_exists('sumber_listrik_utama_lainnya', $input)
            ? trim((string) $request->input('sumber_listrik_utama_lainnya', ''))
            : trim((string) ($existingInstrument3 && $existingInstrument3->prasarana_sumber_listrik_utama_lainnya ? $existingInstrument3->prasarana_sumber_listrik_utama_lainnya : ''));

        $data = [
            'identity_id' => $identity->id,
            'prasarana_total_ya' => $totalYa,
            'prasarana_total_terisi' => $totalTerisi,
            'prasarana_persentase' => $persentase,
            'prasarana_skor' => $skor,

            'prasarana_sumber_air_lainnya' => $sumberAirLainnyaTrim !== '' ? $sumberAirLainnyaTrim : null,
            'prasarana_sumber_air_bersih' => $sumberAirPilih,
            'prasarana_sumber_listrik_utama' => array_key_exists('sumber_listrik_utama', $input)
                ? $request->input('sumber_listrik_utama')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_sumber_listrik_utama : null),
            'prasarana_sumber_listrik_utama_lainnya' => $listrikLainnyaTrim !== '' ? $listrikLainnyaTrim : null,
            'prasarana_kekuatan_daya_pln' => array_key_exists('kekuatan_daya_pln', $input)
                ? $request->input('kekuatan_daya_pln')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_kekuatan_daya_pln : null),
            'prasarana_sumber_listrik_cadangan' => array_key_exists('sumber_listrik_cadangan', $input)
                ? $request->input('sumber_listrik_cadangan')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_sumber_listrik_cadangan : null),
            'prasarana_kekuatan_daya_cadangan' => array_key_exists('kekuatan_daya_cadangan', $input)
                ? $request->input('kekuatan_daya_cadangan')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_kekuatan_daya_cadangan : null),
        ];

        // Jumlah hanya disimpan jika q-nya (Ada) = 1
        if ((int) ($q[63] ?? 0) === 1) {
            $data['prasarana_mobil_jenazah_jumlah'] = array_key_exists('prasarana_mobil_jenazah_jumlah', $input)
                ? $request->input('prasarana_mobil_jenazah_jumlah')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_mobil_jenazah_jumlah : null);
        } else {
            $data['prasarana_mobil_jenazah_jumlah'] = null;
        }
        if ((int) ($q[64] ?? 0) === 1) {
            $data['prasarana_roda2_jumlah'] = array_key_exists('prasarana_roda2_jumlah', $input)
                ? $request->input('prasarana_roda2_jumlah')
                : ($existingInstrument3 ? $existingInstrument3->prasarana_roda2_jumlah : null);
        } else {
            $data['prasarana_roda2_jumlah'] = null;
        }

        for ($i = 1; $i <= 67; $i++) {
            $data['prasarana_q'.$i] = $q[$i];
        }

        // Kolom teks "Lainnya" dari migrasi 2026_04_16 / 2026_04_17 — jika belum di-migrate, jangan kirim ke SQL
        if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')) {
            unset($data['prasarana_sumber_air_lainnya']);
        }
        if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya')) {
            unset($data['prasarana_sumber_listrik_utama_lainnya']);
        }

        PerizinanInstrument3::updateOrCreate(
            ['identity_id' => $identity->id],
            $data
        );

        alert()->success(
            'Success',
            'Instrumen 3 (Prasarana Puskesmas) berhasil disimpan. Jawaban tersimpan bertahap — Anda bisa melanjutkan pengisian lain waktu.'
        );

        $redirect = redirect()->back();
        if (!Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_air_lainnya')
            || !Schema::hasColumn('perizinan_instrument3s', 'prasarana_sumber_listrik_utama_lainnya')) {
            // Kolom teks belum ada di DB — isian Lainnya tidak tersimpan; pertahankan di form lewat old()
            $redirect->withInput();
        }

        return $redirect;
    }

    public function selfAssessmentInstrument4($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $instrument4 = PerizinanInstrument4::where('identity_id', $identity->id)->first();

        $answersMap = [];

        if ($instrument4) {
            $attrs = $instrument4->getAttributes();
            foreach ($attrs as $key => $val) {
                if ($val === null) {
                    continue;
                }
                if (strpos($key, 'peralatan_q') === 0) {
                    $no = (int) substr($key, strlen('peralatan_q'));
                    if ($no > 0) {
                        $answersMap[$no] = (int) $val;
                    }
                }
            }
        }

        $rows = PerizinanInstrument4Answer::where('identity_id', $identity->id)->get(['question_no', 'value']);
        foreach ($rows as $row) {
            if ($row->value === null) {
                continue;
            }
            $answersMap[(int) $row->question_no] = (int) $row->value;
        }

        $instrument4Complete = $this->isInstrument4Complete($identity->id);
        $hasSaved4 = $instrument4 || PerizinanInstrument4Answer::where('identity_id', $identity->id)->exists();
        $peralatanNomorBelumTerisi = ($hasSaved4 && !$instrument4Complete) ? $this->getInstrument4MissingQuestionNos($identity->id) : [];
        $peralatanJumpLinks = [];
        foreach ($peralatanNomorBelumTerisi as $no) {
            $peralatanJumpLinks[] = [
                'href' => '#peralatan-q-'.(int) $no,
                'label' => (string) (int) $no,
            ];
        }

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();

        return view('admin.dinkes.main.perizinan.self-assessment-instrumen4', compact('title', 'identity', 'instrument1', 'instrument4', 'answersMap', 'instrument4Complete', 'peralatanNomorBelumTerisi', 'peralatanJumpLinks'));
    }

    public function selfAssessmentInstrument5($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument4Complete($identity->id)) {
            alert()->error(
                'Lengkapi Instrumen 5 — Peralatan Puskesmas sebelum mengisi Obat.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen4.view', $identity->id);
        }

        $instrument5 = PerizinanInstrument5::where('identity_id', $identity->id)->first();
        $instrument5Complete = $this->isInstrument5Complete($identity->id);

        return view('admin.dinkes.main.perizinan.self-assessment-instrumen5', compact('title', 'identity', 'instrument5', 'instrument5Complete'));
    }

    public function storeInstrument5(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument4Complete($identity->id)) {
            alert()->error('Lengkapi Instrumen 5 — Peralatan Puskesmas terlebih dahulu.', 'Opps!');

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen4.view', $identity->id);
        }

        $validator = Validator::make($request->all(), [
            'obat_ketersediaan' => 'required|integer|in:1,2,3',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $pilih = (int) $request->input('obat_ketersediaan');

        // Skoring sesuai parameter gambar:
        // 1 (Seluruh obat) = 10; 2 (80%–<100%) = 5; 3 (<80%) = 0
        $skor = 0;
        if ($pilih === 1) {
            $skor = 10;
        } elseif ($pilih === 2) {
            $skor = 5;
        }

        PerizinanInstrument5::updateOrCreate(
            ['identity_id' => $identity->id],
            [
                'identity_id' => $identity->id,
                'obat_ketersediaan' => $pilih,
                'obat_skor' => $skor,
            ]
        );

        alert()->success('Success', 'Instrumen Obat berhasil disimpan.');

        return redirect()->back();
    }

    public function selfAssessmentInstrument6($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $title = $this->title.' - Self Assessment';
        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument5Complete($identity->id)) {
            alert()->error(
                'Lengkapi Instrumen 6 — Obat Puskesmas sebelum mengisi Sumber Daya Manusia.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen5.view', $identity->id);
        }

        $instrument6 = PerizinanInstrument6::where('identity_id', $identity->id)->first();
        $instrument6Complete = $this->isInstrument6Complete($identity->id);

        return view('admin.dinkes.main.perizinan.self-assessment-instrumen6', compact('title', 'identity', 'instrument6', 'instrument6Complete'));
    }

    public function storeInstrument6(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument5Complete($identity->id)) {
            alert()->error('Lengkapi Instrumen 6 — Obat Puskesmas terlebih dahulu.', 'Opps!');

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen5.view', $identity->id);
        }

        $tenagaNormalized = $this->normalizeInstrument6TenagaMatrix($request->input('tenaga'));
        $request->merge(['tenaga' => $tenagaNormalized]);

        $tenagaRules = [];
        foreach ($this->instrument6TenagaRowKeys() as $rk) {
            foreach ($this->instrument6TenagaColumns() as $ck) {
                $tenagaRules["tenaga.{$rk}.{$ck}"] = 'required|integer|min:0|max:99999';
            }
        }

        $validator = Validator::make($request->all(), array_merge([
            'sdm_kepala_jenis' => 'required|integer|in:1,2,3,4',
            'sdm_kepala_lainnya' => 'nullable|string|max:500',
            'sdm_pelatihan_manajemen' => 'required|integer|in:0,1',
            'sdm_update_aplikasi' => 'required|integer|in:0,1',
        ], $tenagaRules));
        $validator->after(function ($validator) use ($request) {
            if ((int) $request->input('sdm_kepala_jenis') === 4) {
                $t = trim((string) $request->input('sdm_kepala_lainnya', ''));
                if ($t === '') {
                    $validator->errors()->add('sdm_kepala_lainnya', 'Isi keterangan untuk pilihan Lain-lain.');
                }
            }
        });

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $jenis = (int) $request->input('sdm_kepala_jenis');
        $lainnya = trim((string) $request->input('sdm_kepala_lainnya', ''));
        $pel = (int) $request->input('sdm_pelatihan_manajemen');
        $upd = (int) $request->input('sdm_update_aplikasi');
        $tenagaMatrix = $request->input('tenaga');

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $sdmAgg = $this->computeInstrument6SdmMatrixScore($tenagaMatrix, $instrument1);

        PerizinanInstrument6::updateOrCreate(
            ['identity_id' => $identity->id],
            [
                'identity_id' => $identity->id,
                'sdm_kepala_jenis' => $jenis,
                'sdm_kepala_lainnya' => $jenis === 4 ? $lainnya : null,
                'sdm_pelatihan_manajemen' => $pel,
                'sdm_update_aplikasi' => $upd,
                'sdm_tenaga_matrix' => $tenagaMatrix,
                'sdm_total_ya' => $sdmAgg['total_fulfilled'],
                'sdm_total_terisi' => $sdmAgg['total_types'],
                'sdm_persentase' => $sdmAgg['persentase'],
                'sdm_skor' => $sdmAgg['skor'],
            ]
        );

        alert()->success('Success', 'Instrumen Sumber Daya Manusia berhasil disimpan.');

        return redirect()->back();
    }

    public function kelengkapanDokumenView($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument6Complete($identity->id)) {
            alert()->error(
                'Selesaikan Instrumen 7 — Sumber Daya Manusia terlebih dahulu.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen6.view', $identity->id);
        }

        $title = $this->title.' - Dokumen Kelengkapan';
        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        $docSlots = $this->kelengkapanBuildDocSlots($identity, $record);
        $kelengkapanComplete = $this->isKelengkapanComplete($identity);
        $isPerpanjangan = (int) $identity->is_terakreditasi === 1;
        $kabKembalikanCatatan = $identity->kabkota_kel_status === 'perlu_perbaikan'
            ? $identity->kabkota_kel_catatan
            : null;
        $kembalikanDocNums = $kabKembalikanCatatan
            ? $this->kabKelParseDokumenNumsFromCatatan($kabKembalikanCatatan)
            : [];
        [$kabKembalikanCatatanPrefix, $kabKembalikanCatatanPesan] = $kabKembalikanCatatan
            ? $this->kabKelSplitCatatanPrefixDanPesan($kabKembalikanCatatan)
            : ['', ''];

        return view(
            'admin.dinkes.main.perizinan.kelengkapan-dokumen',
            compact(
                'title',
                'identity',
                'record',
                'docSlots',
                'kelengkapanComplete',
                'isPerpanjangan',
                'kabKembalikanCatatan',
                'kembalikanDocNums',
                'kabKembalikanCatatanPrefix',
                'kabKembalikanCatatanPesan'
            )
        );
    }

    public function kelengkapanDokumenStore(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument6Complete($identity->id)) {
            alert()->error(
                'Selesaikan Instrumen 7 — Sumber Daya Manusia terlebih dahulu.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen6.view', $identity->id);
        }

        $record = PerizinanKelengkapanDocument::firstOrNew(['identity_id' => $identity->id]);

        $rules = [];
        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if (!$this->kelengkapanDocApplies($num, $identity)) {
                continue;
            }
            $field = 'doc_'.$num;
            $col = $def['column'];
            $hasExisting = $record->exists && !empty($record->{$col});
            $rules[$field] = $hasExisting
                ? 'nullable|file|mimes:pdf,jpg,jpeg,png|max:15360'
                : 'required|file|mimes:pdf,jpg,jpeg,png|max:15360';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali berkas yang diunggah', 'Opps!');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $meta = is_array($record->original_filenames) ? $record->original_filenames : [];

        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if (!$this->kelengkapanDocApplies($num, $identity)) {
                continue;
            }
            $field = 'doc_'.$num;
            $col = $def['column'];
            if (!$request->hasFile($field)) {
                continue;
            }
            $file = $request->file($field);
            if (! $file->isValid()) {
                alert()->error('Berkas tidak valid, coba unggah ulang.', 'Opps!');

                return redirect()->back()->withInput();
            }
            $prev = $record->{$col};
            if ($prev && Storage::disk('local')->exists($prev)) {
                Storage::disk('local')->delete($prev);
            }
            $stored = $file->store('document/perizinan/'.$identity->id, 'local');
            $record->{$col} = $stored;
            $meta[(string) $num] = $file->getClientOriginalName();
        }

        $record->original_filenames = $meta;
        $record->identity_id = $identity->id;
        $record->save();

        $anyNewUpload = false;
        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if (!$this->kelengkapanDocApplies($num, $identity)) {
                continue;
            }
            $field = 'doc_'.$num;
            if ($request->hasFile($field)) {
                $anyNewUpload = true;
                break;
            }
        }

        // Jika Surat Permohonan sudah disetujui Provinsi, jangan hapus path surat permohonan
        // ataupun mereset status agar Validasi Lapangan & RTL Provinsi tidak terkunci.
        $alreadyApprovedByProv = $identity->suratProvStatusEffective() === 'disetujui';

        if (!$alreadyApprovedByProv && $anyNewUpload && (
            $identity->kabkota_kel_status !== null
            || $identity->kabkota_kel_reviewed_at !== null
            || $identity->kabkota_surat_permohonan_path !== null
            || !empty($identity->kabkota_kel_doc_checklist)
        )) {
            $reuploadNums = [];
            foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
                if (!$this->kelengkapanDocApplies($num, $identity)) {
                    continue;
                }
                $field = 'doc_'.$num;
                if ($request->hasFile($field)) {
                    $reuploadNums[] = (int) $num;
                }
            }
            // Catatan pengembalian & jejak review Kab dipertahankan agar Kab masih bisa membacanya
            // saat memvalidasi ulang. Status khusus memberi sinyal di dashboard Kab/Kota.
            $identity->kabkota_kel_status = 'menunggu_validasi_ulang';
            $identity->kabkota_kel_last_reupload_doc_nums = $reuploadNums !== [] ? $reuploadNums : null;
            $identity->kabkota_surat_permohonan_path = null;
            $identity->kabkota_surat_permohonan_at = null;
            $existingChecklist = $this->kabKelDocValidatedMap($identity);
            $reuploadSet = array_flip($reuploadNums);
            $keptChecklist = [];
            foreach ($existingChecklist as $k => $v) {
                if (!isset($reuploadSet[(int) $k]) && ($v === 'ok' || $v === 'tidak')) {
                    $keptChecklist[(string) $k] = $v;
                }
            }
            $identity->kabkota_kel_doc_checklist = $keptChecklist !== [] ? $keptChecklist : null;
            $identity->save();
        }

        alert()->success('Success', 'Dokumen kelengkapan berhasil disimpan.');

        return redirect()->route('admin.main.perizinan.kelengkapan.view', $identity->id);
    }

    public function kelengkapanDokumenDownload($identityId, $docNum)
    {
        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        $this->authorizeKelengkapanDokumenAccess($identity);

        $num = (int) $docNum;
        if ($num < 1 || $num > 6 || !isset($this->kelengkapanDocDefinitions()[$num])) {
            abort(404);
        }
        if (!$this->kelengkapanDocApplies($num, $identity)) {
            abort(404);
        }

        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        if (!$record) {
            abort(404);
        }

        $def = $this->kelengkapanDocDefinitions()[$num];
        $col = $def['column'];
        $path = $record->{$col};
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $meta = is_array($record->original_filenames) ? $record->original_filenames : [];
        $dlName = $meta[(string) $num] ?? $meta[$num] ?? basename($path);

        return response()->download(storage_path('app/'.$path), $dlName, [
            'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Tampilkan berkas di browser (PDF/gambar) tanpa memaksa unduh.
     */
    public function kelengkapanDokumenInline($identityId, $docNum)
    {
        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        $this->authorizeKelengkapanDokumenAccess($identity);

        $num = (int) $docNum;
        if ($num < 1 || $num > 6 || !isset($this->kelengkapanDocDefinitions()[$num])) {
            abort(404);
        }
        if (!$this->kelengkapanDocApplies($num, $identity)) {
            abort(404);
        }

        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        if (!$record) {
            abort(404);
        }

        $def = $this->kelengkapanDocDefinitions()[$num];
        $col = $def['column'];
        $path = $record->{$col};
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $meta = is_array($record->original_filenames) ? $record->original_filenames : [];
        $dlName = $meta[(string) $num] ?? $meta[$num] ?? basename($path);
        $fullPath = storage_path('app/'.$path);
        $mime = $this->kelengkapanGuessMimeType($fullPath, (string) $dlName);

        return new BinaryFileResponse($fullPath, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ], true, 'inline');
    }

    public function kabIndex(Request $request)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }

        $title = $this->title.' — Wilayah Kab/Kota';
        $regionId = Auth::user()->region_id;
        $currentYear = (int) Carbon::now()->format('Y');
        $maxYear = $currentYear + 1;

        $identityYears = PerizinanIdentity::query()
            ->where('year', '>=', 2020)
            ->whereHas('admin', function ($q) use ($regionId) {
                $q->where('region_id', $regionId)
                    ->whereHas('roles', function ($r) {
                        $r->where('name', 'Puskesmas');
                    });
            })
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->all();

        if (!$request->has('year') && $identityYears !== []) {
            $year = (int) max($identityYears);
        } elseif ($request->has('year')) {
            $year = (int) $request->get('year');
        } else {
            $year = $currentYear;
        }

        if ($year < 2000 || $year > $maxYear) {
            $year = $currentYear;
        }

        $years = $identityYears;
        if ($years === []) {
            $years = [$currentYear];
        }
        if (!in_array($year, $years, true)) {
            $years[] = $year;
            $years = array_values(array_unique($years));
            rsort($years, SORT_NUMERIC);
        }

        $identities = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereHas('admin', function ($q) use ($regionId) {
                $q->where('region_id', $regionId)
                    ->whereHas('roles', function ($r) {
                        $r->where('name', 'Puskesmas');
                    });
            })
            ->with('admin')
            ->orderBy('nama_puskesmas')
            ->get();

        $identities = $identities->map(function (PerizinanIdentity $row) {
            $row->setAttribute(
                'kab_kelengkapan_lengkap_flag',
                $this->isInstrument6Complete($row->id) && $this->isKelengkapanComplete($row)
            );

            return $row;
        });

        $baIdentities = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereHas('admin', function ($q) use ($regionId) {
                $q->where('region_id', $regionId)
                    ->whereHas('roles', function ($r) {
                        $r->where('name', 'Puskesmas');
                    });
            })
            ->whereNotNull('prov_validation_data->rtls')
            ->with('admin')
            ->orderBy('nama_puskesmas')
            ->get();

        $pendingBaCount = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereHas('admin', function ($q) use ($regionId) {
                $q->where('region_id', $regionId)
                    ->whereHas('roles', function ($r) {
                        $r->where('name', 'Puskesmas');
                    });
            })
            ->whereNotNull('prov_validation_data->rtls')
            ->whereNull('prov_validation_data->ba_signatures->kabkota->approved_at')
            ->where(function($q) {
                $q->whereNull('prov_validation_data->ba_method')
                  ->orWhere('prov_validation_data->ba_method', '!=', 'manual');
            })
            ->count();

        $idsWithIdentity = PerizinanIdentity::query()
            ->where('year', $year)
            ->pluck('admin_id')
            ->all();

        $puskesmasTanpaIdentitas = Admins::query()
            ->where('region_id', $regionId)
            ->whereHas('roles', function ($r) {
                $r->where('name', 'Puskesmas');
            })
            ->when(count($idsWithIdentity) > 0, function ($q) use ($idsWithIdentity) {
                $q->whereNotIn('id', $idsWithIdentity);
            })
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name', 'email']);

        $suratDisetujuiNotif = $this->kabSuratDisetujuiBelumDibacaQuery($regionId, $year)->get();

        return view(
            'admin.dinkes.main.perizinan.kab-index',
            compact(
                'title',
                'year',
                'years',
                'identities',
                'baIdentities',
                'pendingBaCount',
                'puskesmasTanpaIdentitas',
                'suratDisetujuiNotif'
            )
        );
    }

    public function kabSuratProvNotifAck(Request $request)
    {
        if (! Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }

        $regionId = Auth::user()->region_id;
        $year = (int) $request->input('year', Carbon::now()->format('Y'));

        $this->kabSuratDisetujuiBelumDibacaQuery($regionId, $year)->update([
            'kabkota_surat_prov_notif_ack_at' => Carbon::now(),
        ]);

        alert()->success('Berhasil', 'Notifikasi persetujuan surat ditandai sudah dibaca.');

        return redirect()->route('admin.main.perizinan.index', ['year' => $year]);
    }

    public function provSuratPermohonanIndex(Request $request)
    {
        if (! (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('PTSP'))) {
            abort(403);
        }

        $title = 'Surat Permohonan Kab/Kota — Dinas Provinsi';
        $currentYear = (int) Carbon::now()->format('Y');
        $maxYear = $currentYear + 1;

        $years = PerizinanIdentity::query()
            ->whereNotNull('kabkota_surat_permohonan_path')
            ->where('year', '>=', 2020)
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->all();

        if ($years === []) {
            $years = [$currentYear];
        }

        if ($request->has('year')) {
            $year = (int) $request->get('year');
        } else {
            $year = (int) max($years);
        }
        if ($year < 2000 || $year > $maxYear) {
            $year = $currentYear;
        }

        $statusFilter = $request->get('status', 'semua');
        if (! in_array($statusFilter, ['semua', 'menunggu', 'disetujui'], true)) {
            $statusFilter = 'semua';
        }

        $q = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereNotNull('kabkota_surat_permohonan_path')
            ->with(['admin.region']);

        if (PerizinanIdentity::hasProvSuratStatusColumn()) {
            if ($statusFilter === 'menunggu') {
                $q->where(function ($w) {
                    $w->where('kabkota_surat_prov_status', 'menunggu')
                        ->orWhereNull('kabkota_surat_prov_status');
                });
            } elseif ($statusFilter === 'disetujui') {
                $q->where('kabkota_surat_prov_status', 'disetujui');
            }
        }

        $rows = $q->orderByDesc('kabkota_surat_permohonan_at')
            ->orderBy('nama_puskesmas')
            ->get();

        $menungguCount = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereNotNull('kabkota_surat_permohonan_path')
            ->when(PerizinanIdentity::hasProvSuratStatusColumn(), function ($w) {
                $w->where(function ($q) {
                    $q->where('kabkota_surat_prov_status', 'menunggu')
                        ->orWhereNull('kabkota_surat_prov_status');
                });
            })
            ->count();

        // Fetch all puskesmas for the validation table
        $valStatus = $request->get('val_status', 'semua');
        $valQuery = PerizinanIdentity::query()
            ->where('year', $year)
            ->with(['provValidations'])
            ->orderBy('nama_puskesmas');

        $validations = $valQuery->get();

        // Apply Status Filter in Collection if needed (since it's based on relationship count)
        if ($valStatus !== 'semua') {
            $validations = $validations->filter(function($v) use ($valStatus) {
                $count = $v->provValidations->count();
                if ($valStatus === 'belum') return $count === 0;
                if ($valStatus === 'proses') return $count > 0 && $count < 4;
                if ($valStatus === 'selesai') return $count >= 4;
                return true;
            });
        }

        // Only show to PTSP when RTL is filled out
        if (Auth::user()->hasRole('PTSP')) {
            $validations = $validations->filter(function($v) {
                return !empty($v->prov_validation_data['rtls']);
            });
        }

        $pendingMySignCount = 0;
        $pendingOthersSignCount = 0;
        $pendingPtspSignCount = 0;
        $firstPendingMySignId = null;
        $firstPendingPtspId = null;

        if (Auth::user()->hasRole('SuperAdmin')) {
            $pendingMySignQuery = PerizinanIdentity::query()
                ->where('year', $year)
                ->whereNotNull('prov_validation_data->rtls')
                ->whereNull('prov_validation_data->ba_signatures->provinsi->approved_at')
                ->where(function($q) {
                    $q->whereNull('prov_validation_data->ba_method')
                      ->orWhere('prov_validation_data->ba_method', '!=', 'manual');
                });
            $pendingMySignCount = $pendingMySignQuery->count();
            $firstPendingMySign = $pendingMySignQuery->first();
            $firstPendingMySignId = $firstPendingMySign ? $firstPendingMySign->id : null;

            $pendingOthersSignCount = PerizinanIdentity::query()
                ->where('year', $year)
                ->whereNotNull('prov_validation_data->rtls')
                ->whereNotNull('prov_validation_data->ba_signatures->provinsi->approved_at')
                ->where(function($q) {
                    $q->whereNull('prov_validation_data->ba_signatures->ptsp->approved_at')
                      ->orWhereNull('prov_validation_data->ba_signatures->kabkota->approved_at');
                })
                ->where(function($q) {
                    $q->whereNull('prov_validation_data->ba_method')
                      ->orWhere('prov_validation_data->ba_method', '!=', 'manual');
                })
                ->count();
        } elseif (Auth::user()->hasRole('PTSP')) {
            $pendingPtspQuery = PerizinanIdentity::query()
                ->where('year', $year)
                ->whereNotNull('prov_validation_data->rtls')
                ->whereNull('prov_validation_data->ba_signatures->ptsp->approved_at')
                ->where(function($q) {
                    $q->whereNull('prov_validation_data->ba_method')
                      ->orWhere('prov_validation_data->ba_method', '!=', 'manual');
                });
            $pendingPtspSignCount = $pendingPtspQuery->count();
            $firstPendingPtsp = $pendingPtspQuery->first();
            $firstPendingPtspId = $firstPendingPtsp ? $firstPendingPtsp->id : null;
        }

        return view(
            'admin.dinkes.main.perizinan.prov-surat-index',
            compact(
                'title', 
                'year', 
                'years', 
                'rows', 
                'statusFilter', 
                'menungguCount', 
                'validations',
                'pendingMySignCount',
                'pendingOthersSignCount',
                'pendingPtspSignCount',
                'firstPendingMySignId',
                'firstPendingPtspId'
            )
        );
    }

    public function provSuratPermohonanDetail($identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->with(['admin.region'])
            ->firstOrFail();

        if (empty($identity->kabkota_surat_permohonan_path)) {
            abort(404);
        }

        $title = 'Tinjauan surat permohonan — '.$identity->nama_puskesmas;
        $suratProvStatus = $identity->suratProvStatusEffective();

        return view(
            'admin.dinkes.main.perizinan.prov-surat-detail',
            compact('title', 'identity', 'suratProvStatus')
        );
    }

    public function provValidationIndex($identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->with(['admin.region', 'provValidations'])
            ->firstOrFail();

        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $title = 'Validasi Penilaian Lapangan — '.$identity->nama_puskesmas;

        return view('admin.dinkes.main.perizinan.prov-validation-list', compact('title', 'identity'));
    }


    public function provValidationView($identityId, $instrumenNo)
    {
        if (! Auth::user()->hasRole('SuperAdmin') && ! Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin.region'])->firstOrFail();
        if (Auth::user()->hasRole('Kabupaten') && !$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }
        
        if ($identity->suratProvStatusEffective() !== 'disetujui' && !Auth::user()->hasRole('Kabupaten')) {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $title = 'Validasi Lapangan - Instrumen '.$instrumenNo;
        
        $instrumenNo = (int) $instrumenNo;
        
        // Load Puskesmas Answer Data
        $puskesmasData = null;
        $puskesmasDataUmum = PerizinanInstrument1::where('identity_id', $identity->id)->first();

        if ($instrumenNo === 3) {
            $puskesmasData = PerizinanInstrument2::where('identity_id', $identity->id)->first();
        } elseif ($instrumenNo === 4) {
            $puskesmasData = PerizinanInstrument3::where('identity_id', $identity->id)->first();
        } elseif ($instrumenNo === 5) {
            $puskesmasData = PerizinanInstrument4::where('identity_id', $identity->id)->first();
            $puskesmasDataAnswers = PerizinanInstrument4Answer::where('identity_id', $identity->id)->get()->pluck('value', 'question_no');
            if ($puskesmasData) {
                $puskesmasData->answers_list = $puskesmasDataAnswers;
            }
        } elseif ($instrumenNo === 6) {
            $puskesmasData = PerizinanInstrument5::where('identity_id', $identity->id)->first();
        } elseif ($instrumenNo === 7) {
            $puskesmasData = PerizinanInstrument6::where('identity_id', $identity->id)->first();
        } elseif ($instrumenNo === 2) {
            $puskesmasData = $puskesmasDataUmum;
        } elseif ($instrumenNo === 1) {
            $puskesmasData = $identity;
        }

        $valRecord = PerizinanProvValidation::where('identity_id', $identity->id)
            ->where('instrumen_no', $instrumenNo)
            ->first();
            
        $currentVal = $valRecord ? $valRecord->validation_answers : [];

        // Determine rawat inap from Instrument1 (kategori_pelayanan === 2)
        $isRawatInap = $puskesmasDataUmum && (int) ($puskesmasDataUmum->kategori_pelayanan ?? 0) === 2;

        $isReadOnly = Auth::user()->hasRole('Kabupaten');

        return view('admin.dinkes.main.perizinan.prov-validation-instrument', 
            compact('title', 'identity', 'instrumenNo', 'puskesmasData', 'puskesmasDataUmum', 'currentVal', 'valRecord', 'isRawatInap', 'isReadOnly'));
    }

    private function computeValidationScore($instrumenNo, array $answers, $identityId = null)
    {
        $totalYa = 0;
        $totalTerisi = 0;
        $percentage = 0.0;

        if ($instrumenNo === 3 || $instrumenNo === 4) {
            $isRawatInap = $identityId ? $this->isPuskesmasRawatInapByIdentityId($identityId) : true;
            $evalAnswers = [];
            foreach ($answers as $k => $v) {
                if ($instrumenNo === 4 && in_array($k, [
                    'prasarana_sumber_air_bersih', 'prasarana_sumber_air_lainnya',
                    'prasarana_sumber_listrik_utama', 'prasarana_sumber_listrik_utama_lainnya',
                    'prasarana_kekuatan_daya_pln', 'prasarana_sumber_listrik_cadangan',
                    'prasarana_kekuatan_daya_cadangan', 'prasarana_q16'
                ], true)) {
                    continue;
                }
                if ($instrumenNo === 4 && !$isRawatInap && in_array($k, ['prasarana_q19', 'prasarana_q29'], true)) {
                    continue;
                }
                
                if ($v !== '' && $v !== null) {
                    $evalAnswers[$k] = (int)$v === 1 ? 1 : 0;
                }
            }

            if ($instrumenNo === 4) {
                if (isset($answers['prasarana_sumber_air_bersih']) && $answers['prasarana_sumber_air_bersih'] !== '') {
                    $evalAnswers['prasarana_q20'] = 1;
                }
                if (isset($answers['prasarana_sumber_listrik_utama']) && $answers['prasarana_sumber_listrik_utama'] !== '') {
                    $evalAnswers['prasarana_q31'] = 1;
                    if ((int)$answers['prasarana_sumber_listrik_utama'] === 1 && isset($answers['prasarana_kekuatan_daya_pln'])) {
                        $evalAnswers['prasarana_q32'] = $this->prasaranaVaMemenuhiFromValue($answers['prasarana_kekuatan_daya_pln']);
                    } else {
                        $evalAnswers['prasarana_q32'] = 1;
                    }
                }
                if (isset($answers['prasarana_sumber_listrik_cadangan']) && $answers['prasarana_sumber_listrik_cadangan'] !== '') {
                    $evalAnswers['prasarana_q33'] = 1;
                    if ((int)$answers['prasarana_sumber_listrik_cadangan'] === 1 && isset($answers['prasarana_kekuatan_daya_cadangan'])) {
                        $evalAnswers['prasarana_q34'] = $this->prasaranaVaMemenuhiFromValue($answers['prasarana_kekuatan_daya_cadangan']);
                    } else {
                        $evalAnswers['prasarana_q34'] = 1;
                    }
                }
            }

            foreach ($evalAnswers as $k => $val) {
                $totalTerisi++;
                if ($val === 1) {
                    $totalYa++;
                }
            }
            $percentage = $totalTerisi > 0 ? round(($totalYa / $totalTerisi) * 100, 2) : 0;
        } elseif ($instrumenNo === 5) {
            $isRawatInap = $identityId ? $this->isPuskesmasRawatInapByIdentityId($identityId) : true;
            $riOnly = $this->peralatanQuestionNosRawatInapOnly();
            $totalBobot = 0.0;
            foreach ($answers as $k => $v) {
                if ($v !== '' && $v !== null) {
                    $qNo = (int) substr($k, strlen('peralatan_q'));
                    if (!$isRawatInap && in_array($qNo, $riOnly, true)) {
                        continue;
                    }
                    if ($qNo === 1460 && (int) ($answers['peralatan_q1459'] ?? 0) !== 1) {
                        continue;
                    }
                    $totalTerisi++;
                    $provVal = (int)$v;

                    if ($qNo === 1460) {
                        if ($provVal === 1) {
                            $totalBobot += 1.0;
                        } elseif ($provVal === 2) {
                            $totalBobot += 0.75;
                        } elseif ($provVal === 3) {
                            $totalBobot += 0.5;
                        }
                    } else {
                        // Dua opsi: Ada (1) = 1, Tidak Ada (3) = 0; backward-compat value 2 dianggap Ada
                        if ($provVal === 1 || $provVal === 2) {
                            $totalBobot += 1.0;
                        }
                    }
                }
            }
            $percentage = $totalTerisi > 0 ? round(($totalBobot / $totalTerisi) * 100, 2) : 0;
            $totalYa = (int) round($totalBobot);
        } elseif ($instrumenNo === 6) {
            $vChoose = isset($answers['obat_ketersediaan']) && $answers['obat_ketersediaan'] !== '' ? (int)$answers['obat_ketersediaan'] : null;
            if ($vChoose !== null) {
                $totalTerisi = 1;
                if ($vChoose === 1) {
                    $percentage = 100.0;
                    $totalYa = 1;
                } elseif ($vChoose === 2) {
                    $percentage = 50.0;
                    $totalYa = 1;
                } else {
                    $percentage = 0.0;
                    $totalYa = 0;
                }
            }
        } else {
            foreach ($answers as $k => $v) {
                if ($v !== '' && $v !== null) {
                    $totalTerisi++;
                    if ((int)$v === 1) {
                        $totalYa++;
                    }
                }
            }
            $percentage = $totalTerisi > 0 ? round(($totalYa / $totalTerisi) * 100, 2) : 0;
        }

        return [
            'total_ya' => $totalYa,
            'total_terisi' => $totalTerisi,
            'percentage' => $percentage
        ];
    }

    public function provValidationStore(Request $request, $identityId, $instrumenNo)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        
        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $instrumenNo = (int) $instrumenNo;

        // Filter input only relevant to validation (excluding csrf)
        if ($request->has('validation_answers_json')) {
            $input = json_decode($request->input('validation_answers_json'), true) ?: [];
        } else {
            $input = $request->except(['_token']);
        }

        $input = array_filter($input, function($val) {
            return $val !== '' && $val !== null;
        });
        
        $score = $this->computeValidationScore($instrumenNo, $input, $identity->id);

        PerizinanProvValidation::updateOrCreate(
            ['identity_id' => $identity->id, 'instrumen_no' => $instrumenNo],
            [
                'validation_answers' => $input,
                'total_ya' => $score['total_ya'],
                'total_terisi' => $score['total_terisi'],
                'percentage' => $score['percentage'],
                'validated_by' => Auth::id(),
            ]
        );

        alert()->success('Berhasil', 'Data validasi Instrumen '.$instrumenNo.' berhasil disimpan.');

        return redirect()->route('admin.main.perizinan.prov.validate.index', $identity->id);
    }

    public function provValidationStoreAjax(Request $request, $identityId, $instrumenNo)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $identity = PerizinanIdentity::findOrFail($identityId);
        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            return response()->json(['error' => 'Permohonan belum disetujui.'], 400);
        }

        $instrumenNo = (int) $instrumenNo;
        $inputAnswers = $request->input('answers', []);
        $lastKnownUpdatedAt = $request->input('last_known_updated_at');
        $overwrite = $request->boolean('overwrite', false);

        $valRecord = PerizinanProvValidation::where('identity_id', $identity->id)
            ->where('instrumen_no', $instrumenNo)
            ->first();

        // Conflict check
        if ($valRecord && !$overwrite && $lastKnownUpdatedAt) {
            $dbUpdatedAt = $valRecord->updated_at->toIso8601String();
            if ($valRecord->updated_at->gt(\Carbon\Carbon::parse($lastKnownUpdatedAt)->addSecond())) {
                // Check if the actual answers differ
                $differs = false;
                $dbAnswers = $valRecord->validation_answers ?? [];
                foreach ($inputAnswers as $key => $val) {
                    if (isset($dbAnswers[$key]) && (int)$dbAnswers[$key] !== (int)$val) {
                        $differs = true;
                        break;
                    }
                }
                
                if ($differs) {
                    return response()->json([
                        'status' => 'conflict',
                        'db_updated_at' => $dbUpdatedAt,
                        'db_answers' => $dbAnswers,
                        'message' => 'Kelompok ini baru saja disimpan oleh rekan Anda beberapa saat lalu.'
                    ]);
                }
            }
        }

        // Merge answers and allow unsetting (cancelling / clearing)
        $existingAnswers = $valRecord ? ($valRecord->validation_answers ?? []) : [];
        $mergedAnswers = $existingAnswers;
        foreach ($inputAnswers as $key => $val) {
            if ($val === '' || $val === null) {
                unset($mergedAnswers[$key]);
            } else {
                $mergedAnswers[$key] = $val;
            }
        }

        // Recalculate
        $score = $this->computeValidationScore($instrumenNo, $mergedAnswers, $identity->id);

        $record = PerizinanProvValidation::updateOrCreate(
            ['identity_id' => $identity->id, 'instrumen_no' => $instrumenNo],
            [
                'validation_answers' => $mergedAnswers,
                'total_ya' => $score['total_ya'],
                'total_terisi' => $score['total_terisi'],
                'percentage' => $score['percentage'],
                'validated_by' => Auth::id(),
            ]
        );

        return response()->json([
            'status' => 'success',
            'percentage' => $score['percentage'],
            'total_ya' => $score['total_ya'],
            'total_terisi' => $score['total_terisi'],
            'updated_at' => $record->updated_at->toIso8601String(),
            'answers' => $mergedAnswers
        ]);
    }

    public function provValidationPoll($identityId, $instrumenNo)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $valRecord = PerizinanProvValidation::where('identity_id', $identityId)
            ->where('instrumen_no', (int)$instrumenNo)
            ->first();

        if (!$valRecord) {
            return response()->json([
                'updated_at' => null,
                'percentage' => 0.0,
                'answers' => []
            ]);
        }

        return response()->json([
            'updated_at' => $valRecord->updated_at->toIso8601String(),
            'percentage' => $valRecord->percentage,
            'total_ya' => $valRecord->total_ya,
            'total_terisi' => $valRecord->total_terisi,
            'answers' => $valRecord->validation_answers ?? []
        ]);
    }

    public function provValidationAssessorsStore(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $request->validate([
            'tanggal_pembinaan' => 'required|date',
            'prov_name_1' => 'required|string|max:255',
            'prov_phone_1' => 'required|string|max:20',
            'prov_jabatan_1' => 'required|string|max:255',
            'kab_name_1' => 'required|string|max:255',
            'kab_phone_1' => 'required|string|max:20',
            'kab_jabatan_1' => 'required|string|max:255',
            'ptsp_name_1' => 'required|string|max:255',
            'ptsp_phone_1' => 'required|string|max:20',
            'ptsp_jabatan_1' => 'required|string|max:255',
        ]);

        $identity = PerizinanIdentity::findOrFail($identityId);
        $data = $identity->prov_validation_data ?? [];

        // Save assessors and tanggal pembinaan
        $data['assessors'] = [
            'dinkes_prov' => [
                [
                    'name' => $request->input('prov_name_1'),
                    'phone' => $request->input('prov_phone_1'),
                    'jabatan' => $request->input('prov_jabatan_1')
                ],
                [
                    'name' => $request->input('prov_name_2'),
                    'phone' => $request->input('prov_phone_2'),
                    'jabatan' => $request->input('prov_jabatan_2')
                ],
                [
                    'name' => $request->input('prov_name_3'),
                    'phone' => $request->input('prov_phone_3'),
                    'jabatan' => $request->input('prov_jabatan_3')
                ],
                [
                    'name' => $request->input('prov_name_4'),
                    'phone' => $request->input('prov_phone_4'),
                    'jabatan' => $request->input('prov_jabatan_4')
                ],
            ],
            'dinkes_kab' => [
                [
                    'name' => $request->input('kab_name_1'),
                    'phone' => $request->input('kab_phone_1'),
                    'jabatan' => $request->input('kab_jabatan_1')
                ],
                [
                    'name' => $request->input('kab_name_2'),
                    'phone' => $request->input('kab_phone_2'),
                    'jabatan' => $request->input('kab_jabatan_2')
                ],
                [
                    'name' => $request->input('kab_name_3'),
                    'phone' => $request->input('kab_phone_3'),
                    'jabatan' => $request->input('kab_jabatan_3')
                ],
                [
                    'name' => $request->input('kab_name_4'),
                    'phone' => $request->input('kab_phone_4'),
                    'jabatan' => $request->input('kab_jabatan_4')
                ],
            ],
            'dpmptsp' => [
                [
                    'name' => $request->input('ptsp_name_1'),
                    'phone' => $request->input('ptsp_phone_1'),
                    'jabatan' => $request->input('ptsp_jabatan_1')
                ],
                [
                    'name' => $request->input('ptsp_name_2'),
                    'phone' => $request->input('ptsp_phone_2'),
                    'jabatan' => $request->input('ptsp_jabatan_2')
                ],
                [
                    'name' => $request->input('ptsp_name_3'),
                    'phone' => $request->input('ptsp_phone_3'),
                    'jabatan' => $request->input('ptsp_jabatan_3')
                ],
                [
                    'name' => $request->input('ptsp_name_4'),
                    'phone' => $request->input('ptsp_phone_4'),
                    'jabatan' => $request->input('ptsp_jabatan_4')
                ],
            ],
            'tanggal_pembinaan' => $request->input('tanggal_pembinaan'),
        ];

        $identity->prov_validation_data = $data;
        $identity->save();

        alert()->success('Berhasil', 'Tim Penilai Lapangan berhasil disimpan.');
        return redirect()->back();
    }
    public function provRtlView($identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin.region'])->firstOrFail();

        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $title = 'Rencana Tindak Lanjut — ' . $identity->nama_puskesmas;

        return view('admin.dinkes.main.perizinan.prov-rtl', compact('title', 'identity'));
    }

    public function provRtlStore(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
            }
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();

        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Permohonan tertulis belum disetujui.'], 422);
            }
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $rtls = $request->input('rtls', []);

        // Sanitize: remove empty rows
        $filteredRtls = [];
        foreach ($rtls as $rtl) {
            $action = isset($rtl['action']) ? trim((string) $rtl['action']) : '';
            if ($action !== '') {
                $filteredRtls[] = [
                    'action' => $action,
                    'date' => $rtl['date'] ?? '',
                ];
            }
        }

        $data = $identity->prov_validation_data ?? [];
        $data['rtls'] = $filteredRtls;

        $identity->prov_validation_data = $data;
        $identity->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'   => 'success',
                'message'  => 'Rencana Tindak Lanjut tersimpan otomatis.',
                'saved_at' => Carbon::now()->format('H:i:s'),
                'count'    => count($filteredRtls),
            ]);
        }

        alert()->success('Berhasil', 'Rencana Tindak Lanjut (RTL) berhasil disimpan.');

        return redirect()->route('admin.main.perizinan.index');
    }

    public static function calculateElementScore($instrumenNo, $percentage)
    {
        if ($percentage === null) return 0;
        
        switch ($instrumenNo) {
            case 3: // Bangunan
            case 4: // Prasarana
                if ($percentage >= 80) return 10;
                if ($percentage >= 60) return 5;
                return 0;
            case 5: // Peralatan
                if ($percentage >= 60) return 10;
                if ($percentage >= 50) return 5;
                return 0;
            case 6: // Obat
                if ($percentage >= 100) return 10;
                if ($percentage >= 50) return 5;
                return 0;
            case 7: // SDM
                if ($percentage > 75) return 10;
                if ($percentage >= 50) return 5;
                return 0;
            default:
                return 0;
        }
    }

    public function provBaPreviewView($identityId)
    {
        $user = Auth::user();
        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin.region', 'provValidations'])->firstOrFail();
        
        $isPuskesmasOwner = $user->hasRole('Puskesmas') && $identity->admin_id === $user->id;
        $published = !empty($identity->prov_validation_data['ba_published_at']);

        if (! ($user->hasRole('SuperAdmin') || $user->hasRole('PTSP') || $user->hasRole('Kabupaten') || ($isPuskesmasOwner && $published))) {
            abort(403);
        }

        if (! ($user->hasRole('Puskesmas')) && $identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        // Abort non-admin if RTL is not saved yet
        $hasRtl = !empty($identity->prov_validation_data['rtls']);
        if (!$hasRtl && !$user->hasRole('SuperAdmin')) {
            abort(403, 'Rencana Tindak Lanjut (RTL) belum diisi oleh Dinas Kesehatan Provinsi.');
        }

        // Failsafe: Ensure PTSP role and user exist
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'PTSP', 'guard_name' => 'admin']);
        $ptspUser = \App\Admins::where('email', 'ptsp@gmail.com')->first();
        if (!$ptspUser) {
            $ptspUser = \App\Admins::create([
                'name' => 'Petugas DPMPTSP Kabupaten/Kota',
                'email' => 'ptsp@gmail.com',
                'password' => bcrypt('password123'),
            ]);
            $ptspUser->assignRole('PTSP');
        }

        $title = 'Preview & Persetujuan Berita Acara — ' . $identity->nama_puskesmas;

        // Calculate Scores
        $scores = [];
        $puskesmasTotal = 0;
        $provinsiTotal = 0;

        $instrumentsConfig = [
            3 => ['name' => 'Pemenuhan standar bangunan Puskesmas'],
            4 => ['name' => 'Pemenuhan standar prasarana'],
            5 => ['name' => 'Pemenuhan standar peralatan Puskesmas'],
            6 => ['name' => 'Ketersediaan obat'],
            7 => ['name' => 'Pemenuhan Sumber Daya Manusia (SDM)'],
        ];

        foreach ($instrumentsConfig as $no => $cfg) {
            // Puskesmas Score
            $pPercent = null;
            if ($no === 3) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first())->bangunan_persentase;
            } elseif ($no === 4) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first())->prasarana_persentase;
            } elseif ($no === 5) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first())->peralatan_persentase;
            } elseif ($no === 6) {
                $instr5 = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
                $pPercent = $instr5 ? ($instr5->obat_ketersediaan == 1 ? 100.0 : ($instr5->obat_ketersediaan == 2 ? 50.0 : 0.0)) : null;
            } elseif ($no === 7) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first())->sdm_persentase;
            }

            // Prov Validation Score
            if ($no === 7) {
                $vPercent = $pPercent; // SDM is review-only
            } else {
                $vRecord = $identity->provValidations->where('instrumen_no', $no)->first();
                $vPercent = $vRecord ? $vRecord->percentage : null;
            }

            $pPoints = self::calculateElementScore($no, $pPercent);
            $vPoints = self::calculateElementScore($no, $vPercent);

            $puskesmasTotal += $pPoints;
            $provinsiTotal += $vPoints;

            $scores[$no] = [
                'name' => $cfg['name'],
                'puskesmas_percentage' => $pPercent,
                'puskesmas_points' => $pPoints,
                'provinsi_percentage' => $vPercent,
                'provinsi_points' => $vPoints,
            ];
        }

        // Determine final decision based on provinsiTotal
        $statusKesimpulan = 'Tidak Diberikan Izin';
        if ($provinsiTotal >= 45) {
            $statusKesimpulan = 'Izin Permanen';
        } elseif ($provinsiTotal >= 25) {
            $statusKesimpulan = 'Izin Sementara';
        }

        // Generate local network IP based QR URLs and Text info
        $qrUrls = [];
        $signatures = $identity->prov_validation_data['ba_signatures'] ?? [];
        foreach (['provinsi', 'ptsp', 'kabkota'] as $party) {
            if (!empty($signatures[$party]['approved_at'])) {
                $partyLabel = 'Dinas Kesehatan Provinsi';
                if ($party === 'ptsp') {
                    $partyLabel = 'DPMPTSP / PTSP';
                } elseif ($party === 'kabkota') {
                    $partyLabel = 'Dinas Kesehatan Kabupaten/Kota';
                }
                
                $url = route('admin.main.perizinan.prov.ba-verify', $signatures[$party]['token'] ?? '');
                $host = parse_url($url, PHP_URL_HOST);
                $isLocal = in_array($host, ['localhost', '127.0.0.1']) || (strpos($host, '192.168.') === 0) || (strpos($host, '10.') === 0) || (strpos($host, '172.') === 0);
                
                if ($isLocal) {
                    $localIp = gethostbyname(gethostname());
                    if ($localIp && strpos($localIp, '127.0.0.') !== 0) {
                        $port = parse_url($url, PHP_URL_PORT);
                        $portStr = $port ? ':' . $port : '';
                        $url = str_replace($host . $portStr, $localIp . $portStr, $url);
                    }
                }
                
                $dateStr = \Carbon\Carbon::parse($signatures[$party]['approved_at'])->translatedFormat('d F Y, H:i');
                
                if ($isLocal) {
                    $textVal = "BERITA ACARA - SAH & TERVERIFIKASI\n"
                             . "Penyetuju: " . ($signatures[$party]['name'] ?? '-') . " (" . $partyLabel . ")\n"
                             . "Instansi: " . ($signatures[$party]['instansi'] ?? '-') . "\n"
                             . "Tanggal: " . $dateStr . " WIB\n"
                             . "Puskesmas: " . $identity->nama_puskesmas;
                    $qrUrls[$party] = str_pad($textVal, 240, " ");
                    
                    if (!empty($signatures[$party]['name_2'])) {
                        $textVal2 = "BERITA ACARA - SAH & TERVERIFIKASI\n"
                                  . "Penyetuju: " . $signatures[$party]['name_2'] . " (" . $partyLabel . ")\n"
                                  . "Instansi: " . ($signatures[$party]['instansi_2'] ?? '-') . "\n"
                                  . "Tanggal: " . $dateStr . " WIB\n"
                                  . "Puskesmas: " . $identity->nama_puskesmas;
                        $qrUrls[$party . '_2'] = str_pad($textVal2, 240, " ");
                    }
                } else {
                    $qrUrls[$party] = $url;
                    if (!empty($signatures[$party]['name_2'])) {
                        $qrUrls[$party . '_2'] = $url;
                    }
                }
            } else {
                $qrUrls[$party] = null;
                $qrUrls[$party . '_2'] = null;
            }
        }

        $puskesmasDataUmum = \App\Dinkes\PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $puskesmasDataBangunan = \App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first();
        $puskesmasDataPrasarana = \App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first();
        
        $puskesmasDataPeralatan = \App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first();
        if ($puskesmasDataPeralatan) {
            $puskesmasDataPeralatanAnswers = \App\Dinkes\PerizinanInstrument4Answer::where('identity_id', $identity->id)->get()->pluck('value', 'question_no');
            $puskesmasDataPeralatan->answers_list = $puskesmasDataPeralatanAnswers;
        }
        
        $puskesmasDataObat = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
        $puskesmasDataSdm = \App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first();

        $valRecords = \App\Dinkes\PerizinanProvValidation::where('identity_id', $identity->id)->get()->keyBy('instrumen_no');

        $isRawatInap = $puskesmasDataUmum && (int) ($puskesmasDataUmum->kategori_pelayanan ?? 0) === 2;

        return view('admin.dinkes.main.perizinan.prov-ba-preview', compact(
            'title', 
            'identity', 
            'scores', 
            'puskesmasTotal', 
            'provinsiTotal', 
            'statusKesimpulan', 
            'qrUrls',
            'puskesmasDataUmum',
            'puskesmasDataBangunan',
            'puskesmasDataPrasarana',
            'puskesmasDataPeralatan',
            'puskesmasDataObat',
            'puskesmasDataSdm',
            'valRecords',
            'isRawatInap'
        ));
    }

    public function provBaManualView($identityId)
    {
        $user = Auth::user();
        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin.region', 'provValidations'])->firstOrFail();
        
        // Auto-initialize ba_method to manual if it's empty, since we are in the manual view
        $provValData = $identity->prov_validation_data ?? [];
        if (empty($provValData['ba_method'])) {
            $provValData['ba_method'] = 'manual';
            $identity->prov_validation_data = $provValData;
            $identity->save();
        }
        
        $isPuskesmasOwner = $user->hasRole('Puskesmas') && $identity->admin_id === $user->id;
        $published = !empty($identity->prov_validation_data['ba_published_at']);

        if (! ($user->hasRole('SuperAdmin') || $user->hasRole('PTSP') || $user->hasRole('Kabupaten') || ($isPuskesmasOwner && $published))) {
            abort(403);
        }

        if (! ($user->hasRole('Puskesmas')) && $identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $hasRtl = !empty($identity->prov_validation_data['rtls']);
        if (!$hasRtl && !$user->hasRole('SuperAdmin')) {
            abort(403, 'Rencana Tindak Lanjut (RTL) belum diisi oleh Dinas Kesehatan Provinsi.');
        }

        $title = 'Unggah & Tinjau Berita Acara Manual — ' . $identity->nama_puskesmas;

        // Calculate Scores
        $scores = [];
        $puskesmasTotal = 0;
        $provinsiTotal = 0;

        $instrumentsConfig = [
            3 => ['name' => 'Pemenuhan standar bangunan Puskesmas'],
            4 => ['name' => 'Pemenuhan standar prasarana'],
            5 => ['name' => 'Pemenuhan standar peralatan Puskesmas'],
            6 => ['name' => 'Ketersediaan obat'],
            7 => ['name' => 'Pemenuhan Sumber Daya Manusia (SDM)'],
        ];

        foreach ($instrumentsConfig as $no => $cfg) {
            // Puskesmas Score
            $pPercent = null;
            if ($no === 3) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first())->bangunan_persentase;
            } elseif ($no === 4) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first())->prasarana_persentase;
            } elseif ($no === 5) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first())->peralatan_persentase;
            } elseif ($no === 6) {
                $instr5 = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
                $pPercent = $instr5 ? ($instr5->obat_ketersediaan == 1 ? 100.0 : ($instr5->obat_ketersediaan == 2 ? 50.0 : 0.0)) : null;
            } elseif ($no === 7) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first())->sdm_persentase;
            }

            // Prov Validation Score
            if ($no === 7) {
                $vPercent = $pPercent; // SDM is review-only
            } else {
                $vRecord = $identity->provValidations->where('instrumen_no', $no)->first();
                $vPercent = $vRecord ? $vRecord->percentage : null;
            }

            $pPoints = self::calculateElementScore($no, $pPercent);
            $vPoints = self::calculateElementScore($no, $vPercent);

            $puskesmasTotal += $pPoints;
            $provinsiTotal += $vPoints;

            $scores[$no] = [
                'name' => $cfg['name'],
                'puskesmas_percentage' => $pPercent,
                'puskesmas_points' => $pPoints,
                'provinsi_percentage' => $vPercent,
                'provinsi_points' => $vPoints,
            ];
        }

        // Determine final decision based on provinsiTotal
        $statusKesimpulan = 'Tidak Diberikan Izin';
        if ($provinsiTotal >= 45) {
            $statusKesimpulan = 'Izin Permanen';
        } elseif ($provinsiTotal >= 25) {
            $statusKesimpulan = 'Izin Sementara';
        }

        $puskesmasDataUmum = \App\Dinkes\PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $puskesmasDataBangunan = \App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first();
        $puskesmasDataPrasarana = \App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first();
        
        $puskesmasDataPeralatan = \App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first();
        if ($puskesmasDataPeralatan) {
            $puskesmasDataPeralatanAnswers = \App\Dinkes\PerizinanInstrument4Answer::where('identity_id', $identity->id)->get()->pluck('value', 'question_no');
            $puskesmasDataPeralatan->answers_list = $puskesmasDataPeralatanAnswers;
        }
        
        $puskesmasDataObat = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
        $puskesmasDataSdm = \App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first();

        $valRecords = \App\Dinkes\PerizinanProvValidation::where('identity_id', $identity->id)->get()->keyBy('instrumen_no');

        $isRawatInap = $puskesmasDataUmum && (int) ($puskesmasDataUmum->kategori_pelayanan ?? 0) === 2;

        return view('admin.dinkes.main.perizinan.prov-ba-manual', compact(
            'title', 
            'identity', 
            'scores', 
            'puskesmasTotal', 
            'provinsiTotal', 
            'statusKesimpulan', 
            'puskesmasDataUmum',
            'puskesmasDataBangunan',
            'puskesmasDataPrasarana',
            'puskesmasDataPeralatan',
            'puskesmasDataObat',
            'puskesmasDataSdm',
            'valRecords',
            'isRawatInap'
        ));
    }

    public function provBaApprove(Request $request, $identityId)
    {
        $user = Auth::user();
        if (! ($user->hasRole('SuperAdmin') || $user->hasRole('PTSP') || $user->hasRole('Kabupaten'))) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();

        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $request->validate([
            'signer_name' => 'required|string',
            'signer_instansi' => 'required|string',
            'signer_phone' => 'required|string',
            'signer_name_2' => 'nullable|string',
            'signer_instansi_2' => 'nullable|string',
            'signer_phone_2' => 'nullable|string',
            'signer_name_3' => 'nullable|string',
            'signer_instansi_3' => 'nullable|string',
            'signer_phone_3' => 'nullable|string',
            'signer_name_4' => 'nullable|string',
            'signer_instansi_4' => 'nullable|string',
            'signer_phone_4' => 'nullable|string',
        ]);

        $data = $identity->prov_validation_data ?? [];
        $signatures = $data['ba_signatures'] ?? [];

        // Determine which party is signing based on role
        $party = null;
        if ($user->hasRole('SuperAdmin')) {
            $party = 'provinsi';
        } elseif ($user->hasRole('PTSP')) {
            $party = 'ptsp';
        } elseif ($user->hasRole('Kabupaten')) {
            $party = 'kabkota';
        }

        if ($party) {
            $signatures[$party] = [
                'name' => $request->signer_name,
                'instansi' => $request->signer_instansi,
                'phone' => $request->signer_phone,
                'name_2' => $request->signer_name_2,
                'instansi_2' => $request->signer_instansi_2,
                'phone_2' => $request->signer_phone_2,
                'name_3' => $request->signer_name_3,
                'instansi_3' => $request->signer_instansi_3,
                'phone_3' => $request->signer_phone_3,
                'name_4' => $request->signer_name_4,
                'instansi_4' => $request->signer_instansi_4,
                'phone_4' => $request->signer_phone_4,
                'approved_at' => now()->toDateTimeString(),
                'token' => \Illuminate\Support\Str::random(40), // Unique token for QR verification
            ];
            $data['ba_signatures'] = $signatures;
            $identity->prov_validation_data = $data;
            $identity->save();
            
            alert()->success('Berhasil', 'Berita Acara berhasil disetujui & ditandatangani.');
        }

        return redirect()->back();
    }

    public function provBaPublish(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        
        if ($identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $data = $identity->prov_validation_data ?? [];
        
        $data['ba_published_at'] = now()->toDateTimeString();
        $identity->prov_validation_data = $data;
        $identity->save();

        alert()->success('Berhasil', 'Berita Acara Final berhasil disubmit dan dikirim ke Puskesmas.');

        return redirect()->route('admin.main.perizinan.index');
    }

    public function provBaMethodStore(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        $request->validate([
            'ba_method' => 'required|in:digital,manual',
        ]);

        $data = $identity->prov_validation_data ?? [];
        $oldMethod = $data['ba_method'] ?? null;
        $newMethod = $request->ba_method;

        if ($oldMethod !== $newMethod) {
            $data['ba_method'] = $newMethod;
            
            // If switching to digital, clear manual upload if any
            if ($newMethod === 'digital') {
                if (!empty($data['ba_manual_file_path'])) {
                    if (\Storage::disk('local')->exists($data['ba_manual_file_path'])) {
                        \Storage::disk('local')->delete($data['ba_manual_file_path']);
                    }
                    unset($data['ba_manual_file_path']);
                }
                unset($data['ba_published_at']);
            } else {
                // If switching to manual, clear digital signatures to avoid conflicts
                unset($data['ba_signatures']);
                unset($data['ba_published_at']);
            }
            
            $identity->prov_validation_data = $data;
            $identity->save();
            
            alert()->success('Berhasil', 'Metode penandatanganan Berita Acara berhasil diubah.');
        }

        if ($newMethod === 'manual') {
            return redirect()->route('admin.main.perizinan.prov.ba-manual.view', $identity->id);
        } else {
            return redirect()->route('admin.main.perizinan.prov.ba-preview.view', $identity->id);
        }
    }

    public function provBaManualUpload(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        
        $request->validate([
            'ba_manual_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:20480', // Max 20MB
        ]);

        if (!$request->hasFile('ba_manual_file')) {
            alert()->error('Gagal', 'Berkas tidak ditemukan.');
            return redirect()->back();
        }

        $file = $request->file('ba_manual_file');
        if (!$file->isValid()) {
            alert()->error('Gagal', 'Berkas tidak valid.');
            return redirect()->back();
        }

        $data = $identity->prov_validation_data ?? [];
        
        // Delete old file if exists
        if (!empty($data['ba_manual_file_path'])) {
            if (\Storage::disk('local')->exists($data['ba_manual_file_path'])) {
                \Storage::disk('local')->delete($data['ba_manual_file_path']);
            }
        }

        $extension = $file->getClientOriginalExtension();
        $filename = 'BA_Manual_' . time() . '.' . $extension;

        if ($request->input('merge_lampiran') == 1) {
            // We want to merge the uploaded file with the lampiran
            $tempUploadedPath = $file->getRealPath();
            
            try {
                // Generate lampiran-only PDF content
                $lampiranPdfContent = $this->generateBaPdfContent($identity, false, true);
                
                $tempLampiranPath = tempnam(sys_get_temp_dir(), 'lamp') . '.pdf';
                file_put_contents($tempLampiranPath, $lampiranPdfContent);
                
                $tempMergedPath = tempnam(sys_get_temp_dir(), 'merged') . '.pdf';
                
                $pdf = new \setasign\Fpdi\Fpdi();
                
                // 1. Import Lampiran pages
                $pageCount1 = $pdf->setSourceFile($tempLampiranPath);
                for ($i = 1; $i <= $pageCount1; $i++) {
                    $tplId = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tplId);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tplId);
                }
                
                // 2. Import Uploaded file
                if (strtolower($extension) === 'pdf') {
                    try {
                        $pageCount2 = $pdf->setSourceFile($tempUploadedPath);
                    } catch (\Exception $fpdiEx) {
                        \Log::warning('FPDI read error: ' . $fpdiEx->getMessage() . '. Attempting Ghostscript downgrade.');
                        
                        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
                        $detectedMime = $finfo ? finfo_file($finfo, $tempUploadedPath) : 'application/pdf';
                        if ($finfo) {
                            finfo_close($finfo);
                        }
                        if ($detectedMime !== 'application/pdf') {
                            throw new \RuntimeException('File bukan PDF yang valid.');
                        }

                        $isWin = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
                        $gsBin = $isWin ? 'gswin64c' : 'gs';
                        $tempDowngradedPath = tempnam(sys_get_temp_dir(), 'gs_down') . '.pdf';

                        $gsCmd = escapeshellcmd($gsBin) . " -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -dSAFER -sOutputFile=" . escapeshellarg($tempDowngradedPath) . " " . escapeshellarg($tempUploadedPath) . " 2>&1";
                        $cmd = $isWin ? $gsCmd : ("timeout 15 " . $gsCmd);
                        exec($cmd, $output, $returnVar);
                        
                        if ($returnVar === 0 && file_exists($tempDowngradedPath) && filesize($tempDowngradedPath) > 0) {
                            $pageCount2 = $pdf->setSourceFile($tempDowngradedPath);
                        } else {
                            @unlink($tempDowngradedPath);
                            throw $fpdiEx; // Throw original error if GS fails
                        }
                    }

                    for ($i = 1; $i <= $pageCount2; $i++) {
                        $tplId = $pdf->importPage($i);
                        $size = $pdf->getTemplateSize($tplId);
                        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                        $pdf->useTemplate($tplId);
                    }
                    
                    if (isset($tempDowngradedPath) && file_exists($tempDowngradedPath)) {
                        @unlink($tempDowngradedPath);
                    }
                } else {
                    // Image files
                    $pdf->AddPage('P', 'A4');
                    $pdf->Image($tempUploadedPath, 10, 10, 190);
                }
                
                $pdf->Output('F', $tempMergedPath);
                
                // Now save the merged PDF instead of the raw uploaded file
                $filename = 'BA_Manual_Merged_' . time() . '.pdf';
                $storedPath = 'document/ba_manual/' . $identity->id . '/' . $filename;
                
                // Store in local disk
                \Storage::disk('local')->put($storedPath, file_get_contents($tempMergedPath));
                
                // Clean up temp files
                @unlink($tempLampiranPath);
                @unlink($tempMergedPath);
                
            } catch (\Exception $e) {
                // If merge fails for any reason, show an explicit error to the admin
                // instead of silently falling back to a non-merged file.
                \Log::error('BA Manual Merge Error: ' . $e->getMessage());
                @unlink($tempLampiranPath);
                @unlink($tempMergedPath);
                
                alert()->error('Gagal Menggabungkan PDF', 'Terjadi kendala teknis saat sistem mencoba menggabungkan dokumen (format/versi PDF hasil scan mungkin tidak didukung). Silakan gabungkan file secara manual di komputer/web, lalu unggah file hasil gabungan tersebut tanpa mencentang opsi "Gabungkan Lembar Pengesahan dengan Lampiran".');
                return redirect()->back();
            }
        } else {
            // Standard upload
            $storedPath = $file->storeAs('document/ba_manual/' . $identity->id, $filename, 'local');
        }

        $data['ba_method'] = 'manual';
        $data['ba_manual_file_path'] = $storedPath;
        $data['ba_published_at'] = now()->toDateTimeString(); // Published immediately when uploaded!
        
        $identity->prov_validation_data = $data;
        $identity->save();

        alert()->success('Berhasil', 'Berita Acara manual berhasil diunggah dan diterbitkan.');
        return redirect()->back();
    }

    public function provBaManualDelete(Request $request, $identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        $data = $identity->prov_validation_data ?? [];

        if (!empty($data['ba_manual_file_path'])) {
            if (\Storage::disk('local')->exists($data['ba_manual_file_path'])) {
                \Storage::disk('local')->delete($data['ba_manual_file_path']);
            }
            unset($data['ba_manual_file_path']);
        }
        
        unset($data['ba_published_at']);
        
        $identity->prov_validation_data = $data;
        $identity->save();

        alert()->success('Berhasil', 'Berita Acara manual berhasil dihapus.');
        return redirect()->back();
    }

    public function provBaManualDownloadFile($identityId)
    {
        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        $data = $identity->prov_validation_data ?? [];

        if (empty($data['ba_manual_file_path'])) {
            abort(404, 'Berkas Berita Acara manual belum diunggah.');
        }

        $filePath = $data['ba_manual_file_path'];
        if (!\Storage::disk('local')->exists($filePath)) {
            abort(404, 'Berkas tidak ditemukan di storage.');
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $filename = 'Berita_Acara_Manual_' . str_replace(' ', '_', $identity->nama_puskesmas) . '.' . $extension;

        return \Storage::disk('local')->download($filePath, $filename);
    }

    public function provBaVerify($token)
    {
        $identities = PerizinanIdentity::all();
        $foundSignature = null;
        $foundIdentity = null;
        $foundParty = null;
        
        foreach ($identities as $identity) {
            $data = $identity->prov_validation_data ?? [];
            $signatures = $data['ba_signatures'] ?? [];
            foreach ($signatures as $party => $sig) {
                if (!empty($sig['token']) && $sig['token'] === $token) {
                    $foundSignature = $sig;
                    $foundIdentity = $identity;
                    $foundParty = $party;
                    break 2;
                }
            }
        }

        if (!$foundSignature) {
            abort(404, 'Token verifikasi Berita Acara tidak ditemukan atau tidak valid.');
        }

        $partyLabel = 'Dinas Kesehatan Provinsi';
        if ($foundParty === 'ptsp') {
            $partyLabel = 'DPMPTSP / PTSP';
        } elseif ($foundParty === 'kabkota') {
            $partyLabel = 'Dinas Kesehatan Kabupaten/Kota';
        }

        $title = 'Verifikasi Tanda Tangan Digital Berita Acara';

        return view('admin.dinkes.main.perizinan.prov-ba-verify', compact('title', 'foundSignature', 'foundIdentity', 'partyLabel'));
    }

    public function provBaPdf($identityId)
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(300);

        $user = Auth::user();
        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin.region', 'provValidations'])->firstOrFail();
        
        // KODE PENTINGAlur pengecekan tipe Berita Acara (BA).
        // Sistem melihat apakah BA menggunakan metode 'digital' atau 'manual'. 
        // Jika parameter request meminta 'signature_only' atau 'lampiran_only', maka secara otomatis 
        // sistem akan mengeset metode menjadi 'manual' agar merender layout yang sesuai untuk diunduh (parsial).
        $baMethod = $identity->prov_validation_data['ba_method'] ?? 'digital';
        if (request()->has('signature_only') || request()->has('lampiran_only')) {
            $baMethod = 'manual';
        }
        $baManualFile = $identity->prov_validation_data['ba_manual_file_path'] ?? '';

        if ($baMethod === 'manual' && !empty($baManualFile) && !request()->has('signature_only') && !request()->has('lampiran_only') && !request()->has('force_draft')) {
            if (\Storage::disk('local')->exists($baManualFile)) {
                $ext = pathinfo($baManualFile, PATHINFO_EXTENSION);
                return response()->download(
                    storage_path('app/' . $baManualFile),
                    'Berita_Acara_Perizinan_' . str_replace(' ', '_', $identity->nama_puskesmas) . '.' . $ext
                );
            }
        }

        $isPuskesmasOwner = $user->hasRole('Puskesmas') && $identity->admin_id === $user->id;
        $published = !empty($identity->prov_validation_data['ba_published_at']);

        if (! ($user->hasRole('SuperAdmin') || $user->hasRole('PTSP') || $user->hasRole('Kabupaten') || ($isPuskesmasOwner && $published))) {
            abort(403);
        }

        if (! ($user->hasRole('Puskesmas')) && $identity->suratProvStatusEffective() !== 'disetujui') {
            alert()->error('Permohonan tertulis belum disetujui.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $signatureOnly = request()->has('signature_only');
        $lampiranOnly = request()->has('lampiran_only');

        $pdfOutput = $this->generateBaPdfContent($identity, $signatureOnly, $lampiranOnly);

        return response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Berita_Acara_Perizinan_' . str_replace(' ', '_', $identity->nama_puskesmas) . '.pdf"',
        ]);
    }

    private function generateBaPdfContent($identity, $signatureOnly = false, $lampiranOnly = false)
    {
        // Determine BA method — force manual when partial rendering is requested
        $baMethod = $identity->prov_validation_data['ba_method'] ?? 'digital';
        if ($signatureOnly || $lampiranOnly) {
            $baMethod = 'manual';
        }

        // Calculate Scores
        $scores = [];
        $puskesmasTotal = 0;
        $provinsiTotal = 0;

        $instrumentsConfig = [
            3 => ['name' => 'Pemenuhan standar bangunan Puskesmas'],
            4 => ['name' => 'Pemenuhan standar prasarana'],
            5 => ['name' => 'Pemenuhan standar peralatan Puskesmas'],
            6 => ['name' => 'Ketersediaan obat'],
            7 => ['name' => 'Pemenuhan Sumber Daya Manusia (SDM)'],
        ];

        foreach ($instrumentsConfig as $no => $cfg) {
            // Puskesmas Score
            $pPercent = null;
            if ($no === 3) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first())->bangunan_persentase;
            } elseif ($no === 4) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first())->prasarana_persentase;
            } elseif ($no === 5) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first())->peralatan_persentase;
            } elseif ($no === 6) {
                $instr5 = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
                $pPercent = $instr5 ? ($instr5->obat_ketersediaan == 1 ? 100.0 : ($instr5->obat_ketersediaan == 2 ? 50.0 : 0.0)) : null;
            } elseif ($no === 7) {
                $pPercent = optional(\App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first())->sdm_persentase;
            }

            // Prov Validation Score
            if ($no === 7) {
                $vPercent = $pPercent; // SDM is review-only
            } else {
                $vRecord = $identity->provValidations->where('instrumen_no', $no)->first();
                $vPercent = $vRecord ? $vRecord->percentage : null;
            }

            $pPoints = self::calculateElementScore($no, $pPercent);
            $vPoints = self::calculateElementScore($no, $vPercent);

            $puskesmasTotal += $pPoints;
            $provinsiTotal += $vPoints;

            $scores[$no] = [
                'name' => $cfg['name'],
                'puskesmas_percentage' => $pPercent,
                'puskesmas_points' => $pPoints,
                'provinsi_percentage' => $vPercent,
                'provinsi_points' => $vPoints,
            ];
        }

        // Determine final decision based on provinsiTotal
        $statusKesimpulan = 'Tidak Diberikan Izin';
        if ($provinsiTotal >= 45) {
            $statusKesimpulan = 'Izin Permanen';
        } elseif ($provinsiTotal >= 25) {
            $statusKesimpulan = 'Izin Sementara';
        }

        $title = 'Berita Acara - ' . $identity->nama_puskesmas;

        // Generate base64 QR codes for Dompdf
        $signatures = $identity->prov_validation_data['ba_signatures'] ?? [];
        $qrCodes = [];
        
        foreach (['provinsi', 'ptsp', 'kabkota'] as $party) {
            if (!empty($signatures[$party]['approved_at'])) {
                $partyLabel = 'Dinas Kesehatan Provinsi';
                if ($party === 'ptsp') {
                    $partyLabel = 'DPMPTSP / PTSP';
                } elseif ($party === 'kabkota') {
                    $partyLabel = 'Dinas Kesehatan Kabupaten/Kota';
                }
                
                $url = route('admin.main.perizinan.prov.ba-verify', $signatures[$party]['token'] ?? '');
                $host = parse_url($url, PHP_URL_HOST);
                $isLocal = in_array($host, ['localhost', '127.0.0.1']) || (strpos($host, '192.168.') === 0) || (strpos($host, '10.') === 0) || (strpos($host, '172.') === 0);
                
                if ($isLocal) {
                    $localIp = gethostbyname(gethostname());
                    if ($localIp && strpos($localIp, '127.0.0.') !== 0) {
                        $port = parse_url($url, PHP_URL_PORT);
                        $portStr = $port ? ':' . $port : '';
                        $url = str_replace($host . $portStr, $localIp . $portStr, $url);
                    }
                }
                
                $dateStr = \Carbon\Carbon::parse($signatures[$party]['approved_at'])->translatedFormat('d F Y, H:i');
                
                if ($isLocal) {
                    $signerInfo = ($signatures[$party]['name'] ?? '-') . " (" . ($signatures[$party]['instansi'] ?? '-') . ")";
                    if (!empty($signatures[$party]['name_2'])) {
                        $signerInfo .= " & " . $signatures[$party]['name_2'] . " (" . ($signatures[$party]['instansi_2'] ?? '-') . ")";
                    }
                    $qrContent = "BERITA ACARA - SAH & TERVERIFIKASI\n"
                               . "Penyetuju: " . $signerInfo . "\n"
                               . "Instansi: " . $partyLabel . "\n"
                               . "Tanggal: " . $dateStr . " WIB\n"
                               . "Puskesmas: " . $identity->nama_puskesmas;
                    $qrContent = str_pad($qrContent, 300, " ");
                } else {
                    $qrContent = $url;
                }
                
                try {
                    $pngData = \QrCode::format('png')->size(200)->margin(0)->generate($qrContent);
                    $qrCodes[$party] = 'data:image/png;base64,' . base64_encode($pngData);
                } catch (\Exception $e) {
                    try {
                        $svgData = \QrCode::size(200)->margin(0)->generate($qrContent);
                        $qrCodes[$party] = 'data:image/svg+xml;base64,' . base64_encode($svgData);
                    } catch (\Exception $e2) {
                        $qrCodes[$party] = null;
                    }
                }

                if (!empty($signatures[$party]['name_2'])) {
                    if ($isLocal) {
                        $qrContent2 = "BERITA ACARA - SAH & TERVERIFIKASI\n"
                                   . "Penyetuju: " . $signatures[$party]['name_2'] . " (" . ($signatures[$party]['instansi_2'] ?? '-') . ")\n"
                                   . "Instansi: " . $partyLabel . "\n"
                                   . "Tanggal: " . $dateStr . " WIB\n"
                                   . "Puskesmas: " . $identity->nama_puskesmas;
                        $qrContent2 = str_pad($qrContent2, 300, " ");
                    } else {
                        $qrContent2 = $url;
                    }

                    try {
                        $pngData2 = \QrCode::format('png')->size(200)->margin(0)->generate($qrContent2);
                        $qrCodes[$party . '_2'] = 'data:image/png;base64,' . base64_encode($pngData2);
                    } catch (\Exception $e) {
                        try {
                            $svgData2 = \QrCode::size(200)->margin(0)->generate($qrContent2);
                            $qrCodes[$party . '_2'] = 'data:image/svg+xml;base64,' . base64_encode($svgData2);
                        } catch (\Exception $e2) {
                            $qrCodes[$party . '_2'] = null;
                        }
                    }
                } else {
                    $qrCodes[$party . '_2'] = null;
                }
            } else {
                $qrCodes[$party] = null;
                $qrCodes[$party . '_2'] = null;
            }
        }

        $puskesmasDataUmum = \App\Dinkes\PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $puskesmasDataBangunan = \App\Dinkes\PerizinanInstrument2::where('identity_id', $identity->id)->first();
        $puskesmasDataPrasarana = \App\Dinkes\PerizinanInstrument3::where('identity_id', $identity->id)->first();
        
        $puskesmasDataPeralatan = \App\Dinkes\PerizinanInstrument4::where('identity_id', $identity->id)->first();
        if ($puskesmasDataPeralatan) {
            $puskesmasDataPeralatanAnswers = \App\Dinkes\PerizinanInstrument4Answer::where('identity_id', $identity->id)->get()->pluck('value', 'question_no');
            $puskesmasDataPeralatan->answers_list = $puskesmasDataPeralatanAnswers;
        }
        
        $puskesmasDataObat = \App\Dinkes\PerizinanInstrument5::where('identity_id', $identity->id)->first();
        $puskesmasDataSdm = \App\Dinkes\PerizinanInstrument6::where('identity_id', $identity->id)->first();

        $valRecords = \App\Dinkes\PerizinanProvValidation::where('identity_id', $identity->id)->get()->keyBy('instrumen_no');

        $isRawatInap = $puskesmasDataUmum && (int) ($puskesmasDataUmum->kategori_pelayanan ?? 0) === 2;

        $html = view('admin.dinkes.main.perizinan.prov-ba-pdf', compact(
            'title', 
            'identity', 
            'scores', 
            'puskesmasTotal', 
            'provinsiTotal', 
            'statusKesimpulan',
            'signatures',
            'qrCodes',
            'puskesmasDataUmum',
            'puskesmasDataBangunan',
            'puskesmasDataPrasarana',
            'puskesmasDataPeralatan',
            'puskesmasDataObat',
            'puskesmasDataSdm',
            'valRecords',
            'isRawatInap',
            'signatureOnly',
            'lampiranOnly',
            'baMethod'
        ))->render();

        // Clean up validation columns to avoid radio input markup and CSS errors in Dompdf
        $cleanedHtml = preg_replace_callback('/<td class="validation-col">(.*?)<\/td>/is', function($matches) {
            $content = $matches[1];
            
            if (strpos($content, 'answer-box') !== false) {
                return $matches[0];
            }
            
            if (strpos($content, 'Auto-N/A') !== false) {
                return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-na">N/A</span></td>';
            }
            
            $hasChecked1 = preg_match('/<input[^>]*value="1"[^>]*checked/i', $content) || preg_match('/checked[^>]*value="1"/i', $content);
            $hasChecked0 = preg_match('/<input[^>]*value="0"[^>]*checked/i', $content) || preg_match('/checked[^>]*value="0"/i', $content);
            
            if ($hasChecked1) {
                if (preg_match('/<input[^>]*value="1"[^>]*checked[^>]*>\s*<label[^>]*>(.*?)<\/label>/is', $content, $labelMatches) || preg_match('/<input[^>]*checked[^>]*value="1"[^>]*>\s*<label[^>]*>(.*?)<\/label>/is', $content, $labelMatches)) {
                    $labelText = trim(strip_tags($labelMatches[1]));
                    return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-ya">' . $labelText . '</span></td>';
                }
                return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-ya">Sesuai</span></td>';
            } elseif ($hasChecked0) {
                if (preg_match('/<input[^>]*value="0"[^>]*checked[^>]*>\s*<label[^>]*>(.*?)<\/label>/is', $content, $labelMatches) || preg_match('/<input[^>]*checked[^>]*value="0"[^>]*>\s*<label[^>]*>(.*?)<\/label>/is', $content, $labelMatches)) {
                    $labelText = trim(strip_tags($labelMatches[1]));
                    return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-tidak">' . $labelText . '</span></td>';
                }
                return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-tidak">Tidak Sesuai</span></td>';
            }
            
            return '<td class="validation-col" style="text-align: center;"><span class="answer-box answer-na">—</span></td>';
        }, $html);

        $pdf = \PDF::loadHTML($cleanedHtml);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setWarnings(false);
        
        return $pdf->output();
    }

    public function provSuratPermohonanApprove($identityId)
    {
        if (! Auth::user()->hasRole('SuperAdmin')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->firstOrFail();
        if (empty($identity->kabkota_surat_permohonan_path)) {
            alert()->error('Surat permohonan belum diunggah oleh Kab/Kota.', 'Opps!');

            return redirect()->back();
        }

        if (! PerizinanIdentity::hasProvSuratStatusColumn()) {
            alert()->error('Kolom status persetujuan belum ada di database. Jalankan migrasi terlebih dahulu.', 'Opps!');

            return redirect()->back();
        }

        if ($identity->suratProvStatusEffective() === 'disetujui') {
            alert()->info('Info', 'Surat permohonan ini sudah disetujui sebelumnya.');

            return redirect()->route('admin.main.perizinan.prov.surat.detail', $identity->id);
        }

        $identity->kabkota_surat_prov_status = 'disetujui';
        $identity->kabkota_surat_prov_reviewed_at = Carbon::now();
        $identity->kabkota_surat_prov_reviewed_by = (int) Auth::id();
        $identity->kabkota_surat_prov_notif_ack_at = null;
        $identity->save();

        alert()->success('Berhasil', 'Surat permohonan tertulis disetujui. Kab/Kota akan mendapat notifikasi.');

        return redirect()->route('admin.main.perizinan.prov.surat.detail', $identity->id);
    }


    public function kabDetail($identityId)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)->with(['admin', 'provValidations'])->firstOrFail();
        if (!$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }

        $title = $this->title.' — Tinjauan: '.$identity->nama_puskesmas;
        $year = (int) $identity->year;

        $instrument1 = PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $instrument2 = PerizinanInstrument2::where('identity_id', $identity->id)->first();
        $instrument3 = PerizinanInstrument3::where('identity_id', $identity->id)->first();
        $instrument4 = PerizinanInstrument4::where('identity_id', $identity->id)->first();
        $instrument4Complete = $this->isInstrument4Complete($identity->id);
        $instrument5 = PerizinanInstrument5::where('identity_id', $identity->id)->first();
        $instrument5Complete = $this->isInstrument5Complete($identity->id);
        $instrument6 = PerizinanInstrument6::where('identity_id', $identity->id)->first();
        $instrument6Complete = $this->isInstrument6Complete($identity->id);
        $kelengkapanComplete = $instrument6Complete && $this->isKelengkapanComplete($identity);
        $prasaranaButirLengkap = $this->prasaranaExpectedTotalTerisi($identity->id);

        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        $docSlots = $this->kelengkapanBuildDocSlots($identity, $record);
        $kabDocChecklist = $this->kabKelDocValidatedMap($identity);
        $kelDocChecklistComplete = $this->isKabKelDocAllOk($identity);
        $kabKelHasAnyTidak = $this->kabKelHasAnyTidak($identity);
        $kabReuploadDerivedFromCatatan = false;
        $rawReupload = $this->kabKelReuploadDocNums($identity);
        $reuploadDocNums = $rawReupload['nums'];
        $kabReuploadDerivedFromCatatan = $rawReupload['derived_from_catatan'];
        $pendingReuploadDocNums = [];
        foreach ($reuploadDocNums as $rn) {
            $rn = (int) $rn;
            if ($identity->kabkota_kel_status === 'menunggu_validasi_ulang') {
                $pendingReuploadDocNums[] = $rn;
            } elseif (($kabDocChecklist[(string) $rn] ?? null) !== 'ok') {
                $pendingReuploadDocNums[] = $rn;
            }
        }
        $pendingReuploadDocNums = array_values(array_unique($pendingReuploadDocNums));

        $suratProvStatus = $identity->suratProvStatusEffective();
        $suratProvNotifBaru = $identity->suratProvMenungguKabNotifikasi();

        return view(
            'admin.dinkes.main.perizinan.kab-detail',
            compact(
                'title',
                'year',
                'identity',
                'suratProvStatus',
                'suratProvNotifBaru',
                'instrument1',
                'instrument2',
                'instrument3',
                'instrument4',
                'instrument5',
                'instrument6',
                'instrument4Complete',
                'instrument5Complete',
                'instrument6Complete',
                'kelengkapanComplete',
                'prasaranaButirLengkap',
                'record',
                'docSlots',
                'kabDocChecklist',
                'kelDocChecklistComplete',
                'kabKelHasAnyTidak',
                'reuploadDocNums',
                'pendingReuploadDocNums',
                'kabReuploadDerivedFromCatatan'
            )
        );
    }

    public function kabKelengkapanTandaiLengkap($identityId)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (!$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }

        if (!$this->isKelengkapanComplete($identity)) {
            alert()->error('Dokumen kelengkapan belum lengkap.', 'Opps!');

            return redirect()->back();
        }

        if (!$this->isKabKelDocAllOk($identity)) {
            alert()->error(
                'Tandai semua dokumen wajib sebagai Sesuai di bagian validasi, lalu simpan validasi sebelum menandai lengkap.',
                'Opps!'
            );

            return redirect()->back();
        }

        $identity->kabkota_kel_status = 'lengkap';
        $identity->kabkota_kel_catatan = null;
        $identity->kabkota_kel_last_reupload_doc_nums = null;
        $identity->kabkota_kel_reviewed_at = Carbon::now();
        $identity->kabkota_kel_reviewed_by = (int) Auth::id();
        $identity->save();

        alert()->success('Berhasil', 'Kelengkapan dokumen ditandai lengkap. Anda dapat mengunggah surat permohonan tertulis jika diperlukan.');

        return redirect()->route('admin.main.perizinan.kab.detail', $identity->id);
    }

    public function kabKelengkapanKembalikan(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (!$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }

        $hasTidak = $this->kabKelHasAnyTidak($identity);
        if (!$hasTidak) {
            alert()->error(
                'Tandai minimal satu dokumen sebagai Tidak sesuai di validasi, lalu simpan validasi sebelum mengembalikan ke Puskesmas.',
                'Opps!'
            );

            return redirect()->back();
        }

        $validator = Validator::make($request->all(), [
            'catatan' => 'required|string|min:3|max:5000',
        ]);
        if ($validator->fails()) {
            alert()->error('Periksa kembali catatan pengembalian', 'Opps!');

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $map = $this->kabKelDocValidatedMap($identity);
        $prefix = $this->kabBuildKelengkapanKembalikanPrefixFromMap($identity, $map);
        $this->kabKelengkapanKembalikanFinalize($identity, $prefix, trim((string) $request->input('catatan')));
        $identity->save();

        alert()->success('Berhasil', 'Berhasil dikembalikan ke Puskesmas beserta catatan.');

        return redirect()->route('admin.main.perizinan.kab.detail', $identity->id);
    }

    public function kabKelengkapanChecklistStore(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (!$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }

        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        $posted = $this->kabKelDocValidationFromRequest($request, $identity);
        $existing = $this->kabKelDocValidatedMap($identity);
        $merged = $existing;
        foreach ($posted as $k => $v) {
            $merged[(string) $k] = $v;
        }
        $merged = $this->kabKelApplyImplicitOkForUnchangedDocs($identity, $merged, $record);

        $requiredNums = $this->kabKelRequiredValidationDocNums($identity, $record);
        foreach ($requiredNums as $num) {
            $k = (string) (int) $num;
            $v = $merged[$k] ?? null;
            if ($v !== 'ok' && $v !== 'tidak') {
                $msg = $identity->kabkota_kel_status === 'menunggu_validasi_ulang'
                    ? 'Pilih validasi (Sesuai / Tidak sesuai) untuk setiap dokumen yang perlu ditinjau ulang (badge biru).'
                    : 'Pilih validasi (Sesuai / Tidak sesuai) untuk setiap dokumen yang sudah diunggah.';
                alert()->error($msg, 'Opps!');

                return redirect()->back()->withInput();
            }
        }

        $identity->kabkota_kel_doc_checklist = $merged;

        if ($identity->kabkota_kel_status === 'menunggu_validasi_ulang') {
            $this->kabKelSyncLastReuploadDocNumsFromChecklist($identity, $merged);
        }

        if ($this->isKelengkapanComplete($identity) && $this->isKabKelDocAllOk($identity)) {
            $identity->kabkota_kel_status = 'lengkap';
            $identity->kabkota_kel_catatan = null;
            $identity->kabkota_kel_reviewed_at = Carbon::now();
            $identity->kabkota_kel_reviewed_by = (int) Auth::id();
            $identity->kabkota_kel_last_reupload_doc_nums = null;
        } elseif ($this->kabKelDocMapHasTidak($merged)) {
            $validator = Validator::make($request->all(), [
                'catatan_pengembalian' => 'required|string|min:3|max:5000',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $prefix = $this->kabBuildKelengkapanKembalikanPrefixFromMap($identity, $merged);
            $this->kabKelengkapanKembalikanFinalize(
                $identity,
                $prefix,
                trim((string) $request->input('catatan_pengembalian'))
            );

            alert()->success('Berhasil', 'Dokumen dikembalikan ke Puskesmas beserta catatan.');

            $identity->save();

            return redirect()->route('admin.main.perizinan.kab.detail', $identity->id);
        }

        $identity->save();

        alert()->success('Berhasil', 'Validasi per dokumen disimpan.');

        return redirect()->route('admin.main.perizinan.kab.detail', $identity->id);
    }

    public function kabSuratPermohonanStore(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            abort(403);
        }
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (!$this->perizinanKabMayAccessIdentity($identity)) {
            abort(403);
        }

        if (!$this->isKelengkapanComplete($identity) || !$this->isKabKelDocAllOk($identity)) {
            alert()->error('Surat permohonan hanya dapat diunggah setelah semua dokumen wajib lengkap dan divalidasi Sesuai.', 'Opps!');

            return redirect()->back();
        }

        $validator = Validator::make($request->all(), [
            'surat' => 'nullable|file|mimes:pdf|max:10240',
        ]);
        if ($validator->fails()) {
            alert()->error('Harap unggah berkas PDF (maks. 10 MB).', 'Opps!');

            return redirect()->back()->withErrors($validator);
        }

        if (!$request->hasFile('surat')) {
            if (!$identity->kabkota_surat_permohonan_path) {
                alert()->error('Surat permohonan wajib diunggah (PDF).', 'Opps!');

                return redirect()->back()->withErrors(['surat' => 'Berkas wajib diisi.']);
            }
            alert()->info('Info', 'Tidak ada berkas baru; surat yang ada tidak diubah.');

            return redirect()->back();
        }

        $file = $request->file('surat');
        if (! $file->isValid()) {
            alert()->error('Berkas tidak valid.', 'Opps!');

            return redirect()->back();
        }

        $prev = $identity->kabkota_surat_permohonan_path;
        if ($prev && Storage::disk('local')->exists($prev)) {
            Storage::disk('local')->delete($prev);
        }

        $stored = $file->store('document/perizinan_kab_surat/'.$identity->id, 'local');
        $identity->kabkota_surat_permohonan_path = $stored;
        $identity->kabkota_surat_permohonan_at = Carbon::now();
        if (PerizinanIdentity::hasProvSuratStatusColumn()) {
            $identity->kabkota_surat_prov_status = 'menunggu';
            $identity->kabkota_surat_prov_reviewed_at = null;
            $identity->kabkota_surat_prov_reviewed_by = null;
            $identity->kabkota_surat_prov_notif_ack_at = null;
        }
        $identity->save();

        alert()->success('Berhasil', 'Surat permohonan tertulis berhasil diunggah.');

        return redirect()->route('admin.main.perizinan.kab.detail', $identity->id);
    }

    public function kabSuratPermohonanDownload($identityId)
    {
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (! $this->perizinanMayDownloadSuratPermohonan($identity)) {
            abort(403);
        }

        $path = $identity->kabkota_surat_permohonan_path;
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return response()->download(
            storage_path('app/'.$path),
            'surat-permohonan-perizinan-'.$identity->id.'.pdf'
        );
    }

    /**
     * Tampilkan surat permohonan Kab/Kota di browser (PDF).
     */
    public function kabSuratPermohonanInline($identityId)
    {
        $identity = PerizinanIdentity::where('id', $identityId)->with('admin')->firstOrFail();
        if (! $this->perizinanMayDownloadSuratPermohonan($identity)) {
            abort(403);
        }

        $path = $identity->kabkota_surat_permohonan_path;
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $fullPath = storage_path('app/'.$path);

        return new BinaryFileResponse($fullPath, 200, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ], true, 'inline');
    }

    private function authorizeKelengkapanDokumenAccess(PerizinanIdentity $identity): void
    {
        $u = Auth::user();
        if ($u->hasRole('Puskesmas')) {
            if ((int) $identity->admin_id !== (int) $u->id) {
                abort(403);
            }

            return;
        }
        if ($u->hasRole('Kabupaten') && $this->perizinanKabMayAccessIdentity($identity)) {
            return;
        }
        abort(403);
    }

    private function perizinanKabMayAccessIdentity(PerizinanIdentity $identity): bool
    {
        if (!Auth::user()->hasRole('Kabupaten')) {
            return false;
        }
        $identity->loadMissing('admin.roles');
        $admin = $identity->admin;
        if (!$admin || !$admin->hasRole('Puskesmas')) {
            return false;
        }
        if ($admin->region_id === null || Auth::user()->region_id === null) {
            return false;
        }

        return (int) $admin->region_id === (int) Auth::user()->region_id;
    }

    /**
     * @param  string  $fullPath
     * @param  string  $originalName
     */
    private function kelengkapanGuessMimeType($fullPath, $originalName): string
    {
        if (is_file($fullPath) && function_exists('mime_content_type')) {
            $detected = @mime_content_type($fullPath);
            if ($detected && $detected !== 'application/octet-stream') {
                return $detected;
            }
        }

        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $map = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        return $map[$ext] ?? 'application/octet-stream';
    }

    public function storeInstrument4(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $maxQuestions = 1460;

        // Form mengirim satu JSON agar tidak kena PHP max_input_vars (banyak host membatasi ~1000 variabel POST).
        if ($request->filled('peralatan_answers_json')) {
            $decoded = json_decode($request->input('peralatan_answers_json'), true);
            if (! is_array($decoded)) {
                alert()->error('Format jawaban tidak valid', 'Muat ulang halaman lalu simpan lagi.');

                return redirect()->back()->withInput();
            }
            $patch = [];
            foreach ($decoded as $k => $v) {
                $no = (int) $k;
                if ($no < 1 || $no > $maxQuestions) {
                    continue;
                }
                if ($v === null || $v === '') {
                    continue;
                }
                $patch['peralatan_q'.$no] = (int) $v;
            }
            $request->merge($patch);
        }

        $rules = [];
        for ($i = 1; $i <= $maxQuestions; $i++) {
            // q1460 (ASPAK baris 2 — pemenuhan %) memakai 1–4; lainnya dua opsi Ada/Tidak Ada: 1 atau 3 (value 2 masih diterima untuk backward-compat data lama).
            $rules['peralatan_q'.$i] = $i === 1460
                ? 'nullable|integer|in:1,2,3,4'
                : 'nullable|integer|in:1,2,3';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        /*
         * Merge jawaban lama + input sekarang agar bisa simpan bertahap (draft):
         * field yang tidak ikut POST tetap memakai nilai di DB.
         */
        $existingAnswerCount = PerizinanInstrument4Answer::where('identity_id', $identity->id)->count();

        $existingMap = [];
        $instrument4Existing = PerizinanInstrument4::where('identity_id', $identity->id)->first();
        if ($instrument4Existing) {
            foreach ($instrument4Existing->getAttributes() as $key => $val) {
                if ($val === null) {
                    continue;
                }
                if (strpos($key, 'peralatan_q') === 0) {
                    $no = (int) substr($key, strlen('peralatan_q'));
                    if ($no > 0 && $no <= $maxQuestions) {
                        $existingMap[$no] = (int) $val;
                    }
                }
            }
        }
        foreach (PerizinanInstrument4Answer::where('identity_id', $identity->id)->get(['question_no', 'value']) as $row) {
            if ($row->value === null) {
                continue;
            }
            $existingMap[(int) $row->question_no] = (int) $row->value;
        }

        $merged = $existingMap;
        for ($i = 1; $i <= $maxQuestions; $i++) {
            $reqVal = $request->input('peralatan_q'.$i);
            if ($reqVal !== null && $reqVal !== '') {
                $merged[$i] = (int) $reqVal;
            }
        }
        if (($merged[1459] ?? null) !== 1) {
            unset($merged[1460]);
        }

        if (!$this->isPuskesmasRawatInapByIdentityId($identity->id)) {
            foreach ($this->peralatanQuestionNosRawatInapOnly() as $qNo) {
                unset($merged[$qNo]);
            }
        }

        // Cegah hapus semua jawaban jika tidak ada satupun nilai terkirim padahal sudah pernah tersimpan (mis. input masih disabled di browser).
        if ($existingAnswerCount > 0 && count($merged) === 0) {
            alert()->error(
                'Data tidak terkirim',
                'Jawaban tidak tersimpan. Pastikan klik Edit Jawaban sebelum mengisi, lalu Simpan. Muat ulang halaman jika masalah berlanjut.'
            );

            return redirect()->back();
        }

        $totalBobot = 0;
        $totalTerisi = 0;
        $answerRows = [];

        $binaryQuestions = [
            1455, 1456, 1457, 1458, 1459,
        ];

        for ($i = 1; $i <= $maxQuestions; $i++) {
            // ASPAK q1460: hanya jika q1459 = Ya (1)
            if ($i === 1460 && ($merged[1459] ?? null) !== 1) {
                continue;
            }
            if (! isset($merged[$i])) {
                continue;
            }

            $intVal = $merged[$i];
            $totalTerisi++;
            if ($i === 1460) {
                // ASPAK baris 2 — empat rentang: 1=≥80%, 2=70–79%, 3=61–69%, 4=≤60%
                if ($intVal === 1) {
                    $totalBobot += 1;
                } elseif ($intVal === 2) {
                    $totalBobot += 0.75;
                } elseif ($intVal === 3) {
                    $totalBobot += 0.5;
                }
            } else {
                // Dua opsi peralatan: Ada (1) = bobot 1, Tidak Ada (3) = bobot 0
                // Backward-compat: old value 2 (Ada, Tidak Lengkap) dianggap Ada (bobot 1)
                if ($intVal === 1 || $intVal === 2) {
                    $totalBobot += 1;
                }
            }

            $answerRows[] = [
                'identity_id' => $identity->id,
                'question_no' => $i,
                'value' => $intVal,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        $persentase = $totalTerisi > 0 ? round(($totalBobot / $totalTerisi) * 100, 2) : 0;

        /*
         * Parameter skor Instrumen 4 (Peralatan) — sesuai parameter penilaian pemenuhan peralatan:
         * ≥ 60% → 10; ≥ 50% s.d. < 60% → 5; < 50% → 0. (Berbeda dari ambang bangunan/prasarana.)
         */
        if ($persentase >= 60) {
            $skor = 10;
        } elseif ($persentase >= 50) {
            $skor = 5;
        } else {
            $skor = 0;
        }

        DB::transaction(function () use ($identity, $answerRows, $totalBobot, $totalTerisi, $persentase, $skor) {
            PerizinanInstrument4::updateOrCreate(
                ['identity_id' => $identity->id],
                [
                    'peralatan_total_bobot' => $totalBobot,
                    'peralatan_total_terisi' => $totalTerisi,
                    'peralatan_persentase' => $persentase,
                    'peralatan_skor' => $skor,
                ]
            );

            PerizinanInstrument4Answer::where('identity_id', $identity->id)->delete();
            if (!empty($answerRows)) {
                foreach (array_chunk($answerRows, 500) as $chunk) {
                    PerizinanInstrument4Answer::insert($chunk);
                }
            }
        });

        alert()->success(
            'Success',
            'Instrumen 4 (Peralatan Puskesmas) berhasil disimpan. Jawaban tersimpan bertahap — Anda bisa melanjutkan pengisian lain waktu.'
        );
        return redirect()->back();
    }

    public function storeInstrument1(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'nomor_sertifikat_standar' => 'nullable|string|max:255',
            'tanggal_terbit_sertifikat_standar' => 'nullable|date',
            // Tidak Terpencil adalah header, pilihan hanya: Perdesaan(2) / Perkotaan(3) / Terpencil(4) / Sangat Terpencil(5)
            'kategori_wilayah' => 'required|integer|in:2,3,4,5',
            'kategori_pelayanan' => 'required|integer|in:1,2',
            'lokasi_q1' => 'required|integer|in:0,1',
            'lokasi_q2' => 'required|integer|in:0,1',
            'lokasi_q3' => 'required|integer|in:0,1',
            'lokasi_q4' => 'required|integer|in:0,1',
            'lokasi_q5' => 'required|integer|in:0,1',
            'lokasi_q6' => 'required|integer|in:0,1',
            'lokasi_q7' => 'required|integer|in:0,1',
            'lokasi_q8' => 'required|integer|in:0,1',
            'lokasi_q9' => 'required|integer|in:0,1',
            'lokasi_q10' => 'required|integer|in:0,1',
            'lokasi_q11' => 'required|integer|in:0,1',
            'lokasi_q12' => 'required|integer|in:0,1',
            'lokasi_q13' => 'required|integer|in:0,1',
            'lokasi_q14' => 'required|integer|in:0,1',
            'lokasi_q15' => 'required|integer|in:0,1',
            'lokasi_q16' => 'required|integer|in:0,1',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $lokasiTotal =
            (int) $request->lokasi_q1 + (int) $request->lokasi_q2 + (int) $request->lokasi_q3 + (int) $request->lokasi_q4 +
            (int) $request->lokasi_q5 + (int) $request->lokasi_q6 + (int) $request->lokasi_q7 + (int) $request->lokasi_q8 +
            (int) $request->lokasi_q9 + (int) $request->lokasi_q10 + (int) $request->lokasi_q11 + (int) $request->lokasi_q12 +
            (int) $request->lokasi_q13 + (int) $request->lokasi_q14 + (int) $request->lokasi_q15 + (int) $request->lokasi_q16;

        PerizinanInstrument1::updateOrCreate(
            ['identity_id' => $identity->id],
            [
                'nomor_sertifikat_standar' => $request->nomor_sertifikat_standar,
                'tanggal_terbit_sertifikat_standar' => $request->tanggal_terbit_sertifikat_standar,
                'kategori_wilayah' => (int) $request->kategori_wilayah,
                'kategori_pelayanan' => (int) $request->kategori_pelayanan,
                'lokasi_q1' => (int) $request->lokasi_q1,
                'lokasi_q2' => (int) $request->lokasi_q2,
                'lokasi_q3' => (int) $request->lokasi_q3,
                'lokasi_q4' => (int) $request->lokasi_q4,
                'lokasi_q5' => (int) $request->lokasi_q5,
                'lokasi_q6' => (int) $request->lokasi_q6,
                'lokasi_q7' => (int) $request->lokasi_q7,
                'lokasi_q8' => (int) $request->lokasi_q8,
                'lokasi_q9' => (int) $request->lokasi_q9,
                'lokasi_q10' => (int) $request->lokasi_q10,
                'lokasi_q11' => (int) $request->lokasi_q11,
                'lokasi_q12' => (int) $request->lokasi_q12,
                'lokasi_q13' => (int) $request->lokasi_q13,
                'lokasi_q14' => (int) $request->lokasi_q14,
                'lokasi_q15' => (int) $request->lokasi_q15,
                'lokasi_q16' => (int) $request->lokasi_q16,
                'lokasi_total' => $lokasiTotal,
            ]
        );

        alert()->success('Success', 'Instrumen 1 berhasil disimpan');
        return redirect()->route('admin.main.perizinan.self-assessment', $identity->id);
    }

    public function storeInstrument2(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (!$this->isInstrument1OrganisasiLokasiComplete($identity->id)) {
            alert()->error(
                'Lengkapi Instrumen 2 — Organisasi dan Lokasi sebelum mengisi Bangunan Puskesmas.',
                'Opps!'
            );

            return redirect()->route('admin.main.perizinan.self-assessment', $identity->id);
        }

        $instrument1ForBangunan = PerizinanInstrument1::where('identity_id', $identity->id)->first();
        $isRawatInapBangunan = $instrument1ForBangunan && (int) $instrument1ForBangunan->kategori_pelayanan === 2;

        $bangunanQ41Codes = ['a', 'b1', 'b2', 'c1', 'c2', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm1', 'm2', 'n', 'o', 'p', 'q'];
        $bangunanQ42Codes = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k'];
        if (!$isRawatInapBangunan) {
            $bangunanQ41Codes = array_values(array_diff($bangunanQ41Codes, ['p']));
            $bangunanQ42Codes = array_values(array_diff($bangunanQ42Codes, ['e', 'f']));
        }

        $existing = PerizinanInstrument2::where('identity_id', $identity->id)->first();

        $rules = [];
        $input = $request->all();
        for ($i = 1; $i <= 39; $i++) {
            $k = 'bangunan_q'.$i;
            if (array_key_exists($k, $input)) {
                $rules[$k] = 'integer|in:0,1';
            }
        }
        foreach (['a', 'b', 'c', 'd', 'e'] as $code) {
            $k = 'bangunan_q40_'.$code;
            if (array_key_exists($k, $input)) {
                $rules[$k] = 'integer|in:0,1';
            }
        }
        foreach ($bangunanQ41Codes as $code) {
            $k = 'bangunan_q41_'.$code;
            if (array_key_exists($k, $input)) {
                $rules[$k] = 'integer|in:0,1';
            }
        }
        foreach ($bangunanQ42Codes as $code) {
            $k = 'bangunan_q42_'.$code;
            if (array_key_exists($k, $input)) {
                $rules[$k] = 'integer|in:0,1';
            }
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $merged = $this->mergeBangunanRadiosFromRequest($existing, $request, $bangunanQ41Codes, $bangunanQ42Codes);
        $parents = $this->resolveBangunanParentColumnsFromMerged($merged, $bangunanQ41Codes, $bangunanQ42Codes, $existing);

        $dataBangunan = $merged;
        $dataBangunan['bangunan_q40'] = $parents['bangunan_q40'];
        $dataBangunan['bangunan_q41'] = $parents['bangunan_q41'];
        $dataBangunan['bangunan_q42'] = $parents['bangunan_q42'];

        if (!$isRawatInapBangunan) {
            $dataBangunan['bangunan_q41_p'] = null;
            $dataBangunan['bangunan_q42_e'] = null;
            $dataBangunan['bangunan_q42_f'] = null;
        }

        $totalPoin = 0;
        $totalTerisi = 0;
        foreach ($merged as $v) {
            if ($v === null) {
                continue;
            }
            $totalTerisi++;
            $totalPoin += (int) $v;
        }

        $totalYa = $totalPoin;

        $persentase = $totalTerisi > 0 ? round(($totalPoin / $totalTerisi) * 100, 2) : 0;

        // Parameter bangunan puskesmas:
        // >= 80%  => skor 10
        // 60-<80% => skor 5
        // < 60%   => skor 0
        if ($persentase >= 80) {
            $skor = 10;
        } elseif ($persentase >= 60) {
            $skor = 5;
        } else {
            $skor = 0;
        }

        $instrument2Table = (new PerizinanInstrument2)->getTable();
        $instrument2ColumnIndex = array_flip(Schema::getColumnListing($instrument2Table));

        $payloadInstrument2 = array_merge($dataBangunan, [
                'bangunan_total_ya' => $totalYa,
                'bangunan_total_terisi' => $totalTerisi,
                'bangunan_persentase' => $persentase,
                'bangunan_skor' => $skor,
        ]);

        // Hindari SQL error jika migrasi kolom per-butir (40.*–42.*) belum dijalankan.
        $payloadInstrument2 = array_intersect_key($payloadInstrument2, $instrument2ColumnIndex);

        PerizinanInstrument2::updateOrCreate(
            ['identity_id' => $identity->id],
            $payloadInstrument2
        );

        if ($request->input('instrumen2_aksi') === 'lanjut') {
            if (!$this->isInstrument2BangunanComplete($identity->id)) {
                alert()->error(
                    'Semua butir Bangunan Puskesmas harus terisi sebelum lanjut ke Prasarana.',
                    'Opps!'
                );

                return redirect()->back();
            }
        alert()->success('Success', 'Instrumen 2 (Bangunan Puskesmas) berhasil disimpan');

            return redirect()->route('admin.main.perizinan.self-assessment.instrumen3.view', $identity->id);
        }

        alert()->success(
            'Success',
            'Instrumen 2 (Bangunan Puskesmas) berhasil disimpan. Jawaban tersimpan bertahap — Anda bisa melanjutkan pengisian lain waktu.'
        );

        return redirect()->back();
    }

    public function report($id)
    {
        $title = $this->title;
        $id = Crypt::decryptString($id);
        $data = Assessment::with('admins', 'subAssessment')->findorfail($id);
        // if(!Auth::user()->hasPermissionTo('assessment-admin')){
        //     if(Auth::user()->hasPermissionTo('assessment-kabupaten')){
        //         $data = $data->join('admins','assessments.user_id','admins.id')->select('assessments.*','admins.region_id');
        //         $data = $data->where('admins.region_id',Auth::user()->region_id);
        //     }else{
        //         $data = $data->where('user_id',Auth::user()->id);
        //     }
        // }
        // $data = $data->with('admins','subAssessment')->get();
        // dd($data);
        return view('admin.dinkes.main.perizinan.report', compact('data', 'title'));
    }

    public function reportDownload($id)
    {
        $title = $this->title;
        $id = Crypt::decryptString($id);
        $data = Assessment::with('admins', 'subAssessment')->findorfail($id);
        // if(!Auth::user()->hasPermissionTo('assessment-admin')){
        //     if(Auth::user()->hasPermissionTo('assessment-kabupaten')){
        //         $data = $data->join('admins','assessments.user_id','admins.id')->select('assessments.*','admins.region_id');
        //         $data = $data->where('admins.region_id',Auth::user()->region_id);
        //     }else{
        //         $data = $data->where('user_id',Auth::user()->id);
        //     }
        // }
        // $data = $data->with('admins','subAssessment')->get();
        // dd($data);
        return view('admin.dinkes.main.perizinan.report-download', compact('data', 'title'));
    }

    public function generateAllReport()
    {
        $admin = Admins::with('ownRole', 'region', 'assessments')->whereHas('ownRole', function ($q) {
            $q->where('role_id', 5);
        })->get();
        foreach ($admin as $item) {
            try {
                $data = new Assessment();
                $data->year = '2025';
                $data->type = 2;
                $data->is_open = 1;
                $data->user_id = $item->id;
                $data->save();

                $sub = new SubAssessment();
                $sub->a_id = $data->id;
                $sub->user_id = $item->id;
                $sub->name = 'CAKUPAN PENILAIAN KEGIATAN';
                $sub->save();

                $management = $sub->replicate();
                $management->name = 'MANAGEMENT';
                $management->save();

                $arrCluster = [2, 3, 4, 5];
                foreach ($arrCluster as $cluster) {
                    $clusterName = 'Klaster '.$cluster;
                    if ($cluster == 5) {
                        $clusterName = 'Lintas Klaster';
                    }
                    PartSubAssessment::create([
                        'a_id' => $data->id,
                        'sa_id' => $sub->id,
                        'user_id' => $item->id,
                        'cluster_type' => $cluster,
                        'cluster_name' => $clusterName
                    ]);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                alert()->error('Something Went Wrong!', 'Opps!');
                return redirect()->back()->with('warning', 'Something Went Wrong!');
            }
        }
        alert()->success('Success', 'Generate laporan selesai.');
        return redirect()->route('admin.main.perizinan.index');
    }

    public function StoreReport(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        DB::beginTransaction();
        try {
            $data = Assessment::findorfail($id);
            $data->letter_number = $request->letter_number;
            $data->lampiran = $request->lampiran;
            $data->save();

            if ($request->recomendation) {
                foreach ($request->recomendation as $key => $rec) {
                    if ($rec != null) {
                        if ($request->type[$key] == 'performance') {
                            $search = Performance::findorfail($request->id[$key]);
                            $search->recomendation = $rec;
                        } else {
                            $search = Management::findorfail($request->id[$key]);
                            $search->recomendation = $rec;
                        }
                        $search->save();
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            alert()->error('Something Went Wrong!', 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }

        alert()->success('Success', 'Update Report Berhasil Tersimpan');
        return redirect()->back();
    }

    public function CreateAssessment()
    {
        $title = 'Tambah '.$this->title;
        return view('admin.dinkes.main.perizinan.create', compact('title'));
    }

    public function StoreAssessment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admin_id' => 'required|integer|exists:admins,id',
            'year' => 'required|integer',
            'type' => 'required|integer',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
            $data = new Assessment();
            $data->year = $request->year;
            $data->type = $request->type;
            $data->is_open = 1;
            $data->user_id = $request->admin_id;
            $data->save();

            $sub = new SubAssessment();
            $sub->a_id = $data->id;
            $sub->user_id = $request->admin_id;
            $sub->name = 'CAKUPAN PENILAIAN KEGIATAN';
            $sub->save();

            $management = $sub->replicate();
            $management->name = 'MANAGEMENT';
            $management->save();

            $arrCluster = [2, 3, 4, 5];
            foreach ($arrCluster as $cluster) {
                $clusterName = 'Klaster '.$cluster;
                if ($cluster == 5) {
                    $clusterName = 'Lintas Klaster';
                }
                PartSubAssessment::create([
                    'a_id' => $data->id,
                    'sa_id' => $sub->id,
                    'user_id' => $request->admin_id,
                    'cluster_type' => $cluster,
                    'cluster_name' => $clusterName
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error($e->getMessage());
            alert()->error($e->getMessage(), 'Opps!');
            return redirect()->back()->with('warning', 'Something Went Wrong!');
        }

        \LogActivity::addToLog('Tambah '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Baru Berhasil Tersimpan');
        return redirect()->route('admin.main.perizinan.index');
    }

    public function EditAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::where('id', $id)->firstOrFail();
        $title = 'Edit '.$this->title;
        return view('admin.dinkes.main.perizinan.edit', compact('data', 'title'));
    }

    public function UpdateAssessment(Request $request, $id)
    {
        $id = Crypt::decryptString($id);
        $validator = Validator::make($request->all(), [
            'year' => 'required|integer',
            'type' => 'required|integer',
        ]);

        if ($validator->fails()) {
            alert()->error('Tolong periksa kembali data anda', 'Opps!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = Assessment::findOrFail($id);
        $data->year = $request->year;
        $data->type = $request->type;
        $data->save();

        \LogActivity::addToLog('Edit '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Tersimpan');
        return redirect()->route('admin.main.perizinan.index');
    }

    public function DeleteAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::findOrFail($id);
        $data->delete();

        \LogActivity::addToLog('Hapus '.$this->title.' - '.$data->id);
        alert()->success('Success', $this->title.' Berhasil Terhapus');
        return redirect()->back();
    }

    public function openStatusAssessment($id)
    {
        $id = Crypt::decryptString($id);
        $data = Assessment::findOrFail($id);
        if ($data->is_open == 1) {
            alert()->success('Success', $this->title.' Berhasil Ditutup');
            $data->is_open = 0;
        } else {
            alert()->success('Success', $this->title.' Berhasil Dibuka');
            $data->is_open = 1;
        }
        $data->save();
        \LogActivity::addToLog('Update Status '.$this->title.' - '.$data->id);
        return redirect()->back();
    }

    /**
     * Skor memenuhi untuk isian daya (VA): angka > 0 → 1; kosong, non-numerik, atau 0 → 0.
     */
    private function prasaranaVaMemenuhiFromValue($value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }
        if (! is_numeric($value)) {
            return 0;
        }

        return ((float) $value > 0.0) ? 1 : 0;
    }

    /**
     * Nilai prasarana_q1–q67 untuk perhitungan: tiap indeks 0, 1, atau null.
     * Memetakan input form (biner, multi-pilihan, isian) ke skor 0/1 per butir.
     *
     * @return array<int, int|null>
     */
    private function buildPrasaranaQScores(Request $request): array
    {
        $q = [];

        for ($i = 1; $i <= 67; $i++) {
            if ($i === 20) {
                $pilih = $request->input('sumber_air_bersih');
                $lainnya = trim((string) $request->input('sumber_air_bersih_lainnya', ''));
                if ($pilih === null || $pilih === '') {
                    $q[$i] = null;
                } elseif ((int) $pilih === 3 && $lainnya === '') {
                    $q[$i] = null;
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            // q16 tidak ada di instrumen resmi (bab Pencahayaan berakhir di q15); kolom DB tetap ada.
            if ($i === 16) {
                $q[$i] = null;

                continue;
            }

            if ($i === 31) {
                $utama = $request->input('sumber_listrik_utama');
                $lainnyaL = trim((string) $request->input('sumber_listrik_utama_lainnya', ''));
                if ($utama === null || $utama === '') {
                    $q[$i] = null;
                } elseif ((int) $utama === 6 && $lainnyaL === '') {
                    $q[$i] = null;
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            if ($i === 32) {
                $utama = $request->input('sumber_listrik_utama');
                if ($utama === null || $utama === '') {
                    $q[$i] = null;
                } elseif ((int) $utama === 1) {
                    $q[$i] = $this->prasaranaVaMemenuhiFromValue($request->input('kekuatan_daya_pln'));
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            if ($i === 33) {
                $q[$i] = $request->filled('sumber_listrik_cadangan') ? 1 : null;

                continue;
            }

            if ($i === 34) {
                $cad = $request->input('sumber_listrik_cadangan');
                if ($cad === null || $cad === '') {
                    $q[$i] = null;
                } elseif ((int) $cad === 1) {
                    $q[$i] = $this->prasaranaVaMemenuhiFromValue($request->input('kekuatan_daya_cadangan'));
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            $val = $request->input('prasarana_q'.$i);
            if ($val !== null && $val !== '') {
                $q[$i] = (int) $val;
            } else {
                $q[$i] = null;
            }
        }

        return $q;
    }

    /**
     * Sama seperti buildPrasaranaQScores(), dari baris DB (untuk menampilkan butir mana yang masih null).
     *
     * @return array<int, int|null>
     */
    private function buildPrasaranaQScoresFromModel(PerizinanInstrument3 $m): array
    {
        $q = [];

        for ($i = 1; $i <= 67; $i++) {
            if ($i === 20) {
                $pilih = $m->prasarana_sumber_air_bersih;
                $lainnya = trim((string) ($m->prasarana_sumber_air_lainnya ?? ''));
                if ($pilih === null || $pilih === '') {
                    $q[$i] = null;
                } elseif ((int) $pilih === 3 && $lainnya === '') {
                    $q[$i] = null;
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            if ($i === 16) {
                $q[$i] = null;

                continue;
            }

            if ($i === 31) {
                $utama = $m->prasarana_sumber_listrik_utama;
                $lainnyaL = trim((string) ($m->prasarana_sumber_listrik_utama_lainnya ?? ''));
                if ($utama === null || $utama === '') {
                    $q[$i] = null;
                } elseif ((int) $utama === 6 && $lainnyaL === '') {
                    $q[$i] = null;
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            if ($i === 32) {
                $utama = $m->prasarana_sumber_listrik_utama;
                if ($utama === null || $utama === '') {
                    $q[$i] = null;
                } elseif ((int) $utama === 1) {
                    $q[$i] = $this->prasaranaVaMemenuhiFromValue($m->prasarana_kekuatan_daya_pln);
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            if ($i === 33) {
                $cad = $m->prasarana_sumber_listrik_cadangan;
                $q[$i] = ($cad !== null && $cad !== '') ? 1 : null;

                continue;
            }

            if ($i === 34) {
                $cad = $m->prasarana_sumber_listrik_cadangan;
                if ($cad === null || $cad === '') {
                    $q[$i] = null;
                } elseif ((int) $cad === 1) {
                    $q[$i] = $this->prasaranaVaMemenuhiFromValue($m->prasarana_kekuatan_daya_cadangan);
                } else {
                    $q[$i] = 1;
                }

                continue;
            }

            $val = $m->{'prasarana_q'.$i};
            if ($val !== null && $val !== '') {
                $q[$i] = (int) $val;
            } else {
                $q[$i] = null;
            }
        }

        return $q;
    }

    /**
     * Nomor butir 1–67 yang belum terhitung "terisi" (hanya q16 tidak dipakai di form resmi). Untuk ditampilkan ke pengguna.
     *
     * @return array<int, int>
     */
    private function getPrasaranaMissingButirNos(PerizinanInstrument3 $instrument3): array
    {
        $q = $this->buildPrasaranaQScoresFromModel($instrument3);
        $missing = [];
        $isRawatInap = $this->isPuskesmasRawatInapByIdentityId($instrument3->identity_id);

        for ($i = 1; $i <= 67; $i++) {
            if ($i === 16) {
                continue;
            }
            if (!$isRawatInap && ($i === 19 || $i === 29)) {
                continue;
            }
            $v = $q[$i] ?? null;
            if ($v === null || $v === '') {
                $missing[] = $i;
            }
        }

        return $missing;
    }

    /**
     * Gabungkan jawaban radio Bangunan dari POST dengan baris DB (field yang tidak ikut POST dipertahankan).
     *
     * @return array<string, int|null>
     */
    private function mergeBangunanRadiosFromRequest(?PerizinanInstrument2 $existing, Request $request, array $bangunanQ41Codes, array $bangunanQ42Codes): array
    {
        $input = $request->all();
        $merged = [];
        $pick = function (string $key) use ($input, $existing) {
            if (array_key_exists($key, $input)) {
                $v = $input[$key];
                if ($v === '' || $v === null) {
                    return null;
                }

                return (int) $v;
            }
            if ($existing) {
                $e = $existing->getAttribute($key);
                if ($e === '' || $e === null) {
                    return null;
                }

                return (int) $e;
            }

            return null;
        };
        for ($i = 1; $i <= 39; $i++) {
            $f = 'bangunan_q'.$i;
            $merged[$f] = $pick($f);
        }
        foreach (['a', 'b', 'c', 'd', 'e'] as $code) {
            $merged['bangunan_q40_'.$code] = $pick('bangunan_q40_'.$code);
        }
        foreach ($bangunanQ41Codes as $code) {
            $merged['bangunan_q41_'.$code] = $pick('bangunan_q41_'.$code);
        }
        foreach ($bangunanQ42Codes as $code) {
            $merged['bangunan_q42_'.$code] = $pick('bangunan_q42_'.$code);
        }

        return $merged;
    }

    /**
     * Hitung kolom agregat bangunan_q40/41/42 dari merge; jika sub-butir belum lengkap, pertahankan nilai lama.
     *
     * @return array<string, int|null>
     */
    private function resolveBangunanParentColumnsFromMerged(array $merged, array $bangunanQ41Codes, array $bangunanQ42Codes, ?PerizinanInstrument2 $existing): array
    {
        $parents = [];
        $codes40 = ['a', 'b', 'c', 'd', 'e'];
        $ok40 = true;
        $parts40 = [];
        foreach ($codes40 as $code) {
            $k = 'bangunan_q40_'.$code;
            if (! array_key_exists($k, $merged) || $merged[$k] === null) {
                $ok40 = false;
                break;
            }
            $parts40[] = (int) $merged[$k];
        }
        if ($ok40) {
            $parents['bangunan_q40'] = array_sum($parts40) === 5 ? 1 : 0;
        } else {
            $parents['bangunan_q40'] = $existing ? $existing->bangunan_q40 : null;
        }

        $ok41 = true;
        $parts41 = [];
        foreach ($bangunanQ41Codes as $code) {
            $k = 'bangunan_q41_'.$code;
            if (! array_key_exists($k, $merged) || $merged[$k] === null) {
                $ok41 = false;
                break;
            }
            $parts41[] = (int) $merged[$k];
        }
        $q41Expected = count($bangunanQ41Codes);
        if ($ok41 && $q41Expected > 0) {
            $parents['bangunan_q41'] = array_sum($parts41) === $q41Expected ? 1 : 0;
        } else {
            $parents['bangunan_q41'] = $existing ? $existing->bangunan_q41 : null;
        }

        $ok42 = true;
        $parts42 = [];
        foreach ($bangunanQ42Codes as $code) {
            $k = 'bangunan_q42_'.$code;
            if (! array_key_exists($k, $merged) || $merged[$k] === null) {
                $ok42 = false;
                break;
            }
            $parts42[] = (int) $merged[$k];
        }
        $q42Expected = count($bangunanQ42Codes);
        if ($ok42 && $q42Expected > 0) {
            $parents['bangunan_q42'] = array_sum($parts42) === $q42Expected ? 1 : 0;
        } else {
            $parents['bangunan_q42'] = $existing ? $existing->bangunan_q42 : null;
        }

        return $parents;
    }

    /**
     * Gabungkan skor butir Prasarana: POST menimpa hanya field yang dikirim; lainnya dari DB.
     *
     * @return array<int, int|null>
     */
    private function mergePrasaranaQScoresFromRequest(?PerizinanInstrument3 $existing, Request $request): array
    {
        $base = $existing ? $this->buildPrasaranaQScoresFromModel($existing) : [];
        for ($i = 1; $i <= 67; $i++) {
            if (! array_key_exists($i, $base)) {
                $base[$i] = null;
            }
        }

        $input = $request->all();
        $fresh = $this->buildPrasaranaQScores($request);

        if (array_key_exists('sumber_air_bersih', $input) || array_key_exists('sumber_air_bersih_lainnya', $input)) {
            $base[20] = $fresh[20] ?? null;
        }

        $listrikKeys = ['sumber_listrik_utama', 'sumber_listrik_utama_lainnya', 'kekuatan_daya_pln', 'sumber_listrik_cadangan', 'kekuatan_daya_cadangan'];
        $listrikTouched = false;
        foreach ($listrikKeys as $lk) {
            if (array_key_exists($lk, $input)) {
                $listrikTouched = true;
                break;
            }
        }
        if ($listrikTouched) {
            for ($li = 31; $li <= 34; $li++) {
                $base[$li] = $fresh[$li] ?? null;
            }
        }

        for ($i = 1; $i <= 67; $i++) {
            if (in_array($i, [16, 20, 31, 32, 33, 34], true)) {
                continue;
            }
            $key = 'prasarana_q'.$i;
            if (array_key_exists($key, $input)) {
                $v = $input[$key];
                $base[$i] = ($v === '' || $v === null) ? null : (int) $v;
            }
        }
        $base[16] = null;

        return $base;
    }

    /**
     * Tautan loncat ke bagian form Organisasi & Lokasi (Instrumen 1) yang belum memenuhi syarat lanjut.
     *
     * @return array<int, array{href: string, label: string}>
     */
    private function getInstrument1OrganisasiLokasiJumpLinks(int $identityId): array
    {
        $i1 = PerizinanInstrument1::where('identity_id', $identityId)->first();
        $links = [];

        if (! $i1 || ! in_array((int) $i1->kategori_wilayah, [2, 3, 4, 5], true)) {
            $links[] = ['href' => '#instrumen1-jump-wilayah', 'label' => 'Wilayah'];
        }
        if (! $i1 || ! in_array((int) $i1->kategori_pelayanan, [1, 2], true)) {
            $links[] = ['href' => '#instrumen1-jump-pelayanan', 'label' => 'Pelayanan'];
        }
        for ($n = 1; $n <= 16; $n++) {
            $attr = 'lokasi_q'.$n;
            $v = $i1 ? $i1->$attr : null;
            if ($v === null || $v === '') {
                $links[] = ['href' => '#instrumen1-jump-lokasi-'.$n, 'label' => (string) $n];
            }
        }

        return $links;
    }

    /**
     * Tautan loncat ke baris form Bangunan yang belum terisi (sub-butir 40.*, 41.*, 42.* — bukan baris judul induk).
     * Selaras aturan storeInstrument2 / merge bangunan.
     *
     * @return array<int, array{href: string, label: string}>
     */
    private function getBangunanMissingJumpLinks(int $identityId): array
    {
        $instrument1ForBangunan = PerizinanInstrument1::where('identity_id', $identityId)->first();
        $isRawatInapBangunan = $instrument1ForBangunan && (int) $instrument1ForBangunan->kategori_pelayanan === 2;

        $bangunanQ41Codes = ['a', 'b1', 'b2', 'c1', 'c2', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm1', 'm2', 'n', 'o', 'p', 'q'];
        $bangunanQ42Codes = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k'];
        if (! $isRawatInapBangunan) {
            $bangunanQ41Codes = array_values(array_diff($bangunanQ41Codes, ['p']));
            $bangunanQ42Codes = array_values(array_diff($bangunanQ42Codes, ['e', 'f']));
        }

        $row = PerizinanInstrument2::where('identity_id', $identityId)->first();
        $links = [];

        for ($i = 1; $i <= 39; $i++) {
            $attr = 'bangunan_q'.$i;
            $v = $row ? data_get($row, $attr) : null;
            if ($v === null || $v === '') {
                $links[] = [
                    'href' => '#bangunan-q-'.$i,
                    'label' => (string) $i,
                ];
            }
        }

        foreach (['a', 'b', 'c', 'd', 'e'] as $code) {
            $attr = 'bangunan_q40_'.$code;
            $v = $row ? data_get($row, $attr) : null;
            if ($v === null || $v === '') {
                $links[] = [
                    'href' => '#bangunan-q-40-'.$code,
                    'label' => '40.'.$code,
                ];
            }
        }

        foreach ($bangunanQ41Codes as $code) {
            $attr = 'bangunan_q41_'.$code;
            $v = $row ? data_get($row, $attr) : null;
            if ($v === null || $v === '') {
                $links[] = [
                    'href' => '#bangunan-q-41-'.$code,
                    'label' => $this->formatBangunanQ41JumpLabel($code),
                ];
            }
        }

        foreach ($bangunanQ42Codes as $code) {
            $attr = 'bangunan_q42_'.$code;
            $v = $row ? data_get($row, $attr) : null;
            if ($v === null || $v === '') {
                $links[] = [
                    'href' => '#bangunan-q-42-'.$code,
                    'label' => '42.'.$code,
                ];
            }
        }

        return $links;
    }

    private function formatBangunanQ41JumpLabel(string $code): string
    {
        if (preg_match('/^([a-z])(\d+)$/', $code, $m)) {
            return '41.'.$m[1].'.'.$m[2];
        }

        return '41.'.$code;
    }

    /**
     * Peta jawaban Instrumen Peralatan (kolom peralatan_q* + tabel answers), selaras merge di storeInstrument4.
     */
    private function getInstrument4AnswerMap(int $identityId): array
    {
        $maxQuestions = 1460;
        $map = [];
        $instrument4 = PerizinanInstrument4::where('identity_id', $identityId)->first();
        if ($instrument4) {
            foreach ($instrument4->getAttributes() as $key => $val) {
                if ($val === null) {
                    continue;
                }
                if (strpos($key, 'peralatan_q') === 0) {
                    $no = (int) substr($key, strlen('peralatan_q'));
                    if ($no > 0 && $no <= $maxQuestions) {
                        $map[$no] = (int) $val;
                    }
                }
            }
        }
        foreach (PerizinanInstrument4Answer::where('identity_id', $identityId)->get(['question_no', 'value']) as $row) {
            if ($row->value === null) {
                continue;
            }
            $map[(int) $row->question_no] = (int) $row->value;
        }

        return $map;
    }

    /**
     * Instrumen 2 di dashboard (Organisasi & Lokasi): seluruh III.B terjawab + kategori valid.
     */
    private function isInstrument1OrganisasiLokasiComplete(int $identityId): bool
    {
        $i1 = PerizinanInstrument1::where('identity_id', $identityId)->first();
        if (!$i1) {
            return false;
        }
        if (! in_array((int) $i1->kategori_wilayah, [2, 3, 4, 5], true)) {
            return false;
        }
        if (! in_array((int) $i1->kategori_pelayanan, [1, 2], true)) {
            return false;
        }
        for ($n = 1; $n <= 16; $n++) {
            $attr = 'lokasi_q'.$n;
            $v = $i1->$attr;
            if ($v === null || $v === '') {
                return false;
            }
        }

        return true;
    }

    private function expectedBangunanButirTerisi(int $identityId): int
    {
        return $this->isPuskesmasRawatInapByIdentityId($identityId) ? 75 : 72;
    }

    private function isInstrument2BangunanComplete(int $identityId): bool
    {
        $row = PerizinanInstrument2::where('identity_id', $identityId)->first();
        if (!$row) {
            return false;
        }

        return (int) $row->bangunan_total_terisi >= $this->expectedBangunanButirTerisi($identityId);
    }

    /**
     * Prasarana "lengkap" = semua butir terhitung di prasarana_total_terisi tersimpan.
     * q16 tidak dipakai di form resmi (selalu null di agregat) → maksimum terisi = 66.
     */
    private function prasaranaExpectedTotalTerisi(int $identityId): int
    {
        return $this->isPuskesmasRawatInapByIdentityId($identityId) ? 66 : 64;
    }

    private function isInstrument3PrasaranaComplete(int $identityId): bool
    {
        $row = PerizinanInstrument3::where('identity_id', $identityId)->first();
        if (!$row) {
            return false;
        }

        return (int) $row->prasarana_total_terisi >= $this->prasaranaExpectedTotalTerisi($identityId);
    }

    /**
     * Nomor butir Instrumen 4 (peralatan_q{no}) yang bertanda * — khusus Puskesmas Rawat Inap.
     * Selaras label di blade: Set Emergency (AM 4,7), Ruang Tindakan AP (butir 22–27), Klaster PTM BE (1 Spray Can).
     */
    private function peralatanQuestionNosRawatInapOnly(): array
    {
        return array_merge([832, 835, 910, 911, 912, 913, 914, 915], range(1097, 1191), [1192]);
    }

    private function isPuskesmasRawatInapByIdentityId(int $identityId): bool
    {
        $instrument1 = PerizinanInstrument1::where('identity_id', $identityId)->first();

        return $instrument1 && (int) $instrument1->kategori_pelayanan === 2;
    }

    /**
     * Nomor butir 1..1460 yang belum ada di peta jawaban (sama aturan skip seperti isInstrument4Complete).
     *
     * @return array<int, int>
     */
    private function getInstrument4MissingQuestionNos(int $identityId): array
    {
        $maxQuestions = 1460;
        $map = $this->getInstrument4AnswerMap($identityId);
        $q1459 = $map[1459] ?? null;
        $skipNos = $this->isPuskesmasRawatInapByIdentityId($identityId)
            ? []
            : $this->peralatanQuestionNosRawatInapOnly();

        // Butir-butir yang tidak ada di layout blade HTML
        $skippedHtmlNos = [888, 949, 1318];
        $skipNos = array_merge($skipNos, $skippedHtmlNos);

        $missing = [];

        for ($i = 1; $i <= $maxQuestions; $i++) {
            if ($i === 1460 && (int) ($q1459 ?? 0) !== 1) {
                continue;
            }
            if (in_array($i, $skipNos, true)) {
                continue;
            }
            if (! array_key_exists($i, $map)) {
                $missing[] = $i;
            }
        }

        return $missing;
    }

    /**
     * Selesai = semua butir 1..1460 terjawab, kecuali 1460 jika 1459 bukan Ya (ASPAK),
     * dan kecuali butir bertanda * jika puskesmas non rawat inap.
     */
    private function isInstrument4Complete(int $identityId): bool
    {
        return $this->getInstrument4MissingQuestionNos($identityId) === [];
    }

    private function isInstrument5Complete(int $identityId): bool
    {
        $row = PerizinanInstrument5::where('identity_id', $identityId)->first();
        if (!$row) {
            return false;
        }

        return $row->obat_ketersediaan !== null && $row->obat_ketersediaan !== '';
    }

    private function isInstrument6Complete(int $identityId): bool
    {
        $row = PerizinanInstrument6::where('identity_id', $identityId)->first();
        if (!$row) {
            return false;
        }
        if ($row->sdm_kepala_jenis === null || $row->sdm_kepala_jenis === '') {
            return false;
        }
        if ((int) $row->sdm_kepala_jenis === 4) {
            if (trim((string) ($row->sdm_kepala_lainnya ?? '')) === '') {
                return false;
            }
        }
        if ($row->sdm_pelatihan_manajemen === null) {
            return false;
        }
        if ($row->sdm_update_aplikasi === null) {
            return false;
        }

        return $this->isInstrument6TenagaMatrixComplete($row->sdm_tenaga_matrix);
    }

    /**
     * @return string[]
     */
    private function instrument6TenagaRowKeys(): array
    {
        return ['a1', 'a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q'];
    }

    /**
     * @return string[]
     */
    private function instrument6TenagaColumns(): array
    {
        return ['pns', 'pppk', 'non_pns', 'pensiun'];
    }

    /**
     * @param  mixed  $input
     * @return array
     */
    private function normalizeInstrument6TenagaMatrix($input): array
    {
        $matrix = [];
        $in = is_array($input) ? $input : [];
        foreach ($this->instrument6TenagaRowKeys() as $rk) {
            $matrix[$rk] = [];
            $rowIn = isset($in[$rk]) && is_array($in[$rk]) ? $in[$rk] : [];
            foreach ($this->instrument6TenagaColumns() as $ck) {
                if ($ck === 'non_pns') {
                    $raw = $rowIn['non_pns'] ?? null;
                    if ($raw === null || $raw === '') {
                        $legacy = (int) ($rowIn['ns'] ?? 0) + (int) ($rowIn['ppt_daerah'] ?? 0) + (int) ($rowIn['lain'] ?? 0);
                        $matrix[$rk]['non_pns'] = max(0, min(99999, $legacy));
                    } else {
                        $matrix[$rk]['non_pns'] = max(0, min(99999, (int) $raw));
                    }

                    continue;
                }
                $raw = $rowIn[$ck] ?? null;
                if ($raw === null || $raw === '') {
                    $matrix[$rk][$ck] = 0;
                } else {
                    $matrix[$rk][$ck] = max(0, min(99999, (int) $raw));
                }
            }
        }

        return $matrix;
    }

    /**
     * @param  mixed  $matrix
     */
    private function isInstrument6TenagaMatrixComplete($matrix): bool
    {
        if (!is_array($matrix) || $matrix === []) {
            return false;
        }
        foreach ($this->instrument6TenagaRowKeys() as $k) {
            if (!isset($matrix[$k]) || !is_array($matrix[$k])) {
                return false;
            }
            foreach ($this->instrument6TenagaColumns() as $c) {
                if (!array_key_exists($c, $matrix[$k])) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * 13 jenis tenaga kesehatan yang dinilai (a1 KKLP tidak ikut).
     *
     * @return string[]
     */
    private function instrument6SdmScoredRowKeys(): array
    {
        return ['a2', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm'];
    }

    /**
     * Indeks kolom standar Permenkes: [non-RI tidak terpencil, RI tidak terpencil, non-RI terpencil, RI terpencil, non-RI sangat terpencil, RI sangat terpencil].
     * kategori_wilayah Instrumen 1: 1=Tidak terpencil, 2/3=Perdesaan/Perkotaan (pakai standar tidak terpencil), 4=Terpencil, 5=Sangat terpencil.
     */
    private function instrument6SdmStandardColumnIndex(?PerizinanInstrument1 $instrument1): int
    {
        $kw = $instrument1 ? (int) $instrument1->kategori_wilayah : 1;
        if ($kw < 1 || $kw > 5) {
            $kw = 1;
        }
        $base = 0;
        if ($kw === 4) {
            $base = 2;
        } elseif ($kw === 5) {
            $base = 4;
        }

        $kp = $instrument1 && (int) $instrument1->kategori_pelayanan === 2 ? 2 : 1;
        $offset = $kp === 2 ? 1 : 0;

        return min(5, max(0, $base + $offset));
    }

    /**
     * Minimum per jenis × 6 kombinasi lokasi/rawat inap. Range dari tabel = batas bawah; sel kosong dokumen = 0 (tidak wajib).
     *
     * @return array<string, array<int, int>>
     */
    private function instrument6SdmTenagaMinimumMatrix(): array
    {
        return [
            'a2' => [3, 3, 2, 2, 0, 1],
            'b' => [1, 1, 1, 1, 1, 1],
            'c' => [7, 8, 5, 6, 3, 4],
            'd' => [6, 7, 5, 5, 3, 3],
            'e' => [2, 2, 1, 1, 1, 1],
            'f' => [2, 2, 1, 1, 1, 1],
            'g' => [1, 1, 1, 1, 1, 1],
            'h' => [2, 2, 1, 1, 1, 1],
            'i' => [2, 2, 1, 1, 1, 1],
            'j' => [2, 2, 2, 2, 1, 1],
            'k' => [1, 1, 1, 1, 1, 1],
            'l' => [1, 1, 1, 1, 1, 1],
            'm' => [1, 1, 1, 1, 1, 1],
        ];
    }

    /**
     * @param  array  $tenagaMatrix  Normalized matrix from normalizeInstrument6TenagaMatrix
     * @return array{total_fulfilled:int,total_types:int,persentase:float,skor:int}
     */
    private function computeInstrument6SdmMatrixScore(array $tenagaMatrix, ?PerizinanInstrument1 $instrument1): array
    {
        $minMatrix = $this->instrument6SdmTenagaMinimumMatrix();
        $colIdx = $this->instrument6SdmStandardColumnIndex($instrument1);
        $scoredKeys = $this->instrument6SdmScoredRowKeys();
        $fulfilled = 0;
        foreach ($scoredKeys as $rk) {
            $row = isset($tenagaMatrix[$rk]) && is_array($tenagaMatrix[$rk]) ? $tenagaMatrix[$rk] : [];
            $actual = (int) ($row['pns'] ?? 0) + (int) ($row['pppk'] ?? 0) + (int) ($row['non_pns'] ?? 0) + (int) ($row['pensiun'] ?? 0);
            $min = (int) ($minMatrix[$rk][$colIdx] ?? 0);
            if ($actual >= $min) {
                $fulfilled++;
            }
        }
        $den = count($scoredKeys);
        $persentase = $den > 0 ? round(($fulfilled / $den) * 100, 2) : 0.0;
        $ratio = $den > 0 ? ($fulfilled / $den) : 0.0;
        // Mitra: tepat 75% -> skor 5; di atas 75% -> 10; 50%-75% (inklusif) -> 5; di bawah 50% -> 0
        if ($ratio > 0.75) {
            $skor = 10;
        } elseif ($ratio >= 0.5) {
            $skor = 5;
        } else {
            $skor = 0;
        }

        return [
            'total_fulfilled' => $fulfilled,
            'total_types' => $den,
            'persentase' => $persentase,
            'skor' => $skor,
        ];
    }

    /**
     * Enam jenis dokumen persyaratan perizinan (kondisi mengikuti jawaban Riwayat Perizinan di identitas).
     *
     * @return array<int, array{column:string,label:string,scope:string}>
     */
    private function kelengkapanDocDefinitions(): array
    {
        return [
            1 => [
                'column' => 'dokumen_sertifikat_tanah',
                'label' => 'Fotokopi sertifikat tanah',
                'scope' => 'semua',
            ],
            2 => [
                'column' => 'dokumen_kajian_kelayakan',
                'label' => 'Kajian kelayakan untuk Puskesmas baru/relokasi/perubahan kategori',
                'scope' => 'baru',
            ],
            3 => [
                'column' => 'dokumen_pengelolaan_lingkungan',
                'label' => 'Dokumen pengelolaan lingkungan',
                'scope' => 'semua',
            ],
            4 => [
                'column' => 'dokumen_sk_bupati',
                'label' => 'SK Bupati/Walikota terkait kategori puskesmas',
                'scope' => 'perpanjangan',
            ],
            5 => [
                'column' => 'dokumen_profil_puskesmas',
                'label' => 'Profil Puskesmas',
                'scope' => 'perpanjangan',
            ],
            6 => [
                'column' => 'dokumen_penilaian_kinerja',
                'label' => 'Penilaian kinerja Puskesmas tahun terakhir',
                'scope' => 'perpanjangan',
            ],
        ];
    }

    /**
     * Ya (1) pada identitas = sudah pernah berizin / perpanjangan; Tidak (0) = baru/relokasi/perubahan kategori.
     */
    private function kelengkapanDocApplies(int $num, PerizinanIdentity $identity): bool
    {
        $defs = $this->kelengkapanDocDefinitions();
        if (!isset($defs[$num])) {
            return false;
        }
        $scope = $defs[$num]['scope'];
        $flag = (int) $identity->is_terakreditasi;

        if ($scope === 'semua') {
            return true;
        }
        if ($scope === 'baru') {
            return $flag === 0;
        }
        if ($scope === 'perpanjangan') {
            return $flag === 1;
        }

        return false;
    }

    /**
     * Nomor dokumen kelengkapan yang berlaku untuk identitas ini (1–6).
     *
     * @return int[]
     */
    private function kelengkapanApplicableDocNums(PerizinanIdentity $identity): array
    {
        $nums = [];
        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if ($this->kelengkapanDocApplies((int) $num, $identity)) {
                $nums[] = (int) $num;
            }
        }

        return $nums;
    }

    /**
     * Normalisasi nilai checklist lama (boolean) atau baru ('ok' / 'tidak').
     */
    private function kabKelDocNormalizeStored($v): ?string
    {
        if ($v === true || $v === 1 || $v === '1' || $v === 'ok' || $v === 'sesuai') {
            return 'ok';
        }
        if ($v === false || $v === 0 || $v === '0' || $v === 'tidak') {
            return 'tidak';
        }

        return null;
    }

    /**
     * @return array<string, 'ok'|'tidak'|null>
     */
    private function kabKelDocValidatedMap(PerizinanIdentity $identity): array
    {
        $raw = $identity->kabkota_kel_doc_checklist;
        if (!is_array($raw)) {
            $raw = [];
        }
        $out = [];
        foreach ($raw as $k => $v) {
            $out[(string) $k] = $this->kabKelDocNormalizeStored($v);
        }

        return $out;
    }

    private function kelengkapanDocHasUploadedFile(PerizinanIdentity $identity, ?PerizinanKelengkapanDocument $record, int $num): bool
    {
        if (!$this->kelengkapanDocApplies($num, $identity)) {
            return false;
        }
        $defs = $this->kelengkapanDocDefinitions();
        if (!isset($defs[$num]) || !$record) {
            return false;
        }
        $col = $defs[$num]['column'];

        return !empty($record->{$col});
    }

    /**
     * Semua dokumen wajib yang berlaku sudah terunggah dan divalidasi Sesuai.
     */
    private function isKabKelDocAllOk(PerizinanIdentity $identity): bool
    {
        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        $map = $this->kabKelDocValidatedMap($identity);
        foreach ($this->kelengkapanApplicableDocNums($identity) as $num) {
            $k = (string) $num;
            if (!$this->kelengkapanDocHasUploadedFile($identity, $record, $num)) {
                return false;
            }
            if (($map[$k] ?? null) !== 'ok') {
                return false;
            }
        }

        return true;
    }

    private function kabKelHasAnyTidak(PerizinanIdentity $identity): bool
    {
        foreach ($this->kabKelDocValidatedMap($identity) as $v) {
            if ($v === 'tidak') {
                return true;
            }
        }

        return false;
    }

    /**
     * Nomor dokumen dari baris prefiks [Dokumen N: …] pada catatan pengembalian Kab/Kota.
     *
     * @return int[]
     */
    /**
     * Nomor dokumen yang diunggah ulang oleh Puskesmas (untuk validasi ulang Kab/Kota).
     *
     * @return array{nums: int[], derived_from_catatan: bool}
     */
    private function kabKelReuploadDocNums(PerizinanIdentity $identity): array
    {
        $nums = [];
        $rawNums = $identity->kabkota_kel_last_reupload_doc_nums ?? null;
        if (is_array($rawNums)) {
            foreach ($rawNums as $n) {
                $nums[] = (int) $n;
            }
            $nums = array_values(array_unique($nums));
        }
        $applicableSet = [];
        foreach ($this->kelengkapanApplicableDocNums($identity) as $an) {
            $applicableSet[(int) $an] = true;
        }
        $nums = array_values(array_filter($nums, function ($n) use ($applicableSet) {
            return isset($applicableSet[(int) $n]);
        }));
        $derived = false;
        if (
            $nums === []
            && $identity->kabkota_kel_status === 'menunggu_validasi_ulang'
            && !empty($identity->kabkota_kel_catatan)
        ) {
            foreach ($this->kabKelParseDokumenNumsFromCatatan($identity->kabkota_kel_catatan) as $n) {
                if (isset($applicableSet[(int) $n])) {
                    $nums[] = (int) $n;
                }
            }
            $nums = array_values(array_unique($nums));
            $derived = $nums !== [];
        }

        return ['nums' => $nums, 'derived_from_catatan' => $derived];
    }

    /**
     * Dokumen yang wajib dipilih validasinya pada submit form Kab.
     *
     * @return int[]
     */
    private function kabKelRequiredValidationDocNums(PerizinanIdentity $identity, ?PerizinanKelengkapanDocument $record): array
    {
        if ($identity->kabkota_kel_status === 'menunggu_validasi_ulang') {
            $reupload = $this->kabKelReuploadDocNums($identity)['nums'];
            if ($reupload !== []) {
                $required = [];
                foreach ($reupload as $num) {
                    if ($this->kelengkapanDocHasUploadedFile($identity, $record, (int) $num)) {
                        $required[] = (int) $num;
                    }
                }

                return $required;
            }
        }
        $required = [];
        foreach ($this->kelengkapanApplicableDocNums($identity) as $num) {
            if ($this->kelengkapanDocHasUploadedFile($identity, $record, (int) $num)) {
                $required[] = (int) $num;
            }
        }

        return $required;
    }

    /**
     * Saat validasi ulang: dokumen yang tidak diunggah ulang dianggap masih sesuai (ok).
     *
     * @param  array<string, 'ok'|'tidak'|null>  $merged
     * @return array<string, 'ok'|'tidak'>
     */
    private function kabKelApplyImplicitOkForUnchangedDocs(
        PerizinanIdentity $identity,
        array $merged,
        ?PerizinanKelengkapanDocument $record
    ): array {
        if ($identity->kabkota_kel_status !== 'menunggu_validasi_ulang') {
            return array_filter($merged, function ($v) {
                return $v === 'ok' || $v === 'tidak';
            });
        }
        $reupload = $this->kabKelReuploadDocNums($identity)['nums'];
        if ($reupload === []) {
            return array_filter($merged, function ($v) {
                return $v === 'ok' || $v === 'tidak';
            });
        }
        $reuploadSet = array_flip($reupload);
        foreach ($this->kelengkapanApplicableDocNums($identity) as $num) {
            $num = (int) $num;
            if (isset($reuploadSet[$num])) {
                continue;
            }
            if (!$this->kelengkapanDocHasUploadedFile($identity, $record, $num)) {
                continue;
            }
            $k = (string) $num;
            if (($merged[$k] ?? null) !== 'ok' && ($merged[$k] ?? null) !== 'tidak') {
                $merged[$k] = 'ok';
            }
        }

        return array_filter($merged, function ($v) {
            return $v === 'ok' || $v === 'tidak';
        });
    }

    private function kabKelParseDokumenNumsFromCatatan(?string $catatan): array
    {
        if ($catatan === null || trim($catatan) === '') {
            return [];
        }
        $nums = [];
        if (preg_match_all('/\[Dokumen\s*(\d+)\s*:/u', $catatan, $m)) {
            foreach ($m[1] as $n) {
                $nums[(int) $n] = true;
            }
        }

        return array_keys($nums);
    }

    /**
     * Memisahkan blok rujukan [Dokumen N: …] dari isi ketikan operator Kab/Kota (dipisah dengan baris kosong ganda).
     *
     * @return array{0: string, 1: string} [prefix, pesanBebas]
     */
    private function kabKelSplitCatatanPrefixDanPesan(?string $catatan): array
    {
        if ($catatan === null) {
            return ['', ''];
        }
        $catatan = str_replace("\r\n", "\n", trim($catatan));
        if ($catatan === '') {
            return ['', ''];
        }
        $pos = strpos($catatan, "\n\n");
        if ($pos !== false) {
            return [trim(substr($catatan, 0, $pos)), trim(substr($catatan, $pos + 2))];
        }
        if (preg_match('/^\[Dokumen/u', $catatan)) {
            return [trim($catatan), ''];
        }

        return ['', $catatan];
    }

    private function kabKelDocMapHasTidak(array $docValMap): bool
    {
        foreach ($docValMap as $v) {
            if ($v === 'tidak') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, 'ok'|'tidak'|null>  $docValMap
     */
    private function kabBuildKelengkapanKembalikanPrefixFromMap(PerizinanIdentity $identity, array $docValMap): string
    {
        $defs = $this->kelengkapanDocDefinitions();
        $lines = [];
        foreach ($this->kelengkapanApplicableDocNums($identity) as $num) {
            if (($docValMap[(string) $num] ?? null) === 'tidak' && isset($defs[$num])) {
                $lines[] = '[Dokumen '.$num.': '.$defs[$num]['label'].']';
            }
        }

        return $lines !== [] ? (implode("\n", $lines)."\n\n") : '';
    }

    /**
     * Setelah validasi disimpan: dokumen yang sudah Sesuai dikeluarkan dari antrean unggah ulang.
     *
     * @param  array<string, 'ok'|'tidak'>  $checklist
     */
    private function kabKelSyncLastReuploadDocNumsFromChecklist(PerizinanIdentity $identity, array $checklist): void
    {
        $raw = $identity->kabkota_kel_last_reupload_doc_nums;
        if (!is_array($raw) || $raw === []) {
            return;
        }
        $stillPending = [];
        foreach ($raw as $n) {
            $k = (string) (int) $n;
            if (($checklist[$k] ?? null) !== 'ok') {
                $stillPending[] = (int) $n;
            }
        }
        $identity->kabkota_kel_last_reupload_doc_nums = $stillPending !== [] ? array_values($stillPending) : null;
    }

    private function kabKelengkapanKembalikanFinalize(PerizinanIdentity $identity, string $prefixCatatan, string $pesanBebas): void
    {
        $previousPath = $identity->kabkota_surat_permohonan_path;
        if ($previousPath && Storage::disk('local')->exists($previousPath)) {
            Storage::disk('local')->delete($previousPath);
        }
        $identity->kabkota_kel_status = 'perlu_perbaikan';
        $identity->kabkota_kel_catatan = $prefixCatatan.$pesanBebas;
        $identity->kabkota_kel_reviewed_at = Carbon::now();
        $identity->kabkota_kel_reviewed_by = (int) Auth::id();
        $identity->kabkota_surat_permohonan_path = null;
        $identity->kabkota_surat_permohonan_at = null;
        $identity->kabkota_kel_doc_checklist = null;
        $identity->kabkota_kel_last_reupload_doc_nums = null;
    }

    /**
     * @return array<string, 'ok'|'tidak'>
     */
    private function kabKelDocValidationFromRequest(Request $request, PerizinanIdentity $identity): array
    {
        $posted = $request->input('doc_val', []);
        if (!is_array($posted)) {
            $posted = [];
        }
        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        $clean = [];
        foreach ($this->kelengkapanApplicableDocNums($identity) as $num) {
            if (!$this->kelengkapanDocHasUploadedFile($identity, $record, $num)) {
                continue;
            }
            $k = (string) $num;
            $v = $posted[$k] ?? $posted[$num] ?? '';
            $v = is_string($v) ? strtolower(trim($v)) : '';
            if ($v === 'ok' || $v === 'tidak') {
                $clean[$k] = $v;
            }
        }

        return $clean;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function kelengkapanBuildDocSlots(PerizinanIdentity $identity, ?PerizinanKelengkapanDocument $record): array
    {
        $slots = [];
        $meta = $record && is_array($record->original_filenames) ? $record->original_filenames : [];

        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if (!$this->kelengkapanDocApplies($num, $identity)) {
                continue;
            }
            $col = $def['column'];
            $path = $record ? $record->{$col} : null;
            $slots[] = [
                'num' => $num,
                'label' => $def['label'],
                'path' => $path,
                'original' => $meta[(string) $num] ?? $meta[$num] ?? null,
            ];
        }

        return $slots;
    }

    private function isKelengkapanComplete(PerizinanIdentity $identity): bool
    {
        $record = PerizinanKelengkapanDocument::where('identity_id', $identity->id)->first();
        if (!$record) {
            return false;
        }

        foreach ($this->kelengkapanDocDefinitions() as $num => $def) {
            if (!$this->kelengkapanDocApplies($num, $identity)) {
                continue;
            }
            $col = $def['column'];
            if (empty($record->{$col})) {
                return false;
            }
        }

        return true;
    }

    private function perizinanMayDownloadSuratPermohonan(PerizinanIdentity $identity): bool
    {
        $u = Auth::user();
        if ($u->hasRole('SuperAdmin')) {
            return ! empty($identity->kabkota_surat_permohonan_path);
        }
        if ($u->hasRole('Kabupaten') && $this->perizinanKabMayAccessIdentity($identity)) {
            return true;
        }

        return false;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function kabSuratDisetujuiBelumDibacaQuery($regionId, int $year)
    {
        $q = PerizinanIdentity::query()
            ->where('year', $year)
            ->whereNotNull('kabkota_surat_permohonan_path')
            ->whereHas('admin', function ($aq) use ($regionId) {
                $aq->where('region_id', $regionId)
                    ->whereHas('roles', function ($r) {
                        $r->where('name', 'Puskesmas');
                    });
            });

        if (PerizinanIdentity::hasProvSuratStatusColumn()) {
            $q->where('kabkota_surat_prov_status', 'disetujui')
                ->whereNull('kabkota_surat_prov_notif_ack_at');
        } else {
            $q->whereRaw('1 = 0');
        }

        return $q;
    }

    // ==========================================
    // RTL PERBAIKAN METHODS FOR PUSKESMAS & DINKES
    // ==========================================

    public function rtlPerbaikanView($identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        if (empty($identity->prov_validation_data['ba_published_at'])) {
            alert()->error('Berita Acara belum dipublikasikan.', 'Opps!');
            return redirect()->route('admin.main.perizinan.index');
        }

        $title = 'Perbaikan Rencana Tindak Lanjut (RTL)';
        $rtls = $identity->prov_validation_data['rtls'] ?? [];
        
        $uploads = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $identity->id)
            ->get()
            ->groupBy('rtl_index');

        // Clear reminder notification when viewed if desired, or keep it. Let's just view it.
        $isLateAny = false;
        $lateDetails = [];
        foreach ($rtls as $idx => $rtl) {
            $deadline = $rtl['date'] ?? null;
            if ($deadline && strtotime($deadline) !== false) {
                $deadlineTime = strtotime($deadline . ' 23:59:59');
                $rtlUploads = $uploads->get($idx) ?? collect();
                if (time() > $deadlineTime && $rtlUploads->count() === 0) {
                    $isLateAny = true;
                    $lateDetails[] = "RTL " . ($idx + 1) . " (Batas waktu: " . \Carbon\Carbon::parse($deadline)->translatedFormat('d F Y') . ")";
                }
            }
        }

        if ($isLateAny) {
            $reminder = [
                'sent_at' => \Carbon\Carbon::now()->toDateTimeString(),
                'message' => 'Pengingat Sistem: Segera lengkapi bukti perbaikan RTL yang telah melewati batas waktu: ' . implode(', ', $lateDetails) . '.',
                'is_system' => true
            ];
        } else {
            $reminder = $identity->prov_validation_data['rtl_reminder'] ?? null;
        }

        return view('admin.dinkes.main.perizinan.puskesmas-rtl-perbaikan', compact(
            'title', 'identity', 'rtls', 'uploads', 'reminder'
        ));
    }

    public function rtlPerbaikanUpload(Request $request, $identityId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $request->validate([
            'rtl_index' => 'required|integer',
            'type' => 'nullable|in:dokumen,foto,lampiran',
            'file' => 'required|file|max:15360|mimes:pdf,doc,docx,jpg,jpeg,png,xls,xlsx,csv,zip,rar,txt',
            'description' => 'nullable|string|max:1000',
        ]);

        $rtlIndex = (int) $request->input('rtl_index');
        $type = $request->input('type', 'dokumen') ?: 'dokumen';

        // Max 5 files limit per RTL index total
        $existingCount = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $identity->id)
            ->where('rtl_index', $rtlIndex)
            ->count();

        if ($existingCount >= 5) {
            alert()->error('Maksimal file yang diunggah untuk RTL ini adalah 5 berkas.', 'Opps!');
            return redirect()->back();
        }

        $file = $request->file('file');
        if (!$file->isValid()) {
            alert()->error('Berkas tidak valid, silakan coba lagi.', 'Opps!');
            return redirect()->back();
        }

        // Store file
        $storedPath = $file->store('document/perizinan/'.$identity->id.'/rtl_'.$rtlIndex.'/'.$type, 'local');

        \App\Dinkes\PerizinanRtlUpload::create([
            'identity_id' => $identity->id,
            'rtl_index' => $rtlIndex,
            'type' => $type,
            'file_path' => $storedPath,
            'original_filename' => $file->getClientOriginalName(),
            'description' => $request->input('description'),
        ]);

        alert()->success('Berhasil mengunggah bukti perbaikan RTL.', 'Sukses!');
        return redirect()->back();
    }

    public function rtlPerbaikanDelete($identityId, $uploadId)
    {
        if (!Auth::user()->hasRole('Puskesmas')) {
            abort(403);
        }

        $identity = PerizinanIdentity::where('id', $identityId)
            ->where('admin_id', Auth::user()->id)
            ->firstOrFail();

        $upload = \App\Dinkes\PerizinanRtlUpload::where('id', $uploadId)
            ->where('identity_id', $identity->id)
            ->firstOrFail();

        // Delete from storage
        if (Storage::disk('local')->exists($upload->file_path)) {
            Storage::disk('local')->delete($upload->file_path);
        }

        $upload->delete();

        alert()->success('Bukti perbaikan RTL berhasil dihapus.', 'Sukses!');
        return redirect()->back();
    }

    public function rtlPerbaikanAccept($identityId, $uploadId)
    {
        $user = Auth::user();
        if (!$user->hasRole('SuperAdmin') && !$user->hasRole('Kabupaten') && !$user->hasRole('dpmtsp')) {
            abort(403);
        }

        $identity = PerizinanIdentity::with('admin')->findOrFail($identityId);
        if ($user->hasRole('Kabupaten') && !$user->hasRole('SuperAdmin')) {
            if (!$identity->admin || (int) $identity->admin->region_id !== (int) $user->region_id) {
                abort(403, 'Anda hanya dapat memvalidasi RTL Puskesmas di wilayah Kab/Kota Anda.');
            }
        }

        $upload = \App\Dinkes\PerizinanRtlUpload::where('id', $uploadId)
            ->where('identity_id', $identity->id)
            ->firstOrFail();

        $upload->is_accepted = !$upload->is_accepted;
        $upload->save();

        $statusMessage = $upload->is_accepted ? 'diterima' : 'batal diterima';
        alert()->success("Bukti perbaikan RTL berhasil {$statusMessage}.", 'Sukses!');
        return redirect()->back();
    }

    public function rtlPerbaikanDownload($identityId, $uploadId)
    {
        $identity = PerizinanIdentity::with('admin')->findOrFail($identityId);

        // Access control: Puskesmas owner, SuperAdmin, Kabupaten (wilayah sendiri), or Dinkes Provinsi
        $user = Auth::user();
        $isAuthorized = false;

        if ($user->hasRole('Puskesmas') && $identity->admin_id === $user->id) {
            $isAuthorized = true;
        } elseif ($user->hasRole('SuperAdmin') || $user->hasRole('dpmtsp')) {
            $isAuthorized = true;
        } elseif ($user->hasRole('Kabupaten') && $identity->admin && (int) $identity->admin->region_id === (int) $user->region_id) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            abort(403);
        }

        $upload = \App\Dinkes\PerizinanRtlUpload::where('id', $uploadId)
            ->where('identity_id', $identity->id)
            ->firstOrFail();

        if (!Storage::disk('local')->exists($upload->file_path)) {
            abort(404, 'File tidak ditemukan di storage.');
        }

        return Storage::disk('local')->download($upload->file_path, $upload->original_filename);
    }

    public function rtlPerbaikanViewFile($identityId, $uploadId)
    {
        $identity = PerizinanIdentity::with('admin')->findOrFail($identityId);

        $user = Auth::user();
        $isAuthorized = false;

        if ($user->hasRole('Puskesmas') && $identity->admin_id === $user->id) {
            $isAuthorized = true;
        } elseif ($user->hasRole('SuperAdmin') || $user->hasRole('dpmtsp')) {
            $isAuthorized = true;
        } elseif ($user->hasRole('Kabupaten') && $identity->admin && (int) $identity->admin->region_id === (int) $user->region_id) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            abort(403);
        }

        $upload = \App\Dinkes\PerizinanRtlUpload::where('id', $uploadId)
            ->where('identity_id', $identity->id)
            ->firstOrFail();

        if (!Storage::disk('local')->exists($upload->file_path)) {
            abort(404, 'File tidak ditemukan di storage.');
        }

        return Storage::disk('local')->response($upload->file_path, $upload->original_filename);
    }

    // Monitoring RTL Sisi Dinkes Provinsi
    public function provRtlMonitoringIndex(Request $request)
    {
        return redirect()->route('admin.main.perizinan.index');
    }

    public function provRtlMonitoringDetail(Request $request, $identityId)
    {
        $user = Auth::user();
        if (!$user->hasRole('SuperAdmin') && !$user->hasRole('Kabupaten') && !$user->hasRole('dpmtsp')) {
            abort(403);
        }

        $identity = PerizinanIdentity::with('admin')->findOrFail($identityId);
        if ($user->hasRole('Kabupaten') && !$user->hasRole('SuperAdmin')) {
            if (!$identity->admin || (int) $identity->admin->region_id !== (int) $user->region_id) {
                abort(403, 'Anda hanya dapat memantau & memvalidasi RTL Puskesmas di wilayah Kab/Kota Anda.');
            }
        }
        $title = 'Detail Monitoring RTL — ' . $identity->nama_puskesmas;

        $rtls = $identity->prov_validation_data['rtls'] ?? [];
        $uploads = \App\Dinkes\PerizinanRtlUpload::where('identity_id', $identity->id)
            ->get()
            ->groupBy('rtl_index');

        // Handle sending alert notification/reminder
        if ($request->isMethod('get') && $request->has('send_reminder')) {
            $data = $identity->prov_validation_data;
            $data['rtl_reminder'] = [
                'sent_at' => Carbon::now()->toDateTimeString(),
                'message' => $request->input('message', 'Dinas Kesehatan meminta Anda untuk segera melengkapi perbaikan RTL yang telah disepakati.'),
            ];
            $identity->prov_validation_data = $data;
            $identity->save();

            alert()->success('Notifikasi pengingat berhasil dikirim ke Puskesmas.', 'Berhasil!');
            return redirect()->route('admin.main.perizinan.prov.monitoring-rtl.detail', $identity->id);
        }

        return view('admin.dinkes.main.perizinan.prov-rtl-monitoring-detail', compact(
            'title', 'identity', 'rtls', 'uploads'
        ));
    }
}
