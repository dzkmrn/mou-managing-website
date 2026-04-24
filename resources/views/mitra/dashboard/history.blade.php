@extends('layouts.main')

@section('title', 'Riwayat Pengisian Survei')

@section('content')
<div style="max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
    <!-- Header Section -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; margin-bottom: 20px; align-items: center;">
            <a href="{{ route('mitra.dashboard') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                </svg>
                Kembali
            </a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Riwayat Pengisian Survei</h1>
        </div>
    </div>

    {{-- Pencarian --}}
    <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 24px; gap: 10px; flex-wrap: wrap;">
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
            <input type="text" id="search" onkeyup="searchTable()" placeholder="Cari nama responden..." 
                style="padding: 8px 8px 8px 36px; border: 1px solid #999999; border-radius: 5px; width: 100%; color: #999999; font-weight: 500;">
        </div>
    </div>

    <!-- Main Content Section -->
    <div>
        {{-- Pesan jika tidak ada data --}}
        @if ($surveys->isEmpty())
            <div style="background-color: #ffeeba; color: #856404; border: 1px solid #ffe8cc; border-radius: 5px; padding: 15px; margin-bottom: 20px; text-align: center;">
                Anda belum mengisi survei apa pun.
            </div>
        @else
            {{-- TABEL --}}
            <table id="surveyTable" style="width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden;">
                <thead style="background-color: #E7EDF4">
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">No.</th>
                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Nama Responden</th>
                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Program Kerjasama</th>
                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Tanggal Pengisian</th>
                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surveys as $survey)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 400;">{{ $loop->iteration }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 400;" class="nama-responden">{{ $survey->nama_responden }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 400;">{{ $survey->program_kerjasama }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 400;">{{ $survey->created_at ? $survey->created_at->format('d/m/Y H:i') : '-' }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 400;">
                            <a href="{{ route('survey.show', $survey->id) }}" style="color: #0D4690; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16" style="margin-right: 6px;">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                </svg>
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach

                    @if(count($surveys) == 0)
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #6c757d;">Tidak ada data survei</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($surveys->hasPages())
            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $surveys->links() }}
            </div>
            @endif
        @endif
    </div>
</div>

<script>
    // Search function
    function searchTable() {
        const input = document.getElementById('search');
        const filter = input.value.toUpperCase();
        const table = document.getElementById('surveyTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const nameCell = rows[i].querySelector('.nama-responden');
            if (nameCell) {
                const text = nameCell.textContent || nameCell.innerText;
                rows[i].style.display = text.toUpperCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
</script>
@endsection