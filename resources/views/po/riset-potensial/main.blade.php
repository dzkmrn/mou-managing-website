@extends('layouts.main2')

@section('title', 'Riset Potensial')

@section('content')
<div style="display: flex;">
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
        <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <h2 style="margin-bottom: 20px;font-size: 28px; font-weight: 600;">Daftar Riset Potensial Mitra</h2>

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
                <input type="text" id="search" placeholder="Cari..." 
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
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:16px;">
                            <span style="font-size:16px; font-weight:600; color:#333;">Filter</span>
                            <a href="#" id="customFilterSave" style="color:#0D4690; font-weight:500; font-size:14px; text-decoration:none;">Simpan</a>
                        </div>

                        <!-- Jenis Instansi Section -->
                        <div class="filter-group" style="border-bottom:1px solid #999; padding-bottom: 4px;">
                            <button type="button" class="filter-section-btn" data-section="jenis"
                                style="width:100%; background:#FFFFFF; border:none; border-radius: 8px; padding:12px 16px; text-align:left; display:flex; justify-content:space-between; align-items:center; transition: background-color 0.2s ease;">
                                <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Jenis Instansi</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right filter-arrow" viewBox="0 0 16 16"
                                    style="color:#1F1F1F; transition:transform 0.3s ease;">
                                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                                </svg>
                            </button>
                            <div class="filter-section" data-section="jenis" style="max-height:0; overflow:hidden; transition:max-height 0.4s ease; padding:0 16px;">
                                <div style="padding:8px 0;">
                                    <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px;" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="filter-jenis" value="Universitas" style="width:16px; height:16px;" onclick="event.stopPropagation();">
                                        <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Universitas</span>
                                    </label>
                                    <label style="display:flex; align-items:center; gap:8px;" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="filter-jenis" value="Lembaga/Komunitas" style="width:16px; height:16px;" onclick="event.stopPropagation();">
                                        <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Lembaga Sosial</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Status Kontak Section -->
                        <div class="filter-group" style="border-bottom:1px solid #999; padding-bottom: 4px;">
                            <button type="button" class="filter-section-btn" data-section="status"
                                style="width:100%; background:#FFFFFF; border:none; border-radius: 8px; padding:12px 16px; text-align:left; display:flex; justify-content:space-between; align-items:center; transition: background-color 0.2s ease;">
                                <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Status Kontak</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right filter-arrow" viewBox="0 0 16 16"
                                    style="color:#1F1F1F; transition:transform 0.3s ease;">
                                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                                </svg>
                            </button>
                            <div class="filter-section" data-section="status" style="max-height:0; overflow:hidden; transition:max-height 0.4s ease; padding:0 16px;">
                                <div style="padding:8px 0;">
                                    <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px;" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="filter-status" value="dikontak" style="width:16px; height:16px;" onclick="event.stopPropagation();">
                                        <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Sudah dikontak</span>
                                    </label>
                                    <label style="display:flex; align-items:center; gap:8px;" onclick="event.stopPropagation();">
                                        <input type="checkbox" class="filter-status" value="Belum dikontak" style="width:16px; height:16px;" onclick="event.stopPropagation();">
                                        <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Belum dikontak</span>
                                    </label>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
                <div style="position: relative; display: inline-block;">
                    <!-- Tombol utama -->
                    <button id="tambahDataBtn" type="button" style="background-color: #0D4690; color: white; border-radius: 8px; padding: 10px 20px; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease;"
                        onmouseover="this.style.backgroundColor='#0A3A75'"
                        onmouseout="this.style.backgroundColor='#0D4690'">
                        + Tambah
                    </button>
                
                    <!-- Dropdown custom -->
                    <div id="customDropdown" style="display:none; position:absolute; right:0; top:110%; background:#fff; border:1px solid #ddd; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:260px; padding:18px 18px 10px 18px; z-index:1001; opacity:0; transform:translateY(-10px); transition:all 0.3s ease;">
                        <!-- Judul dropdown -->
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:16px;">
                            <span style="font-size:16px; font-weight:600; color:#333;">Tambah Data</span>
                        </div>
                
                        <!-- Select dropdown -->
                        <div class="tambah-group" style="border-bottom:1px solid #999; padding-bottom: 4px;">
                            <button type="button" class="tambah-section-btn" data-section="jenis"
                                style="width:100%; background:#FFFFFF; border:none; border-radius: 8px; padding:12px 16px; text-align:left; display:flex; justify-content:space-between; align-items:center;"
                                onmouseover="this.style.backgroundColor='#E7EDF4'" 
                                onmouseout="this.style.backgroundColor='#FFFFFF'">
                                <span style="color:#1F1F1F; font-size:16px; font-weight: 400;">Jenis Instansi</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right tambah-arrow" viewBox="0 0 16 16"
                                    style="color:#1F1F1F; transition:transform 0.3s ease;">
                                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                                </svg>
                            </button>
                            <div class="tambah-section" data-section="jenis" style="max-height:0; overflow:hidden; transition:max-height 0.4s ease; padding:0 16px;">
                                <div style="padding:8px 0;">
                                    <button type="button" onclick="navigateToUniv()" style="width:100%; background:transparent; border:none; text-align:left; padding:8px 0; padding-left: 40px; color:#1F1F1F; font-size:16px; font-weight: 400; cursor:pointer; border-radius:4px;"
                                        onmouseover="this.style.backgroundColor='#F5F5F5'"
                                        onmouseout="this.style.backgroundColor='transparent'">
                                        Universitas
                                    </button>
                                    <button type="button" onclick="navigateToLembaga()" style="width:100%; background:transparent; border:none; text-align:left; padding:8px 0; padding-left: 40px; color:#1F1F1F; font-size:16px; font-weight: 400; cursor:pointer; border-radius:4px;"
                                        onmouseover="this.style.backgroundColor='#F5F5F5'"
                                        onmouseout="this.style.backgroundColor='transparent'">
                                        Lembaga Sosial
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    {{-- TABEL --}}
        <table id="risetPotensialTable" style="width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden;">
            <thead style="background-color: #E7EDF4">
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">No.</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Nama Instansi</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Jenis Instansi</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Region</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Program LSD</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Status</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riset as $index => $item)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px; font-size: 16px; font-weight: 600;">
                            {{ ($riset->currentPage() - 1) * $riset->perPage() + $index + 1 }}
                        </td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->nama_instansi }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->jenis_instansi }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->region }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->program_lsd }}</td>
                        <td style="padding: 12px; text-align: center; text-align: center; font-size: 16px; font-weight: 600;">
                            <span style="display: inline-block; padding: 4px 12px; color: {{ $item->status_kontrak == 'dikontak' ? '#28a745' : '#dc3545' }}; border: 1px solid {{ $item->status_kontrak == 'dikontak' ? '#DFF2E3' : '#FAE1E3' }}; border-radius: 8px; background-color: {{ $item->status_kontrak == 'dikontak' ? '#DFF2E3' : '#FAE1E3' }};">
                                {{ $item->status_kontrak == 'dikontak' ? 'Sudah Dikontak' : 'Belum Dikontak' }}
                            </span>
                        </td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                            <a href="{{ route('riset-potensial.show', $item->id) }}" style="color: #0D4690; text-decoration: underline;">Lihat Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- PAGINATION --}}
        @if ($riset instanceof \Illuminate\Pagination\AbstractPaginator && $riset->hasPages())
            <div style="margin-top: 32px; display: flex; justify-content: center; align-items: center;">
                {{ $riset->links('vendor.pagination.custom-pagination') }}
            </div>
        @endif

    {{-- Modal untuk Tambah Data Universitas --}}
    <div id="modalUniversitas" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; backdrop-filter: blur(1px); opacity: 0; transition: opacity 0.3s ease;">
        <div style="position: relative; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 1116px; height: 826px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.15); display: flex; flex-direction: column;">
                {{-- Header Modal --}}
                <div style="padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; background: #ffffff; border-radius: 12px 12px 0 0; flex-shrink: 0;">
                    <h2 style="margin: 0; padding-top: 40px; font-size: 24px; font-weight: 600; color: #212529;">Form Tambah Data Universitas</h2>
                    <button id="closeModalUniversitas" style="background: none; border: none; cursor: pointer; padding: 4px; line-height: 1; border-radius: 20px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="closeModal('modalUniversitas')" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                        </svg>
                    </button>
                </div>
                
                {{-- Content Modal --}}
                <div id="modalContent" style="padding: 32px; flex: 1; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #B8B8B8 #f1f1f1;">
                    @include('po.riset-potensial.create_univ')
                </div>
                
                {{-- Footer dengan tombol --}}
                <div style="padding: 24px 32px; display: flex; gap: 12px; justify-content: flex-end; background: #ffffff; border-radius: 0 0 12px 12px; flex-shrink: 0;">
                    <button type="button" onclick="document.getElementById('formTambahUniversitas').dispatchEvent(new Event('submit', {bubbles: true}))" 
                            style="padding: 12px 24px; background: #0D4690; border: none; border-radius: 8px; color: white; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; min-width: 80px;"
                            onmouseover="this.style.backgroundColor='#0A3A75'"
                            onmouseout="this.style.backgroundColor='#0D4690'">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Modal untuk Tambah Data Lembaga --}}
    <div id="modalLembaga" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; backdrop-filter: blur(1px); opacity: 0; transition: opacity 0.3s ease;">
        <div style="position: relative; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 1116px; height: 826px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.15); display: flex; flex-direction: column;">
                {{-- Header Modal --}}
                <div style="padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; background: #ffffff; border-radius: 12px 12px 0 0; flex-shrink: 0;">
                    <h2 style="margin: 0; padding-top: 40px; font-size: 24px; font-weight: 600; color: #212529;">Form Tambah Data Lembaga Sosial</h2>
                    <button id="closeModalLembaga" style="background: none; border: none; cursor: pointer; padding: 4px; line-height: 1; border-radius: 20px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="closeModal('modalLembaga')" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                        </svg>
                    </button>
                </div>
                
                {{-- Content Modal --}}
                <div id="modalContentLembaga" style="padding: 32px; flex: 1; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #B8B8B8 #f1f1f1;">
                    @include('po.riset-potensial.create_lembaga')
                </div>
                
                {{-- Footer dengan tombol --}}
                <div style="padding: 24px 32px; display: flex; gap: 12px; justify-content: flex-end; background: #ffffff; border-radius: 0 0 12px 12px; flex-shrink: 0;">
                    <button type="button" onclick="document.getElementById('formTambahLembaga').dispatchEvent(new Event('submit', {bubbles: true}))" 
                            style="padding: 12px 24px; background: #0D4690; border: none; border-radius: 8px; color: white; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; min-width: 80px;"
                            onmouseover="this.style.backgroundColor='#0A3A75'"
                            onmouseout="this.style.backgroundColor='#0D4690'">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection