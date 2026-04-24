@extends('layouts.main2')

@section('title', 'Satisfaction Survey')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <h2 style="margin-bottom: 20px;font-size: 28px; font-weight: 600;">Tabel Data Satisfaction Survey</h2>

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
                <input type="text" id="search" onkeyup="searchTable()" placeholder="Cari nama responden..." 
                    style="padding: 8px 8px 8px 36px; border: 1px solid #999999; border-radius: 5px; width: 100%; color: #999999; font-weight: 500;">
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.survey-questions.index') }}"
                    style="background-color: #0D4690; color: white; border-radius: 8px; padding: 10px 20px; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: flex; align-items: center; gap: 8px;"
                    onmouseover="this.style.backgroundColor='#0A3A75'" 
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z"/>
                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                    </svg>
                    Kelola Pertanyaan
                </a>
            </div>
        </div>

        {{-- TABEL --}}
        <table id="surveyTable" style="width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden;">
            <thead style="background-color: #E7EDF4">
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">No.</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Nama Responden</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Program Kerjasama</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Tahun</th>
                    <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 16px; font-weight: 600;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($surveys) && count($surveys) > 0)
                    @foreach($surveys as $index => $survey)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $index + 1 }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $survey->nama_responden }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="program-kerjasama">
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 8px; background-color: #E2F0FD; color: #0D6EFD;">
                                {{ $survey->program_kerjasama }}
                            </span>
                        </td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $survey->tahun_kerjasama }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                            <a href="{{ route('admin.surveys.show', $survey->id) }}" style="color: #0D4690; text-decoration: underline;">Lihat Detail</a>
                        </td>
                    </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="10" style="text-align: center; padding: 30px; color: #6c757d;">Tidak ada data satisfaction survey</td>
                </tr>
                @endif
            </tbody>
        </table>

        {{-- Pagination --}}
        @if(isset($surveys) && $surveys->hasPages())
        <div style="margin-top: 24px; display: flex; justify-content: center;">
            {{ $surveys->links() }}
        </div>
        @endif
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all necessary elements
        const filterBtn = document.getElementById('customFilterBtn');
        const filterDropdown = document.getElementById('customFilterDropdown');
        const filterSave = document.getElementById('customFilterSave');
        const filterSectionBtns = document.querySelectorAll('.filter-section-btn');
        let dropdownOpen = false;
        
        // Toggle filter dropdown
        filterBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (dropdownOpen) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });
        
        // Open dropdown
        function openDropdown() {
            filterDropdown.style.display = 'block';
            setTimeout(function() {
                filterDropdown.style.opacity = '1';
                filterDropdown.style.transform = 'translateY(0)';
            }, 10);
            dropdownOpen = true;
        }
        
        // Close dropdown
        function closeDropdown() {
            filterDropdown.style.opacity = '0';
            filterDropdown.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                filterDropdown.style.display = 'none';
            }, 300);
            dropdownOpen = false;
        }
        
        // Prevent dropdown from closing when clicking inside it
        filterDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (dropdownOpen) {
                if (!filterBtn.contains(e.target) && !filterDropdown.contains(e.target)) {
                    closeDropdown();
                }
            }
        });
        
        // Toggle filter sections
        filterSectionBtns.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const sectionName = this.getAttribute('data-section');
                const section = document.querySelector(`.filter-section[data-section="${sectionName}"]`);
                const arrow = this.querySelector('.filter-arrow');
                
                if (!section || !arrow) return;
                
                // Gunakan data attribute untuk tracking state
                const isExpanded = section.getAttribute('data-expanded') === 'true';
                
                if (isExpanded) {
                    // Tutup section
                    section.style.maxHeight = '0px';
                    arrow.style.transform = 'rotate(0deg)';
                    section.setAttribute('data-expanded', 'false');
                } else {
                    // Buka section
                    section.style.maxHeight = '200px';
                    arrow.style.transform = 'rotate(90deg)';
                    section.setAttribute('data-expanded', 'true');
                }
            });
        });
        
        // Initialize sections as collapsed
        document.querySelectorAll('.filter-section').forEach(function(section) {
            section.style.maxHeight = '0px';
            section.style.overflow = 'hidden';
            section.setAttribute('data-expanded', 'false');
        });
        
        // Initialize arrows
        document.querySelectorAll('.filter-arrow').forEach(function(arrow) {
            arrow.style.transform = 'rotate(0deg)';
        });
        
        // Make checkboxes clickable
        document.querySelectorAll('.filter-kategori-mitra, .filter-program-kerjasama').forEach(function(checkbox) {
            checkbox.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
        
        // Make labels clickable
        document.querySelectorAll('.filter-section label').forEach(function(label) {
            label.addEventListener('click', function(e) {
                e.stopPropagation();
                const checkbox = this.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.checked = !checkbox.checked;
                }
            });
        });
        
        // Apply filters on save button click
        filterSave.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const selectedKategoriMitra = [];
            const selectedProgramKerjasama = [];
            
            document.querySelectorAll('.filter-kategori-mitra:checked').forEach(function(checkbox) {
                selectedKategoriMitra.push(checkbox.value);
            });
            
            document.querySelectorAll('.filter-program-kerjasama:checked').forEach(function(checkbox) {
                selectedProgramKerjasama.push(checkbox.value);
            });
            
            applyTableFilters(selectedKategoriMitra, selectedProgramKerjasama);
            closeDropdown();
        });
    });
    
    // Apply filters to table
    function applyTableFilters(kategoriMitra, programKerjasama) {
        const table = document.getElementById('surveyTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const kategoriMitraCell = rows[i].querySelector('.kategori-mitra');
            const programKerjasamaCell = rows[i].querySelector('.program-kerjasama');
            
            if (!kategoriMitraCell || !programKerjasamaCell) continue;
            
            const kategoriMitraText = kategoriMitraCell.textContent.trim();
            const programKerjasamaText = programKerjasamaCell.textContent.trim();
            
            let matchKategoriMitra = kategoriMitra.length === 0 || kategoriMitra.some(kategori => kategoriMitraText.includes(kategori));
            let matchProgramKerjasama = programKerjasama.length === 0 || programKerjasama.some(program => programKerjasamaText.includes(program));
            
            rows[i].style.display = (matchKategoriMitra && matchProgramKerjasama) ? '' : 'none';
        }
    }
    
    // Search function
    function searchTable() {
        const input = document.getElementById('search');
        const filter = input.value.toUpperCase();
        const table = document.getElementById('surveyTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const nameCell = rows[i].getElementsByTagName('td')[1];
            if (nameCell) {
                const text = nameCell.textContent || nameCell.innerText;
                rows[i].style.display = text.toUpperCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
</script>
@endsection