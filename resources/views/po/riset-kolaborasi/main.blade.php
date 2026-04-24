@extends('layouts.main2')

@section('title', 'Daftar Kolaborasi Riset')
@section('content')
<div style="display: flex;">
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <h2 style="margin-bottom: 20px;font-size: 28px; font-weight: 600;">Daftar Riset Kolaborasi Mitra</h2>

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
                </div>
            </div>
            <div style="position: relative; display: inline-block;">
                <!-- Tombol utama -->
                <a href="{{ route('riset-kolaborasi.create') }}" 
                    style="background-color: #0D4690; color: white; border-radius: 8px; padding: 10px 20px; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-block;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                        + Tambah
                </a>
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
                <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Program Rencana Kolaborasi</th>
                <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kolaborasi as $index => $item)
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                        {{ ($kolaborasi->currentPage() - 1) * $kolaborasi->perPage() + $index + 1 }}
                    </td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->nama_instansi }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->jenis_instansi }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->program_lsd }}</td>
                    <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                        <a href="{{ route('riset-kolaborasi.show', $item->id) }}" style="color: #0D4690; text-decoration: underline;">Lihat Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- PAGINATION START --}}
    @if ($kolaborasi instanceof \Illuminate\Pagination\AbstractPaginator && $kolaborasi->hasPages())
    <div style="display: flex; justify-content: center; align-items: center; margin-top: 24px; padding: 0 8px; gap: 16px;">

        {{-- Tombol Panah Sebelumnya --}}
        <div>
            @if ($kolaborasi->onFirstPage())
                <span style="cursor: not-allowed; display: inline-flex; align-items: center; padding: 4px; opacity: 0.5;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.825 10.9412L11.6775 16.9362C12.485 17.6437 13.75 17.0687 13.75 15.995V4.00498C13.7502 3.76467 13.6811 3.5294 13.5511 3.32734C13.421 3.12528 13.2355 2.96499 13.0166 2.86567C12.7978 2.76635 12.555 2.73221 12.3173 2.76733C12.0796 2.80246 11.857 2.90537 11.6763 3.06373L4.82625 9.05873C4.69199 9.17606 4.58438 9.32075 4.51065 9.48309C4.43692 9.64544 4.39878 9.82168 4.39878 9.99998C4.39878 10.1783 4.43692 10.3545 4.51065 10.5169C4.58438 10.6792 4.69199 10.8239 4.82625 10.9412H4.825Z" fill="#0D4690"/>
                    </svg>
                </span>
            @else
                <a href="{{ $kolaborasi->previousPageUrl() }}"
                style="text-decoration: none; display: inline-flex; align-items: center; padding: 4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4.825 10.9412L11.6775 16.9362C12.485 17.6437 13.75 17.0687 13.75 15.995V4.00498C13.7502 3.76467 13.6811 3.5294 13.5511 3.32734C13.421 3.12528 13.2355 2.96499 13.0166 2.86567C12.7978 2.76635 12.555 2.73221 12.3173 2.76733C12.0796 2.80246 11.857 2.90537 11.6763 3.06373L4.82625 9.05873C4.69199 9.17606 4.58438 9.32075 4.51065 9.48309C4.43692 9.64544 4.39878 9.82168 4.39878 9.99998C4.39878 10.1783 4.43692 10.3545 4.51065 10.5169C4.58438 10.6792 4.69199 10.8239 4.82625 10.9412H4.825Z" fill="#0D4690"/>
                    </svg>
                </a>
            @endif
        </div>

        {{-- Nomor Halaman --}}
        <div style="display: flex; align-items: center; gap: 6px;">
            @php
                // Logika yang sudah ada untuk menentukan halaman awal dan akhir
                $start = max(1, $kolaborasi->currentPage() - 2);
                $end = min($kolaborasi->lastPage(), $kolaborasi->currentPage() + 2);

                // Penyesuaian agar jendela halaman tidak terlalu kecil di awal atau akhir
                if ($kolaborasi->currentPage() <= 3 && $kolaborasi->lastPage() > 5) {
                    $end = 5;
                }
                if ($kolaborasi->currentPage() >= $kolaborasi->lastPage() - 2 && $kolaborasi->lastPage() > 5) {
                    $start = $kolaborasi->lastPage() - 4;
                }
                if ($kolaborasi->lastPage() <= 5) {
                    $start = 1;
                    $end = $kolaborasi->lastPage();
                }
            @endphp

            {{-- Link ke halaman pertama & ellipsis jika diperlukan --}}
            @if ($start > 1)
                <a href="{{ $kolaborasi->url(1) }}"
                style="padding: 8px 6px; color: #212529; text-decoration: none; font-size: 14px; font-weight: 500;">1</a>
                @if ($start > 2)
                    <span style="padding: 8px 4px; color: #212529; font-size: 14px; line-height: 1;">...</span>
                @endif
            @endif

            {{-- Rentang nomor halaman --}}
            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $kolaborasi->currentPage())
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; background-color: #F59E0B; /* Warna oranye */ color: #fff; border-radius: 50%; font-size: 14px; font-weight: 600; line-height: 1;">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $kolaborasi->url($page) }}"
                    style="padding: 8px 6px; color: #212529; /* Warna teks gelap */ text-decoration: none; font-size: 14px; font-weight: 500; line-height: 1;">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            {{-- Ellipsis & link ke halaman terakhir jika diperlukan --}}
            @if ($end < $kolaborasi->lastPage())
                @if ($end < $kolaborasi->lastPage() - 1)
                    <span style="padding: 8px 4px; color: #212529; font-size: 14px; line-height: 1;">...</span>
                @endif
                <a href="{{ $kolaborasi->url($kolaborasi->lastPage()) }}"
                style="padding: 8px 6px; color: #212529; text-decoration: none; font-size: 14px; font-weight: 500; line-height: 1;">{{ $kolaborasi->lastPage() }}</a>
            @endif
        </div>

        {{-- Tombol Panah Selanjutnya --}}
        <div>
            @if ($kolaborasi->hasMorePages())
                <a href="{{ $kolaborasi->nextPageUrl() }}"
                style="text-decoration: none; display: inline-flex; align-items: center; padding: 4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M7.68262 2.76758C7.92034 2.80271 8.14347 2.90512 8.32422 3.06348L15.1738 9.05859C15.3081 9.17592 15.4155 9.32105 15.4893 9.4834C15.5629 9.64568 15.6016 9.82178 15.6016 10C15.6016 10.1782 15.5629 10.3543 15.4893 10.5166C15.4155 10.6789 15.3081 10.8241 15.1738 10.9414H15.1748L8.32227 16.9365C7.51479 17.6436 6.25011 17.0687 6.25 15.9951V4.00488C6.24981 3.76461 6.31917 3.52918 6.44922 3.32715C6.57928 3.12521 6.76467 2.96451 6.9834 2.86523C7.20215 2.76599 7.44498 2.73248 7.68262 2.76758Z" fill="#0D4690"/>
                    </svg>
                </a>
            @else
                <span style="cursor: not-allowed; display: inline-flex; align-items: center; padding: 4px; opacity: 0.5;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M7.68262 2.76758C7.92034 2.80271 8.14347 2.90512 8.32422 3.06348L15.1738 9.05859C15.3081 9.17592 15.4155 9.32105 15.4893 9.4834C15.5629 9.64568 15.6016 9.82178 15.6016 10C15.6016 10.1782 15.5629 10.3543 15.4893 10.5166C15.4155 10.6789 15.3081 10.8241 15.1738 10.9414H15.1748L8.32227 16.9365C7.51479 17.6436 6.25011 17.0687 6.25 15.9951V4.00488C6.24981 3.76461 6.31917 3.52918 6.44922 3.32715C6.57928 3.12521 6.76467 2.96451 6.9834 2.86523C7.20215 2.76599 7.44498 2.73248 7.68262 2.76758Z" fill="#0D4690"/>
                    </svg>
                </span>
            @endif
        </div>
    </div>
    @endif
    {{-- PAGINATION END --}}
</div>
@endsection

