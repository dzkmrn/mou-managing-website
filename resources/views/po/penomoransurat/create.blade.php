@extends('layouts.main')

@section('title', 'Tambah Data Penomoran Surat')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: #212529;">Tambah Data Penomoran Surat</h2>
        <a href="{{ route('penomoransurat.index') }}" style="color: #6c757d; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
            </svg>
        </a>
    </div>

    {{-- ID ditambahkan ke form --}}
    <form id="penomoranSuratForm" action="{{ route('penomoransurat.store') }}" method="POST">
        @csrf

        {{-- Container untuk menampilkan error dari server (AJAX) --}}
        <div id="js-errors" class="alert-danger" style="display: none; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
            <ul style="margin-bottom: 0; padding-left: 20px;"></ul>
        </div>

        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <input type="hidden" name="id_grup_koordinasi" value="" required id="id_grup_koordinasi">

        <div style="margin-bottom: 30px;">
            {{-- Form Riset Potensial --}}
            <div style="margin-bottom: 20px;">
                <label for="riset_potensial_id" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Riset Potensial</label>
                <select id="riset_potensial_id" name="riset_potensial_id" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <option value="">Pilih Riset Potensial</option>
                    @foreach ($risetPotensials as $risetPotensial)
                        <option value="{{ $risetPotensial->id }}" 
                                data-jenis="{{ $risetPotensial->jenis_instansi }}" 
                                data-nama="{{ $risetPotensial->nama_instansi }}">
                            {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            {{-- Hidden fields for jenis_instansi and nama_instansi --}}
            <input type="hidden" id="jenis_instansi" name="jenis_instansi">
            <input type="hidden" id="nama_instansi" name="nama_instansi">

            {{-- Form Divisi Instansi --}}
            <div style="margin-bottom: 20px;">
                <label for="divisi_instansi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Divisi Instansi</label>
                <select id="divisi_instansi" name="divisi_instansi" style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff;">
                    <option value="">-- Pilih Divisi Instansi --</option>
                </select>
            </div>

            {{-- Form Jenis Surat --}}
            <div style="margin-bottom: 20px;">
                <label for="jenis_surat" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Surat</label>
                <select id="jenis_surat" name="jenis_surat" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <option value="">Pilih Jenis Surat</option>
                    <option value="Surat Permohonan Kerjasama">Surat Permohonan Kerjasama</option>
                    <option value="Surat Undangan Audiensi">Surat Undangan Audiensi</option>
                    <option value="MoU">MoU (Nota Kesepahaman)</option>
                    <option value="PKS">PKS (Perjanjian Kerjasama)</option>
                    <option value="IA">IA (Implementation Agreement)</option>
                    <option value="SPK">SPK (Surat Pernyataan Komitmen)</option>
                </select>
            </div>

            {{-- Form Penomoran Surat --}}
            <div style="margin-bottom: 20px;">
                <label for="penomoran_surat" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Penomoran Surat</label>
                <input id="penomoran_surat" type="text" name="penomoran_surat" required readonly
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; background-color: #f8f9fa;">
            </div>

            {{-- Form Grid Kelas, Program, Bulan, Tahun --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                {{-- Form Kelas --}}
                <div>
                    <label for="kelas" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Kelas</label>
                    <select name="kelas" id="kelas" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="">Pilih Kelas</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                    </select>
                </div>

                {{-- Form Sub Klasifikasi --}}
                <div>
                    <label for="sub_klasifikasi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Sub Klasifikasi</label>
                    <select id="sub_klasifikasi" name="sub_klasifikasi" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="">Pilih Sub Klasifikasi</option>
                    </select>
                </div>
            </div>

            {{-- Form Program --}}
            <div style="margin-bottom: 20px;">
                <label for="program" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program</label>
                <select id="program" name="program" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <option value="">Pilih Program</option>
                    <option value="1">Pengabdian Masyarakat</option>
                    <option value="2">Penelitian dan Inovasi</option>
                    <option value="3">Kerjasama Industri</option>
                    <option value="4">Pengembangan SDM</option>
                    <option value="5">Pendidikan dan Pelatihan</option>
                </select>
            </div>

            {{-- Form Grid Bulan dan Tahun --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                {{-- Form Bulan --}}
                <div>
                    <label for="bulan" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Bulan</label>
                    <select id="bulan" name="bulan" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="">Pilih Bulan</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>

                {{-- Form Tahun --}}
                <div>
                    <label for="tahun" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tahun</label>
                    <input id="tahun" type="number" name="tahun" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                </div>
            </div>

            {{-- Form Tujuan dan Perihal Surat --}}
            <div style="margin-bottom: 20px;">
                <label for="tujuan_perihal_surat" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tujuan dan Perihal Surat</label>
                <input type="text" name="tujuan_perihal_surat" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>

            {{-- Tombol Submit --}}
            <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef;">
                @if(request()->has('popup'))
                    <button type="button" onclick="kirimDanGunakanNomorSurat()"
                        style="background: #28a745; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; display: flex; align-items: center; justify-content: center;"
                        onmouseover="this.style.backgroundColor='#1e7e34'"
                        onmouseout="this.style.backgroundColor='#28a745'">
                        Gunakan Nomor Surat
                    </button>
                @endif
                <button type="submit"
                    style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; display: flex; align-items: center; justify-content: center;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Simpan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Data grup koordinasi dari server
    const grupKoordinasiData = [
        @foreach ($grupKoordinasis as $grupKoordinasi)
            {
                id: {{ $grupKoordinasi->id }},
                risetPotensialId: {{ $grupKoordinasi->riset_potensial_id ?? 'null' }},
                divisiInstansi: "{{ $grupKoordinasi->divisi_instansi }}"
            },
        @endforeach
    ];
    
    // Ketika riset potensial dipilih
    const risetPotensialSelect = document.getElementById('riset_potensial_id');
    const divisiInstansiSelect = document.getElementById('divisi_instansi');
    const jenisInstansiInput = document.getElementById('jenis_instansi');
    const namaInstansiInput = document.getElementById('nama_instansi');
    const idGrupKoordinasiInput = document.getElementById('id_grup_koordinasi');
    
    risetPotensialSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const selectedRisetPotensialId = this.value;
        
        if (selectedOption && selectedRisetPotensialId) {
            jenisInstansiInput.value = selectedOption.dataset.jenis;
            namaInstansiInput.value = selectedOption.dataset.nama;
        } else {
            jenisInstansiInput.value = '';
            namaInstansiInput.value = '';
        }
        
        divisiInstansiSelect.innerHTML = '<option value="">Pilih Divisi Instansi</option>';
        
        if (selectedRisetPotensialId) {
            const filteredGrupKoordinasi = grupKoordinasiData.filter(grup => 
                grup.risetPotensialId == selectedRisetPotensialId
            );
            
            filteredGrupKoordinasi.forEach(grup => {
                const option = document.createElement('option');
                option.value = grup.divisiInstansi;
                option.textContent = grup.divisiInstansi;
                option.dataset.grupId = grup.id;
                divisiInstansiSelect.appendChild(option);
            });
        }
        generateNomorSurat();
    });
    
    divisiInstansiSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.dataset.grupId) {
            idGrupKoordinasiInput.value = selectedOption.dataset.grupId;
        } else {
            idGrupKoordinasiInput.value = '';
        }
        generateNomorSurat();
    });
    
    function generateNomorSurat() {
        const risetPotensialSelect = document.getElementById('riset_potensial_id');
        const kelasSelect = document.getElementById('kelas');
        const subKlasifikasiSelect = document.getElementById('sub_klasifikasi');
        const programSelect = document.getElementById('program');
        const bulanSelect = document.getElementById('bulan');
        const tahunInput = document.getElementById('tahun');
        const jenisSelect = document.getElementById('jenis_surat');
        const divisiSelect = document.getElementById('divisi_instansi');
        const penomoranSuratInput = document.getElementById('penomoran_surat');
        
        if (risetPotensialSelect.value && kelasSelect.value && subKlasifikasiSelect.value && 
            programSelect.value && bulanSelect.value && tahunInput.value && 
            jenisSelect.value && divisiSelect.value) {
            
            const nomorUrut = Math.floor(1000 + Math.random() * 9000);
            
            function numberToRomanRepresentation(number) {
                const map = { 'M': 1000, 'CM': 900, 'D': 500, 'CD': 400, 'C': 100, 'XC': 90, 'L': 50, 'XL': 40, 'X': 10, 'IX': 9, 'V': 5, 'IV': 4, 'I': 1 };
                let result = '';
                let num = parseInt(number);
                for (let roman in map) {
                    while (num >= map[roman]) {
                        result += roman;
                        num -= map[roman];
                    }
                }
                return result;
            }
            
            const bulanRomawi = numberToRomanRepresentation(bulanSelect.value);
            
            // Mengambil singkatan dari jenis surat, misal "MoU" dari "MoU (Nota Kesepahaman)"
            const jenisSingkatan = jenisSelect.options[jenisSelect.selectedIndex].value;

            const formatNomorSurat = `${nomorUrut}/BCF/${jenisSingkatan}/${bulanRomawi}/${tahunInput.value}`;
            
            penomoranSuratInput.value = formatNomorSurat;
        } else {
            penomoranSuratInput.value = '';
        }
    }
    
    document.getElementById('kelas').addEventListener('change', function() {
        updateSubKlasifikasi();
        generateNomorSurat();
    });
    document.getElementById('sub_klasifikasi').addEventListener('change', generateNomorSurat);
    document.getElementById('program').addEventListener('change', generateNomorSurat);
    document.getElementById('bulan').addEventListener('change', generateNomorSurat);
    document.getElementById('tahun').addEventListener('input', generateNomorSurat);
    document.getElementById('jenis_surat').addEventListener('change', generateNomorSurat);
    
    function updateSubKlasifikasi() {
        const kelasSelect = document.getElementById('kelas');
        const subKlasifikasiSelect = document.getElementById('sub_klasifikasi');
        
        subKlasifikasiSelect.innerHTML = '<option value="">Pilih Sub Klasifikasi</option>';
        
        const subKlasifikasiOptions = {
            'A': ['1A', '2A', '3A'],
            'B': ['1B', '2B', '3B'],
            'C': ['1C', '2C', '3C']
        };

        if (kelasSelect.value in subKlasifikasiOptions) {
            subKlasifikasiOptions[kelasSelect.value].forEach(sub => {
                const option = document.createElement('option');
                option.value = sub;
                option.textContent = sub;
                subKlasifikasiSelect.appendChild(option);
            });
        }
    }
    
    updateSubKlasifikasi();
    
    // Expose functions to global scope to be accessible by onclick attributes
    window.generateNomorSurat = generateNomorSurat;
    window.kirimDanSimpanNomorSurat = kirimDanSimpanNomorSurat;
});

// FUNGSI BARU: Kirim data ke server (simpan) lalu kirim nomor surat ke parent
async function kirimDanGunakanNomorSurat() {
    const nomorSurat = document.getElementById('penomoran_surat').value;
    if (!nomorSurat) {
        alert('Silahkan isi semua field untuk generate nomor surat terlebih dahulu!');
        return;
    }
    if (window.opener) {
        window.opener.postMessage({
            type: 'nomor_surat',
            data: nomorSurat
        }, window.location.origin);
        setTimeout(() => window.close(), 100);
    } else {
        alert('Halaman parent tidak ditemukan!');
    }
}
</script>
@endsection