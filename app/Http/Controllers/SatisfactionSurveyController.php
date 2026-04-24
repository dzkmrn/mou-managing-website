<?php

namespace App\Http\Controllers;

use App\Models\SatisfactionSurvey;
use App\Models\SurveyAnswer;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class SatisfactionSurveyController extends Controller
{
    // Halaman utama survei
    public function main()
    {
        try {
            $programs = ['LEAD', 'CLP', 'HOL'];
            // Fetch questions from the database based on program type
            $questions = SurveyQuestion::all()->groupBy('program_type');
            
            // Hitung jumlah MoU yang pending untuk notifikasi
            $pendingMouCount = \App\Models\LegalitasMoupks::where('status_mou', 'Draft Sudah Dikirim oleh Mitra')->count();
            
            return view('mitra.dashboard.main', [
                'programs' => $programs,
                'questions' => $questions,
                'currentYear' => date('Y'),
                'pendingMouCount' => $pendingMouCount
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memuat halaman survei');
        }
    }

    // Menyimpan data survei
    public function store(Request $request)
    {
        Log::info('Memulai proses penyimpanan survei.');
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        Log::info('Data survei berhasil divalidasi.', $validated);

        DB::beginTransaction();
        Log::info('Transaksi database dimulai.');
        
        try {
            // Tambahkan user_id dari pengguna yang sedang login
            $validated['user_id'] = auth()->id() ?? 1; // Default ke 1 jika tidak ada user login
            Log::info('User ID ditambahkan: ' . $validated['user_id']);

            // Pisahkan data untuk SatisfactionSurvey dan SurveyAnswer
            $surveyData = $validated;
            $questionsData = $surveyData['questions'];
            $answersData = $surveyData['answers'];

            unset($surveyData['questions']);
            unset($surveyData['answers']);

            // Simpan data utama
            $survey = SatisfactionSurvey::create($surveyData);
            Log::info('Survei utama berhasil dibuat dengan ID: ' . $survey->id);
            
            // Simpan jawaban
            $this->storeSurveyAnswers($survey, $questionsData, $answersData);
            Log::info('Jawaban survei berhasil disimpan.');
            
            DB::commit();
            Log::info('Transaksi database di-commit.');
            
            return redirect()->route('survey.thankyou')->with([
                'success' => 'Terima kasih telah mengisi survei!',
                'survey_id' => $survey->id
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan survei: ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan survei: ' . $e->getMessage());
        }
    }

   // SatisfactionSurveyController.php
    public function index()
    {
        $surveys = SatisfactionSurvey::with('answers')
            ->latest()
            ->paginate(10);
            
        return view('po.satisfaction_survey.main', compact('surveys'));
    }

    public function show($id)
    {
        $survey = SatisfactionSurvey::with('answers')->findOrFail($id);
        
        return view('po.satisfaction_survey.show', [
            'survey' => $survey,
            'answerLabels' => [
                1 => 'Sangat Tidak Setuju',
                2 => 'Tidak Setuju', 
                3 => 'Setuju',
                4 => 'Sangat Setuju'
            ],
            'answerClasses' => [
                1 => 'bg-danger',
                2 => 'bg-warning text-dark',
                3 => 'bg-primary',
                4 => 'bg-success'
            ]
        ]);
    }

    public function showForm()
    {
        try {
            // You can reuse the same programs from your main() method
            $programs = ['LEAD', 'CLP', 'HOL'];
            
            // Fetch questions from the database based on program type
            $questions = SurveyQuestion::all()->groupBy('program_type');
            
            return view('mitra.survey.formsurvey', [
                'programs' => $programs,
                'questions' => $questions,
                'currentYear' => date('Y')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Gagal memuat halaman formulir survei: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat halaman formulir survei');
        }
    }

    // Halaman thank you
    public function thankyou()
    {
        return view('mitra.dashboard.thankyou')->with([
            'survey_id' => session('survey_id'),
            'success' => session('success')
        ]);
    }

    public function history()
    {
        $surveys = SatisfactionSurvey::where('user_id', auth()->id() ?? 1)
            ->latest()
            ->paginate(10);

        return view('mitra.dashboard.history', compact('surveys'));
    }

    // ==================== HELPER METHODS ====================
    
    private function validationRules()
    {
        return [
            'nama_responden' => 'required|string|max:255',
            'asal_provinsi_mitra' => 'required|string|max:100',
            'tahun_kerjasama' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'program_kerjasama' => [
                'required',
                Rule::in(['LEAD', 'CLP', 'HOL'])
            ],
            'answers' => 'required|array|min:3',
            'answers.*' => 'required|integer|between:1,4',
            'questions' => 'required|array|min:3'
        ];
    }

    private function validationMessages()
    {
        return [
            'no_wa.regex' => 'Nomor WhatsApp harus berupa angka',
            'tahun_kerjasama.max' => 'Tahun kerjasama tidak boleh melebihi tahun saat ini',
            'answers.required' => 'Harap jawab semua pertanyaan',
            'answers.*.between' => 'Pilih jawaban antara 1 sampai 4'
        ];
    }

    private function storeSurveyAnswers($survey, $questions, $answers)
    {
        $answerData = [];
        $now = now();
        
        foreach ($questions as $index => $questionText) {
            $answerData[] = [
                'survey_id' => $survey->id,
                'question' => $questionText,
                'answer' => $answers[$index],
                'created_at' => $now,
                'updated_at' => $now
            ];
        }
        
        SurveyAnswer::insert($answerData);
    }

    private function answerLabels()
    {
        return [
            1 => 'Sangat Tidak Setuju',
            2 => 'Tidak Setuju',
            3 => 'Setuju',
            4 => 'Sangat Setuju'
        ];
    }
}