@extends('layouts.main2')

@section('title', 'Tambah Kolaborasi Riset')
@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,.08);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: #212529;">Form Tambah Kolaborasi Riset</h2>
        <a href="{{ route('riset-kolaborasi.main') }}" style="color: #6c757d; text-decoration: none; display: flex; align-items: center; justify-content: center; width: 24px; height: 24px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
            </svg>
        </a>
    </div>

    <form action="{{ route('riset-kolaborasi.store') }}" method="POST">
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
            <!-- Pilih Instansi -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">
                    Pilih Instansi <span style="color: #dc3545;">*</span>
                </label>
                <div style="position: relative;">
                    <div id="instansi-dropdown" 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleInstansiDropdown()">
                        <span id="instansi-display">-- Pilih Instansi --</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                             style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="instansi-arrow">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                        </svg>
                    </div>
                    
                    <div id="instansi-options" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        
                        <div style="max-height: 200px; overflow-y: auto; padding: 5px;">
                            @foreach ($instansi as $riset)
                                <div onclick="selectInstansi('{{ $riset->id }}', '{{ $riset->mou->first()->nama_instansi ?? $riset->nama_instansi }}', {{ json_encode($riset->kontakRiset) }}, '{{ $riset->mou->first()->jenis_instansi ?? $riset->jenis_instansi }}', '{{ $riset->region }}', '{{ $riset->program_lsd }}', '{{ $riset->mou->first()->divisi_instansi ?? '' }}', '{{ $riset->cluster }}', '{{ $riset->sub_cluster }}', '{{ $riset->peran }}', '{{ $riset->profil }}', '{{ $riset->kebutuhan }}', '{{ $riset->wilayah_jangkauan }}', '{{ $riset->status_kontrak }}')" 
                                     style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease; {{ old('riset_potensial_id') == $riset->id ? 'background-color: #E7EDF4; font-weight: 600;' : '' }}"
                                     onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                     onmouseout="this.style.backgroundColor='{{ old('riset_potensial_id') == $riset->id ? '#E7EDF4' : 'transparent' }}'">
                                    {{ $riset->mou->first()->nama_instansi ?? $riset->nama_instansi }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <input type="hidden" id="riset_potensial_id" name="riset_potensial_id" value="{{ old('riset_potensial_id') }}" required>
                </div>
            </div>

            <!-- Informasi Instansi dalam urutan yang diminta (vertikal) -->
            <div id="info-instansi" style="margin-bottom: 30px;">
                <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Informasi Instansi</h3>
                
                <!-- Jenis Instansi -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Jenis Instansi</label>
                    <input type="text" id="jenis-instansi" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Nama Instansi -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Nama Instansi</label>
                    <input type="text" id="nama-instansi" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Divisi Instansi -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Divisi Instansi</label>
                    <input type="text" id="divisi-instansi" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Provinsi (Region) -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Provinsi</label>
                    <input type="text" id="region" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Program LSD -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Program LSD</label>
                    <input type="text" id="program-lsd" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Status Kerja Sama (Status Kontrak) -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Status Kerja Sama</label>
                    <input type="text" id="status-kontrak" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                </div>

                <!-- Field lainnya -->
                <div style="border-top: 1px dashed #ced4da; padding-top: 20px; margin-top: 20px;">
                    <h4 style="font-size: 18px; font-weight: 500; color: #495057; margin-bottom: 15px;">Informasi Tambahan</h4>
                    
                    <!-- Cluster -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Cluster</label>
                        <input type="text" id="cluster" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                    </div>

                    <!-- Sub Cluster -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Sub Cluster</label>
                        <input type="text" id="sub-cluster" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                    </div>

                    <!-- Peran -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Peran</label>
                        <input type="text" id="peran" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                    </div>

                    <!-- Wilayah Jangkauan -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Wilayah Jangkauan</label>
                        <input type="text" id="wilayah-jangkauan" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                    </div>

                    <!-- Profil -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Profil</label>
                        <textarea id="profil" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; height: 100px; resize: vertical; box-sizing: border-box;"></textarea>
                    </div>

                    <!-- Kebutuhan -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Kebutuhan</label>
                        <input type="text" id="kebutuhan" readonly placeholder="Akan terisi otomatis setelah memilih instansi"
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #6c757d; background-color: #f8f9fa; box-sizing: border-box;">
                    </div>
                    
                    <!-- Program LSD (LSD Kolaborasi) Multi-select Dropdown -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">
                            Program LSD Rencana Kolaborasi <span style="color: #dc3545;">*</span>
                        </label>
                        <div style="position: relative;">
                            <div id="program-lsd-dropdown"
                                style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; background-color: #fff; cursor: pointer; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;"
                                onclick="toggleProgramLsdDropdown()">
                                <span id="program-lsd-display">-- Pilih Program LSD --</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="program-lsd-arrow">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.64592 14.354C4.59935 14.3076 4.56241 14.2524 4.5372 14.1917C4.512 14.1309 4.49902 14.0658 4.49902 14C4.49902 13.9343 4.512 13.8691 4.5372 13.8084C4.56241 13.7476 4.59935 13.6925 4.64592 13.646L10.2929 8.00002L4.64592 2.35402C4.59943 2.30753 4.56255 2.25235 4.53739 2.19161C4.51223 2.13087 4.49928 2.06577 4.49928 2.00002C4.49928 1.93428 4.51223 1.86918 4.53739 1.80844C4.56255 1.7477 4.59943 1.69251 4.64592 1.64602C4.6924 1.59953 4.74759 1.56266 4.80833 1.5375C4.86907 1.51234 4.93417 1.49939 4.99992 1.49939C5.06566 1.49939 5.13076 1.51234 5.1915 1.5375C5.25224 1.56266 5.30743 1.59953 5.35392 1.64602L11.3539 7.64602C11.4005 7.69247 11.4374 7.74764 11.4626 7.80839C11.4878 7.86913 11.5008 7.93425 11.5008 8.00002C11.5008 8.06579 11.4878 8.13091 11.4626 8.19165C11.4374 8.2524 11.4005 8.30758 11.3539 8.35402L5.35392 14.354C5.30747 14.4006 5.2523 14.4375 5.19155 14.4627C5.13081 14.4879 5.06568 14.5009 4.99992 14.5009C4.93415 14.5009 4.86903 14.4879 4.80828 14.4627C4.74754 14.4375 4.69236 14.4006 4.64592 14.354Z" fill="#212529"/>
                                </svg>
                            </div>
                            <div id="program-lsd-options"
                                style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ced4da; border-top: none; border-radius: 0 0 6px 6px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                                <div style="padding: 10px;">
                                    <label style="display: flex; align-items: center; margin-bottom: 8px;">
                                        <input type="checkbox" name="lsd_kolaborasi[]" value="LEAD" onchange="updateProgramLsdDisplay()" style="margin-right: 8px;">
                                        LEAD
                                    </label>
                                    <label style="display: flex; align-items: center; margin-bottom: 8px;">
                                        <input type="checkbox" name="lsd_kolaborasi[]" value="CLP" onchange="updateProgramLsdDisplay()" style="margin-right: 8px;">
                                        CLP
                                    </label>
                                    <label style="display: flex; align-items: center; margin-bottom: 8px;">
                                        <input type="checkbox" name="lsd_kolaborasi[]" value="HOL" onchange="updateProgramLsdDisplay()" style="margin-right: 8px;">
                                        HOL
                                    </label>
                                    <label style="display: flex; align-items: center;">
                                        <input type="checkbox" name="lsd_kolaborasi[]" value="BCF" onchange="updateProgramLsdDisplay()" style="margin-right: 8px;">
                                        BCF
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Detail Rencana Kolaborasi -->
            <div style="margin-bottom: 30px;">
                <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Detail Rencana Kolaborasi</h3>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #495057;">Detail Rencana Kolaborasi <span style="color: #dc3545;">*</span></label>
                    <textarea name="detail_rencana_kolaborasi" required 
                        style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; height: 120px; resize: vertical; box-sizing: border-box;"
                        placeholder="Deskripsikan rencana kolaborasi secara detail...">{{ old('detail_rencana_kolaborasi') }}</textarea>
                </div>
            </div>

            <!-- Kontak Instansi -->
            <div id="kontak-section" style="margin-bottom: 30px;">
                <h3 style="font-size: 20px; font-weight: 500; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Kontak Instansi</h3>
                <div id="kontak-container">
                    <div style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;">
                        <p style="color: #6c757d; text-align: center; margin: 20px 0; font-style: italic;">
                            Kontak akan muncul setelah memilih instansi
                        </p>
                    </div>
                </div>
            </div>

            <!-- Analisis SWOC -->
            <div style="margin-bottom: 30px;">
                <h3 style="font-size: 20px; font-weight: 600; color: #212529; border-bottom: 1px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 20px;">Analisis Kolaborasi Program</h3>
                <div style="display: grid; grid-template-columns: repeat(1, 1fr); gap: 20px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #495057;">Strength (Kekuatan) <span style="color: #dc3545;">*</span></label>
                        <textarea name="analisis[strength]" required 
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; height: 100px; resize: vertical; box-sizing: border-box;"
                            placeholder="Deskripsikan kekuatan kolaborasi...">{{ old('analisis.strength') }}</textarea>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #495057;">Weakness (Kelemahan) <span style="color: #dc3545;">*</span></label>
                        <textarea name="analisis[weakness]" required 
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; height: 100px; resize: vertical; box-sizing: border-box;"
                            placeholder="Deskripsikan kelemahan kolaborasi...">{{ old('analisis.weakness') }}</textarea>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #495057;">Opportunities (Peluang) <span style="color: #dc3545;">*</span></label>
                        <textarea name="analisis[opportunities]" required 
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; height: 100px; resize: vertical; box-sizing: border-box;"
                            placeholder="Deskripsikan peluang kolaborasi...">{{ old('analisis.opportunities') }}</textarea>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #495057;">Challenges (Tantangan) <span style="color: #dc3545;">*</span></label>
                        <textarea name="analisis[challenges]" required 
                            style="width: 100%; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 16px; color: #495057; height: 100px; resize: vertical; box-sizing: border-box;"
                            placeholder="Deskripsikan tantangan kolaborasi...">{{ old('analisis.challenges') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px;">
                <a href="{{ route('riset-kolaborasi.main') }}" 
                    style="background: #6c757d; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: 500; transition: background-color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='#5a6268'" 
                    onmouseout="this.style.backgroundColor='#6c757d'">
                    Batal
                </a>
                <button type="submit" 
                    style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; transition: background-color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='#0A3A75'" 
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Simpan
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let dropdownOpen = false;

    function toggleInstansiDropdown() {
        const dropdown = document.getElementById('instansi-options');
        const arrow = document.getElementById('instansi-arrow');
        
        if (dropdownOpen) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrow.style.transform = 'rotate(0deg)';
        } else {
            dropdown.style.maxHeight = '200px';
            dropdown.style.opacity = '1';
            dropdown.style.transform = 'translateY(0)';
            dropdown.style.visibility = 'visible';
            arrow.style.transform = 'rotate(180deg)';
        }
        
        dropdownOpen = !dropdownOpen;
    }

    function selectInstansi(id, nama, kontak, jenis, region, programLsd, divisi, cluster, subCluster, peran, profil, kebutuhan, wilayahJangkauan, statusKontrak) {
        document.getElementById('riset_potensial_id').value = id;
        document.getElementById('instansi-display').textContent = nama;
        document.getElementById('jenis-instansi').value = jenis;
        document.getElementById('nama-instansi').value = nama;
        document.getElementById('divisi-instansi').value = divisi;
        document.getElementById('region').value = region;
        document.getElementById('program-lsd').value = programLsd;
        document.getElementById('status-kontrak').value = statusKontrak;
        document.getElementById('cluster').value = cluster;
        document.getElementById('sub-cluster').value = subCluster;
        document.getElementById('peran').value = peran;
        document.getElementById('profil').value = profil;
        document.getElementById('kebutuhan').value = kebutuhan;
        document.getElementById('wilayah-jangkauan').value = wilayahJangkauan;
        
        // Update kontak section
        updateKontakSection(kontak);
        
        toggleInstansiDropdown();
    }

    function updateKontakSection(kontak) {
        const container = document.getElementById('kontak-container');
        container.innerHTML = '';
        
        if (kontak && kontak.length > 0) {
            kontak.forEach((k, index) => {
                const kontakDiv = document.createElement('div');
                kontakDiv.style.cssText = 'border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;';
                kontakDiv.innerHTML = `
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">Nama</label>
                            <input type="text" name="kontak[${index}][nama]" value="${k.nama}" required 
                                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">Jabatan</label>
                            <input type="text" name="kontak[${index}][jabatan]" value="${k.jabatan}" required 
                                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">No. Telp</label>
                            <input type="text" name="kontak[${index}][no_telp]" value="${k.no_telp}" required 
                                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">Email</label>
                            <input type="email" name="kontak[${index}][email]" value="${k.email}" required 
                                style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px;">
                        </div>
                    </div>
                `;
                container.appendChild(kontakDiv);
            });
        } else {
            container.innerHTML = `
                <div style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 15px; border-radius: 8px; position: relative;">
                    <p style="color: #6c757d; text-align: center; margin: 20px 0; font-style: italic;">
                        Tidak ada kontak tersedia untuk instansi ini
                    </p>
                </div>
            `;
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('instansi-dropdown');
        const options = document.getElementById('instansi-options');
        
        if (!dropdown.contains(event.target) && !options.contains(event.target)) {
            if (dropdownOpen) {
                toggleInstansiDropdown();
            }
        }
    });
    function toggleProgramLsdDropdown() {
    const dropdown = document.getElementById('program-lsd-options');
    const arrow = document.getElementById('program-lsd-arrow');
    const isOpen = dropdown.style.maxHeight && dropdown.style.maxHeight !== '0px';
    if (!isOpen) {
        dropdown.style.maxHeight = '180px';
        dropdown.style.opacity = '1';
        dropdown.style.transform = 'translateY(0)';
        dropdown.style.visibility = 'visible';
        arrow.style.transform = 'rotate(180deg)';
    } else {
        dropdown.style.maxHeight = '0';
        dropdown.style.opacity = '0';
        dropdown.style.transform = 'translateY(-10px)';
        dropdown.style.visibility = 'hidden';
        arrow.style.transform = 'rotate(0deg)';
    }
}

function updateProgramLsdDisplay() {
    const checked = Array.from(document.querySelectorAll('input[name="lsd_kolaborasi[]"]:checked')).map(cb => cb.value);
    document.getElementById('program-lsd-display').textContent = checked.length ? checked.join(', ') : '-- Pilih Program LSD --';
}

// Tutup dropdown saat klik di luar
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('program-lsd-dropdown');
    const options = document.getElementById('program-lsd-options');
    if (!dropdown.contains(event.target) && !options.contains(event.target)) {
        options.style.maxHeight = '0';
        options.style.opacity = '0';
        options.style.transform = 'translateY(-10px)';
        options.style.visibility = 'hidden';
        document.getElementById('program-lsd-arrow').style.transform = 'rotate(0deg)';
    }
});
</script>
@endsection