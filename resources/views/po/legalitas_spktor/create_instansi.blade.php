@extends('layouts.main')

@section('title', 'Tambah Legalitas Spk/Tor Atas Nama Instansi')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: #212529;">Tambah Legalitas Spk/Tor Atas Nama Instansi</h2>
        <a href="{{ route('legalitas_spktor.main') }}" style="color: #6c757d; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
            </svg>
        </a>
    </div>
    
    <form action="{{ route('legalitas_spktor.store') }}" id="formPenomoran" method="POST">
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

        <input type="hidden" name="popup" value="{{ request()->input('popup', 0) }}">
        <input type="hidden" name="jenis_form" id="jenis_form_hidden" value="Instansi">

        <div style="margin-bottom: 30px;">
            {{-- Form fields dalam grid 2 kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="jenis_instansi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Instansi</label>
                    <select name="jenis_instansi" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="Universitas">Universitas</option>
                        <option value="Lembaga/Komunitas">Lembaga/Komunitas</option>
                    </select>
                    @if($errors->has('jenis_instansi'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jenis_instansi') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="id_grup_koordinasis" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Instansi</label>
                    <select name="id_grup_koordinasis" id="id_grup_koordinasis"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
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
                    @if($errors->has('id_grup_koordinasis'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('id_grup_koordinasis') }}</div>
                    @endif
                </div>
            </div>

            <!-- Input Hidden untuk Nama Instansi -->
            <input type="hidden" name="nama_instansi" id="nama_instansi">
            
            {{-- Form Divisi Instansi --}}
            <div style="margin-bottom: 20px;">
                <label for="divisi_instansi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Divisi Instansi</label>
                <input type="text" name="divisi_instansi" id="divisi_instansi" readonly 
                    placeholder="Akan terisi otomatis dari Audiensi"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; background-color: #e9ecef;">
                @if($errors->has('divisi_instansi'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('divisi_instansi') }}</div>
                @endif
            </div>
            
            {{-- Form Program Kerjasama --}}
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program Kerjasama</label>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; background: #fff;">
                    <div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; color: #495057;">
                            <input type="checkbox" name="program_kerjasama[]" value="LEAD" style="width: 16px; height: 16px;">
                            <span>LEAD</span>
                        </label>
                    </div>
                    <div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; color: #495057;">
                            <input type="checkbox" name="program_kerjasama[]" value="HOL" style="width: 16px; height: 16px;">
                            <span>HOL</span>
                        </label>
                    </div>
                    <div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; color: #495057;">
                            <input type="checkbox" name="program_kerjasama[]" value="CLP" style="width: 16px; height: 16px;">
                            <span>CLP</span>
                        </label>
                    </div>
                    <div>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; color: #495057;">
                            <input type="checkbox" name="program_kerjasama[]" value="BCF" style="width: 16px; height: 16px;">
                            <span>BCF</span>
                        </label>
                    </div>
                </div>
                @if($errors->has('program_kerjasama'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('program_kerjasama') }}</div>
                @endif
            </div>
            
            {{-- Form Detail Rencana Kolaborasi --}}
            <div style="margin-bottom: 20px;">
                <label for="detail_rencana_kolaborasi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Detail Rencana Kolaborasi</label>
                <textarea name="detail_rencana_kolaborasi" id="detail_rencana_kolaborasi" rows="4" required
                    placeholder="Masukkan detail rencana kolaborasi"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;"></textarea>
                @if($errors->has('detail_rencana_kolaborasi'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('detail_rencana_kolaborasi') }}</div>
                @endif
            </div>

            {{-- Form fields dalam grid 2 kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="jenis_legalitas_select" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Legalitas</label>
                    <select name="jenis_legalitas" id="jenis_legalitas_select" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="SPK">SPK</option>
                        <option value="TOR">TOR</option>
                        <option value="PKS">PKS</option>
                    </select>
                    @if($errors->has('jenis_legalitas'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jenis_legalitas') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="riset_potensial_id" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Riset Potensial</label>
                    <select name="riset_potensial_id" id="riset_potensial_id" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        <option value="">-- Pilih Riset Potensial --</option>
                        {{-- Options for SPK/TOR/MoU (all riset potensials) --}}
                        @foreach ($risetPotensialsAll as $risetPotensial)
                            <option class="option-mou-spk" value="{{ $risetPotensial->id }}"
                                    data-nama="{{ $risetPotensial->nama_instansi }}"
                                    data-jenis="{{ $risetPotensial->jenis_instansi }}"
                                    data-divisi="{{ $risetPotensial->audiensi->divisi_instansi ?? '' }}"
                                    data-program_lsd="{{ $risetPotensial->program_lsd ?? '' }}"
                                    data-link_dokumen="{{ $risetPotensial->link_dokumen ?? '' }}"
                                    data-profil="{{ $risetPotensial->profil ?? '' }}">
                                {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }})
                            </option>
                        @endforeach
                        {{-- Options for PKS (only riset potensials with completed MoU) --}}
                        @foreach ($risetPotensialsMoU as $risetPotensial)
                            <option class="option-pks" value="{{ $risetPotensial->id }}" style="display:none;"
                                    data-nama="{{ $risetPotensial->nama_instansi }}"
                                    data-jenis="{{ $risetPotensial->jenis_instansi }}"
                                    data-divisi="{{ $risetPotensial->audiensi->divisi_instansi ?? '' }}"
                                    data-program_lsd="{{ $risetPotensial->program_lsd ?? '' }}"
                                    data-link_dokumen="{{ $risetPotensial->link_dokumen ?? '' }}"
                                    data-profil="{{ $risetPotensial->profil ?? '' }}">
                                {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }}) - MoU Selesai
                            </option>
                        @endforeach
                    </select>
                    @if($errors->has('riset_potensial_id'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('riset_potensial_id') }}</div>
                    @endif
                </div>
            </div>
            
            <!-- Input Hidden untuk Nama Instansi -->
            <input type="hidden" name="nama_instansi" id="nama_instansi">
            <input type="hidden" name="jenis_instansi" id="jenis_instansi_hidden">
            
            {{-- Form Status SPK/TOR --}}
            <div style="margin-bottom: 20px;">
                <label for="status_spktor" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status SPK/TOR</label>
                <select name="status_spktor" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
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
                @if($errors->has('status_spktor'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('status_spktor') }}</div>
                @endif
            </div>

            {{-- Form Nomor Surat BCF --}}
            <div style="margin-bottom: 20px;">
                <label for="nomor_surat_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat BCF</label>
                <div style="display: flex; gap: 15px;">
                    <input type="text" id="nomor_surat_bcf" name="nomor_surat_bcf" required
                        placeholder="Masukkan nomor surat BCF"
                        style="flex: 1; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <button type="button" onclick="pilihNomorSuratBCF()"
                        style="background: #28a745; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background-color 0.2s;"
                        onmouseover="this.style.backgroundColor='#218838'"
                        onmouseout="this.style.backgroundColor='#28a745'">
                        Pilih
                    </button>
                </div>
                @if($errors->has('nomor_surat_bcf'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nomor_surat_bcf') }}</div>
                @endif
            </div>

            {{-- Form fields dalam grid 2 kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="nomor_surat_mitra" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat Mitra</label>
                    <input type="text" name="nomor_surat_mitra" required
                        placeholder="Masukkan nomor surat mitra"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('nomor_surat_mitra'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nomor_surat_mitra') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="tanggal_ttd" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tanggal TTD</label>
                    <input type="date" name="tanggal_ttd" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('tanggal_ttd'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('tanggal_ttd') }}</div>
                    @endif
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="nama_pihak_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak BCF</label>
                    <input type="text" name="nama_pihak_bcf" required
                        placeholder="Masukkan nama pihak BCF"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('nama_pihak_bcf'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nama_pihak_bcf') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="nama_pihak_mitra" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak Mitra</label>
                    <input type="text" name="nama_pihak_mitra" required
                        placeholder="Masukkan nama pihak mitra"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('nama_pihak_mitra'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nama_pihak_mitra') }}</div>
                    @endif
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="jangka_waktu" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jangka Waktu (Tahun)</label>
                    <input type="number" name="jangka_waktu" required
                        placeholder="Masukkan jangka waktu"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('jangka_waktu'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jangka_waktu') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="jatuh_tempo" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo" required
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('jatuh_tempo'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jatuh_tempo') }}</div>
                    @endif
                </div>
            </div>
            
            {{-- Form Link File Spk/Tor --}}
            <div style="margin-bottom: 20px;">
                <label for="link_file_spktor" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link File Spk/Tor</label>
                <input type="url" name="link_file_spktor"
                    placeholder="https://example.com"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('link_file_spktor'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('link_file_spktor') }}</div>
                @endif
            </div>
            
            {{-- Tombol Submit --}}
            <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef;">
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisLegalitasSelect = document.getElementById('jenis_legalitas_select');
        const risetPotensialSelect = document.getElementById('riset_potensial_id');
        const divisiInstansiInput = document.getElementById('divisi_instansi');
        const namaInstansiInput = document.getElementById('nama_instansi');
        const jenisInstansiHidden = document.getElementById('jenis_instansi_hidden');

        function updateRisetPotensialOptions() {
            const selectedJenis = jenisLegalitasSelect.value;
            const optionsMoU = document.querySelectorAll('.option-mou-spk');
            const optionsPKS = document.querySelectorAll('.option-pks');

            risetPotensialSelect.innerHTML = '<option value="">-- Pilih Riset Potensial --</option>';
            divisiInstansiInput.value = '';
            namaInstansiInput.value = '';
            jenisInstansiHidden.value = '';

            if (selectedJenis === 'PKS') {
                optionsPKS.forEach(option => {
                    risetPotensialSelect.appendChild(option.cloneNode(true));
                });
            } else { // SPK or TOR
                optionsMoU.forEach(option => {
                    risetPotensialSelect.appendChild(option.cloneNode(true));
                });
            }
        }

        // Initial update on page load
        updateRisetPotensialOptions();

        // Update options when jenis_legalitas changes
        jenisLegalitasSelect.addEventListener('change', updateRisetPotensialOptions);

        // Handle changes in Riset Potensial select for auto-filling fields
        risetPotensialSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                namaInstansiInput.value = selectedOption.getAttribute('data-nama');
                jenisInstansiHidden.value = selectedOption.getAttribute('data-jenis');
                divisiInstansiInput.value = selectedOption.getAttribute('data-divisi');
            } else {
                namaInstansiInput.value = '';
                jenisInstansiHidden.value = '';
                divisiInstansiInput.value = '';
            }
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

    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('formPenomoran');
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    if(window.opener) {
                        window.opener.postMessage({
                            type: 'nomor_surat',
                            data: data.nomor_surat
                        }, window.location.origin);
                    }
                    window.close();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            });
        });
    });
</script>
@endsection