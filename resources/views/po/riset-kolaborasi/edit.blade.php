@extends('layouts.main')

@section('title', 'Edit Kolaborasi Riset')
@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: #212529;">Edit Kolaborasi Riset</h2>
        <a href="{{ route('riset-kolaborasi.main') }}" style="color: #6c757d; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
            </svg>
        </a>
    </div>

    <form action="{{ route('riset-kolaborasi.update', $kolaborasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="margin-bottom: 30px;">
            <!-- Informasi Instansi -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Instansi</label>
                <input type="text" value="{{ $kolaborasi->nama_instansi }}" readonly
                       style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #f8f9fa; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Instansi</label>
                <input type="text" value="{{ $kolaborasi->jenis_instansi }}" readonly
                       style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #f8f9fa; box-sizing: border-box;">
            </div>

            <!-- Hidden Select -->
            <select name="riset_potensial_id" style="display: none;">
                <option value="{{ $kolaborasi->riset_potensial_id }}">
                    {{ $kolaborasi->nama_instansi }}
                </option>
            </select>
        </div>

        <!-- Kontak Instansi -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Kontak Instansi</h3>
            
            <div id="kontak-container">
                @foreach(old('kontak', $kolaborasi->kontak) as $index => $kontak)
                    <div class="kontak-item" style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;">
                        @if($index > 0)
                            <button type="button" onclick="this.parentElement.remove()" 
                                style="position: absolute; top: 10px; right: 15px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; font-size: 16px; line-height: 1;">×</button>
                        @endif
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama</label>
                                <input type="text" name="kontak[{{ $index }}][nama]" placeholder="Nama" required 
                                    value="{{ data_get($kontak, 'nama') }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jabatan</label>
                                <input type="text" name="kontak[{{ $index }}][jabatan]" placeholder="Jabatan" required 
                                    value="{{ data_get($kontak, 'jabatan') }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">No Telepon</label>
                                <input type="text" name="kontak[{{ $index }}][no_telp]" placeholder="62" required 
                                    value="{{ data_get($kontak, 'no_telp') }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Email</label>
                                <input type="email" name="kontak[{{ $index }}][email]" placeholder="Email" required 
                                    value="{{ data_get($kontak, 'email') }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" id="tambah-kontak" 
                style="background: transparent; color: #0D4690; padding: 8px 16px; border: 1px solid #0D4690; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; margin-top: 10px;"
                onmouseover="this.style.backgroundColor='#E7EDF4'"
                onmouseout="this.style.backgroundColor='transparent'">
                + Tambah Kontak
            </button>
        </div>

        <!-- Detail Kolaborasi -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Detail Kolaborasi</h3>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">LSD Kolaborasi</label>
                <input type="text" name="lsd_kolaborasi" placeholder="Masukan LSD kolaborasi" required 
                    value="{{ old('lsd_kolaborasi', $kolaborasi->lsd_kolaborasi) }}"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Detail Rencana</label>
                <textarea name="detail_rencana_kolaborasi" placeholder="Masukan detail rencana kolaborasi" required rows="4"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('detail_rencana_kolaborasi', $kolaborasi->detail_rencana_kolaborasi) }}</textarea>
            </div>
        </div>

        <!-- Analisis SWOT -->
        <div style="margin-bottom: 30px;">
            <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Analisis SWOT</h3>
            
            <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
                <div style="font-weight: 500; color: #495057;">Strengths</div>
                <textarea name="analisis[strength]" placeholder="Strengths" required rows="3"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('analisis.strength', $kolaborasi->analisis->strength) }}</textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
                <div style="font-weight: 500; color: #495057;">Weakness</div>
                <textarea name="analisis[weakness]" placeholder="Weakness" required rows="3"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('analisis.weakness', $kolaborasi->analisis->weakness) }}</textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
                <div style="font-weight: 500; color: #495057;">Opportunities</div>
                <textarea name="analisis[opportunities]" placeholder="Opportunities" required rows="3"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('analisis.opportunities', $kolaborasi->analisis->opportunities) }}</textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center;">
                <div style="font-weight: 500; color: #495057;">Challenges</div>
                <textarea name="analisis[challenges]" placeholder="Challenges" required rows="3"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('analisis.challenges', $kolaborasi->analisis->challenges) }}</textarea>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px;">
            <a href="{{ route('riset-kolaborasi.main') }}" 
                style="background: transparent; color: #6c757d; padding: 12px 24px; border: 1px solid #6c757d; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 500; text-decoration: none; display: flex; align-items: center; justify-content: center; height: 42px;"
                onmouseover="this.style.backgroundColor='#f8f9fa'"
                onmouseout="this.style.backgroundColor='transparent'">
                Batal
            </a>
            <button type="submit"
                    style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; width: 188px; height: 42px; display: flex; align-items: center; justify-content: center;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Simpan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let kontakIndex = {{ count(old('kontak', $kolaborasi->kontak)) }};

    // Tambah Kontak
    document.getElementById('tambah-kontak').addEventListener('click', function() {
        const html = `
            <div class="kontak-item" style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;">
                <button type="button" onclick="this.parentElement.remove()" 
                    style="position: absolute; top: 10px; right: 15px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; font-size: 16px; line-height: 1;">×</button>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama</label>
                        <input type="text" name="kontak[${kontakIndex}][nama]" placeholder="Nama" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jabatan</label>
                        <input type="text" name="kontak[${kontakIndex}][jabatan]" placeholder="Jabatan" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">No Telepon</label>
                        <input type="text" name="kontak[${kontakIndex}][no_telp]" placeholder="62" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Email</label>
                        <input type="email" name="kontak[${kontakIndex}][email]" placeholder="Email" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('kontak-container').insertAdjacentHTML('beforeend', html);
        kontakIndex++;
    });

    // Hapus Kontak - Updated untuk menggunakan event delegation
    document.addEventListener('click', function(e) {
        if(e.target.textContent === '×' && e.target.tagName === 'BUTTON') {
            e.target.closest('.kontak-item').remove();
        }
    });
});
</script>
@endsection