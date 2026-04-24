<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Navbar Main Dashboard</title>

    <!-- CDN Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <style>
        body {
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }
    </style>
    
</head>
<body>
    <aside style="width: 300px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000; border-right: 1px solid #E0E0E0; background-color: #FFFFFF; display: flex; flex-direction: column; padding-top: 20px; padding-bottom: 20px; padding-left: 12px; padding-right: 12px; overflow-y: auto;">
        
        {{-- Logo BCF --}}
        <div style="display: flex; justify-content: center; align-items: center; padding: 16px 0 24px 0; margin-bottom: 20px;">
            <img src="{{ asset('images/bcf_logo.png') }}" alt="BCF Logo" style="height: auto; width: 124px; object-fit: contain;">
        </div>
        
        <ul style="list-style: none; padding: 0; margin: 0;">
            @if(Auth::user()->hasRole('po'))

            {{-- Menu Riset Mitra --}}
            <li class="menu-group"
                style="padding: 10px 15px; cursor: pointer; border-radius: 8px; background: {{ request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') ? '#e9f0fa' : 'transparent' }}';">
                <span class="menu-title"
                    style="text-decoration: none; color: {{ request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; display: flex; align-items: center; justify-content: space-between; font-size: 16px; font-weight: 600;">
                    <span style="display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" style="margin-right: 5px;">
                            <g clip-path="url(#clip0_13002_12233)">
                                <path d="M14.6771 12.9291C15.8875 11.2775 16.4296 9.22976 16.195 7.19559C15.9604 5.16141 14.9664 3.29082 13.4118 1.95806C11.8572 0.6253 9.85678 -0.0713465 7.81064 0.00749495C5.7645 0.0863364 3.82358 0.934852 2.37618 2.38328C0.928786 3.83172 0.0816596 5.77324 0.00428229 7.81944C-0.073095 9.86564 0.624983 11.8656 1.95886 13.4192C3.29273 14.9728 5.16403 15.9655 7.19837 16.1986C9.23271 16.4318 11.2801 15.8882 12.9308 14.6766H12.9296C12.9671 14.7266 13.0071 14.7741 13.0521 14.8204L17.8646 19.6329C18.099 19.8674 18.4169 19.9993 18.7485 19.9994C19.0801 19.9995 19.3982 19.8679 19.6327 19.6335C19.8673 19.3991 19.9991 19.0812 19.9992 18.7496C19.9993 18.418 19.8677 18.0999 19.6333 17.8654L14.8208 13.0529C14.7762 13.0077 14.7281 12.9659 14.6771 12.9279V12.9291ZM14.9996 8.12415C14.9996 9.02699 14.8218 9.92098 14.4763 10.7551C14.1308 11.5892 13.6244 12.3471 12.986 12.9855C12.3476 13.6239 11.5897 14.1303 10.7555 14.4758C9.92143 14.8213 9.02743 14.9991 8.1246 14.9991C7.22176 14.9991 6.32776 14.8213 5.49365 14.4758C4.65953 14.1303 3.90164 13.6239 3.26324 12.9855C2.62483 12.3471 2.11843 11.5892 1.77292 10.7551C1.42742 9.92098 1.2496 9.02699 1.2496 8.12415C1.2496 6.30079 1.97392 4.5521 3.26324 3.26279C4.55255 1.97348 6.30123 1.24915 8.1246 1.24915C9.94796 1.24915 11.6966 1.97348 12.986 3.26279C14.2753 4.5521 14.9996 6.30079 14.9996 8.12415Z"
                                    fill="{{ request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}" />
                            </g>
                            <defs>
                                <clipPath id="clip0_13002_12233">
                                    <rect width="20" height="20" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                        Riset Mitra
                    </span>
                    <span class="arrow" style="transition: transform 0.3s ease;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"
                            style="color: {{ request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; transition: transform 0.3s ease;">
                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                        </svg>
                    </span>
                </span>
                <ul class="sub-menu" style="list-style-type: none; max-height: 0; overflow: hidden; transition: max-height 0.4s ease;">
                    <li style="padding-top: 12px;">
                        <a href="{{ route('riset-potensial.main') }}"
                        style="text-decoration: none; color: {{ request()->routeIs('riset-potensial.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            Riset Potensial
                        </a>
                    </li>
                    <li style="padding-top: 12px;">
                        <a href="{{ route('riset-kolaborasi.main') }}"
                        style="text-decoration: none; color: {{ request()->routeIs('riset-kolaborasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            Riset Kolaborasi
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Menu Audiensi --}}
            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('audiensi.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('audiensi.main') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('audiensi.main') }}"
                style="text-decoration: none; color: {{ request()->routeIs('audiensi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{{ request()->routeIs('audiensi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#0D4690') }}" class="bi bi-calendar-plus" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7"/>
                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                    </svg>
                    Audiensi
                </a>
            </li>

            {{-- Menu Grup Koordinasi --}}
            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('grupkoordinasi.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('grupkoordinasi.main') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('grupkoordinasi.main') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('grupkoordinasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{{ request()->routeIs('grupkoordinasi.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#0D4690') }}" class="bi bi-people" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
                    </svg>
                    Grup Koordinasi
                </a>
            </li>

            {{-- Menu Legalitas --}}
            <li class="menu-group" 
                style="padding: 10px 15px; cursor: pointer; border-radius: 8px; background: {{ request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') ? '#e9f0fa' : 'transparent' }}';">
                <span class="menu-title" 
                    style="text-decoration: none; color: {{ request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; display: flex; justify-content: space-between; align-items: center; font-size: 16px; font-weight: 600;">
                    <span style="display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{{ request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#0D4690') }}" class="bi bi-envelope-paper" viewBox="0 0 16 16" style="margin-right: 5px;">
                            <path d="M4 0a2 2 0 0 0-2 2v1.133l-.941.502A2 2 0 0 0 0 5.4V14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V5.4a2 2 0 0 0-1.059-1.765L14 3.133V2a2 2 0 0 0-2-2zm10 4.267.47.25A1 1 0 0 1 15 5.4v.817l-1 .6zm-1 3.15-3.75 2.25L8 8.917l-1.25.75L3 7.417V2a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1zm-11-.6-1-.6V5.4a1 1 0 0 1 .53-.882L2 4.267zm13 .566v5.734l-4.778-2.867zm-.035 6.88A1 1 0 0 1 14 15H2a1 1 0 0 1-.965-.738L8 10.083zM1 13.116V7.383l4.778 2.867L1 13.117Z"/>
                        </svg>
                        Legalitas Kerjasama
                    </span>
                    <span class="arrow" style="transition: transform 0.3s ease;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"
                            style="color: {{ request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; transition: transform 0.3s ease;">
                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                        </svg>
                    </span>
                </span>
                <ul class="sub-menu" style="list-style-type: none; padding-left: 30px; max-height: 0; overflow: hidden; transition: max-height 0.4s ease;">
                    <li style="padding-top: 12px;">
                        <a href="{{ route('legalitas_moupks.main') }}" 
                        style="text-decoration: none; color: {{ request()->routeIs('legalitas_moupks.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            MOU/PKS
                        </a>
                    </li>
                    <li style="padding-top: 12px;">
                        <a href="{{ route('legalitas_spktor.main') }}" 
                        style="text-decoration: none; color: {{ request()->routeIs('legalitas_spktor.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            SPK/TOR
                        </a>
                    </li>
                    <li style="padding-top: 12px;">
                        <a href="{{ route('legalitas_ia.main') }}" 
                        style="text-decoration: none; color: {{ request()->routeIs('legalitas_ia.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            IA
                        </a>
                    </li>
                    <li style="padding-top: 12px;">
                        <a href="{{ route('penomoransurat.main') }}" 
                        style="text-decoration: none; color: {{ request()->routeIs('penomoransurat.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('rekap_pta.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; font-size: 16px; font-weight: 500;">
                            Penomoran Surat
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Menu Rekap PTA --}}
            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('rekap_pta.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('rekap_pta.main') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('rekap_pta.main') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('rekap_pta.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#003366') }}; display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{{ request()->routeIs('rekap_pta.main') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('admin.surveys.index') ? '#999999' : '#0D4690') }}" class="bi bi-clipboard" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/>
                        <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/>
                    </svg>
                    Rekap PTA
                </a>
            </li>

            {{-- Menu Satisfaction Survey --}}
            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('admin.surveys.index') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('admin.surveys.index') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('admin.surveys.index') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('admin.surveys.index') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') ? '#999999' : '#003366') }}; display: flex; align-items: center; font-size: 16px; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="{{ request()->routeIs('admin.surveys.index') ? '#0D4690' : (request()->routeIs('dashboard.po') || request()->routeIs('riset-potensial.main') || request()->routeIs('riset-kolaborasi.main') || request()->routeIs('audiensi.main') || request()->routeIs('grupkoordinasi.main') || request()->routeIs('legalitas_moupks.main') || request()->routeIs('legalitas_spktor.main') || request()->routeIs('legalitas_ia.main') || request()->routeIs('penomoransurat.main') || request()->routeIs('rekap_pta.main') ? '#999999' : '#0D4690') }}" class="bi bi-card-checklist" viewBox="0 0 16 16" style="margin-right: 5px;">
                        <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"/>
                        <path d="M7 5.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 1 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0M7 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 0 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0"/>
                    </svg>
                    Satisfaction Survey
                </a>
            </li>
            
            @elseif(Auth::user()->hasRole('mitra'))

            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('survey.main') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('survey.main') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('survey.main') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('survey.main') ? '#0D4690' : '#003366' }}; font-size: 16px; font-weight: 600;">
                    Dashboard Mitra
                </a>
            </li>

            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('survey.history') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('survey.history') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('survey.history') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('survey.history') ? '#0D4690' : '#003366' }}; font-size: 16px; font-weight: 600;">
                    Riwayat Pengisian
                </a>
            </li>
            <li style="padding: 10px 15px; border-radius: 8px; background: {{ request()->routeIs('mitra.mou.create') ? '#e9f0fa' : 'transparent' }};"
                onmouseover="this.style.backgroundColor='#e9f0fa';" 
                onmouseout="this.style.backgroundColor='{{ request()->routeIs('mitra.mou.create') ? '#e9f0fa' : 'transparent' }}';">
                <a href="{{ route('mitra.mou.create') }}" 
                style="text-decoration: none; color: {{ request()->routeIs('mitra.mou.create') ? '#0D4690' : '#003366' }}; font-size: 16px; font-weight: 600;">
                    Ajukan MoU
                </a>
            </li>
            @endif
        </ul>
        
    <!-- SCRIPT -->
            <script>
    // ========== SIDEBAR MENU FUNCTIONALITY ==========
    document.addEventListener('DOMContentLoaded', function() {
        
        // Handle sidebar dropdown menus
        const menuGroups = document.querySelectorAll('.menu-group');
        
        menuGroups.forEach(group => {
            const menuTitle = group.querySelector('.menu-title');
            const subMenu = group.querySelector('.sub-menu');
            const arrow = group.querySelector('.arrow svg');
            
            if (menuTitle && subMenu) {
                menuTitle.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Close other open menus
                    menuGroups.forEach(otherGroup => {
                        if (otherGroup !== group) {
                            const otherSubMenu = otherGroup.querySelector('.sub-menu');
                            const otherArrow = otherGroup.querySelector('.arrow svg');
                            if (otherSubMenu) {
                                otherSubMenu.style.maxHeight = '0';
                                if (otherArrow) {
                                    otherArrow.style.transform = 'rotate(0deg)';
                                }
                            }
                        }
                    });
                    
                    // Toggle current menu
                    const isOpen = subMenu.style.maxHeight && subMenu.style.maxHeight !== '0px';
                    
                    if (isOpen) {
                        subMenu.style.maxHeight = '0';
                        if (arrow) {
                            arrow.style.transform = 'rotate(0deg)';
                        }
                    } else {
                        subMenu.style.maxHeight = subMenu.scrollHeight + 'px';
                        if (arrow) {
                            arrow.style.transform = 'rotate(90deg)';
                        }
                    }
                });
            }
        });

        // ========== INITIALIZATION ==========
        function initializePage() {
            // Initialize search functionality
            const searchInput = document.getElementById('search');
            if (searchInput) {
                searchInput.addEventListener('input', filterAndSearchTable);
            }

            // Initialize filter save button
            const filterSaveBtn = document.getElementById('customFilterSave');
            if (filterSaveBtn) {
                filterSaveBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    applyCustomFilter();
                    closeAllDropdowns();
                });
            }
        }

        // Initialize filter accordion dengan behavior multi-open
        initializeAccordion('.filter-group', '.filter-section-btn', '.filter-section', '.filter-arrow');
        
        // Initialize tambah data accordion dengan behavior single-open
        initializeAccordion('.tambah-group', '.tambah-section-btn', '.tambah-section', '.tambah-arrow');

        // ========== DROPDOWN MUTUAL EXCLUSION FUNCTIONALITY ==========
        const filterBtn = document.getElementById('customFilterBtn');
        const filterDropdown = document.getElementById('customFilterDropdown');
        const tambahBtn = document.getElementById('tambahDataBtn');
        const tambahDropdown = document.getElementById('customDropdown');

        // Function to close all dropdowns
        function closeAllDropdowns() {
            // Close filter dropdown
            if (filterDropdown) {
                filterDropdown.style.display = 'none';
                filterDropdown.style.opacity = '0';
                filterDropdown.style.transform = 'translateY(-10px)';
            }
            
            // Close tambah dropdown
            if (tambahDropdown) {
                tambahDropdown.style.display = 'none';
                tambahDropdown.style.opacity = '0';
                tambahDropdown.style.transform = 'translateY(-10px)';
            }

            // Reset all filter active states when dropdown closes
            resetFilterActiveStates();
        }

        // Function to open filter dropdown
        function openFilterDropdown() {
            closeAllDropdowns(); // Close other dropdowns first
            if (filterDropdown) {
                filterDropdown.style.display = 'block';
                setTimeout(() => {
                    filterDropdown.style.opacity = '1';
                    filterDropdown.style.transform = 'translateY(0)';
                }, 10);
            }
        }

        // Function to open tambah dropdown
        function openTambahDropdown() {
            closeAllDropdowns(); // Close other dropdowns first
            if (tambahDropdown) {
                tambahDropdown.style.display = 'block';
                setTimeout(() => {
                    tambahDropdown.style.opacity = '1';
                    tambahDropdown.style.transform = 'translateY(0)';
                }, 10);
            }
        }

        // Filter button click handler
        if (filterBtn && filterDropdown) {
            filterBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (filterDropdown.style.display === 'block') {
                    closeAllDropdowns();
                } else {
                    openFilterDropdown();
                }
            });
        }

        // Tambah button click handler
        if (tambahBtn && tambahDropdown) {
            tambahBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (tambahDropdown.style.display === 'block') {
                    closeAllDropdowns();
                } else {
                    openTambahDropdown();
                }
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (filterBtn && filterDropdown && tambahBtn && tambahDropdown) {
                if (!filterBtn.contains(e.target) && !filterDropdown.contains(e.target) &&
                    !tambahBtn.contains(e.target) && !tambahDropdown.contains(e.target)) {
                    closeAllDropdowns();
                }
            }
        });

        // Prevent dropdown from closing when clicking inside
        if (filterDropdown) {
            filterDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        if (tambahDropdown) {
            tambahDropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // ========== SEARCH AND FILTER FUNCTIONS FOR RISET KOLABORASI ==========
        function filterAndSearchTable() {
            const searchInput = document.getElementById('search');
            if (!searchInput) return;
            
            const searchValue = searchInput.value.toLowerCase();
            let visibleCount = 0;
            // UPDATED: Gunakan ID tabel yang benar untuk riset kolaborasi
            const risetRows = document.querySelectorAll('#risetPotensialTable tbody tr');

            risetRows.forEach(row => {
                if (row.classList.contains('empty-message')) return;
                
                // UPDATED: Sesuaikan dengan struktur tabel riset kolaborasi
                const namaInstansi = row.cells[1].textContent.toLowerCase();
                const jenisInstansi = row.cells[2].textContent.toLowerCase();
                const programKolaborasi = row.cells[3].textContent.toLowerCase();

                const matchesSearch = namaInstansi.includes(searchValue) ||
                                    jenisInstansi.includes(searchValue) ||
                                    programKolaborasi.includes(searchValue);

                if (matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            updateEmptyMessage(visibleCount);
        }

        // ========== SEARCH AND FILTER FUNCTIONS ==========
    function applyCustomFilter() {
        const jenisChecked = Array.from(document.querySelectorAll('.filter-jenis:checked')).map(cb => cb.value.toLowerCase());
        const statusChecked = Array.from(document.querySelectorAll('.filter-status:checked')).map(cb => cb.value.toLowerCase()); // Tambahan untuk status

        let visibleCount = 0;
        const risetRows = document.querySelectorAll('#risetPotensialTable tbody tr');

        risetRows.forEach(row => {
            if (row.classList.contains('empty-message')) return;
            
            // Ambil data dari kolom yang benar
            const jenisInstansi = row.cells[2].textContent.toLowerCase().trim(); // Kolom ke-3 (index 2)
            const statusText = row.cells[5].textContent.toLowerCase().trim(); // Kolom ke-6 (index 5) - Status
            
            // Convert status text ke value yang sesuai dengan checkbox
            let statusValue = '';
            if (statusText.includes('sudah dikontak') || statusText.includes('dikontak')) {
                statusValue = 'dikontak';
            } else if (statusText.includes('belum dikontak')) {
                statusValue = 'belum dikontak';
            }

            // Filter logic
            const matchJenis = jenisChecked.length === 0 || jenisChecked.includes(jenisInstansi);
            const matchStatus = statusChecked.length === 0 || statusChecked.includes(statusValue);

            // Tampilkan row jika cocok dengan kedua filter
            if (matchJenis && matchStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        updateEmptyMessage(visibleCount);
    }

        function updateEmptyMessage(visibleCount) {
            const tbody = document.querySelector('#risetPotensialTable tbody');
            if (!tbody) return;
            
            let emptyRow = tbody.querySelector('.empty-message');
            
            if (visibleCount === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'empty-message';
                    // UPDATED: Sesuaikan colspan dengan jumlah kolom riset kolaborasi
                    emptyRow.innerHTML = `
                        <td colspan="5" style="text-align: center; padding: 20px; color: #6c757d; font-style: italic;">
                            Tidak ada data yang ditemukan
                        </td>
                    `;
                    tbody.appendChild(emptyRow);
                }
                emptyRow.style.display = '';
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        }

        // ========== NAVIGATION FUNCTIONS ==========
        // Updated untuk menggunakan modal instead of navigation
        window.navigateToUniv = function() {
            // Tutup dropdown terlebih dahulu
            const dropdown = document.getElementById('customDropdown');
            if (dropdown) {
                dropdown.style.display = 'none';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
            }
            
            // Buka modal universitas
            openModal('modalUniversitas');
        }

        // TAMBAHAN BARU: Function untuk modal lembaga
        window.navigateToLembaga = function() {
            // Tutup dropdown terlebih dahulu
            const dropdown = document.getElementById('customDropdown');
            if (dropdown) {
                dropdown.style.display = 'none';
                dropdown.style.opacity = '0';
                dropdown.style.transform = 'translateY(-10px)';
            }
            
            // Buka modal lembaga
            openModal('modalLembaga');
        }

        // ========== MODAL FUNCTIONS ==========
        // Function untuk membuka modal
        window.openModal = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                
                setTimeout(() => {
                    modal.style.opacity = '1';
                }, 10);
            }
        }

        // Function untuk menutup modal
        window.closeModal = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.opacity = '0';
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }, 300);
            }
        }

        // Updated modal functions untuk delete modal
        window.showDeleteModal = function(id) {
            const modal = document.getElementById('deleteModal');
            if (modal) {
                modal.style.display = 'block';
            }
        }
        
        // Event listener untuk menutup modal ketika klik di luar modal
        document.addEventListener('click', function(event) {
            // Modal Universitas
            const modalUniv = document.getElementById('modalUniversitas');
            if (modalUniv && event.target === modalUniv) {
                closeModal('modalUniversitas');
            }
            
            // TAMBAHAN BARU: Modal Lembaga
            const modalLembaga = document.getElementById('modalLembaga');
            if (modalLembaga && event.target === modalLembaga) {
                closeModal('modalLembaga');
            }
        });

        // Event listener untuk tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal('modalUniversitas');
                closeModal('modalLembaga'); // TAMBAHAN BARU
                
                // Tutup dropdown juga jika terbuka
                const dropdown = document.getElementById('customDropdown');
                if (dropdown && dropdown.style.display === 'block') {
                    dropdown.style.opacity = '0';
                    dropdown.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        dropdown.style.display = 'none';
                    }, 300);
                }
            }
        });
        
        // Close modal when clicking outside for delete modal
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (modal && event.target == modal) {
                closeModal();
            }
        }

        // ========== FORM LEMBAGA FUNCTIONALITY ==========
        // Handle form lembaga submission
        const formLembaga = document.getElementById('formTambahLembaga'); // Update ID
        const simpanLembagaBtn = document.getElementById('simpanLembaga');

        if (simpanLembagaBtn) {
            simpanLembagaBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Validate form
                if (validateFormLembaga()) {
                    // Submit form directly
                    submitFormLembaga();
                }
            });
        }

        // Function untuk validasi form lembaga
        function validateFormLembaga() {
            const namaInstansi = document.getElementById('nama_instansi_lembaga'); // Update ID
            const region = document.getElementById('region-lembaga');
            const cluster = document.getElementById('cluster-lembaga');
            
            // Reset previous error states
            clearErrorStatesLembaga();
            
            let isValid = true;
            
            // Validate nama instansi
            if (!namaInstansi || !namaInstansi.value.trim()) {
                showFieldErrorLembaga(namaInstansi, 'Nama instansi harus diisi');
                isValid = false;
            }
            
            // Validate region
            if (!region || !region.value) {
                showFieldErrorLembaga(document.getElementById('provinsi-dropdown-lembaga'), 'Region harus dipilih');
                isValid = false;
            }
            
            // Validate cluster
            if (!cluster || !cluster.value) {
                showFieldErrorLembaga(document.getElementById('cluster-dropdown-lembaga'), 'Cluster harus dipilih');
                isValid = false;
            }
            
            return isValid;
        }

        // Function untuk submit form lembaga
        function submitFormLembaga() {
            const form = document.getElementById('formTambahLembaga');
            if (!form) {
                showErrorMessage('Form tidak ditemukan');
                return;
            }
            
            // Show loading state
            if (simpanLembagaBtn) {
                simpanLembagaBtn.disabled = true;
                simpanLembagaBtn.textContent = 'Menyimpan...';
            }
            
            // Submit form normally
            form.submit();
        }

        // Update utility functions dengan nama yang spesifik
        function showFieldErrorLembaga(field, message) {
            if (field) {
                field.style.borderColor = '#dc3545';
                
                // Remove existing error message
                const existingError = field.parentNode.querySelector('.error-message-lembaga');
                if (existingError) {
                    existingError.remove();
                }
                
                // Add error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message-lembaga';
                errorDiv.style.color = '#dc3545';
                errorDiv.style.fontSize = '12px';
                errorDiv.style.marginTop = '5px';
                errorDiv.textContent = message;
                field.parentNode.appendChild(errorDiv);
            }
        }

        function clearErrorStatesLembaga() {
            // Remove all error messages
            document.querySelectorAll('.error-message-lembaga').forEach(el => el.remove());
            
            // Reset border colors
            document.querySelectorAll('#modalLembaga input, #modalLembaga select, #modalLembaga textarea').forEach(el => {
                el.style.borderColor = '#ddd';
            });
        }
        
        function showSuccessMessage(message) {
            // Create and show success notification
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #28a745;
                color: white;
                padding: 12px 20px;
                border-radius: 5px;
                z-index: 9999;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => notification.style.opacity = '1', 100);
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        function showErrorMessage(message) {
            // Create and show error notification
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #dc3545;
                color: white;
                padding: 12px 20px;
                border-radius: 5px;
                z-index: 9999;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => notification.style.opacity = '1', 100);
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // ========== INITIALIZE EVERYTHING ==========
        initializePage();
    });

    // ========== REUSABLE ACCORDION FUNCTION ==========
    function initializeAccordion(containerSelector, titleSelector, menuSelector, arrowSelector) {
        const containers = document.querySelectorAll(containerSelector);
        
        containers.forEach(container => {
            const title = container.querySelector(titleSelector);
            const submenu = container.querySelector(menuSelector);
            const arrow = container.querySelector(arrowSelector);
            
            if (title && submenu && arrow) {
                // Setup initial hover behavior
                setupHoverBehavior(title);
                
                title.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Untuk filter, biarkan multiple submenu terbuka bersamaan
                    if (container.closest('.filter-group')) {
                        // Toggle current submenu tanpa menutup yang lain
                        const isOpen = submenu.style.maxHeight && submenu.style.maxHeight !== '0px';
                        submenu.style.maxHeight = isOpen ? '0' : submenu.scrollHeight + 'px';
                        arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(90deg)';
                        
                        // Update active state untuk filter buttons
                        updateFilterActiveState(title, !isOpen);
                    } else {
                        // Untuk non-filter (seperti tambah data), tetap gunakan behavior lama
                        const parent = container.closest('.tambah-group') ? 
                            container.closest('.tambah-group').parentElement : 
                            container.parentElement;
                        
                        if (parent) {
                            parent.querySelectorAll(containerSelector).forEach(c => {
                                const sub = c.querySelector(menuSelector);
                                const arr = c.querySelector(arrowSelector);
                                const btn = c.querySelector(titleSelector);
                                if (sub !== submenu && sub && arr && btn) {
                                    sub.style.maxHeight = '0';
                                    arr.style.transform = 'rotate(0deg)';
                                    // Reset hover untuk tambah data buttons
                                    btn.style.backgroundColor = '#FFFFFF';
                                    btn.removeAttribute('data-active');
                                }
                            });
                        }
                        
                        // Toggle current submenu
                        const isOpen = submenu.style.maxHeight && submenu.style.maxHeight !== '0px';
                        submenu.style.maxHeight = isOpen ? '0' : submenu.scrollHeight + 'px';
                        arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(90deg)';
                        
                        // Update active state untuk tambah data
                        updateFilterActiveState(title, !isOpen);
                    }
                });
            }
        });
    }

    // ========== HOVER BEHAVIOR SETUP ==========
    function setupHoverBehavior(button) {
        button.addEventListener('mouseenter', function() {
            if (!this.hasAttribute('data-active')) {
                this.style.backgroundColor = '#E7EDF4';
            } else {
                this.style.backgroundColor = '#D1E0F0';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            if (!this.hasAttribute('data-active')) {
                this.style.backgroundColor = '#FFFFFF';
            } else {
                this.style.backgroundColor = '#E7EDF4';
            }
        });
    }

    // ========== FILTER ACTIVE STATE MANAGEMENT ==========
    function updateFilterActiveState(titleButton, isActive) {
        if (isActive) {
            // Set active state
            titleButton.style.backgroundColor = '#E7EDF4';
            titleButton.setAttribute('data-active', 'true');
        } else {
            // Remove active state
            titleButton.style.backgroundColor = '#FFFFFF';
            titleButton.removeAttribute('data-active');
        }
    }

    function resetFilterActiveStates() {
        const filterButtons = document.querySelectorAll('.filter-section-btn');
        filterButtons.forEach(button => {
            updateFilterActiveState(button, false);
        });
        
        // Reset all submenu states
        const filterSections = document.querySelectorAll('.filter-section');
        const filterArrows = document.querySelectorAll('.filter-arrow');
        
        filterSections.forEach(section => {
            section.style.maxHeight = '0';
        });
        
        filterArrows.forEach(arrow => {
            arrow.style.transform = 'rotate(0deg)';
        });
        
        // Reset tambah data states too
        const tambahButtons = document.querySelectorAll('.tambah-section-btn');
        tambahButtons.forEach(button => {
            updateFilterActiveState(button, false);
        });
        
        const tambahSections = document.querySelectorAll('.tambah-section');
        const tambahArrows = document.querySelectorAll('.tambah-arrow');
        
        tambahSections.forEach(section => {
            section.style.maxHeight = '0';
        });
        
        tambahArrows.forEach(arrow => {
            arrow.style.transform = 'rotate(0deg)';
        });
    }
</script>
    </aside>
</body>
</html>