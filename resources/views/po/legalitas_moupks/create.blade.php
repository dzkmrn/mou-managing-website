<form id="form-legalitas-create" action="{{ route('legalitas_moupks.store') }}" method="POST">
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
        {{-- Jenis Form Dropdown --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Form</label>
            <div style="position: relative;">
                <div id="jenis-form-dropdown"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleJenisFormDropdown()">
                    <span id="jenis-form-display">
                        {{ old('jenis_form') ? (old('jenis_form') == 'mou' ? 'MoU' : 'PKS') : '-- Pilih Jenis Form --' }}
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="jenis-form-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="jenis-form-options"
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;">
                        <div onclick="selectJenisForm('mou', 'MoU')" 
                            style="padding: 10px; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                            onmouseover="this.style.backgroundColor='#E7EDF4'"
                            onmouseout="this.style.backgroundColor='transparent'">
                            MoU
                        </div>
                        <div onclick="selectJenisForm('pks', 'PKS')" 
                            style="padding: 10px; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                            onmouseover="this.style.backgroundColor='#E7EDF4'"
                            onmouseout="this.style.backgroundColor='transparent'">
                            PKS
                        </div>
                    </div>
                </div>
                <input type="hidden" name="jenis_form" id="jenis_form" value="{{ old('jenis_form') }}">
            </div>
            @if($errors->has('jenis_form'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jenis_form') }}</div>
            @endif
        </div>
        
        <input type="hidden" name="jenis_legalitas" id="jenis_legalitas" value="{{ old('jenis_legalitas', 'MoU') }}">
        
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
                            <div onclick="selectRisetPotensial('{{ $risetPotensial->id }}', '{{ $risetPotensial->nama_instansi }}', '{{ $risetPotensial->jenis_instansi }}', '{{ $risetPotensial->audiensi->divisi_instansi ?? '-' }}')"
                                style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'"
                                onmouseout="this.style.backgroundColor='transparent'">
                                {{ $risetPotensial->nama_instansi }} ({{ $risetPotensial->jenis_instansi }}) - Status Audiensi: Selesai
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

        <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #e9ecef;">
            <h3 style="font-size: 18px; font-weight: 600; color: #495057; margin-bottom: 20px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Data dari Audiensi</h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Nama Instansi</label>
                    <div id="nama_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057;">-</div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Jenis Instansi</label>
                    <div id="jenis_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057;">-</div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Divisi Instansi</label>
                    <div id="divisi_instansi_display" style="padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; min-height: 20px; color: #495057;">-</div>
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

        {{-- Program Kerjasama Dropdown --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program Kerjasama</label>
            <div style="position: relative;">
                <div id="program-kerjasama-dropdown"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleProgramKerjasamaDropdown()">
                    <span id="program-kerjasama-display">
                        {{ old('program_kerjasama') ? old('program_kerjasama') : '-- Pilih Program Kerjasama --' }}
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="program-kerjasama-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="program-kerjasama-options"
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;">
                        @php
                            $programOptions = ['LEAD', 'HOL', 'CLP', 'BCF'];
                        @endphp
                        @foreach ($programOptions as $option)
                            <div onclick="selectProgramKerjasamaOption('{{ $option }}')" 
                                style="padding: 10px; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'"
                                onmouseout="this.style.backgroundColor='transparent'">
                                {{ $option }}
                            </div>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="program_kerjasama" id="program_kerjasama_hidden" value="{{ old('program_kerjasama') }}">
            </div>
            @if($errors->has('program_kerjasama'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('program_kerjasama') }}</div>
            @endif
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="detail_kerjasama" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Detail Kerjasama</label>
            <textarea name="detail_kerjasama" id="detail_kerjasama" rows="4" required
                placeholder="Masukkan detail kerjasama"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('detail_kerjasama') }}</textarea>
            @if($errors->has('detail_kerjasama'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('detail_kerjasama') }}</div>
            @endif
        </div>
        
        {{-- Status MoU Dropdown --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status MoU</label>
            <div style="position: relative;">
                <div id="status-mou-dropdown"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleStatusMouDropdown()">
                    <span id="status-mou-display">
                        {{ old('status_mou') ? old('status_mou') : '-- Pilih Status MoU --' }}
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="status-mou-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="status-mou-options"
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px; max-height: 220px; overflow-y: auto;">
                        @php
                            $statusOptions = [
                                'Dikontak',
                                'Draft Sudah Dikirim oleh Mitra',
                                'Sudah Diperiksa oleh Mitra',
                                'Finalisasi oleh BCF',
                                'Ditanda Tangani oleh Mitra',
                                'Ditanda tangani oleh BCF',
                                'Sudah Kirim Dokumen ke Mitra',
                                'Selesai',
                                'Perlu Follow Up',
                                'Perlu Diperbarui',
                                'Terminasi'
                            ];
                        @endphp
                        @foreach ($statusOptions as $option)
                            <div onclick="selectStatusMou('{{ $option }}')" 
                                style="padding: 10px; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'"
                                onmouseout="this.style.backgroundColor='transparent'">
                                {{ $option }}
                            </div>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="status_mou" id="status_mou" value="{{ old('status_mou') }}">
            </div>
            @if($errors->has('status_mou'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('status_mou') }}</div>
            @endif
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="nomor_surat_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat BCF</label>
            <div style="display: flex; gap: 15px;">
                <input type="text" id="nomor_surat_bcf" name="nomor_surat_bcf" value="{{ old('nomor_surat_bcf') }}" required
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
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="nomor_surat_mitra" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat Mitra</label>
                <input type="text" name="nomor_surat_mitra" id="nomor_surat_mitra" value="{{ old('nomor_surat_mitra') }}" required
                    placeholder="Masukkan nomor surat mitra"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('nomor_surat_mitra'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nomor_surat_mitra') }}</div>
                @endif
            </div>
            <div>
                <label for="tanggal_ttd" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tanggal TTD</label>
                <input type="date" name="tanggal_ttd" id="tanggal_ttd" value="{{ old('tanggal_ttd') }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('tanggal_ttd'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('tanggal_ttd') }}</div>
                @endif
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="nama_pihak_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak BCF</label>
                <input type="text" name="nama_pihak_bcf" id="nama_pihak_bcf" value="{{ old('nama_pihak_bcf') }}" required
                    placeholder="Masukkan nama pihak BCF"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('nama_pihak_bcf'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nama_pihak_bcf') }}</div>
                @endif
            </div>
            <div>
                <label for="nama_pihak_mitra" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak Mitra</label>
                <input type="text" name="nama_pihak_mitra" id="nama_pihak_mitra" value="{{ old('nama_pihak_mitra') }}" required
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
                <input type="number" name="jangka_waktu" id="jangka_waktu" value="{{ old('jangka_waktu') }}" required
                    placeholder="Masukkan jangka waktu"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('jangka_waktu'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jangka_waktu') }}</div>
                @endif
            </div>
            <div>
                <label for="jatuh_tempo" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jatuh Tempo</label>
                <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo') }}" required
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('jatuh_tempo'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('jatuh_tempo') }}</div>
                @endif
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="link_file_mou" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link File MoU</label>
            <input type="url" name="link_file_mou" id="link_file_mou" value="{{ old('link_file_mou') }}"
                placeholder="https://example.com"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
            @if($errors->has('link_file_mou'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('link_file_mou') }}</div>
            @endif
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="catatan_tambahan" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Catatan Tambahan</label>
            <textarea name="catatan_tambahan" id="catatan_tambahan" rows="4"
                placeholder="Masukkan catatan tambahan (opsional)"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box; resize: vertical;">{{ old('catatan_tambahan') }}</textarea>
            @if($errors->has('catatan_tambahan'))
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('catatan_tambahan') }}</div>
            @endif
        </div>
    </div>
</form>

<script>
function toggleRisetPotensialDropdown() {
    const options = document.getElementById('riset-potensial-options');
    const arrow = document.getElementById('riset-potensial-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    if (!isOpen) {
        closeAllDropdowns();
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
function selectRisetPotensial(id, nama, jenis, divisi) {
    document.getElementById('riset_potensial_id').value = id;
    document.getElementById('riset-potensial-display').textContent = `${nama} (${jenis})`;
    document.getElementById('riset-potensial-display').style.color = '#495057';
    document.getElementById('nama_instansi_display').textContent = nama || '-';
    document.getElementById('jenis_instansi_display').textContent = jenis || '-';
    document.getElementById('divisi_instansi_display').textContent = divisi || '-';
    document.getElementById('divisi_instansi').value = divisi || '';
    toggleRisetPotensialDropdown();
    
    // Fetch divisi instansi options
    updateDivisiInstansiOptions(id);
}

function updateDivisiInstansiOptions(risetPotensialId) {
    if (!risetPotensialId) {
        document.getElementById('divisi-instansi-list').innerHTML = '';
        return;
    }
    
    fetch(`/po/legalitas_moupks/get-audiensi-data/${risetPotensialId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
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
                
                // Set old value if exists
                @if(old('divisi_instansi'))
                    selectDivisiInstansi("{{ old('divisi_instansi') }}");
                @endif
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

function toggleJenisFormDropdown() {
    const options = document.getElementById('jenis-form-options');
    const arrow = document.getElementById('jenis-form-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    if (!isOpen) {
        closeAllDropdowns();
        options.style.maxHeight = '100px';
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
function selectJenisForm(val, text) {
    document.getElementById('jenis_form').value = val;
    document.getElementById('jenis_legalitas').value = text;
    document.getElementById('jenis-form-display').textContent = text;
    document.getElementById('jenis-form-display').style.color = '#495057';
    toggleJenisFormDropdown();
}

function toggleStatusMouDropdown() {
    const options = document.getElementById('status-mou-options');
    const arrow = document.getElementById('status-mou-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    if (!isOpen) {
        closeAllDropdowns();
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
function selectStatusMou(val) {
    document.getElementById('status_mou').value = val;
    document.getElementById('status-mou-display').textContent = val;
    document.getElementById('status-mou-display').style.color = '#495057';
    toggleStatusMouDropdown();
}

function toggleProgramKerjasamaDropdown() {
    const options = document.getElementById('program-kerjasama-options');
    const arrow = document.getElementById('program-kerjasama-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    if (!isOpen) {
        closeAllDropdowns();
        options.style.maxHeight = '160px';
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
function selectProgramKerjasamaOption(val) {
    document.getElementById('program_kerjasama_hidden').value = val;
    document.getElementById('program-kerjasama-display').textContent = val;
    document.getElementById('program-kerjasama-display').style.color = '#495057';
    toggleProgramKerjasamaDropdown();
}

function toggleDivisiInstansiDropdown() {
    const options = document.getElementById('divisi-instansi-options');
    const arrow = document.getElementById('divisi-instansi-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    if (!isOpen) {
        closeAllDropdowns();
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

// Tutup semua dropdown saat klik di luar
function closeAllDropdowns() {
    [
        ['riset-potensial-options', 'riset-potensial-arrow'],
        ['jenis-form-options', 'jenis-form-arrow'],
        ['status-mou-options', 'status-mou-arrow'],
        ['program-kerjasama-options', 'program-kerjasama-arrow'],
        ['divisi-instansi-options', 'divisi-instansi-arrow']
    ].forEach(([optionsId, arrowId]) => {
        const options = document.getElementById(optionsId);
        const arrow = document.getElementById(arrowId);
        if (options && arrow) {
            options.style.maxHeight = '0';
            options.style.opacity = '0';
            options.style.visibility = 'hidden';
            options.style.transform = 'translateY(-10px)';
            arrow.style.transform = 'rotate(0deg)';
        }
    });
}
document.addEventListener('click', function(e) {
    const dropdownIds = [
        'riset-potensial-dropdown', 'riset-potensial-options',
        'jenis-form-dropdown', 'jenis-form-options',
        'status-mou-dropdown', 'status-mou-options',
        'program-kerjasama-dropdown', 'program-kerjasama-options',
        'divisi-instansi-dropdown', 'divisi-instansi-options'
    ];
    let clickedInside = false;
    for (let id of dropdownIds) {
        const el = document.getElementById(id);
        if (el && el.contains(e.target)) {
            clickedInside = true;
            break;
        }
    }
    if (!clickedInside) closeAllDropdowns();
});

// Set initial value on load
document.addEventListener('DOMContentLoaded', function() {
    // Jenis Form
    const jenisForm = document.getElementById('jenis_form').value;
    document.getElementById('jenis-form-display').textContent = jenisForm == 'mou' ? 'MoU' : (jenisForm == 'pks' ? 'PKS' : '-- Pilih Jenis Form --');
    // Riset Potensial
    const risetPotensialId = document.getElementById('riset_potensial_id').value;
    if (risetPotensialId) {
        const options = document.querySelectorAll('#riset-potensial-options div[onclick]');
        options.forEach(option => {
            if (option.getAttribute('onclick').includes(`'${risetPotensialId}'`)) {
                document.getElementById('riset-potensial-display').textContent = option.textContent.split(' - Status Audiensi:')[0];
                document.getElementById('riset-potensial-display').style.color = '#495057';
            }
        });
    }
    // Program Kerjasama
    const programKerjasama = document.getElementById('program_kerjasama_hidden').value;
    document.getElementById('program-kerjasama-display').textContent = programKerjasama ? programKerjasama : '-- Pilih Program Kerjasama --';
    // Status MoU
    const statusMou = document.getElementById('status_mou').value;
    document.getElementById('status-mou-display').textContent = statusMou ? statusMou : '-- Pilih Status MoU --';
});

// Tombol Pilih Nomor Surat BCF (popup)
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
window.addEventListener('message', function(event) {
    if (event.origin !== window.location.origin) return;
    if (event.data.type === 'nomor_surat') {
        document.getElementById('nomor_surat_bcf').value = event.data.data;
    }
});
</script>