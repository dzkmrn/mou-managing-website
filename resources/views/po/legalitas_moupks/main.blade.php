@extends('layouts.main2')

@section('title', 'Legalitas MoU/PKS')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- MODAL TAMBAH LEGALITAS --}}
    <div id="modalTambahLegalitas" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(13,70,144,0.15); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:12px; width:100%; max-width:1116px; height:826px; position:relative; box-shadow:0 20px 40px rgba(0,0,0,0.15); display:flex; flex-direction:column;">
            <div style="padding:24px 32px; display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:12px 12px 0 0; flex-shrink:0;">
                <h2 style="margin:0; padding-top:40px; font-size:24px; font-weight:600; color:#212529;">
                    Form Tambah Legalitas MoU/PKS
                </h2>
                <button type="button" onclick="closeModalTambahLegalitas()" style="background:none; border:none; cursor:pointer; padding:4px; line-height:1; border-radius:20px; width:32px; height:32px; display:flex; align-items:center; justify-content:center;" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                    </svg>
                </button>
            </div>
            <div style="padding:32px; flex:1; overflow-y:auto; scrollbar-width:thin; scrollbar-color:#B8B8B8 #f1f1f1;">
                @include('po.legalitas_moupks.create', ['risetPotensials' => $risetPotensials])
            </div>
            <div style="padding:24px 32px; display:flex; gap:12px; justify-content:flex-end; background:#fff; border-radius:0 0 12px 12px; flex-shrink:0;">
                <button type="submit" form="form-legalitas-create"
                    style="padding:12px 24px; background:#0D4690; border:none; border-radius:8px; color:white; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.2s ease; min-width:80px;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Simpan
                </button>
            </div>
        </div>
    </div>

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <h2 style="margin-bottom: 20px;font-size: 28px; font-weight: 600;">Tabel Data Legalitas MoU/PKS</h2>

        {{-- Pencarian & Filter --}}
        <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 24px; gap: 10px; flex-wrap: wrap; margin-top: 36px;">
            <div style="position: relative; flex: 1 1 250px; max-width: 344px;">
                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <g clip-path="url(#clip0_1216_4239)">
                            <path d="M11.742 10.3441C12.7103 9.02279 13.144 7.38459 12.9563 5.75725C12.7686 4.12991 11.9734 2.63344 10.7298 1.56723C9.48612 0.501022 7.88575 -0.0562959 6.24884 0.00677721C4.61192 0.0698504 3.05919 0.748663 1.90127 1.90741C0.743353 3.06615 0.0656519 4.61938 0.00375008 6.25633C-0.0581517 7.89329 0.500311 9.49326 1.56741 10.7361C2.63451 11.979 4.13155 12.7732 5.75902 12.9597C7.38649 13.1462 9.02438 12.7113 10.345 11.7421H10.344C10.374 11.7821 10.406 11.8201 10.442 11.8571L14.292 15.7071C14.4795 15.8947 14.7339 16.0002 14.9991 16.0003C15.2644 16.0004 15.5189 15.8951 15.7065 15.7076C15.8941 15.5201 15.9996 15.2657 15.9997 15.0005C15.9998 14.7352 15.8945 14.4807 15.707 14.2931L11.857 10.4431C11.8212 10.4069 11.7828 10.3735 11.742 10.3431V10.3441ZM12 6.5001C12 7.22237 11.8577 7.93757 11.5813 8.60486C11.3049 9.27215 10.8998 9.87847 10.3891 10.3892C9.87837 10.8999 9.27205 11.305 8.60476 11.5814C7.93747 11.8578 7.22227 12.0001 6.5 12.0001C5.77773 12.0001 5.06253 11.8578 4.39524 11.5814C3.72795 11.305 3.12164 10.8999 2.61091 10.3892C2.10019 9.87847 1.69506 9.27215 1.41866 8.60486C1.14226 7.93757 1 7.22237 1 6.5001C1 5.04141 1.57946 3.64246 2.61091 2.61101C3.64236 1.57956 5.04131 1.0001 6.5 1.0001C7.95869 1.0001 9.35764 1.57956 10.3891 2.61101C11.4205 3.64246 12 5.04141 12 6.5001Z" fill="#999999"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_1216_4239">
                                <rect width="16" height="16" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <input type="text" id="search" onkeyup="searchTable()" placeholder="Cari nama instansi..." 
                    style="padding: 8px 8px 8px 36px; border: 1px solid #999999; border-radius: 5px; width: 100%; color: #999999; font-weight: 500;">
            </div>
            <div style="display: flex; gap: 10px;">
                <!-- Custom Filter Dropdown -->
                <div style="position: relative;">
                    <button id="customFilterBtn" type="button"
                        style="background: transparent; border: 1px solid #999999; border-radius: 5px; padding: 0 16px; color: #999999; font-weight: 500; min-width: 114px; height: 44px; width: 114px; text-align: left; display: flex; align-items: center; gap: 8px; transition: color 0.2s, background 0.2s;"
                        onmouseover="this.style.color='#fff'; this.style.background='rgba(153,153,153,0.3)'; this.style.borderColor='#999999';"
                        onmouseout="this.style.color='#999999'; this.style.background='transparent'; this.style.borderColor='#ddd';">
                        <span style="display: flex; align-items: center; gap: 8px; font-weight: 600; color: #999999;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M5.99966 10.499C5.99966 10.3664 6.05234 10.2392 6.14611 10.1455C6.23988 10.0517 6.36706 9.99902 6.49966 9.99902H9.49966C9.63227 9.99902 9.75945 10.0517 9.85322 10.1455C9.94699 10.2392 9.99966 10.3664 9.99966 10.499C9.99966 10.6316 9.94699 10.7588 9.85322 10.8526C9.75945 10.9463 9.63227 10.999 9.49966 10.999H6.49966C6.36706 10.999 6.23988 10.9463 6.14611 10.8526C6.05234 10.7588 5.99966 10.6316 5.99966 10.499ZM3.99966 7.49902C3.99966 7.36642 4.05234 7.23924 4.14611 7.14547C4.23988 7.0517 4.36706 6.99902 4.49966 6.99902H11.4997C11.6323 6.99902 11.7594 7.0517 11.8532 7.14547C11.947 7.23924 11.9997 7.36642 11.9997 7.49902C11.9997 7.63163 11.947 7.75881 11.8532 7.85258C11.7594 7.94634 11.6323 7.99902 11.4997 7.99902H4.49966C4.36706 7.99902 4.23988 7.94634 4.14611 7.85258C4.05234 7.75881 3.99966 7.63163 3.99966 7.49902ZM1.99966 4.49902C1.99966 4.36642 2.05234 4.23924 2.14611 4.14547C2.23988 4.0517 2.36706 3.99902 2.49966 3.99902H13.4997C13.6323 3.99902 13.7594 4.0517 13.8532 4.14547C13.947 4.23924 13.9997 4.36642 13.9997 4.49902C13.9997 4.63163 13.947 4.75881 13.8532 4.85258C13.7594 4.94634 13.6323 4.99902 13.4997 4.99902H2.49966C2.36706 4.99902 2.23988 4.94634 2.14611 4.85258C2.05234 4.75881 1.99966 4.63163 1.99966 4.49902Z" fill="currentColor"/>
                            </svg>
                            Filter
                        </span>
                    </button>
                    <div id="customFilterDropdown" style="display:none; position:absolute; right:0; top:110%; background:#fff; border:1px solid #ddd; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:260px; padding:18px 18px 10px 18px; z-index:1001; opacity:0; transform:translateY(-10px); transition:all 0.3s ease;">
                        <!-- ...isi filter dropdown... -->
                    </div>
                </div>
                <a href="javascript:void(0);" onclick="openModalTambahLegalitas()"
                    style="background-color: #0D4690; color: white; border-radius: 8px; padding: 10px 20px; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: flex; align-items: center; gap: 8px;"
                    onmouseover="this.style.backgroundColor='#0A3A75'" 
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 0a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2H9v6a1 1 0 1 1-2 0V9H1a1 1 0 0 1 0-2h6V1a1 1 0 0 1 1-1z"/>
                    </svg>
                    Tambah
                </a>
            </div>
        </div>

        {{-- TABEL --}}
        <table id="legalitasTable" style="width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden;">
            <thead style="background-color: #E7EDF4">
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">No.</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Nama Instansi</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Jenis Instansi</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Divisi Instansi</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Jenis Kerjasama</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Jangka Kerjasama</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Jatuh Tempo</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Tahun TTd</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($legalitas as $index => $item)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $index + 1 }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->risetPotensial ? $item->risetPotensial->nama_instansi : 'N/A' }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="jenis-instansi">{{ $item->risetPotensial ? $item->risetPotensial->jenis_instansi : 'N/A' }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->divisi_instansi }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="jenis-surat">{{ $item->jenis_legalitas }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->jangka_waktu }} Tahun</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->jatuh_tempo->format('d/m/Y') }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->tanggal_ttd->format('Y') }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                        <a href="{{ route('legalitas_moupks.show', $item->id) }}" style="color: #0D4690; text-decoration: underline;">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach

                @if(count($legalitas) == 0)
                <tr>
                    <td colspan="9" style="text-align: center; padding: 30px; color: #6c757d;">Tidak ada data legalitas</td>
                </tr>
                @endif
            </tbody>
        </table>
        {{-- PAGINATION --}}
        <div style="margin-top: 32px;">
            {{ $legalitas->links('vendor.pagination.custom-pagination') }}
        </div>
    </div>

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
    document.getElementById('divisi_instansi_hidden').value = divisi || '';
    toggleRisetPotensialDropdown();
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

// Tutup semua dropdown saat klik di luar
function closeAllDropdowns() {
    [
        ['riset-potensial-options', 'riset-potensial-arrow'],
        ['jenis-form-options', 'jenis-form-arrow'],
        ['status-mou-options', 'status-mou-arrow'],
        ['program-kerjasama-options', 'program-kerjasama-arrow']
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
        'program-kerjasama-dropdown', 'program-kerjasama-options'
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
function openModalTambahLegalitas() {
    const modal = document.getElementById('modalTambahLegalitas');
    if (modal) {
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        document.body.style.overflow = 'hidden';
    }
}
function closeModalTambahLegalitas() {
    const modal = document.getElementById('modalTambahLegalitas');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}
</script>
@endsection