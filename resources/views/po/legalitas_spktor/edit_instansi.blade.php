@extends('layouts.main')

@section('title', 'Edit Legalitas Spk/Tor Atas Nama Instansi')

@section('content')
    <div style="max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
        <h2 style="text-align: center; color: #333;">Edit Legalitas Spk/Tor Atas Nama Instansi</h2>
        
        <form action="{{ route('legalitas_spktor.update', $legalitas->id) }}" method="POST" style="display: flex; flex-direction: column;">
            @method('PUT')
            @csrf
            
            @if($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
                    <ul style="margin-bottom: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="hidden" name="jenis_form" value="Instansi">

            <label style="margin-bottom: 5px; font-weight: bold;">Jenis Instansi:</label>
            <select name="jenis_instansi" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Universitas" {{ $legalitas->jenis_instansi == 'Universitas' ? 'selected' : '' }}>Universitas</option>
                <option value="Lembaga/Komunitas" {{ $legalitas->jenis_instansi == 'Lembaga/Komunitas' ? 'selected' : '' }}>Lembaga/Komunitas</option>
            </select>

            <!-- Nama Instansi -->
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nama Instansi:</label>
                <select name="id_grup_koordinasis" id="id_grup_koordinasis" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">-- Pilih Instansi --</option>
                    @foreach ($instansi_list as $instansi)
                        <option value="{{ $instansi->id }}" 
                            data-nama="{{ $instansi->nama_instansi }}"
                            data-divisi="{{ $instansi->divisi_instansi }}"
                            data-jenis="{{ $instansi->jenis_instansi }}"
                            {{ $legalitas->nama_instansi == $instansi->nama_instansi ? 'selected' : '' }}>
                            {{ $instansi->nama_instansi }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="nama_instansi" id="nama_instansi" value="{{ $legalitas->nama_instansi }}">
            </div>

            <input type="hidden" name="nama_instansi" id="nama_instansi" value="{{ $legalitas->nama_instansi }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Divisi Instansi:</label>
            <select name="divisi_instansi" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih Divisi --</option>
                @foreach($divisi_instansi as $nama)
                    <option value="{{ $nama }}" {{  $legalitas->divisi_instansi == $nama ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <label style="margin-bottom: 5px; font-weight: bold;">Program Kerjasama:</label>
            <select name="program_kerjasama" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="LEAD" {{ $legalitas->program_kerjasama == 'LEAD' ? 'selected' : '' }}>LEAD</option>
                <option value="HOL" {{ $legalitas->program_kerjasama == 'HOL' ? 'selected' : '' }}>HOL</option>
                <option value="CLP" {{ $legalitas->program_kerjasama == 'CLP' ? 'selected' : '' }}>CLP</option>
                <option value="BCF" {{ $legalitas->program_kerjasama == 'BCF' ? 'selected' : '' }}>BCF</option>
            </select>

            <label style="margin-bottom: 5px; font-weight: bold;">Detail Kerjasama:</label>
            <textarea name="detail_kerjasama" rows="3" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">{{ old('detail_kerjasama', $legalitas->detail_kerjasama) }}</textarea>

            <label style="margin-bottom: 5px; font-weight: bold;">Jenis Legalitas:</label>
            <select name="jenis_legalitas" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="SPK" {{ $legalitas->jenis_legalitas == 'SPK' ? 'selected' : '' }}>SPK</option>
                <option value="TOR" {{ $legalitas->jenis_legalitas == 'TOR' ? 'selected' : '' }}>TOR</option>
            </select>

            <label style="margin-bottom: 5px; font-weight: bold;">Status SPK/TOR:</label>
            <select name="status_spktor" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Dikontak" {{$legalitas->status_spktor == 'Dikontak' ? 'selected' : '' }}>Dikontak</option>
                <option value="Draft Sudah Dikirim oleh Mitra" {{$legalitas->status_spktor == 'Draft Sudah Dikirim oleh Mitra' ? 'selected' : '' }}>Draft Sudah Dikirim oleh Mitra</option>
                <option value="Sudah Diperiksa oleh Mitra" {{$legalitas->status_spktor == 'Sudah Diperiksa oleh Mitra' ? 'selected' : '' }}>Sudah Diperiksa oleh Mitra</option>
                <option value="Finalisasi oleh BCF" {{$legalitas->status_spktor == 'Finalisasi oleh BCF' ? 'selected' : '' }}>Finalisasi oleh BCF</option>
                <option value="Ditanda Tangani oleh Mitra" {{$legalitas->status_spktor == 'Ditanda Tangani oleh Mitra' ? 'selected' : '' }}>Ditanda Tangani oleh Mitra</option>
                <option value="Ditanda tangani oleh BCF" {{$legalitas->status_spktor == 'Ditanda tangani oleh BCF' ? 'selected' : '' }}>Ditanda tangani oleh BCF</option>
                <option value="Sudah Kirim Dokumen ke Mitra" {{$legalitas->status_spktor == 'Sudah Kirim Dokumen ke Mitra' ? 'selected' : '' }}>Sudah Kirim Dokumen ke Mitra</option>
                <option value="Selesai" {{$legalitas->status_spktor == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Perlu Follow Up" {{$legalitas->status_spktor == 'Perlu Follow Up' ? 'selected' : '' }}>Perlu Follow Up</option>
                <option value="Perlu Diperbarui" {{$legalitas->status_spktor == 'Perlu Diperbarui' ? 'selected' : '' }}>Perlu Diperbarui</option>
                <option value="Terminasi" {{$legalitas->status_spktor == 'Terminasi' ? 'selected' : '' }}>Terminasi</option>
            </select>

            <label style="display: block; margin: 10px 0 5px; font-weight: bold;">Nomor Surat BCF:</label>
            <div style="display: flex; gap: 10px;">
                <input type="text" id="nomor_surat_bcf" name="nomor_surat_bcf" required 
                    style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" value="{{$legalitas->nomor_surat_bcf }}">
                <button type="button" onclick="pilihNomorSuratBCF()" 
                    style="background: #28a745; color: white; padding: 8px; border: none; border-radius: 4px; cursor: pointer;">
                    Pilih
                </button>
            </div>

            <label style="margin-bottom: 5px; font-weight: bold;">Nomor Surat Mitra:</label> 
            <input type="text" name="nomor_surat_mitra" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{ $legalitas->nomor_surat_mitra }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Nomor Surat Mitra:</label>
            <input type="text" name="nama_pihak_bcf" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{$legalitas->nama_pihak_bcf }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Nama Pihak BCF:</label>
            <input type="text" name="nama_pihak_bcf" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{$legalitas->nama_pihak_bcf }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Nama Pihak Mitra:</label>
            <input type="text" name="nama_pihak_mitra" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{ $legalitas->nama_pihak_mitra }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Tanggal TTD:</label>
            <input type="date" name="tanggal_ttd" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" 
            value="{{ old('tanggal_ttd', $legalitas->tanggal_ttd ? $legalitas->tanggal_ttd->format('Y-m-d') : '') }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Jangka Waktu (Tahun):</label>
            <input type="number" name="jangka_waktu" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{ $legalitas->jangka_waktu }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Jatuh Tempo:</label>
            <input type="date" name="jatuh_tempo" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" 
                value="{{ old('jatuh_tempo', $legalitas->jatuh_tempo ? $legalitas->jatuh_tempo->format('Y-m-d') : '') }}">

            <label style="margin-bottom: 5px; font-weight: bold;">Link File Spk/Tor:</label>
            <input type="url" name="link_file_" style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;" value="{{  $legalitas->link_file_spktor }}">

            <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                <a href="{{ route('legalitas_spktor.main') }}" style="background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-size: 16px;">Kembali</a>
                <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold;">Simpan</button>
            </div>
        </form>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle perubahan select instansi
        document.getElementById('id_grup_koordinasis').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementsByName('nama_instansi')[0].value = selectedOption.dataset.nama;
            document.getElementsByName('divisi_instansi')[0].value = selectedOption.dataset.divisi;
            document.getElementsByName('jenis_instansi')[0].value = selectedOption.dataset.jenis;
        });
    
        // Handle penerimaan data dari popup
        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin) return;
            
            if (event.data.type === 'nomor_surat') {
                document.getElementById('nomor_surat_bcf').value = event.data.data;
            }
        });
    });
    
    function pilihNomorSuratBCF() {
        const width = 800;
        const height = 600;
        const left = (screen.width - width) / 2;
        const top = (screen.height - height) / 2;
        
        window.open(
            "{{ route('penomoransurat.create') }}?popup=1", 
            "PilihNomorSurat",
            `width=${width},height=${height},top=${top},left=${left}`
        );
    }
</script>
