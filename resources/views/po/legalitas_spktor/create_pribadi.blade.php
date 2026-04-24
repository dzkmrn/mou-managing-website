@extends('layouts.main')

@section('title', 'Tambah Legalitas Spk/Tor Atas Nama Pribadi')

@section('content')
    <div style="max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
        <h2 style="text-align: center; color: #333;">Tambah Legalitas Spk/Tor Atas Nama Pribadi</h2>
        
        <form action="{{ route('legalitas_spktor.store') }}" method="POST" style="display: flex; flex-direction: column;">
            @if($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
                    <ul style="margin-bottom: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @csrf

            <input type="hidden" name="jenis_form" value="Pribadi">
            <input type="hidden" name="jenis_pemilik" value="pribadi">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Jenis Instansi:</label>
            <select name="jenis_instansi" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Universitas">Universitas</option>
                <option value="Lembaga/Komunitas">Lembaga/Komunitas</option>
            </select>
            
        <!-- Select Nama Instansi -->
        <label style="margin-bottom: 5px; font-weight: bold;">Nama Instansi:</label>
        <select name="id_grup_koordinasis" id="id_grup_koordinasis" class="form-control"
            style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            <option value="">-- Pilih Instansi --</option>
            @foreach ($instansi_list as $instansi)
                <option value="{{ $instansi->id }}" 
                        data-nama="{{ $instansi->nama_instansi }}"
                        data-divisi="{{ $instansi->divisi_instansi }}"
                        data-jenis="{{ $instansi->jenis_instansi }}">
                    {{ $instansi->nama_instansi }}
                </option>
            @endforeach
        </select>

        <!-- Input Hidden untuk Nama Instansi -->
        <input type="hidden" name="nama_instansi" id="nama_instansi">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Divisi Instansi:</label>
            <select name="divisi_instansi" required 
                style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih Divisi --</option>
                @foreach($divisi_instansi as $nama)
                    <option value="{{ $nama }}">{{ $nama }}</option>
                @endforeach
            </select>
            
            <label style="margin-bottom: 5px; font-weight: bold;">Program Kerjasama:</label>
            <select name="program_kerjasama" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="LEAD">LEAD</option>
                <option value="HOL">HOL</option>
                <option value="CLP">CLP</option>
                <option value="BCF">BCF</option>
            </select>
            
            <label style="margin-bottom: 5px; font-weight: bold;">Detail Kerjasama:</label>
            <textarea name="detail_kerjasama" rows="3" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>

            <label style="margin-bottom: 5px; font-weight: bold;">Jenis Legalitas:</label>
            <select name="jenis_legalitas" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="SPK">SPK</option>
                <option value="TOR">TOR</option>
            </select>
            
            <label style="margin-bottom: 5px; font-weight: bold;">Status SPK/TOR:</label>
            <select name="status_spktor" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Dikontak">Dikontak</option>
                <option value="Draft Sudah Dikirim oleh Mitra">Draft Sudah Dikirim oleh Mitra</option>
                <option value="Sudah Diperiksa oleh Mitra">Sudah Diperiksa oleh Mitra</option>
                <option value="Finalisasi oleh BCF">Finalisasi oleh BCF</option>
                <option value="Ditanda Tangani oleh Mitra">Ditanda Tangani oleh Mitra</option>
                <option value="Ditanda tangani oleh BCF">Ditanda tangani oleh BCF</option>
                <option value="Sudah Kirim Dokumen ke Mitra">Sudah Kirim Dokumen ke Mitra</option>
                <option value="Selesai">Selesai</option>
                <option value="Perlu Follow Up">Perlu Follow Up</option>
                <option value="Perlu Diperbarui">Perlu Diperbarui</option>
                <option value="Terminasi">Terminasi</option>
            </select>
            
            <label style="margin-bottom: 5px; font-weight: bold;">Nama Pihak BCF:</label>
            <input type="text" name="nama_pihak_bcf" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Nama Pihak Mitra:</label>
            <input type="text" name="nama_pihak_mitra" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Tanggal TTD:</label>
            <input type="date" name="tanggal_ttd" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Jangka Waktu (Tahun):</label>
            <input type="number" name="jangka_waktu" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Jatuh Tempo:</label>
            <input type="date" name="jatuh_tempo" required style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="margin-bottom: 5px; font-weight: bold;">Link File Spk/Tor:</label>
            <input type="url" name="link_file_spktor" style="padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            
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
</script>

