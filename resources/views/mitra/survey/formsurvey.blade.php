@extends('layouts.main')

@section('title', 'Formulir Survei Kepuasan Mitra')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Form Satisfaction Survey</h3>
            <a href="{{ route('mitra.dashboard') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        
        <div class="card-body">
            <form id="surveyForm" method="POST" action="{{ route('survey.store') }}">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style-type: none; padding: 0;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @csrf

                <!-- Bagian Data Responden -->
                <div class="section mb-5">
                    <h4 class="section-title">Data Mitra</h4>
                    <div class="row g-3">
                        <!-- Baris 1 -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="nama_responden" 
                                       id="nama_responden" required value="{{ old('nama_responden') }}">
                                <label for="nama_responden">Nama Responden</label>
                                @error('nama_responden')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="asal_provinsi_mitra" 
                                       id="asal_provinsi_mitra" required value="{{ old('asal_provinsi_mitra') }}">
                                <label for="asal_provinsi_mitra">Asal Provinsi Mitra</label>
                                @error('asal_provinsi_mitra')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <!-- Baris 2 -->
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="number" class="form-control" name="tahun_kerjasama" 
                                       id="tahun_kerjasama" required value="{{ old('tahun_kerjasama') }}" min="2000" max="2030">
                                <label for="tahun_kerjasama">Tahun Kerjasama</label>
                                @error('tahun_kerjasama')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pilihan Program -->
                <div class="section mb-5">
                    <h4 class="section-title">📚 Program Kerjasama</h4>
                    <div class="program-choices">
                        @foreach($programs as $program)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" 
                                   name="program_kerjasama" value="{{ $program }}"
                                   id="program{{ $program }}" required
                                   onchange="loadQuestions('{{ $program }}')"
                                   {{ old('program_kerjasama') == $program ? 'checked' : '' }}>
                            <label class="form-check-label program-label" 
                                   for="program{{ $program }}">
                                {{ $program }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('program_kerjasama')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pertanyaan -->
                <div class="section mb-4" id="questionsSection" style="display:none;">
                    <h4 class="section-title">❓ Pertanyaan Survei</h4>
                    <div id="questionsContainer"></div>
                    @error('answers')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-4">
                    📤 Submit Survei
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const questions = @json($questions);

function loadQuestions(program) {
    const container = document.getElementById('questionsContainer');
    let html = '';
    
    questions[program].forEach((question, index) => {
        html += `
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">${index + 1}. ${question.question_text}</h5>
                <input type="hidden" name="questions[]" value="${question.question_text}">
                <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                    ${[4,3,2,1].map(value => `
                    <label class="btn btn-outline-primary">
                        <input type="radio" name="answers[${index}]" 
                               value="${value}" required> 
                        ${value} (${getAnswerLabel(value)})
                    </label>
                    `).join('')}
                </div>
                @error('answers.${index}')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>`;
    });
    
    container.innerHTML = html;
    document.getElementById('questionsSection').style.display = 'block';
}

function getAnswerLabel(value) {
    const labels = {
        1: 'Sangat Tidak Setuju',
        2: 'Tidak Setuju',
        3: 'Setuju',
        4: 'Sangat Setuju'
    };
    return labels[value];
}
</script>

<style>
.section {
    padding: 2rem;
    border: 1px solid #dee2e6;
    border-radius: 0.8rem;
    margin-bottom: 2rem;
}

.section-title {
    color: #0d6efd;
    border-bottom: 2px solid #0d6efd;
    padding-bottom: 0.8rem;
    margin-bottom: 1.5rem;
    font-size: 1.25rem;
}

.program-label {
    padding: 1rem;
    border: 2px solid #dee2e6;
    border-radius: 0.5rem;
    margin: 0.5rem 0;
    cursor: pointer;
    transition: all 0.3s ease;
}

.program-label:hover {
    background-color: #f8f9fa;
    border-color: #0d6efd;
}

.form-check-input:checked + .program-label {
    background-color: #e7f1ff;
    border-color: #0d6efd;
}

.btn-group .btn {
    flex: 1;
    white-space: nowrap;
    padding: 0.5rem;
}

.form-floating {
    margin-bottom: 1rem;
}
</style>
@endsection