<form id="formTambahLembaga" action="{{ route('riset-potensial.store') }}" method="POST">
    @csrf
    <input type="hidden" name="jenis_instansi" value="Lembaga/Komunitas">

    <div style="display: flex; flex-direction: column; gap: 20px;">
        {{-- Form Nama Instansi --}}
        <div>
            <label for="nama_instansi_lembaga" style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Nama Instansi <span style="color: red;">*</span></label>
            <input type="text" id="nama_instansi_lembaga" name="nama_instansi" placeholder="Masukkan nama instansi" required 
                   style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
        </div>
        
        {{-- Form Provinsi --}}
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Region <span style="color: red;">*</span></label>
            <div style="position: relative;">
                <div id="provinsi-dropdown-lembaga" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleProvinsiDropdownLembaga()">
                    <span id="provinsi-display-lembaga">Pilih Region</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                         style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="provinsi-arrow-lembaga">
                        <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                
                <div id="provinsi-options-lembaga" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="max-height: 200px; overflow-y: auto; padding: 5px;">
                        @foreach(['Aceh', 'Bali', 'Banten', 'Bengkulu', 'DKI Jakarta', 'Gorontalo', 'Jambi', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Kalimantan Barat',
                                  'Kalimantan Selatan', 'Kalimantan Tengah', 'Kalimantan Timur', 'Kalimantan Utara', 'Kepulauan Bangka Belitung', 'Kepulauan Riau', 'Lampung', 'Maluku',
                                  'Maluku Utara', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Papua', 'Papua Barat', 'Papua Barat Daya', 'Papua Tengah', 'Papua Pegunungan', 'Papua Selatan',
                                  'Riau', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tengah', 'Sulawesi Tenggara', 'Sulawesi Utara', 'Sumatera Barat', 'Sumatera Selatan', 'Sumatera Utara'
                                  ] as $provinsi)
                            <div onclick="selectProvinsiLembaga('{{ $provinsi }}')" 
                                 style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;"
                                 onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                 onmouseout="this.style.backgroundColor='transparent'">
                                {{ $provinsi }}
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <input type="hidden" id="region-lembaga" name="region" required>
            </div>
        </div>

        {{-- Form Cluster dan Sub Cluster --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            {{-- Form Cluster --}}
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Cluster <span style="color: red;">*</span></label>
                <div style="position: relative;">
                    <div id="cluster-dropdown-lembaga" 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleClusterDropdownLembaga()">
                        <span id="cluster-display-lembaga">Pilih Cluster</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="cluster-arrow-lembaga">
                            <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    
                    <div id="cluster-options-lembaga" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px;">
                            <div onclick="selectClusterLembaga('Pendidikan')" 
                                style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                Pendidikan
                            </div>
                            <div onclick="selectClusterLembaga('Lingkungan')" 
                                style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                Lingkungan
                            </div>
                            <div onclick="selectClusterLembaga('Kesehatan')" 
                                style="padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                Kesehatan
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" id="cluster-lembaga" name="cluster" required>
                </div>
            </div>

            {{-- Form Sub Cluster --}}
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Sub-Cluster</label>
                <div style="position: relative;">
                    <div id="sub-cluster-dropdown-lembaga" 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                        onclick="toggleSubClusterDropdownLembaga()">
                        <span id="sub-cluster-display-lembaga">Pilih Sub-Cluster</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                            style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="sub-cluster-arrow-lembaga">
                            <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    
                    <div id="sub-cluster-options-lembaga" 
                        style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                        <div style="padding: 5px;" id="sub-cluster-list-lembaga">
                            <!-- Options will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <input type="hidden" id="sub_cluster-lembaga" name="sub_cluster">
                </div>
            </div>
        </div>

        {{-- Form Peran --}}
        <div>
            <label for="peran_lembaga" style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Peran <span style="color: red;">*</span></label>
            <input type="text" id="peran_lembaga" name="peran" placeholder="Masukkan peran" required 
                   style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
        </div>

        {{-- Form Profil --}}
        <div>
            <label for="profil_lembaga" style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Profil <span style="color: red;">*</span></label>
            <textarea id="profil_lembaga" name="profil" rows="3" placeholder="Masukkan profil" required 
                      style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff; resize: vertical;"></textarea>
        </div>

        {{-- Form Wilayah Jangkauan --}}
        <div>
            <label for="wilayah_jangkauan_lembaga" style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Wilayah Jangkauan <span style="color: red;">*</span></label>
            <textarea id="wilayah_jangkauan_lembaga" name="wilayah_jangkauan" rows="3" placeholder="Masukkan wilayah jangkauan" required 
                      style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff; resize: vertical;"></textarea>
        </div>

        {{-- Form Kontak --}}
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Kontak <span style="color: red;">*</span></label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <input type="text" name="kontak[0][nama]" placeholder="Nama" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
                </div>
                <div>
                    <input type="text" name="kontak[0][no_telp]" placeholder="62" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
                </div>
                <div>
                    <input type="text" name="kontak[0][jabatan]" placeholder="Jabatan" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
                </div>
                <div>
                    <input type="email" name="kontak[0][email]" placeholder="Email" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
                </div>
            </div>
        </div>

        {{-- Form Kebutuhan --}}
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Kebutuhan</label>
            <div style="position: relative;">
                <div id="kebutuhan-dropdown-lembaga" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleKebutuhanDropdownLembaga()">
                    <span id="kebutuhan-display-lembaga">Pilih Kebutuhan</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="kebutuhan-arrow-lembaga">
                        <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                
                <div id="kebutuhan-options-lembaga" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    
                    <div style="padding: 15px; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa;">
                        <span style="font-weight: 600; color: #495057;">Pilih Kebutuhan</span>
                        <button type="button" onclick="confirmKebutuhanSelectionLembaga()" 
                                style="background: transparent; color: #0D4690; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Konfirmasi
                        </button>
                    </div>
                    
                    <div style="padding: 10px;">
                        @foreach(['Tidak', 'Surat Undangan Audiensi', 'Surat Permohonan Kerjasama'] as $item)
                            <label style="display: flex; align-items: center; gap: 8px; color: #495057; font-size: 14px; padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;" 
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                <input type="checkbox" name="kebutuhan[]" value="{{ $item }}" 
                                    style="width: 18px; height: 18px; margin-right: 0;" 
                                    onchange="updateKebutuhanDisplayLembaga()">
                                {{ $item }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Program LSD --}}
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Program LSD <span style="color: red;">*</span></label>
            <div style="position: relative;">
                <div id="program-lsd-dropdown-lembaga" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleProgramLsdDropdownLembaga()">
                    <span id="program-lsd-display-lembaga">Pilih Program LSD</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="program-lsd-arrow-lembaga">
                        <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                
                <div id="program-lsd-options-lembaga" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    
                    <div style="padding: 15px; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa;">
                        <span style="font-weight: 600; color: #495057;">Pilih Program LSD</span>
                        <button type="button" onclick="confirmProgramLsdSelectionLembaga()" 
                                style="background: transparent; color: #0D4690; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 500;">
                            Konfirmasi
                        </button>
                    </div>
                    
                    <div style="padding: 10px;">
                        @foreach(['LEAD', 'CLP', 'HOL'] as $program)
                            <label style="display: flex; align-items: center; gap: 8px; color: #495057; font-size: 14px; padding: 8px 12px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;" 
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='transparent'">
                                <input type="checkbox" name="program_lsd[]" value="{{ $program }}" 
                                    style="width: 18px; height: 18px; margin-right: 0;" 
                                    onchange="updateProgramLsdDisplayLembaga()">
                                {{ $program }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Program Analisis --}}
        <div>
            <label style="display: block; margin-bottom: 16px; font-weight: 600; color: #212529;">Program Analisis <span style="color: red;">*</span></label>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666;">Strengths</label>
                    <textarea name="analisis[strength]" rows="3" required 
                              style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666;">Weakness</label>
                    <textarea name="analisis[weakness]" rows="3" required 
                              style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666;">Opportunities</label>
                    <textarea name="analisis[opportunities]" rows="3" required 
                              style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px; color: #666;">Challenges</label>
                    <textarea name="analisis[challenges]" rows="3" required 
                              style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
            </div>
        </div>

        {{-- Form Status --}}
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Status <span style="color: red;">*</span></label>
            <div style="position: relative;">
                <div id="status-dropdown-lembaga" 
                    style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #999; background-color: #fff; cursor: pointer; display: flex; justify-content: space-between; align-items: center;"
                    onclick="toggleStatusDropdownLembaga()">
                    <span id="status-display-lembaga">Pilih Status</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" 
                        style="transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);" id="status-arrow-lembaga">
                        <path d="M4 6L8 10L12 6" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div id="status-options-lembaga" 
                    style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1050; max-height: 0; overflow: hidden; opacity: 0; transform: translateY(-10px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); visibility: hidden;">
                    <div style="padding: 5px;">
                        <div onclick="selectStatusLembaga('dikontak')"
                            style="width: calc(100% - 10px); height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; color: #28A745; background-color: #EAF6EC; border: 1px solid #28A745; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                            onmouseover="this.style.backgroundColor='#E7EDF4'"
                            onmouseout="this.style.backgroundColor='#EAF6EC'">
                            Sudah dikontak
                        </div>
                        <div onclick="selectStatusLembaga('Belum dikontak')" 
                            style="width: calc(100% - 10px); height: 34px; margin: 5px; cursor: pointer; border-radius: 8px; color: #DC3545; background-color: #FAE1E3; border: 1px solid transparent; font-weight: 500; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                            onmouseover="this.style.backgroundColor='#E7EDF4'" 
                            onmouseout="this.style.backgroundColor='#FAE1E3'">
                            Belum dikontak
                        </div>
                    </div>
                </div>
                <input type="hidden" id="status_kontrak-lembaga" name="status_kontrak" required>
            </div>
        </div>

        {{-- Form Link Dokumen --}}
        <div>
            <label for="link_dokumen_lembaga" style="display: block; margin-bottom: 8px; font-weight: 600; color: #212529;">Link Dokumen <span style="color: red;">*</span></label>
            <input type="url" id="link_dokumen_lembaga" name="link_dokumen" placeholder="https://..." required 
                style="width: 100%; padding: 12px 16px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff;">
        </div>
    </div>
</form>

<script>
// ========== LEMBAGA MODAL FUNCTIONS ==========

// SUB CLUSTER DATA untuk Lembaga
const subClustersLembaga = {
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

// HELPER FUNCTIONS for Lembaga
function closeAllDropdownsLembaga() {
    const dropdowns = [
        { options: 'provinsi-options-lembaga', arrow: 'provinsi-arrow-lembaga' },
        { options: 'cluster-options-lembaga', arrow: 'cluster-arrow-lembaga' },
        { options: 'sub-cluster-options-lembaga', arrow: 'sub-cluster-arrow-lembaga' },
        { options: 'program-lsd-options-lembaga', arrow: 'program-lsd-arrow-lembaga' },
        { options: 'status-options-lembaga', arrow: 'status-arrow-lembaga' },
        { options: 'kebutuhan-options-lembaga', arrow: 'kebutuhan-arrow-lembaga' }
    ];

    dropdowns.forEach(({ options, arrow }) => {
        const dropdown = document.getElementById(options);
        const arrowEl = document.getElementById(arrow);
        if (dropdown && arrowEl) {
            dropdown.style.maxHeight = '0';
            dropdown.style.opacity = '0';
            dropdown.style.transform = 'translateY(-10px)';
            dropdown.style.visibility = 'hidden';
            arrowEl.style.transform = 'rotate(0deg)';
        }
    });
}

function openDropdownLembaga(optionsId, arrowId, maxHeight = '250px') {
    closeAllDropdownsLembaga();
    const dropdown = document.getElementById(optionsId);
    const arrow = document.getElementById(arrowId);
    
    if (dropdown && arrow) {
        dropdown.style.maxHeight = maxHeight;
        dropdown.style.opacity = '1';
        dropdown.style.transform = 'translateY(0)';
        dropdown.style.visibility = 'visible';
        arrow.style.transform = 'rotate(180deg)';
    }
}

// PROVINSI FUNCTIONS for Lembaga
function toggleProvinsiDropdownLembaga() {
    const dropdown = document.getElementById('provinsi-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('provinsi-options-lembaga', 'provinsi-arrow-lembaga', '250px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function selectProvinsiLembaga(provinsi) {
    document.getElementById('region-lembaga').value = provinsi;
    document.getElementById('provinsi-display-lembaga').textContent = provinsi;
    document.getElementById('provinsi-display-lembaga').style.color = '#495057';
    closeAllDropdownsLembaga();
}

// CLUSTER FUNCTIONS for Lembaga
function toggleClusterDropdownLembaga() {
    const dropdown = document.getElementById('cluster-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('cluster-options-lembaga', 'cluster-arrow-lembaga', '200px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function selectClusterLembaga(cluster) {
    document.getElementById('cluster-lembaga').value = cluster;
    document.getElementById('cluster-display-lembaga').textContent = cluster;
    document.getElementById('cluster-display-lembaga').style.color = '#495057';
    
    // Update sub cluster options
    updateSubClusterOptionsLembaga(cluster);
    
    // Reset sub cluster selection
    const subClusterField = document.getElementById('sub_cluster-lembaga');
    const subClusterDisplay = document.getElementById('sub-cluster-display-lembaga');
    if (subClusterField && subClusterDisplay) {
        subClusterField.value = '';
        subClusterDisplay.textContent = 'Pilih Sub-Cluster';
        subClusterDisplay.style.color = '#999';
    }
    
    closeAllDropdownsLembaga();
}

// SUB CLUSTER FUNCTIONS for Lembaga
function toggleSubClusterDropdownLembaga() {
    const dropdown = document.getElementById('sub-cluster-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('sub-cluster-options-lembaga', 'sub-cluster-arrow-lembaga', '200px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function selectSubClusterLembaga(subCluster) {
    document.getElementById('sub_cluster-lembaga').value = subCluster;
    document.getElementById('sub-cluster-display-lembaga').textContent = subCluster;
    document.getElementById('sub-cluster-display-lembaga').style.color = '#495057';
    closeAllDropdownsLembaga();
}

function updateSubClusterOptionsLembaga(cluster) {
    const list = document.getElementById('sub-cluster-list-lembaga');
    if (!list) return;
    
    list.innerHTML = '';
    
    if (cluster && subClustersLembaga[cluster]) {
        subClustersLembaga[cluster].forEach(sub => {
            const div = document.createElement('div');
            div.onclick = () => selectSubClusterLembaga(sub);
            div.style.cssText = 'padding: 10px 15px; cursor: pointer; border-radius: 4px; transition: background-color 0.2s ease;';
            div.onmouseover = () => div.style.backgroundColor = '#E7EDF4';
            div.onmouseout = () => div.style.backgroundColor = 'transparent';
            div.textContent = sub;
            list.appendChild(div);
        });
    }
}

// PROGRAM LSD FUNCTIONS for Lembaga
function toggleProgramLsdDropdownLembaga() {
    const dropdown = document.getElementById('program-lsd-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('program-lsd-options-lembaga', 'program-lsd-arrow-lembaga', '300px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function updateProgramLsdDisplayLembaga() {
    const checkboxes = document.querySelectorAll('#modalLembaga input[name="program_lsd[]"]:checked');
    const display = document.getElementById('program-lsd-display-lembaga');
    
    if (display) {
        if (checkboxes.length === 0) {
            display.textContent = 'Pilih Program LSD';
            display.style.color = '#999';
        } else {
            const values = Array.from(checkboxes).map(cb => cb.value);
            display.textContent = values.length === 1 ? values[0] : `${values.length} item dipilih`;
            display.style.color = '#495057';
        }
    }
}

function confirmProgramLsdSelectionLembaga() {
    closeAllDropdownsLembaga();
    updateProgramLsdDisplayLembaga();
}

// STATUS FUNCTIONS for Lembaga
function toggleStatusDropdownLembaga() {
    const dropdown = document.getElementById('status-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('status-options-lembaga', 'status-arrow-lembaga', '150px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function selectStatusLembaga(status) {
    document.getElementById('status_kontrak-lembaga').value = status;
    const displayText = status === 'dikontak' ? 'Sudah dikontak' : 'Belum dikontak';
    document.getElementById('status-display-lembaga').textContent = displayText;
    document.getElementById('status-display-lembaga').style.color = '#495057';
    closeAllDropdownsLembaga();
}

// KEBUTUHAN FUNCTIONS for Lembaga
function toggleKebutuhanDropdownLembaga() {
    const dropdown = document.getElementById('kebutuhan-options-lembaga');
    const isOpen = dropdown && dropdown.style.maxHeight !== '0px' && dropdown.style.visibility === 'visible';
    
    if (!isOpen) {
        openDropdownLembaga('kebutuhan-options-lembaga', 'kebutuhan-arrow-lembaga', '300px');
    } else {
        closeAllDropdownsLembaga();
    }
}

function updateKebutuhanDisplayLembaga() {
    const checkboxes = document.querySelectorAll('#modalLembaga input[name="kebutuhan[]"]:checked');
    const display = document.getElementById('kebutuhan-display-lembaga');
    
    if (display) {
        if (checkboxes.length === 0) {
            display.textContent = 'Pilih Kebutuhan';
            display.style.color = '#999';
        } else {
            const values = Array.from(checkboxes).map(cb => cb.value);
            display.textContent = values.length === 1 ? values[0] : `${values.length} item dipilih`;
            display.style.color = '#495057';
        }
    }
    
    // Handle "Tidak" checkbox logic
    const tidakCheckbox = document.querySelector('#modalLembaga input[name="kebutuhan[]"][value="Tidak"]');
    const otherCheckboxes = document.querySelectorAll('#modalLembaga input[name="kebutuhan[]"]:not([value="Tidak"])');
    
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

function confirmKebutuhanSelectionLembaga() {
    closeAllDropdownsLembaga();
    updateKebutuhanDisplayLembaga();
}

// CLICK OUTSIDE TO CLOSE for Lembaga
document.addEventListener('click', function(event) {
    const modal = document.getElementById('modalLembaga');
    if (!modal || !modal.contains(event.target)) return;
    
    const allDropdownIds = [
        'provinsi-dropdown-lembaga', 'provinsi-options-lembaga',
        'cluster-dropdown-lembaga', 'cluster-options-lembaga',
        'sub-cluster-dropdown-lembaga', 'sub-cluster-options-lembaga',
        'program-lsd-dropdown-lembaga', 'program-lsd-options-lembaga',
        'status-dropdown-lembaga', 'status-options-lembaga',
        'kebutuhan-dropdown-lembaga', 'kebutuhan-options-lembaga'
    ];
    
    let clickedInsideDropdown = false;
    
    for (let id of allDropdownIds) {
        const element = document.getElementById(id);
        if (element && element.contains(event.target)) {
            clickedInsideDropdown = true;
            break;
        }
    }
    
    if (!clickedInsideDropdown) {
        closeAllDropdownsLembaga();
    }
});
</script>