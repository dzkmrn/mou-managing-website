@extends('layouts.main')

@section('title', 'Detail Penomoran Surat')

@section('content')
<div style="max-width: 700px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
    <h2 style="text-align: center; color: #333;">Detail Penomoran Surat</h2>
    <table style="width: 100%; margin-top: 20px;">
        <tr><th style="text-align:left; width: 200px;">ID</th><td>{{ $penomoranSurat->id }}</td></tr>
        <tr><th>Nomor Surat</th><td>{{ $penomoranSurat->nomor_surat }}</td></tr>
        <tr><th>Jenis Surat</th><td>{{ $penomoranSurat->jenis_surat }}</td></tr>
        <tr><th>Tujuan/Perihal Surat</th><td>{{ $penomoranSurat->tujuan_perihal_surat }}</td></tr>
        <tr><th>Grup Koordinasi</th><td>{{ $penomoranSurat->grup_koordinasi_id }}</td></tr>
        <tr><th>Dibuat</th><td>{{ $penomoranSurat->created_at }}</td></tr>
        <tr><th>Diupdate</th><td>{{ $penomoranSurat->updated_at }}</td></tr>
    </table>
    <div style="margin-top: 30px; display: flex; justify-content: space-between;">
        <a href="{{ route('penomoransurat.index') }}" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Kembali</a>
        <a href="{{ route('penomoransurat.edit', $penomoranSurat->id) }}" style="background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Edit</a>
    </div>
</div>
@endsection 