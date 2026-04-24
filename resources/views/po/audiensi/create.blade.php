<form action="{{ route('audiensi.store') }}" method="POST" style="width: 100%;">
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
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

    <div style="margin-bottom: 30px;">
        {{-- Form Riset Potensial --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Riset Potensial</label>
            <div style="position: relative;">
                <div id="riset-potensial-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleRisetPotensialDropdown()">
                    <span id="riset-potensial-display">-- Pilih Riset Potensial --</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="riset-potensial-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="riset-potensial-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px; max-height: 200px; overflow-y: auto;">
                        @foreach ($risetPotensials as $risetPotensial)
                            <div onclick="selectRisetPotensial('{{ $risetPotensial->id }}', '{{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }})')" 
                                style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }}) - Status: {{ $risetPotensial->status_kontrak }}
                            </div>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="riset_potensial_id" id="riset_potensial_id" value="{{ old('riset_potensial_id') }}" required>
            </div>
        </div>

        {{-- Form Divisi Instansi --}}
        <div style="margin-bottom: 20px;">
            <label for="divisi_instansi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Divisi Instansi</label>
            <input type="text" name="divisi_instansi" id="divisi_instansi" value="{{ old('divisi_instansi') }}" required 
                placeholder="Masukkan divisi instansi"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Tanggal dan Jam --}}
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="tanggal" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>
            <div>
                <label for="jam" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jam</label>
                <input type="time" name="jam" id="jam" value="{{ old('jam') }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            </div>
        </div>

        {{-- Form Jenis dan Status Audiensi --}}
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Audiensi</label>
                <div style="position: relative;">
                    <div id="jenis-audiensi-dropdown" 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleJenisAudiensiDropdown()">
                        <span id="jenis-audiensi-display">Pilih jenis audiensi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="jenis-audiensi-arrow">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="jenis-audiensi-options" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px;">
                            <div onclick="selectJenisAudiensi('Online')" 
                                style="width: 112px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; background: #DBF7FD; color: #0DCAF0; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#DBF7FD'">
                                Online
                            </div>
                            <div onclick="selectJenisAudiensi('Offline')" 
                                style="width: 112px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; background: #E6E6E6; color: #999999; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#E6E6E6'">
                                Offline
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="jenis_audiensi" name="jenis_audiensi" value="{{ old('jenis_audiensi') }}" required>
                </div>
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status Audiensi</label>
                <div style="position: relative;">
                    <div id="status-audiensi-dropdown" 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleStatusAudiensiDropdown()">
                        <span id="status-audiensi-display">Pilih status audiensi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="status-audiensi-arrow">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="status-audiensi-options" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px;">
                            <div onclick="selectStatusAudiensi('Belum audiensi')" 
                                style="width: 162px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; background: #FAE1E3; color: #DC3545; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#FAE1E3'">
                                Belum audiensi
                            </div>
                            <div onclick="selectStatusAudiensi('Re-audiensi')" 
                                style="width: 162px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; background: #FFF6DA; color: #FFC107; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#FFF6DA'">
                                Re-audiensi
                            </div>
                            <div onclick="selectStatusAudiensi('Selesai')" 
                                style="width: 162px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; background: #DFF2E3; color: #28A745; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#DFF2E3'">
                                Selesai
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="status_audiensi" name="status_audiensi" value="{{ old('status_audiensi') }}" required>
                </div>
            </div>
        </div>

        {{-- Form Tempat Audiensi --}}
        <div style="margin-bottom: 20px;">
            <label for="tempat_audiensi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tempat Audiensi</label>
            <input type="text" name="tempat_audiensi" id="tempat_audiensi" value="{{ old('tempat_audiensi') }}" required
                placeholder="Masukkan tempat audiensi"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Link Dokumentasi --}}
        <div style="margin-bottom: 20px;">
            <label for="link_dokumentasi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link Dokumentasi</label>
            <input type="url" name="link_dokumentasi" id="link_dokumentasi" value="{{ old('link_dokumentasi') }}"
                placeholder="https://example.com"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Catatan Tambahan --}}
        <div style="margin-bottom: 20px;">
            <label for="catatan_tambahan" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Catatan Tambahan</label>
            <textarea name="catatan_tambahan" id="catatan_tambahan" rows="4" 
                placeholder="Masukkan catatan tambahan (opsional)"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('catatan_tambahan') }}</textarea>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize displays on page load
        initializeRisetPotensialDisplay();
        initializeJenisAudiensiDisplay();
        initializeStatusAudiensiDisplay();
    });

    // ====== RISET POTENSIAL DROPDOWN FUNCTIONALITY ==========
    function toggleRisetPotensialDropdown() {
        const dropdown = document.getElementById('riset-potensial-options');
        const arrow = document.getElementById('riset-potensial-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                // Close other dropdowns first
                closeAllDropdowns();
                // Open dropdown with smooth animation
                dropdown.style.maxHeight = '220px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                // Close dropdown with smooth animation
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectRisetPotensial(id, displayText) {
        document.getElementById('riset_potensial_id').value = id;
        document.getElementById('riset-potensial-display').textContent = displayText;
        document.getElementById('riset-potensial-display').style.color = '#495057';
        
        // Close dropdown
        const dropdown = document.getElementById('riset-potensial-options');
        const arrow = document.getElementById('riset-potensial-arrow');
        
        if (dropdown && arrow) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function initializeRisetPotensialDisplay() {
        const selectedId = document.getElementById('riset_potensial_id').value;
        const display = document.getElementById('riset-potensial-display');
        
        if (selectedId && display) {
            // Find the selected option text
            const options = document.querySelectorAll('#riset-potensial-options div[onclick]');
            options.forEach(option => {
                if (option.getAttribute('onclick').includes(`'${selectedId}'`)) {
                    const text = option.textContent.trim();
                    const parts = text.split(' - Status:');
                    display.textContent = parts[0];
                    display.style.color = '#495057';
                }
            });
        }
    }

    // ====== JENIS AUDIENSI DROPDOWN FUNCTIONALITY ==========
    function toggleJenisAudiensiDropdown() {
        const dropdown = document.getElementById('jenis-audiensi-options');
        const arrow = document.getElementById('jenis-audiensi-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                // Close other dropdowns first
                closeAllDropdowns();
                // Open dropdown with smooth animation
                dropdown.style.maxHeight = '120px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                // Close dropdown with smooth animation
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectJenisAudiensi(jenis) {
        document.getElementById('jenis_audiensi').value = jenis;
        document.getElementById('jenis-audiensi-display').textContent = jenis;
        document.getElementById('jenis-audiensi-display').style.color = '#495057';
        
        // Close dropdown
        const dropdown = document.getElementById('jenis-audiensi-options');
        const arrow = document.getElementById('jenis-audiensi-arrow');
        
        if (dropdown && arrow) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function initializeJenisAudiensiDisplay() {
        const selectedJenis = document.getElementById('jenis_audiensi').value;
        const display = document.getElementById('jenis-audiensi-display');
        
        if (selectedJenis && display) {
            display.textContent = selectedJenis;
            display.style.color = '#495057';
        }
    }

    // ====== STATUS AUDIENSI DROPDOWN FUNCTIONALITY ==========
    function toggleStatusAudiensiDropdown() {
        const dropdown = document.getElementById('status-audiensi-options');
        const arrow = document.getElementById('status-audiensi-arrow');
        
        if (dropdown && arrow) {
            const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
            
            if (!isOpen) {
                // Close other dropdowns first
                closeAllDropdowns();
                // Open dropdown with smooth animation
                dropdown.style.maxHeight = '160px';
                dropdown.style.opacity = '1';
                dropdown.style.transform = 'translateY(0)';
                dropdown.style.visibility = 'visible';
                arrow.style.transform = 'rotate(90deg)';
            } else {
                // Close dropdown with smooth animation
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.style.visibility = 'hidden';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    }

    function selectStatusAudiensi(status) {
        document.getElementById('status_audiensi').value = status;
        document.getElementById('status-audiensi-display').textContent = status;
        document.getElementById('status-audiensi-display').style.color = '#495057';
        
        // Close dropdown
        const dropdown = document.getElementById('status-audiensi-options');
        const arrow = document.getElementById('status-audiensi-arrow');
        
        if (dropdown && arrow) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    function initializeStatusAudiensiDisplay() {
        const selectedStatus = document.getElementById('status_audiensi').value;
        const display = document.getElementById('status-audiensi-display');
        
        if (selectedStatus && display) {
            display.textContent = selectedStatus;
            display.style.color = '#495057';
        }
    }

    // ====== HELPER FUNCTION TO CLOSE ALL DROPDOWNS ==========
    function closeAllDropdowns() {
        // Close Riset Potensial
        const risetDropdown = document.getElementById('riset-potensial-options');
        const risetArrow = document.getElementById('riset-potensial-arrow');
        if (risetDropdown && risetArrow) {
            risetDropdown.style.maxHeight = '0';
            risetDropdown.style.opacity = '0';
            risetDropdown.style.transform = 'translateY(-10px)';
            risetDropdown.style.visibility = 'hidden';
            risetArrow.style.transform = 'rotate(0deg)';
        }

        // Close Jenis Audiensi
        const jenisDropdown = document.getElementById('jenis-audiensi-options');
        const jenisArrow = document.getElementById('jenis-audiensi-arrow');
        if (jenisDropdown && jenisArrow) {
            jenisDropdown.style.maxHeight = '0';
            jenisDropdown.style.opacity = '0';
            jenisDropdown.style.transform = 'translateY(-10px)';
            jenisDropdown.style.visibility = 'hidden';
            jenisArrow.style.transform = 'rotate(0deg)';
        }

        // Close Status Audiensi
        const statusDropdown = document.getElementById('status-audiensi-options');
        const statusArrow = document.getElementById('status-audiensi-arrow');
        if (statusDropdown && statusArrow) {
            statusDropdown.style.maxHeight = '0';
            statusDropdown.style.opacity = '0';
            statusDropdown.style.transform = 'translateY(-10px)';
            statusDropdown.style.visibility = 'hidden';
            statusArrow.style.transform = 'rotate(0deg)';
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const allDropdowns = [
            'riset-potensial-dropdown', 'riset-potensial-options',
            'jenis-audiensi-dropdown', 'jenis-audiensi-options',
            'status-audiensi-dropdown', 'status-audiensi-options'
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