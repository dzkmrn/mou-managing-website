<form id="formEditLembaga" action="{{ route('riset-potensial.update', $riset->id) }}" method="POST" style="width: 100%;">
    @csrf
    @method('PUT')
    <input type="hidden" name="jenis_instansi" value="Lembaga/Komunitas">

    <div style="margin-bottom: 30px;">
        {{-- Form Nama Instansi --}}
        <div style="margin-bottom: 20px;">
            <label for="nama_instansi" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Instansi</label>
            <input type="text" id="nama_instansi" name="nama_instansi" placeholder="Masukkan nama instansi" required value="{{ old('nama_instansi', $riset->nama_instansi) }}"
                   style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>
        
        {{-- Form Provinsi --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Provinsi</label>
            <div style="position: relative;">
                <div id="provinsi-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleProvinsiDropdown()">
                    <span id="provinsi-display">{{ old('region', $riset->region) ?: 'Pilih provinsi' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                         style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="provinsi-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                
                <div id="provinsi-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="max-height: 200px; overflow-y: auto; padding: 5px;">
                        @foreach(['Aceh', 'Bali', 'Banten', 'Bengkulu', 'DKI Jakarta', 'Gorontalo', 'Jambi', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Kalimantan Barat', 'Riau', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tengah', 'Sulawesi Tenggara', 'Sulawesi Utara', 'Sumatera Barat', 'Sumatera Selatan', 'Sumatera Utara'] as $provinsi)
                            <div onclick="selectProvinsi('{{ $provinsi }}')" 
                                style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease; {{ old('region', $riset->region) == $provinsi ? 'background-color: #E7EDF4; font-weight: 600;' : '' }}"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='{{ old('region', $riset->region) == $provinsi ? '#E7EDF4' : 'transparent' }}'">
                                {{ $provinsi }}
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <input type="hidden" id="region" name="region" value="{{ old('region', $riset->region) }}" required>
            </div>
        </div>

        {{-- Form Cluster --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Cluster</label>
            <div style="position: relative;">
                <div id="cluster-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleClusterDropdown()">
                    <span id="cluster-display">{{ old('cluster', $riset->cluster) ?: 'Pilih cluster' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                         style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="cluster-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                
                <div id="cluster-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;">
                        @foreach(['Pendidikan', 'Lingkungan', 'Kesehatan'] as $cluster)
                            <div onclick="selectCluster('{{ $cluster }}')" 
                                style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease; {{ old('cluster', $riset->cluster) == $cluster ? 'background-color: #E7EDF4; font-weight: 600;' : '' }}"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='{{ old('cluster', $riset->cluster) == $cluster ? '#E7EDF4' : 'transparent' }}'">
                                {{ $cluster }}
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <input type="hidden" id="cluster" name="cluster" value="{{ old('cluster', $riset->cluster) }}" required>
            </div>
        </div>

        {{-- Form Sub Cluster --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Sub Cluster</label>
            <div style="position: relative;">
                <div id="sub-cluster-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleSubClusterDropdown()">
                    <span id="sub-cluster-display">{{ old('sub_cluster', $riset->sub_cluster) ?: 'Pilih sub cluster' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                         style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="sub-cluster-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                
                <div id="sub-cluster-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;" id="sub-cluster-list">
                        <!-- Sub cluster options akan diisi oleh JavaScript -->
                    </div>
                </div>
                
                <input type="hidden" id="sub_cluster" name="sub_cluster" value="{{ old('sub_cluster', $riset->sub_cluster) }}">
            </div>
        </div>

        {{-- Form Peran --}}
        <div style="margin-bottom: 20px;">
            <label for="peran" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Peran</label>
            <input type="text" id="peran" name="peran" placeholder="Masukkan peran" required value="{{ old('peran', $riset->peran) }}"
                   style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Profil --}}
        <div style="margin-bottom: 20px;">
            <label for="profil" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Profil</label>
            <input type="text" id="profil" name="profil" placeholder="Masukkan profil" required value="{{ old('profil', $riset->profil) }}"
                   style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Wilayah Jangkauan --}}
        <div style="margin-bottom: 20px;">
            <label for="wilayah_jangkauan" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Wilayah Jangkauan</label>
            <input type="text" id="wilayah_jangkauan" name="wilayah_jangkauan" placeholder="Masukkan wilayah jangkauan" required value="{{ old('wilayah_jangkauan', $riset->wilayah_jangkauan) }}"
                   style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>

        {{-- Form Program LSD --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program LSD</label>
            <div style="position: relative;">
                <div id="program-lsd-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleProgramLsdDropdown()">
                    <span id="program-lsd-display">
                        @php
                            $selectedPrograms = old('program_lsd', explode(', ', $riset->program_lsd));
                            echo count($selectedPrograms) > 0 && $selectedPrograms[0] != '' ? 
                                (count($selectedPrograms) === 1 ? $selectedPrograms[0] : count($selectedPrograms).' item dipilih') : 
                                'Pilih program LSD';
                        @endphp
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="program-lsd-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                
                <div id="program-lsd-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 15px; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa;">
                        <span style="font-weight: 600; color: #495057;">Pilih Program LSD</span>
                        <button type="button" onclick="confirmProgramLsdSelection()" 
                                style="background: transparent; color: #0D4690; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Konfirmasi
                        </button>
                    </div>
                    
                    <div style="padding: 10px;">
                        @php
                            $oldProgramLsd = old('program_lsd', explode(', ', $riset->program_lsd));
                        @endphp
                        @foreach(['LEAD', 'CLP', 'HOL'] as $program)
                            <label style="display: flex; align-items: center; gap: 8px; color: #495057; font-size: 16px; padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;" 
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                <input type="checkbox" name="program_lsd[]" value="{{ $program }}" 
                                    {{ in_array($program, $oldProgramLsd) ? 'checked' : '' }} 
                                    style="width: 18px; height: 18px; margin-right: 0;" 
                                    onchange="updateProgramLsdDisplay()">
                                {{ $program }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Status --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status</label>
            <div style="position: relative;">
                <div id="status-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleStatusDropdown()">
                    <span id="status-display">
                        @php
                            $displayStatus = old('status_kontrak', $riset->status_kontrak);
                            echo $displayStatus ? ($displayStatus === 'dikontak' ? 'Sudah dikontak' : 'Belum dikontak') : 'Pilih status';
                        @endphp
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="status-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                <div id="status-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;">
                        <div onclick="selectStatus('dikontak')" 
                            style="width: 162px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; color: #28A745; background-color: #EAF6EC; border: 1px solid #28A745; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; {{ old('status_kontrak', $riset->status_kontrak) == 'dikontak' ? 'opacity: 1;' : 'opacity: 0.9;' }}"
                            onmouseover="this.style.backgroundColor='#E7EDF4'" 
                            onmouseout="this.style.backgroundColor='#EAF6EC'">
                            Sudah dikontak
                        </div>
                        <div onclick="selectStatus('belum_dikontak')" 
                            style="width: 162px; height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; color: #DC3545; background-color: #FAE1E3; border: 1px solid transparent; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; {{ old('status_kontrak', $riset->status_kontrak) == 'belum_dikontak' ? 'opacity: 1;' : 'opacity: 0.9;' }}"
                            onmouseover="this.style.backgroundColor='#E7EDF4'" 
                            onmouseout="this.style.backgroundColor='#FAE1E3'">
                            Belum dikontak
                        </div>
                    </div>
                </div>
                <input type="hidden" id="status_kontrak" name="status_kontrak" value="{{ old('status_kontrak', $riset->status_kontrak) }}" required>
            </div>
        </div>

        {{-- Form Kebutuhan --}}
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Kebutuhan</label>
            <div style="position: relative;">
                <div id="kebutuhan-dropdown" 
                    style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleKebutuhanDropdown()">
                    <span id="kebutuhan-display">
                        @php
                            $selectedKebutuhan = old('kebutuhan', $riset->kebutuhan ? explode(', ', $riset->kebutuhan) : []);
                            echo count($selectedKebutuhan) > 0 && $selectedKebutuhan[0] != '' ? 
                                (count($selectedKebutuhan) === 1 ? $selectedKebutuhan[0] : count($selectedKebutuhan).' item dipilih') : 
                                'Pilih kebutuhan';
                        @endphp
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="kebutuhan-arrow">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.19150 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                    </svg>
                </div>
                
                <div id="kebutuhan-options" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 15px; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa;">
                        <span style="font-weight: 600; color: #495057;">Pilih Kebutuhan</span>
                        <button type="button" onclick="confirmKebutuhanSelection()" 
                                style="background: transparent; color: #0D4690; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Konfirmasi
                        </button>
                    </div>
                    
                    <div style="padding: 10px;">
                        @php
                            $oldKebutuhan = old('kebutuhan', $riset->kebutuhan ? explode(', ', $riset->kebutuhan) : []);
                        @endphp
                        @foreach(['Tidak', 'Surat Undangan Audiensi', 'Surat Permohonan Kerjasama'] as $kebutuhan)
                            <label style="display: flex; align-items: center; gap: 8px; color: #495057; font-size: 16px; padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;" 
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                <input type="checkbox" name="kebutuhan[]" value="{{ $kebutuhan }}" 
                                    {{ in_array($kebutuhan, $oldKebutuhan) ? 'checked' : '' }} 
                                    style="width: 18px; height: 18px; margin-right: 0;" 
                                    onchange="updateKebutuhanDisplay()">
                                {{ $kebutuhan }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Kontak --}}
    <div style="margin-bottom: 30px;">
        <h3 style="font-size: 20px; font-weight: 500; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Kontak</h3>
        <div id="kontak-container">
            @foreach(old('kontak', $riset->kontakRiset) as $index => $kontak)
                <div class="kontak-item" style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;">
                    @if($index > 0)
                        <button type="button" onclick="this.parentElement.remove()" 
                            style="position: absolute; top: 10px; right: 15px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; font-size: 16px; line-height: 1;">×</button>
                    @endif
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama</label>
                            <input type="text" name="kontak[{{ $index }}][nama]" placeholder="Nama" required 
                                value="{{ is_array($kontak) ? $kontak['nama'] : $kontak->nama }}"
                                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jabatan</label>
                            <input type="text" name="kontak[{{ $index }}][jabatan]" placeholder="Jabatan" required 
                                value="{{ is_array($kontak) ? $kontak['jabatan'] : $kontak->jabatan }}"
                                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">No Telepon</label>
                            <input type="text" name="kontak[{{ $index }}][no_telp]" placeholder="62" required 
                                value="{{ is_array($kontak) ? $kontak['no_telp'] : $kontak->no_telp }}"
                                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Email</label>
                            <input type="email" name="kontak[{{ $index }}][email]" placeholder="Email" required 
                                value="{{ is_array($kontak) ? $kontak['email'] : $kontak->email }}"
                                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" id="add-kontak" 
            style="background: #0D4690; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin-top: 10px;">
            + Tambah Kontak
        </button>
    </div>

    {{-- Form Program Analisis --}}
    <div style="margin-bottom: 30px;">
        <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Program Analisis</h3>
        
        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
            <div style="font-weight: 500; color: #495057;">Strengths</div>
            <input type="text" name="analisis[strength]" placeholder="Strengths" required 
                value="{{ old('analisis.strength', $riset->analisisProgram->strength) }}"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>
        
        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
            <div style="font-weight: 500; color: #495057;">Weakness</div>
            <input type="text" name="analisis[weakness]" placeholder="Weakness" required 
                value="{{ old('analisis.weakness', $riset->analisisProgram->weakness) }}"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>
        
        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center; margin-bottom: 15px;">
            <div style="font-weight: 500; color: #495057;">Opportunities</div>
            <input type="text" name="analisis[opportunities]" placeholder="Opportunities" required 
                value="{{ old('analisis.opportunities', $riset->analisisProgram->opportunities) }}"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>
        
        <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center;">
            <div style="font-weight: 500; color: #495057;">Challenge</div>
            <input type="text" name="analisis[challenges]" placeholder="Challenge" required 
                value="{{ old('analisis.challenges', $riset->analisisProgram->challenges) }}"
                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
        </div>
    </div>

    {{-- Form Link Dokumen --}}
    <div style="margin-bottom: 30px;">
        <label for="link_dokumen" style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Link Dokumen</label>
        <input type="url" id="link_dokumen" name="link_dokumen" placeholder="https://..." required 
            value="{{ old('link_dokumen', $riset->link_dokumen) }}"
            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let kontakCounter = {{ count(old('kontak', $riset->kontakRiset)) }};
        
        // Add kontak functionality
        document.getElementById('add-kontak').addEventListener('click', function() {
            const container = document.getElementById('kontak-container');
            const newItem = document.createElement('div');
            newItem.className = 'kontak-item';
            newItem.style.cssText = 'border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;';
            newItem.innerHTML = `
                <button type="button" onclick="this.parentElement.remove()" 
                    style="position: absolute; top: 10px; right: 15px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; font-size: 16px; line-height: 1;">×</button>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama</label>
                        <input type="text" name="kontak[${kontakCounter}][nama]" placeholder="Nama" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jabatan</label>
                        <input type="text" name="kontak[${kontakCounter}][jabatan]" placeholder="Jabatan" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">No Telepon</label>
                        <input type="text" name="kontak[${kontakCounter}][no_telp]" placeholder="62" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Email</label>
                        <input type="email" name="kontak[${kontakCounter}][email]" placeholder="Email" required
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; box-sizing: border-box;">
                    </div>
                </div>
            `;
            container.appendChild(newItem);
            kontakCounter++;
        });

        // Initialize sub cluster options based on current cluster
        const currentCluster = document.getElementById('cluster').value;
        if (currentCluster) {
            updateSubClusterOptions(currentCluster);
        }

        // Initialize display values on page load
        updateProgramLsdDisplay();
        updateKebutuhanDisplay();
        initializeStatusDisplay();
    });

    // ========== SUB CLUSTER DATA ==========
    const subClusters = {
        'Pendidikan': [
            'Anak Prasejahtera',
            'Gerakan Lanjut Kuliah',
            'Lainnya'
        ],
        'Lingkungan': [
            'Pro Iklim',
            'Energi Baru Terbarukan',
            'Air dan Sanitasi',
            'Lainnya'
        ],
        'Kesehatan': [
            'Malaria',
            'Stunting',
            'Eleminasi TB',
            'Lainnya'
        ]
    };

    // ========== HELPER FUNCTIONS ==========
    function closeAllDropdowns() {
        const dropdowns = [
            { options: 'provinsi-options', arrow: 'provinsi-arrow' },
            { options: 'cluster-options', arrow: 'cluster-arrow' },
            { options: 'sub-cluster-options', arrow: 'sub-cluster-arrow' },
            { options: 'program-lsd-options', arrow: 'program-lsd-arrow' },
            { options: 'status-options', arrow: 'status-arrow' },
            { options: 'kebutuhan-options', arrow: 'kebutuhan-arrow' }
        ];

        dropdowns.forEach(({ options, arrow }) => {
            const dropdown = document.getElementById(options);
            const arrowEl = document.getElementById(arrow);
            if (dropdown && arrowEl) {
                dropdown.style.maxHeight = '0';
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
                dropdown.style.transform = 'translateY(-10px)';
                arrowEl.style.transform = 'rotate(0deg)';
            }
        });
    }

    // ========== PROVINSI DROPDOWN ==========
    function toggleProvinsiDropdown() {
        const options = document.getElementById('provinsi-options');
        const arrow = document.getElementById('provinsi-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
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

    function selectProvinsi(provinsi) {
        document.getElementById('provinsi-display').textContent = provinsi;
        document.getElementById('provinsi-display').style.color = '#495057';
        document.getElementById('region').value = provinsi;
        toggleProvinsiDropdown();
    }

    // ========== CLUSTER DROPDOWN ==========
    function toggleClusterDropdown() {
        const options = document.getElementById('cluster-options');
        const arrow = document.getElementById('cluster-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
            closeAllDropdowns();
            options.style.maxHeight = '120px';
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

    function selectCluster(cluster) {
        document.getElementById('cluster-display').textContent = cluster;
        document.getElementById('cluster-display').style.color = '#495057';
        document.getElementById('cluster').value = cluster;
        
        // Update sub cluster options
        updateSubClusterOptions(cluster);
        
        // Reset sub cluster selection
        document.getElementById('sub-cluster-display').textContent = 'Pilih sub cluster';
        document.getElementById('sub_cluster').value = '';
        
        toggleClusterDropdown();
    }

    // ========== SUB CLUSTER DROPDOWN ==========
    function toggleSubClusterDropdown() {
        const options = document.getElementById('sub-cluster-options');
        const arrow = document.getElementById('sub-cluster-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
            closeAllDropdowns();
            options.style.maxHeight = '150px';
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

    function selectSubCluster(subCluster) {
        document.getElementById('sub-cluster-display').textContent = subCluster;
        document.getElementById('sub-cluster-display').style.color = '#495057';
        document.getElementById('sub_cluster').value = subCluster;
        toggleSubClusterDropdown();
    }

    function updateSubClusterOptions(cluster) {
        const subClusterList = document.getElementById('sub-cluster-list');
        const currentSubCluster = document.getElementById('sub_cluster').value;
        
        if (!subClusterList) return;
        
        if (subClusters[cluster]) {
            subClusterList.innerHTML = '';
            subClusters[cluster].forEach(subCluster => {
                const div = document.createElement('div');
                div.onclick = () => selectSubCluster(subCluster);
                div.style.cssText = `padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease; ${currentSubCluster === subCluster ? 'background-color: #E7EDF4; font-weight: 600;' : ''}`;
                div.onmouseover = () => div.style.backgroundColor = '#E7EDF4';
                div.onmouseout = () => div.style.backgroundColor = currentSubCluster === subCluster ? '#E7EDF4' : 'transparent';
                div.textContent = subCluster;
                subClusterList.appendChild(div);
            });
        }
    }

    // ========== PROGRAM LSD DROPDOWN ==========
    function toggleProgramLsdDropdown() {
        const options = document.getElementById('program-lsd-options');
        const arrow = document.getElementById('program-lsd-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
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

    function updateProgramLsdDisplay() {
        const checkboxes = document.querySelectorAll('input[name="program_lsd[]"]:checked');
        const display = document.getElementById('program-lsd-display');
        
        if (display) {
            if (checkboxes.length === 0) {
                display.textContent = 'Pilih program LSD';
                display.style.color = '#6c757d';
            } else {
                const values = Array.from(checkboxes).map(cb => cb.value);
                if (values.length === 1) {
                    display.textContent = values[0];
                } else {
                    display.textContent = `${values.length} item dipilih`;
                }
                display.style.color = '#495057';
            }
        }
    }

    function confirmProgramLsdSelection() {
        toggleProgramLsdDropdown();
    }

    // ========== STATUS DROPDOWN ==========
    function toggleStatusDropdown() {
        const options = document.getElementById('status-options');
        const arrow = document.getElementById('status-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
            closeAllDropdowns();
            options.style.maxHeight = '120px';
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

    function selectStatus(status) {
        document.getElementById('status_kontrak').value = status;
        const displayText = status === 'dikontak' ? 'Sudah dikontak' : 'Belum dikontak';
        document.getElementById('status-display').textContent = displayText;
        document.getElementById('status-display').style.color = '#495057';
        toggleStatusDropdown();
    }

    function initializeStatusDisplay() {
        const selectedStatus = document.getElementById('status_kontrak').value;
        const display = document.getElementById('status-display');
        
        if (selectedStatus && display) {
            const displayText = selectedStatus === 'dikontak' ? 'Sudah dikontak' : 'Belum dikontak';
            display.textContent = displayText;
            display.style.color = '#495057';
        }
    }

    // ========== KEBUTUHAN DROPDOWN ==========
    function toggleKebutuhanDropdown() {
        const options = document.getElementById('kebutuhan-options');
        const arrow = document.getElementById('kebutuhan-arrow');
        
        if (options.style.maxHeight === '0px' || options.style.maxHeight === '') {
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

    function updateKebutuhanDisplay() {
        const checkboxes = document.querySelectorAll('input[name="kebutuhan[]"]:checked');
        const display = document.getElementById('kebutuhan-display');
        
        if (display) {
            if (checkboxes.length === 0) {
                display.textContent = 'Pilih kebutuhan';
                display.style.color = '#6c757d';
            } else {
                const values = Array.from(checkboxes).map(cb => cb.value);
                if (values.length === 1) {
                    display.textContent = values[0];
                } else {
                    display.textContent = `${values.length} item dipilih`;
                }
                display.style.color = '#495057';
            }
        }

        // Handle "Tidak" checkbox logic
        const tidakCheckbox = document.querySelector('input[value="Tidak"]');
        const otherCheckboxes = document.querySelectorAll('input[name="kebutuhan[]"]:not([value="Tidak"])');
        
        if (tidakCheckbox && tidakCheckbox.checked) {
            otherCheckboxes.forEach(cb => {
                cb.checked = false;
                cb.disabled = true;
            });
        } else if (tidakCheckbox) {
            otherCheckboxes.forEach(cb => {
                cb.disabled = false;
            });
        }
    }

    function confirmKebutuhanSelection() {
        toggleKebutuhanDropdown();
    }

    // ========== CLOSE DROPDOWNS ON OUTSIDE CLICK ==========
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#provinsi-dropdown') && !e.target.closest('#provinsi-options')) {
            const options = document.getElementById('provinsi-options');
            const arrow = document.getElementById('provinsi-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        if (!e.target.closest('#cluster-dropdown') && !e.target.closest('#cluster-options')) {
            const options = document.getElementById('cluster-options');
            const arrow = document.getElementById('cluster-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        if (!e.target.closest('#sub-cluster-dropdown') && !e.target.closest('#sub-cluster-options')) {
            const options = document.getElementById('sub-cluster-options');
            const arrow = document.getElementById('sub-cluster-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        if (!e.target.closest('#program-lsd-dropdown') && !e.target.closest('#program-lsd-options')) {
            const options = document.getElementById('program-lsd-options');
            const arrow = document.getElementById('program-lsd-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        if (!e.target.closest('#status-dropdown') && !e.target.closest('#status-options')) {
            const options = document.getElementById('status-options');
            const arrow = document.getElementById('status-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
        
        if (!e.target.closest('#kebutuhan-dropdown') && !e.target.closest('#kebutuhan-options')) {
            const options = document.getElementById('kebutuhan-options');
            const arrow = document.getElementById('kebutuhan-arrow');
            if (options && arrow) {
                options.style.maxHeight = '0';
                options.style.opacity = '0';
                options.style.visibility = 'hidden';
                options.style.transform = 'translateY(-10px)';
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    });

    // ========== FORM VALIDATION ==========
    document.getElementById('formEditLembaga').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        const requiredFields = ['nama_instansi', 'region', 'cluster', 'peran', 'profil', 'wilayah_jangkauan', 'status_kontrak'];
        
        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value.trim()) {
                field.style.borderColor = '#dc3545';
                isValid = false;
            } else {
                field.style.borderColor = '#ced4da';
            }
        });
        
        // Check Program LSD
        const programLsdCheckboxes = document.querySelectorAll('input[name="program_lsd[]"]:checked');
        if (programLsdCheckboxes.length === 0) {
            document.getElementById('program-lsd-dropdown').style.borderColor = '#dc3545';
            isValid = false;
        } else {
            document.getElementById('program-lsd-dropdown').style.borderColor = '#ced4da';
        }
        
        // Check Kebutuhan
        const kebutuhanCheckboxes = document.querySelectorAll('input[name="kebutuhan[]"]:checked');
        if (kebutuhanCheckboxes.length === 0) {
            document.getElementById('kebutuhan-dropdown').style.borderColor = '#dc3545';
            isValid = false;
        } else {
            document.getElementById('kebutuhan-dropdown').style.borderColor = '#ced4da';
        }
        
        // Check kontak fields
        const kontakItems = document.querySelectorAll('.kontak-item');
        kontakItems.forEach(function(item) {
            const inputs = item.querySelectorAll('input[required]');
            inputs.forEach(function(input) {
                if (!input.value.trim()) {
                    input.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    input.style.borderColor = '#ced4da';
                }
            });
        });
        
        // Check analisis fields
        const analisisInputs = document.querySelectorAll('input[name^="analisis["]');
        analisisInputs.forEach(function(input) {
            if (!input.value.trim()) {
                input.style.borderColor = '#dc3545';
                isValid = false;
            } else {
                input.style.borderColor = '#ced4da';
            }
        });
        
        if (!isValid) {
            alert('Mohon lengkapi semua field yang wajib diisi!');
            return;
        }
        
        this.submit();
    });
</script>