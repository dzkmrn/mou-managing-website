@extends('layouts.main')

@section('title', 'Ajukan MoU')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: #212529;">Ajukan MoU</h2>
        <a href="{{ url()->previous() }}" style="color: #6c757d; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
            </svg>
        </a>
    </div>
    
    <form action="{{ route('mitra.mou.store') }}" method="POST">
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

        <!-- Hidden Fields -->
        <input type="hidden" name="jenis_legalitas" value="MoU">
        <input type="hidden" name="status_mou" value="Draft Sudah Dikirim oleh Mitra">

        <div style="margin-bottom: 30px;">
            {{-- Form Riset Potensial --}}
            <div style="margin-bottom: 20px;">
                <label for="riset_potensial_id" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Riset Potensial <span style="color: #dc3545;">*</span></label>
                <select name="riset_potensial_id" id="riset_potensial_id" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <option value="">-- Pilih Riset Potensial --</option>
                    @foreach($risetPotensials as $item)
                        <option value="{{ $item->id }}" {{ old('riset_potensial_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_instansi }} ({{ $item->jenis_instansi }}) - Status Audiensi: {{ $item->audiensi->status_audiensi ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @if($errors->has('riset_potensial_id'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('riset_potensial_id') }}</div>
                @endif
            </div>

            {{-- Form Nomor Surat Mitra --}}
            <div style="margin-bottom: 20px;">
                <label for="nomor_surat_mitra" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat Mitra <span style="color: #dc3545;">*</span></label>
                <input type="text" name="nomor_surat_mitra" id="nomor_surat_mitra" value="{{ old('nomor_surat_mitra') }}" required
                    placeholder="Masukkan nomor surat mitra"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('nomor_surat_mitra'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nomor_surat_mitra') }}</div>
                @endif
            </div>

            {{-- Form fields dalam grid 2 kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="tanggal_ttd" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tanggal Mulai MoU <span style="color: #dc3545;">*</span></label>
                    <input type="date" name="tanggal_ttd" id="tanggal_ttd" value="{{ old('tanggal_ttd') }}" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('tanggal_ttd'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('tanggal_ttd') }}</div>
                    @endif
                </div>
                <div>
                    <label for="jatuh_tempo" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jatuh Tempo <span style="color: #dc3545;">*</span></label>
                    <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo') }}" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('jatuh_tempo'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jatuh_tempo') }}</div>
                    @endif
                </div>
            </div>
            
            {{-- Form Link File MoU --}}
            <div style="margin-bottom: 20px;">
                <label for="link_file_mou" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link Google Drive <span style="color: #dc3545;">*</span></label>
                <input type="url" name="link_file_mou" id="link_file_mou" value="{{ old('link_file_mou') }}" required
                    placeholder="https://drive.google.com/..."
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('link_file_mou'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('link_file_mou') }}</div>
                @endif
                <div style="color: #6c757d; font-size: 12px; margin-top: 5px;">
                    Pastikan file dapat diakses oleh tim BCF
                </div>
            </div>
            
            {{-- Tombol Submit --}}
            <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef;">
                <button type="submit"
                    style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; display: flex; align-items: center; justify-content: center;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Ajukan MoU
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Date validation - jatuh tempo should be after tanggal_ttd
    const tanggalTtd = document.getElementById('tanggal_ttd');
    const jatuhTempo = document.getElementById('jatuh_tempo');
    
    function validateDates() {
        if (tanggalTtd.value && jatuhTempo.value) {
            if (new Date(jatuhTempo.value) <= new Date(tanggalTtd.value)) {
                jatuhTempo.setCustomValidity('Tanggal jatuh tempo harus setelah tanggal mulai MoU');
            } else {
                jatuhTempo.setCustomValidity('');
            }
        }
    }
    
    tanggalTtd.addEventListener('change', validateDates);
    jatuhTempo.addEventListener('change', validateDates);
});
</script>
@endsection