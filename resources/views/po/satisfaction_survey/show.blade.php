@extends('layouts.main')

@section('title', 'Detail Survei')

@section('content')

@php
    $answerLabels = [
        1 => 'Sangat Tidak Setuju',
        2 => 'Tidak Setuju',
        3 => 'Setuju',
        4 => 'Sangat Setuju'
    ];

    $answerStyle = [
        1 => 'background-color: #dc3545; color: white;', // merah
        2 => 'background-color: #ffc107; color: black;', // kuning
        3 => 'background-color: #007bff; color: white;', // biru
        4 => 'background-color: #28a745; color: white;'  // hijau
    ];
@endphp

    <div style="max-width: 1000px; margin: auto; padding: 20px;">
        <h2 style="text-align: center; margin-bottom: 20px;">
            Detail Survei - {{ $survey->nama_responden }}
        </h2>

        <!-- Identitas & Mitra -->
        <div style="display: flex; flex-wrap: wrap; gap: 30px; margin-bottom: 30px;">
            <!-- Identitas -->
            <div style="flex: 1; min-width: 300px;">
                <h4 style="color: #007bff;">Identitas Responden</h4>
                <table style="width: 100%; margin-top: 10px;">
                    <tr>
                        <td style="padding: 5px 0; width: 30%;">Nama</td>
                        <td style="padding: 5px 0;">: {{ $survey->nama_responden }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px 0;">Email</td>
                        <td style="padding: 5px 0;">: {{ $survey->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px 0;">No. WA</td>
                        <td style="padding: 5px 0;">: {{ $survey->no_wa }}</td>
                    </tr>
                </table>
            </div>

            <!-- Mitra -->
            <div style="flex: 1; min-width: 300px;">
                <h4 style="color: #007bff;">Profil Mitra</h4>
                <table style="width: 100%; margin-top: 10px;">
                    <tr>
                        <td style="padding: 5px 0; width: 30%;">Nama Mitra</td>
                        <td style="padding: 5px 0;">: {{ $survey->nama_mitra }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px 0;">Kategori</td>
                        <td style="padding: 5px 0;">: {{ $survey->kategori_mitra }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px 0;">Provinsi</td>
                        <td style="padding: 5px 0;">: {{ $survey->asal_provinsi_mitra }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Jawaban Survei -->
        <h4 style="color: #007bff; margin-bottom: 15px;">
            Jawaban Survei <span style="background-color: #6c757d; color: white; padding: 5px 10px; border-radius: 5px;">{{ $survey->program_kerjasama }}</span>
        </h4>

        <table style="width: 100%; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th style="padding: 10px; border-bottom: 1px solid #dee2e6;">#</th>
                    <th style="padding: 10px; border-bottom: 1px solid #dee2e6;">Pertanyaan</th>
                    <th style="padding: 10px; border-bottom: 1px solid #dee2e6;">Jawaban</th>
                </tr>
            </thead>
            <tbody>
                @foreach($survey->answers as $index => $answer)
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 10px;">{{ $index + 1 }}</td>
                        <td style="padding: 10px;">{{ $answer->question }}</td>
                        <td style="padding: 10px;">
                            <span style="padding: 5px 10px; border-radius: 5px;
                                {{ $answerStyle[$answer->answer] }}">
                                {{ $answerLabels[$answer->answer] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Footer Aksi -->
        <div style="margin-top: 30px; text-align: right;">
            <a href="{{ route('admin.surveys.index') }}" style="padding: 8px 12px; background-color: #6c757d; color: white; border-radius: 5px; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
@endsection


