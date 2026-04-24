@extends('layouts.main2')

@section('title', 'Legalitas IA')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <h2 style="margin-bottom: 20px;font-size: 28px; font-weight: 600;">Tabel Data Legalitas IA</h2>

        {{-- Pencarian & Filter --}}
        <div style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 24px; gap: 10px; flex-wrap: wrap; margin-top: 36px;">
            <div style="position: relative; flex: 1 1 250px; max-width: 344px;">
                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </span>
                <input type="text" placeholder="Cari data..." 
                    style="width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 16px; outline: none; transition: border-color 0.3s ease;"
                    onfocus="this.style.borderColor='#0D4690'" 
                    onblur="this.style.borderColor='#e0e0e0'">
            </div>
            
            <div style="display: flex; gap: 10px; align-items: center;">
                <select style="padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 16px; outline: none; transition: border-color 0.3s ease;"
                    onfocus="this.style.borderColor='#0D4690'" 
                    onblur="this.style.borderColor='#e0e0e0'">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Dalam Proses">Dalam Proses</option>
                </select>
                
                <select style="padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 16px; outline: none; transition: border-color 0.3s ease;"
                    onfocus="this.style.borderColor='#0D4690'" 
                    onblur="this.style.borderColor='#e0e0e0'">
                    <option value="">Semua Program</option>
                    <option value="LEAD">LEAD</option>
                    <option value="HOL">HOL</option>
                    <option value="CLP">CLP</option>
                    <option value="BCF">BCF</option>
                </select>
                
                <a href="{{ route('legalitas_ia.create') }}"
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
        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 1px solid #e0e0e0;">
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">No</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Nama Instansi</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Jenis Instansi</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Divisi Instansi</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Status Kerjasama</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Program Kerjasama</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Tahun Implementasi</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #495057; font-size: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($legalitasIas as $index => $item)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $index + 1 }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="nama-instansi">{{ $item->mou && $item->mou->risetPotensial ? $item->mou->risetPotensial->nama_instansi : '-' }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="jenis-instansi">{{ $item->mou && $item->mou->risetPotensial ? $item->mou->risetPotensial->jenis_instansi : '-' }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->mou->divisi_instansi ?? '-' }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;" class="status-kerjasama">{{ $item->status_kerjasama }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->program_kerjasama }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">{{ $item->tahun_implementasi_kerjasama }}</td>
                        <td style="padding: 12px; text-align: center; font-size: 16px; font-weight: 600;">
                            <a href="{{ route('legalitas_ia.show', $item->id) }}" style="color: #0D4690; text-decoration: underline;">Lihat Detail</a>
                        </td>
                    </tr>
                    @endforeach

                    @if(count($legalitasIas) == 0)
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: #6c757d;">Tidak ada data legalitas</td>
                    </tr>
                    @endif
                </tbody>
            </table>
            {{-- PAGINATION --}}
            @if ($legalitasIas instanceof \Illuminate\Pagination\AbstractPaginator && $legalitasIas->hasPages())
                <div style="margin-top: 32px; display: flex; justify-content: center; align-items: center;">
                    {{ $legalitasIas->links('vendor.pagination.custom-pagination') }}
                </div>
            @endif
        </div>
    </div>
    <!-- MODAL TAMBAH LEGALITAS IA -->
    <div id="modalTambahLegalitasIa" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(13,70,144,0.15); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:12px; width:100%; max-width:1116px; height:826px; position:relative; box-shadow:0 20px 40px rgba(0,0,0,0.15); display:flex; flex-direction:column;">
            <div style="padding:24px 32px; display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:12px 12px 0 0;">
                <h2 style="margin:0; font-size:22px; font-weight:600; color:#212529;">
                    Form Tambah Legalitas IA
                </h2>
                <button type="button" onclick="closeModalTambahLegalitasIa()" style="background:none; border:none; cursor:pointer; padding:4px; line-height:1; border-radius:20px; width:32px; height:32px; display:flex; align-items:center; justify-content:center;" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                    </svg>
                </button>
            </div>
            <div style="padding:32px; flex:1; overflow-y:auto;">
                @include('po.legalitas_ia.create', [
                    'mous' => $mous,
                    'grupKoordinasis' => $grupKoordinasis,
                    'divisi_instansi' => $divisi_instansi,
                    'nomor_surat_options' => $nomor_surat_options
                ])
            </div>
        </div>
    </div>

    <script>
        // Modal open/close functions
        function openModalTambahLegalitasIa() {
            document.getElementById('modalTambahLegalitasIa').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeModalTambahLegalitasIa() {
            document.getElementById('modalTambahLegalitasIa').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Ganti tombol Tambah agar memanggil modal, bukan route
        document.addEventListener('DOMContentLoaded', function() {
            const tambahBtn = document.querySelector('a[href="{{ route('legalitas_ia.create') }}"]');
            if (tambahBtn) {
                tambahBtn.setAttribute('href', 'javascript:void(0);');
                tambahBtn.setAttribute('onclick', 'openModalTambahLegalitasIa()');
            }
        });
        // Search functionality
        document.querySelector('input[placeholder="Cari data..."]').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Filter functionality
        document.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', function() {
                const filterValue = this.value.toLowerCase();
                const columnIndex = this.selectedIndex === 0 ? 4 : 5; // Status or Program column
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const cell = row.cells[columnIndex];
                    if (cell) {
                        const cellText = cell.textContent.toLowerCase();
                        row.style.display = !filterValue || cellText.includes(filterValue) ? '' : 'none';
                    }
                });
            });
        });
    </script>
@endsection