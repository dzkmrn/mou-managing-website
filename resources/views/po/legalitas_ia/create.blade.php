<form action="{{ route('legalitas_ia.store') }}" method="POST" id="form-legalitas-ia-create">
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

        <div style="margin-bottom: 30px;">
            {{-- Form MoU --}}
            <div style="margin-bottom: 20px;">
                <label for="legalitas_moupks_id" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">MoU</label>
                <div style="position: relative;">
                    <div id="mou-dropdown"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleDropdown('mou')">
                        <span id="mou-display">
                            {{ old('legalitas_moupks_id') && $mous->where('id', old('legalitas_moupks_id'))->first() ? $mous->where('id', old('legalitas_moupks_id'))->first()->risetPotensial->nama_instansi . ' (' . $mous->where('id', old('legalitas_moupks_id'))->first()->risetPotensial->jenis_instansi . ')' : '-- Pilih MoU --' }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" id="mou-arrow" style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="mou-options"
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 220px; overflow-y: auto; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        @php $hasValidMou = false; @endphp
                        @foreach ($mous as $mou)
                            @if($mou->risetPotensial)
                                @php $hasValidMou = true; @endphp
                                <div onclick="selectMou('{{ $mou->id }}', '{{ $mou->risetPotensial->nama_instansi }}', '{{ $mou->risetPotensial->jenis_instansi }}', '{{ $mou->divisi_instansi }}')"
                                    style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;"
                                    onmouseover="this.style.backgroundColor='#E7EDF4'"
                                    onmouseout="this.style.backgroundColor='transparent'">
                                    {{ $mou->risetPotensial->nama_instansi }} ({{ $mou->risetPotensial->jenis_instansi }})
                                </div>
                            @endif
                        @endforeach
                        @if(!$hasValidMou)
                            <div style="padding: 10px; color: #dc3545;">Belum ada MoU dengan riset potensial terkait</div>
                        @endif
                    </div>
                    <input type="hidden" name="legalitas_moupks_id" id="mou" value="{{ old('legalitas_moupks_id') }}">
                </div>
                @if($errors->has('legalitas_moupks_id'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('legalitas_moupks_id') }}</div>
                @endif
            </div>

            {{-- Data dari MoU --}}
            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #e9ecef;">
                <h3 style="font-size: 18px; font-weight: 600; color: #495057; margin-bottom: 20px; border-bottom: 1px solid #dee2e6; padding-bottom: 10px;">Data dari MoU</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Nama Instansi</label>
                        <input type="text" id="nama_instansi_display" readonly 
                            placeholder="Akan terisi otomatis dari MoU"
                            style="width: 100%; padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; color: #495057; box-sizing: border-box;">
                        <input type="hidden" name="nama_instansi" id="nama_instansi">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Jenis Instansi</label>
                        <input type="text" id="jenis_instansi_display" readonly 
                            placeholder="Akan terisi otomatis dari MoU"
                            style="width: 100%; padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; color: #495057; box-sizing: border-box;">
                        <input type="hidden" name="jenis_instansi" id="jenis_instansi">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #6c757d; font-size: 14px;">Divisi Instansi</label>
                        <input type="text" id="divisi_instansi_display" readonly 
                            placeholder="Akan terisi otomatis dari MoU"
                            style="width: 100%; padding: 10px; background: white; border: 1px solid #dee2e6; border-radius: 6px; color: #495057; box-sizing: border-box;">
                        <input type="hidden" name="divisi_instansi" id="divisi_instansi_hidden">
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
                            {{ old('divisi_instansi_selected') ?: '-- Pilih Divisi Instansi --' }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" id="divisi-instansi-arrow" style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="divisi-instansi-options"
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div onclick="selectDivisiInstansiOption('Divisi A')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Divisi A</div>
                        <div onclick="selectDivisiInstansiOption('Divisi B')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Divisi B</div>
                        <div onclick="selectDivisiInstansiOption('Divisi C')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Divisi C</div>
                        <div onclick="selectDivisiInstansiOption('Divisi D')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Divisi D</div>
                        <div onclick="selectDivisiInstansiOption('Divisi E')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Divisi E</div>
                    </div>
                    <input type="hidden" name="divisi_instansi_selected" id="divisi_instansi_selected" value="{{ old('divisi_instansi_selected') }}">
                </div>
                @if($errors->has('divisi_instansi_selected'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('divisi_instansi_selected') }}</div>
                @endif
            </div>

            {{-- Form fields dalam grid 2 kolom --}}
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
                <div style="margin-bottom: 20px;">
                    <label for="status_kerjasama" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status Kerjasama</label>
                    <div style="position: relative;">
                        <div id="status-kerjasama-dropdown"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleDropdown('status-kerjasama')">
                            <span id="status-kerjasama-display">{{ old('status_kerjasama') ?: '-- Pilih Status Kerjasama --' }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" id="status-kerjasama-arrow" style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                            </svg>
                        </div>
                        <div id="status-kerjasama-options"
                            style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                            <div onclick="selectDropdown('status-kerjasama', 'Aktif')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Aktif</div>
                            <div onclick="selectDropdown('status-kerjasama', 'Tidak Aktif')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Tidak Aktif</div>
                            <div onclick="selectDropdown('status-kerjasama', 'Dalam Proses')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">Dalam Proses</div>
                        </div>
                        <input type="hidden" name="status_kerjasama" id="status-kerjasama" value="{{ old('status_kerjasama') }}">
                    </div>
                    @if($errors->has('status_kerjasama'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('status_kerjasama') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="tahun_implementasi_kerjasama" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Tahun Implementasi</label>
                    <input type="number" name="tahun_implementasi_kerjasama" id="tahun_implementasi_kerjasama" min="2000" max="2099" required
                        placeholder="Masukkan tahun implementasi"
                        value="{{ old('tahun_implementasi_kerjasama') }}"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('tahun_implementasi_kerjasama'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('tahun_implementasi_kerjasama') }}</div>
                    @endif
                </div>
            </div>

            {{-- Program Kerjasama Dropdown --}}
            <div style="margin-bottom: 20px;">
                <label for="program_kerjasama" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program Kerjasama</label>
                <div style="position: relative;">
                    <div id="program-kerjasama-dropdown"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleDropdown('program-kerjasama')">
                        <span id="program-kerjasama-display">{{ old('program_kerjasama') ?: '-- Pilih Program Kerjasama --' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" id="program-kerjasama-arrow" style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    <div id="program-kerjasama-options"
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div onclick="selectDropdown('program-kerjasama', 'LEAD')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">LEAD</div>
                        <div onclick="selectDropdown('program-kerjasama', 'HOL')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">HOL</div>
                        <div onclick="selectDropdown('program-kerjasama', 'CLP')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">CLP</div>
                        <div onclick="selectDropdown('program-kerjasama', 'BCF')" style="padding: 10px; margin: 2px 0; cursor: pointer; border-radius: 4px; font-size: 14px; transition: all 0.2s ease; color: #495057;" onmouseover="this.style.backgroundColor='#E7EDF4'" onmouseout="this.style.backgroundColor='transparent'">BCF</div>
                    </div>
                    <input type="hidden" name="program_kerjasama" id="program-kerjasama" value="{{ old('program_kerjasama') }}">
                </div>
                @if($errors->has('program_kerjasama'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('program_kerjasama') }}</div>
                @endif
            </div>

            {{-- Form Nomor Surat BCF --}}
            <div style="margin-bottom: 20px;">
                <label for="nomor_surat_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nomor Surat BCF</label>
                <div style="display: flex; gap: 15px;">
                    <input type="text" id="nomor_surat_bcf" name="nomor_surat_bcf" required
                        placeholder="Masukkan nomor surat BCF"
                        value="{{ old('nomor_surat_bcf') }}"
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
                    <input type="text" name="nomor_surat_mitra" id="nomor_surat_mitra" required
                        placeholder="Masukkan nomor surat mitra"
                        value="{{ old('nomor_surat_mitra') }}"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('nomor_surat_mitra'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nomor_surat_mitra') }}</div>
                    @endif
                </div>
                
                <div>
                    <label for="nama_pihak_bcf" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Pihak BCF</label>
                    <input type="text" name="nama_pihak_bcf" id="nama_pihak_bcf" required
                        placeholder="Masukkan nama pihak BCF"
                        value="{{ old('nama_pihak_bcf') }}"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    @if($errors->has('nama_pihak_bcf'))
                        <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nama_pihak_bcf') }}</div>
                    @endif
                </div>
            </div>

            {{-- Form Nama Pembimbing Mahasiswa --}}
            <div style="margin-bottom: 20px;">
                <label for="nama_pembimbing_mahasiswa" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Mitra</label>
                <input type="text" name="nama_pembimbing_mahasiswa" id="nama_pembimbing_mahasiswa" required
                    placeholder="Masukkan nama pembimbing mahasiswa"
                    value="{{ old('nama_pembimbing_mahasiswa') }}"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('nama_pembimbing_mahasiswa'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('nama_pembimbing_mahasiswa') }}</div>
                @endif
            </div>

            {{-- Form Link File IA --}}
            <div style="margin-bottom: 20px;">
                <label for="link_file_ia" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link File IA</label>
                <input type="url" name="link_file_ia" id="link_file_ia"
                    placeholder="https://example.com"
                    value="{{ old('link_file_ia') }}"
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                @if($errors->has('link_file_ia'))
                    <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $errors->first('link_file_ia') }}</div>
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
// --- DROPDOWN GENERIC ---
function toggleDropdown(field) {
    const dropdown = document.getElementById(field + '-options');
    const arrow = document.getElementById(field + '-arrow');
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

function selectDropdown(field, value) {
    document.getElementById(field).value = value;
    document.getElementById(field + '-display').textContent = value;
    document.getElementById(field + '-display').style.color = '#495057';
    const dropdown = document.getElementById(field + '-options');
    const arrow = document.getElementById(field + '-arrow');
    if (dropdown && arrow) {
        dropdown.style.maxHeight = '0';
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';
        dropdown.style.visibility = 'hidden';
        arrow.style.transform = 'rotate(0deg)';
    }
}

function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('[id$="-options"]');
    const arrows = document.querySelectorAll('[id$="-arrow"]');
    dropdowns.forEach(dropdown => {
        dropdown.style.maxHeight = '0';
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';
        dropdown.style.visibility = 'hidden';
    });
    arrows.forEach(arrow => {
        arrow.style.transform = 'rotate(0deg)';
    });
}

function toggleDivisiInstansiDropdown() {
    const options = document.getElementById('divisi-instansi-options');
    const arrow = document.getElementById('divisi-instansi-arrow');
    const isOpen = options.style.maxHeight && options.style.maxHeight !== '0px';
    
    if (!isOpen) {
        closeAllDropdowns();
        options.style.maxHeight = '220px';
        options.style.opacity = '1';
        options.style.transform = 'translateY(0)';
        options.style.visibility = 'visible';
        arrow.style.transform = 'rotate(90deg)';
    } else {
        options.style.maxHeight = '0';
        options.style.opacity = '0';
        options.style.transform = 'translateY(-10px)';
        options.style.visibility = 'hidden';
        arrow.style.transform = 'rotate(0deg)';
    }
}

function selectDivisiInstansiOption(val) {
    document.getElementById('divisi_instansi_selected').value = val;
    document.getElementById('divisi-instansi-display').textContent = val;
    document.getElementById('divisi-instansi-display').style.color = '#495057';
    toggleDivisiInstansiDropdown();
}

document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('[id$="-dropdown"], [id$="-options"]');
    let clickedInside = false;
    dropdowns.forEach(el => {
        if (el.contains(event.target)) clickedInside = true;
    });
    if (!clickedInside) closeAllDropdowns();
});

// --- DROPDOWN MOU ---
window.selectMou = function(id, nama, jenis, divisi) {
    document.getElementById('mou').value = id;
    document.getElementById('mou-display').textContent = nama + ' (' + jenis + ')';
    document.getElementById('mou-display').style.color = '#495057';
    // Isi data instansi otomatis
    document.getElementById('nama_instansi').value = nama;
    document.getElementById('jenis_instansi').value = jenis;
    document.getElementById('divisi_instansi_hidden').value = divisi;
    document.getElementById('nama_instansi_display').value = nama;
    document.getElementById('jenis_instansi_display').value = jenis;
    document.getElementById('divisi_instansi_display').value = divisi;
    // Tutup dropdown
    closeAllDropdowns();
};

// --- INISIALISASI DROPDOWN SAAT LOAD ---
document.addEventListener('DOMContentLoaded', function() {
    function initializeDropdown(field, defaultText = '-- Pilih --') {
        const value = document.getElementById(field).value;
        const display = document.getElementById(field + '-display');
        if (value && display) {
            display.textContent = value;
            display.style.color = '#495057';
        } else if (display) {
            display.textContent = defaultText;
            display.style.color = '#6c757d';
        }
    }
    initializeDropdown('program-kerjasama', '-- Pilih Program Kerjasama --');
    initializeDropdown('status-kerjasama', '-- Pilih Status Kerjasama --');
    // Untuk MoU, tampilkan nama instansi jika sudah dipilih
    const mouValue = document.getElementById('mou').value;
    if (mouValue) {
        const selectedDiv = document.querySelector('#mou-options div[onclick*="' + mouValue + '"]');
        if (selectedDiv) {
            const nama = selectedDiv.textContent.split(' (')[0];
            const jenis = selectedDiv.textContent.split('(')[1]?.replace(')', '') || '';
            document.getElementById('mou-display').textContent = nama + ' (' + jenis + ')';
            document.getElementById('mou-display').style.color = '#495057';
            // Isi data instansi otomatis
            document.getElementById('nama_instansi').value = nama;
            document.getElementById('jenis_instansi').value = jenis;
            document.getElementById('divisi_instansi_hidden').value = selectedDiv.getAttribute('onclick').split(',')[3]?.replace(/'/g, '').trim() || '';
            document.getElementById('nama_instansi_display').value = nama;
            document.getElementById('jenis_instansi_display').value = jenis;
            document.getElementById('divisi_instansi_display').value = document.getElementById('divisi_instansi_hidden').value;
        }
    }

    // --- NOMOR SURAT BCF POPUP ---
    window.pilihNomorSuratBCF = function() {
        const width = 800;
        const height = 600;
        const left = (screen.width - width) / 2;
        const top = (screen.height - height) / 2;
        window.open(
            "{{ route('penomoransurat.create') }}?popup=1", 
            "PilihNomorSurat",
            `width=${width},height=${height},top=${top},left=${left}`
        );
    };

    window.addEventListener('message', function(event) {
        if (event.origin !== window.location.origin) return;
        if (event.data.type === 'nomor_surat') {
            document.getElementById('nomor_surat_bcf').value = event.data.data;
        }
    });
});

// --- LOAD DIVISI INSTANSI DYNAMIC ---
document.getElementById('mou-dropdown').addEventListener('change', function() {
    const namaInstansi = this.value;
    fetch(`/legalitas-ia/get-divisi-instansi/${namaInstansi}`)
        .then(response => response.json())
        .then(data => {
            const divisiSelect = document.getElementById('divisi_instansi');
            divisiSelect.innerHTML = '<option value="">-- Pilih Divisi Instansi --</option>';
            if (data.success) {
                data.data.forEach(divisi => {
                    const option = document.createElement('option');
                    option.value = divisi;
                    option.textContent = divisi;
                    divisiSelect.appendChild(option);
                });
            }
        });
});
</script>