@extends('layouts.main2')

@section('title', 'Edit Pertanyaan Survei')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')
<div style="display: flex;">

    <div style="flex: 1; padding: 20px;">
        <h2 style="text-align: center; margin-bottom: 20px;">Edit Pertanyaan Survei</h2>

        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 10px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.survey-questions.update', $surveyQuestion->id) }}" method="POST" style="max-width: 600px; margin: 0 auto;">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 20px;">
                <label for="question_text" style="display: block; margin-bottom: 5px; font-weight: bold;">Pertanyaan:</label>
                <textarea name="question_text" id="question_text" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>{{ old('question_text', $surveyQuestion->question_text) }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Tipe Program:</label>
                @foreach($programs as $program)
                    <div style="margin-bottom: 10px;">
                        <input type="radio" name="program_type" id="program_{{ $program }}" value="{{ $program }}" {{ old('program_type', $surveyQuestion->program_type) == $program ? 'checked' : '' }} required>
                        <label for="program_{{ $program }}">{{ $program }}</label>
                    </div>
                @endforeach
            </div>

            <div style="text-align: right;">
                <a href="{{ route('admin.survey-questions.index') }}" style="background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-right: 10px;">
                    Batal
                </a>
                <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 