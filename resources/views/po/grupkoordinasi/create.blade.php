<form action="{{ route('grupkoordinasi.store') }}" method="POST" id="form-grupkoordinasi">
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

    <div style="margin-bottom: 30px;">
        {{-- Riset Potensial Dropdown --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Riset Potensial</label>
            <div style="position: relative;">
                <div id="riset-potensial-dropdown"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleRisetPotensialDropdown()">
                    <span id="riset-potensial-display">
                        {{ old('riset_potensial_id') 
                            ? optional($risetPotensials->where('id', old('riset_potensial_id'))->first())->nama_instansi . ' (' . optional($risetPotensials->where('id', old('riset_potensial_id'))->first())->jenis_instansi . ')' 
                            : '-- Pilih Riset Potensial --' }}
                    </span>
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
                                {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }})
                            </div>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="riset_potensial_id" id="riset_potensial_id" value="{{ old('riset_potensial_id') }}" required>
            </div>
            @if($errors->has('riset_potensial_id'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('riset_potensial_id') }}</div>
            @endif
        </div>

        {{-- Data dari Audiensi --}}
        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #e9ecef;">
            <h3 style="font-size: 18px; font-weight: 600; color: #495057; margin-bottom: 20px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Data dari Audiensi</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Nama Instansi</label>
                    <div id="nama_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057;">-</div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Jenis Instansi</label>
                    <div id="jenis_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057;">-</div>
                </div>
            </div>
        </div>

        {{-- Form Divisi Instansi --}}
       <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Divisi Instansi</label>
            <div style="position: relative;">
                <div id="divisi-instansi-dropdown"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleDivisiInstansiDropdown()">
                    <span id="divisi-instansi-display">
                        {{ old('divisi_instansi') ? old('divisi_instansi') : '-- Pilih Divisi Instansi --' }}
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="divisi-instansi-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="divisi-instansi-options"
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px; max-height: 200px; overflow-y: auto;" id="divisi-instansi-list">
                        {{-- Opsi akan diisi lewat JS --}}
                    </div>
                </div>
                <input type="hidden" name="divisi_instansi" id="divisi_instansi" value="{{ old('divisi_instansi') }}" required>
            </div>
            @if($errors->has('divisi_instansi'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('divisi_instansi') }}</div>
            @endif
        </div>
        {{-- Form Link Grup --}}
        <div style="margin-bottom: 20px;">
            <label for="link_grup" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link Grup</label>
            <input type="url" name="link_grup" id="link_grup" value="{{ old('link_grup') }}" required
                placeholder="Masukkan link grup (WhatsApp, Telegram, dll)"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            @if($errors->has('link_grup'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('link_grup') }}</div>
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
<script>
// Dropdown animasi & icon sama persis audiensi
function toggleRisetPotensialDropdown() {
    const options = document.getElementById('riset-potensial-options');
    const arrow = document.getElementById('riset-potensial-arrow');
    if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
        options.style.maxHeight = '220px';
        options.style.opacity = '1';
        options.style.visibility = 'visible';
        options.style.transform = 'translateY(0)';
        arrow.style.transform = 'rotate(90deg)';
    } else {
        options.style.maxHeight = '0';
        options.style.opacity = '0';
        options.style.visibility = 'hidden';
        options.style.transform = 'translateY(-10px)';
        arrow.style.transform = 'rotate(0deg)';
    }
}
function toggleDivisiInstansiDropdown() {
    const options = document.getElementById('divisi-instansi-options');
    const arrow = document.getElementById('divisi-instansi-arrow');
    if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
        options.style.maxHeight = '220px';
        options.style.opacity = '1';
        options.style.visibility = 'visible';
        options.style.transform = 'translateY(0)';
        arrow.style.transform = 'rotate(90deg)';
    } else {
        options.style.maxHeight = '0';
        options.style.opacity = '0';
        options.style.visibility = 'hidden';
        options.style.transform = 'translateY(-10px)';
        arrow.style.transform = 'rotate(0deg)';
    }
}
function selectDivisiInstansi(value) {
    document.getElementById('divisi_instansi').value = value;
    document.getElementById('divisi-instansi-display').textContent = value;
    document.getElementById('divisi-instansi-display').style.color = '#495057';
    toggleDivisiInstansiDropdown();
}
function selectRisetPotensial(id, text) {
    document.getElementById('riset_potensial_id').value = id;
    document.getElementById('riset-potensial-display').textContent = text;
    document.getElementById('riset-potensial-display').style.color = '#495057';
    toggleRisetPotensialDropdown();
    // Fetch data audiensi
    updateDisplayData(id);
}

// Tutup dropdown jika klik di luar
document.addEventListener('click', function(e) {
    // Riset Potensial
    const risetDropdown = document.getElementById('riset-potensial-dropdown');
    const risetOptions = document.getElementById('riset-potensial-options');
    if (risetDropdown && risetOptions && !risetDropdown.contains(e.target) && !risetOptions.contains(e.target)) {
        risetOptions.style.maxHeight = '0';
        risetOptions.style.opacity = '0';
        risetOptions.style.visibility = 'hidden';
        risetOptions.style.transform = 'translateY(-10px)';
        document.getElementById('riset-potensial-arrow').style.transform = 'rotate(0deg)';
    }
    // Divisi Instansi
    const divisiDropdown = document.getElementById('divisi-instansi-dropdown');
    const divisiOptions = document.getElementById('divisi-instansi-options');
    if (divisiDropdown && divisiOptions && !divisiDropdown.contains(e.target) && !divisiOptions.contains(e.target)) {
        divisiOptions.style.maxHeight = '0';
        divisiOptions.style.opacity = '0';
        divisiOptions.style.visibility = 'hidden';
        divisiOptions.style.transform = 'translateY(-10px)';
        document.getElementById('divisi-instansi-arrow').style.transform = 'rotate(0deg)';
    }
});

// Data audiensi fetch
function updateDisplayData(risetPotensialId) {
    if (!risetPotensialId) {
        document.getElementById('nama_instansi_display').textContent = '-';
        document.getElementById('jenis_instansi_display').textContent = '-';
        return;
    }
    fetch(`/po/grupkoordinasi/get-audiensi-data/${risetPotensialId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('nama_instansi_display').textContent = data.data.nama_instansi || '-';
                document.getElementById('jenis_instansi_display').textContent = data.data.jenis_instansi || '-';
                // Isi custom dropdown divisi instansi
                const divisiList = document.getElementById('divisi-instansi-list');
                divisiList.innerHTML = '';
                if (Array.isArray(data.data.divisi_instansi)) {
                    data.data.divisi_instansi.forEach(function(divisi) {
                        const div = document.createElement('div');
                        div.textContent = divisi;
                        div.style.padding = '10px';
                        div.style.margin = '2px 0';
                        div.style.cursor = 'pointer';
                        div.style.borderRadius = '4px';
                        div.style.fontSize = '14px';
                        div.style.transition = 'all 0.2s ease';
                        div.style.color = '#495057';
                        div.onmouseover = function() { div.style.backgroundColor = '#E7EDF4'; };
                        div.onmouseout = function() { div.style.backgroundColor = 'transparent'; };
                        div.onclick = function() { selectDivisiInstansi(divisi); };
                        divisiList.appendChild(div);
                    });
                } else if (data.data.divisi_instansi) {
                    const div = document.createElement('div');
                    div.textContent = data.data.divisi_instansi;
                    div.style.padding = '10px';
                    div.style.margin = '2px 0';
                    div.style.cursor = 'pointer';
                    div.style.borderRadius = '4px';
                    div.style.fontSize = '14px';
                    div.style.transition = 'all 0.2s ease';
                    div.style.color = '#495057';
                    div.onmouseover = function() { div.style.backgroundColor = '#E7EDF4'; };
                    div.onmouseout = function() { div.style.backgroundColor = 'transparent'; };
                    div.onclick = function() { selectDivisiInstansi(data.data.divisi_instansi); };
                    divisiList.appendChild(div);
                }
                // Set old value jika ada
                @if(old('divisi_instansi'))
                    selectDivisiInstansi("{{ old('divisi_instansi') }}");
                @endif
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Set initial value if old exists
document.addEventListener('DOMContentLoaded', function() {
    const selectedId = document.getElementById('riset_potensial_id').value;
    if (selectedId) {
        const options = document.querySelectorAll('#riset-potensial-options div[onclick]');
        options.forEach(option => {
            if (option.getAttribute('onclick').includes(`'${selectedId}'`)) {
                document.getElementById('riset-potensial-display').textContent = option.textContent;
                document.getElementById('riset-potensial-display').style.color = '#495057';
            }
        });
        updateDisplayData(selectedId);
    }
});
</script>