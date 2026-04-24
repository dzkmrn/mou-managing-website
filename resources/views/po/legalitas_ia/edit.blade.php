<form action="{{ route('legalitas_ia.update', $legalitasIa->id) }}" method="POST" id="form-legalitas-ia-edit">
    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
            <ul style="margin-bottom: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @method('PUT')
    @csrf

        <div style="margin-bottom: 30px;">
            <!-- MoU -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">MoU</label>
                <div style="position: relative;">
                    <div id="mou-dropdown" 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleMouDropdown()">
                        <span id="mou-display">
                            @if($legalitasIa->legalitas_moupks_id)
                                @php
                                    $selectedMou = $mous->where('id', $legalitasIa->legalitas_moupks_id)->first();
                                @endphp
                                {{ $selectedMou && $selectedMou->risetPotensial ? $selectedMou->risetPotensial->nama_instansi . ' (' . $selectedMou->risetPotensial->jenis_instansi . ')' : '-- Pilih MoU --' }}
                            @else
                                -- Pilih MoU --
                            @endif
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="mou-arrow">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="mou-options" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px; max-height: 200px; overflow-y: auto;">
                            @if(count($mous) == 0)
                                <div style="padding: 10px; margin: 2px 0; color: #6c757d; font-size: 14px; font-style: italic;">
                                    Belum ada MoU dengan data instansi lengkap
                                </div>
                            @else
                                @foreach ($mous as $mou)
                                    @if($mou->risetPotensial)
                                        <div onclick="selectMou('{{ $mou->id }}', '{{ $mou->risetPotensial->nama_instansi }}', '{{ $mou->risetPotensial->jenis_instansi }}', '{{ $mou->divisi_instansi }}')"
                                            style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; {{ $legalitasIa->legalitas_moupks_id == $mou->id ? 'background-color: #E7EDF4; color: #0D4690;' : 'color: #495057;' }}"
                                            onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                            onmouseout="this.style.backgroundColor='{{ $legalitasIa->legalitas_moupks_id == $mou->id ? '#E7EDF4' : 'transparent' }}'">
                                            {{ $mou->risetPotensial->nama_instansi }} ({{ $mou->risetPotensial->jenis_instansi }})
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="legalitas_moupks_id" id="legalitas_moupks_id" value="{{ $legalitasIa->legalitas_moupks_id }}" required>
                </div>
            </div>
            @php
                $selectedMou = $mous->where('id', $legalitasIa->legalitas_moupks_id)->first();
            @endphp

            <!-- Data dari MoU -->
            <div style="margin-bottom: 20px;">
                <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Data dari MoU</h3>
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #e0e0e0;">
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Nama Instansi</label>
                            <div id="nama_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057; font-size: 14px;">
                                {{ $selectedMou && $selectedMou->risetPotensial ? $selectedMou->risetPotensial->nama_instansi : '-' }}
                            </div>
                            <input type="hidden" name="nama_instansi" id="nama_instansi" value="{{ $selectedMou && $selectedMou->risetPotensial ? $selectedMou->risetPotensial->nama_instansi : '' }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Jenis Instansi</label>
                            <div id="jenis_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057; font-size: 14px;">
                                {{ $selectedMou && $selectedMou->risetPotensial ? $selectedMou->risetPotensial->jenis_instansi : '-' }}
                            </div>
                            <input type="hidden" name="jenis_instansi" id="jenis_instansi" value="{{ $selectedMou && $selectedMou->risetPotensial ? $selectedMou->risetPotensial->jenis_instansi : '' }}">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Divisi Instansi</label>
                            <div id="divisi_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057; font-size: 14px;">
                                {{ $selectedMou ? $selectedMou->divisi_instansi : '-' }}
                            </div>
                            <input type="hidden" name="divisi_instansi" id="divisi_instansi_hidden" value="{{ $selectedMou ? $selectedMou->divisi_instansi : '' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Kerjasama -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status Kerjasama</label>
                <div style="position: relative;">
                    <div id="status-kerjasama-dropdown" 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleStatusKerjasamaDropdown()">
                        <span id="status-kerjasama-display">{{ $legalitasIa->status_kerjasama ?: 'Pilih status kerjasama' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="status-kerjasama-arrow">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="status-kerjasama-options" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px;">
                            @foreach(['Aktif', 'Tidak Aktif', 'Dalam Proses'] as $status)
                                <div onclick="selectStatusKerjasama('{{ $status }}')" 
                                    style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; {{ $legalitasIa->status_kerjasama == $status ? 'background-color: #E7EDF4; color: #0D4690;' : 'color: #495057;' }}"
                                    onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                    onmouseout="this.style.backgroundColor='{{ $legalitasIa->status_kerjasama == $status ? '#E7EDF4' : 'transparent' }}'">
                                    {{ $status }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" name="status_kerjasama" id="status_kerjasama" value="{{ $legalitasIa->status_kerjasama }}" required>
                </div>
            </div>

            <!-- Tahun Implementasi dan Program Kerjasama -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <!-- Tahun Implementasi -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tahun Implementasi</label>
                    <input type="number" name="tahun_implementasi_kerjasama" min="2000" max="2099" required 
                        value="{{ $legalitasIa->tahun_implementasi_kerjasama }}" placeholder="Masukkan tahun implementasi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                </div>

                <!-- Program Kerjasama -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program Kerjasama</label>
                    <div style="position: relative;">
                        <div id="program-kerjasama-dropdown" 
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleProgramKerjasamaDropdown()">
                            <span id="program-kerjasama-display">{{ $legalitasIa->program_kerjasama ?: 'Pilih program kerjasama' }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                                style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="program-kerjasama-arrow">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                            </svg>
                        </div>
                        <div id="program-kerjasama-options" 
                            style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                            <div style="padding: 5px;">
                                @foreach(['LEAD', 'HOL', 'CLP', 'BCF'] as $program)
                                    <div onclick="selectProgramKerjasama('{{ $program }}')" 
                                        style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; {{ $legalitasIa->program_kerjasama == $program ? 'background-color: #E7EDF4; color: #0D4690;' : 'color: #495057;' }}"
                                        onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                        onmouseout="this.style.backgroundColor='{{ $legalitasIa->program_kerjasama == $program ? '#E7EDF4' : 'transparent' }}'">
                                        {{ $program }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" name="program_kerjasama" id="program_kerjasama" value="{{ $legalitasIa->program_kerjasama }}" required>
                    </div>
                </div>
            </div>

            <!-- Nomor Surat BCF -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat BCF</label>
                <div style="display: flex; gap: 10px;">
                    <input type="text" id="nomor_surat_bcf" name="nomor_surat_bcf" required 
                        value="{{ $legalitasIa->nomor_surat_bcf }}" placeholder="Masukkan nomor surat BCF"
                        style="flex: 1; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    <button type="button" onclick="pilihNomorSuratBCF()" 
                        style="background: #28a745; color: white; padding: 12px 15px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; transition: background-color 0.2s;"
                        onmouseover="this.style.backgroundColor='#218838'"
                        onmouseout="this.style.backgroundColor='#28a745'">
                        Pilih
                    </button>
                </div>
            </div>

            <!-- Form Fields Grid -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <!-- Nomor Surat Mitra -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat Mitra</label>
                    <input type="text" name="nomor_surat_mitra" required 
                        value="{{ $legalitasIa->nomor_surat_mitra }}" placeholder="Masukkan nomor surat mitra"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                </div>

                <!-- Nama Pihak BCF -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak BCF</label>
                    <input type="text" name="nama_pihak_bcf" required 
                        value="{{ $legalitasIa->nama_pihak_bcf }}" placeholder="Masukkan nama pihak BCF"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                </div>
            </div>

            <!-- Nama Pembimbing Mahasiswa -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pembimbing Mahasiswa</label>
                <input type="text" name="nama_pembimbing_mahasiswa" required 
                    value="{{ $legalitasIa->nama_pembimbing_mahasiswa }}" placeholder="Masukkan nama pembimbing mahasiswa"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>

            <!-- Link File IA -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link File IA</label>
                <input type="url" name="link_file_ia" 
                    value="{{ $legalitasIa->link_file_ia }}" placeholder="https://example.com/file-ia"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 30px;">
            <a href="{{ route('legalitas_ia.main') }}" 
                style="background: transparent; color: #6c757d; padding: 12px 24px; border: 1px solid #6c757d; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 500; text-decoration: none; display: flex; align-items: center; justify-content: center; height: 42px;"
                onmouseover="this.style.backgroundColor='#f8f9fa'"
                onmouseout="this.style.backgroundColor='transparent'">
                Kembali
            </a>
            <button type="submit"
                style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: background-color 0.2s; width: 188px; height: 42px; display: flex; align-items: center; justify-content: center;"
                onmouseover="this.style.backgroundColor='#0A3A75'"
                onmouseout="this.style.backgroundColor='#0D4690'">
                Perbarui Data
            </button>
        </div>
    </form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize displays on page load
        initializeMouDisplay();
        initializeStatusKerjasamaDisplay();
        initializeProgramKerjasamaDisplay();
        
        // Handle komunikasi popup
        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin) return;
            
            if (event.data.type === 'nomor_surat') {
                document.getElementById('nomor_surat_bcf').value = event.data.data;
            }
        });
    });

    // ========== MOU DROPDOWN FUNCTIONALITY ==========
    function toggleMouDropdown() {
        const dropdown = document.getElementById('mou-options');
        const arrow = document.getElementById('mou-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                closeAllDropdowns();
                dropdown.style.maxHeight = '220px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectMou(id, nama, jenis, divisi) {
        document.getElementById('legalitas_moupks_id').value = id;
        document.getElementById('mou-display').textContent = nama + ' (' + jenis + ')';
        document.getElementById('mou-display').style.color = '#495057';

        // Update instansi data
        document.getElementById('nama_instansi').value = nama;
        document.getElementById('jenis_instansi').value = jenis;
        document.getElementById('divisi_instansi_hidden').value = divisi;
        document.getElementById('nama_instansi_display').textContent = nama || '-';
        document.getElementById('jenis_instansi_display').textContent = jenis || '-';
        document.getElementById('divisi_instansi_display').textContent = divisi || '-';

        closeDropdown('mou');
    }

    function initializeMouDisplay() {
        const nama = document.getElementById('nama_instansi').value;
        const jenis = document.getElementById('jenis_instansi').value;
        const divisi = document.getElementById('divisi_instansi_hidden').value;
        console.log('Nama:', nama, 'Jenis:', jenis, 'Divisi:', divisi); // Debug log

        document.getElementById('nama_instansi_display').textContent = nama || '-';
        document.getElementById('jenis_instansi_display').textContent = jenis || '-';
        document.getElementById('divisi_instansi_display').textContent = divisi || '-';
    }

    // ========== STATUS KERJASAMA DROPDOWN FUNCTIONALITY ==========
    function toggleStatusKerjasamaDropdown() {
        const dropdown = document.getElementById('status-kerjasama-options');
        const arrow = document.getElementById('status-kerjasama-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                closeAllDropdowns();
                dropdown.style.maxHeight = '150px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectStatusKerjasama(status) {
        document.getElementById('status_kerjasama').value = status;
        document.getElementById('status-kerjasama-display').textContent = status;
        document.getElementById('status-kerjasama-display').style.color = '#495057';
        
        closeDropdown('status-kerjasama');
    }

    function initializeStatusKerjasamaDisplay() {
        const selectedStatus = document.getElementById('status_kerjasama').value;
        const display = document.getElementById('status-kerjasama-display');
        
        if (selectedStatus && display) {
            display.textContent = selectedStatus;
            display.style.color = '#495057';
        }
    }

    // ========== PROGRAM KERJASAMA DROPDOWN FUNCTIONALITY ==========
    function toggleProgramKerjasamaDropdown() {
        const dropdown = document.getElementById('program-kerjasama-options');
        const arrow = document.getElementById('program-kerjasama-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                closeAllDropdowns();
                dropdown.style.maxHeight = '180px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectProgramKerjasama(program) {
        document.getElementById('program_kerjasama').value = program;
        document.getElementById('program-kerjasama-display').textContent = program;
        document.getElementById('program-kerjasama-display').style.color = '#495057';
        
        closeDropdown('program-kerjasama');
    }

    function initializeProgramKerjasamaDisplay() {
        const selectedProgram = document.getElementById('program_kerjasama').value;
        const display = document.getElementById('program-kerjasama-display');
        
        if (selectedProgram && display) {
            display.textContent = selectedProgram;
            display.style.color = '#495057';
        }
    }

    // ========== HELPER FUNCTIONS ==========
    function closeDropdown(type) {
        const dropdown = document.getElementById(`${type}-options`);
        const arrow = document.getElementById(`${type}-arrow`);
        
        if (dropdown && arrow) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function closeAllDropdowns() {
        ['mou', 'status-kerjasama', 'program-kerjasama'].forEach(type => {
            closeDropdown(type);
        });
    }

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

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const allDropdowns = [
            'mou-dropdown', 'mou-options',
            'status-kerjasama-dropdown', 'status-kerjasama-options',
            'program-kerjasama-dropdown', 'program-kerjasama-options'
        ];
        
        let clickedInsideDropdown = false;
        
        for (let id of allDropdowns) {
            const element = document.getElementById(id);
            if (element && element.contains(event.target)) {
                clickedInsideDropdown = true;
                break;
            }
        }
        
        if (!clickedInsideDropdown) {
            closeAllDropdowns();
        }
    });
</script>