@extends('layouts.main2')

@section('title', 'Detail Legalitas SPK/TOR')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    <div style="max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <!-- Header Section -->
        <div style="margin-bottom: 24px;">
            <div style="display: flex; margin-bottom: 20px; align-items: center;">
                <a href="{{ route('legalitas_spktor.main') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Detail Legalitas SPK/TOR</h1>
                <button onclick="openModalEditSpktor()" class="btn" style="background-color: #0D4690; color: white; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 500; display: flex; align-items: center; justify-content: center;">Perbarui</button>
            </div>
        </div>

        <!-- Main Content Section -->
        <div>
            <!-- Top Row: Informasi Dasar -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
                <!-- Left Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jenis Legalitas:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->jenis_legalitas }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jenis Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->risetPotensial ? $legalitas->risetPotensial->jenis_instansi : 'N/A' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nama Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->risetPotensial ? $legalitas->risetPotensial->nama_instansi : 'N/A' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Divisi Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->divisi_instansi }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Program Kerjasama:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->program_kerjasama }}</div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Status SPK/TOR:</div>
                        <div style="background-color: #DFF2E3; padding: 8px 12px; border-radius: 8px; display: inline-block; color: #28a745; font-size: 16px; font-weight: 500;">{{ $legalitas->status_spktor }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nomor Surat BCF:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->nomor_surat_bcf ?? '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nomor Surat Mitra:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->nomor_surat_mitra }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Tanggal TTD:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->tanggal_ttd ? $legalitas->tanggal_ttd->format('d M Y') : '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jangka Waktu:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->jangka_waktu }} tahun</div>
                    </div>
                </div>
            </div>

            <!-- Full Width Detail Kerjasama -->
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Detail Kerjasama:</div>
                <div style="font-size: 16px; font-weight: 400; padding: 12px; white-space: pre-wrap;">{{ $legalitas->detail_kerjasama }}</div>
            </div>

            <!-- Row for Additional Info -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
                <!-- Left Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jatuh Tempo:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->jatuh_tempo ? $legalitas->jatuh_tempo->format('d M Y') : '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Pihak BCF:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->nama_pihak_bcf }}</div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Pihak Mitra:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $legalitas->nama_pihak_mitra }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Dokumen SPK/TOR:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                            @if($legalitas->link_file_spktor)
                                <a href="{{ $legalitas->link_file_spktor }}" target="_blank" style="color: #0D4690; text-decoration: none; display: flex; align-items: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-link-45deg" viewBox="0 0 16 16" style="margin-right: 6px;">
                                        <path d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z"/>
                                        <path d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z"/>
                                    </svg>
                                    Lihat Dokumen
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Width Catatan Tambahan -->
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Catatan Tambahan:</div>
                <div style="font-size: 16px; font-weight: 400; padding: 12px; white-space: pre-wrap;">{{ $legalitas->catatan_tambahan ?? '-' }}</div>
            </div>

            <!-- Tombol Hapus -->
            <div style="margin-top: 30px;">
                <button onclick="showDeleteModal({{ $legalitas->id }})" class="btn btn-outline-danger" style="border: 1px solid #dc3545; color: #dc3545; background: transparent; padding: 8px 20px; border-radius: 4px; cursor: pointer;">Hapus Data</button>
            </div>
        </div>
    </div>
    <!-- Modal Edit Legalitas SPK/TOR -->
    <div id="modalEditSpktor" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(13,70,144,0.15); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:12px; width:100%; max-width:1116px; height:826px; position:relative; box-shadow:0 20px 40px rgba(0,0,0,0.15); display:flex; flex-direction:column;">
            <div style="padding:24px 32px; display:flex; justify-content:space-between; align-items:center; background:#fff; border-radius:12px 12px 0 0; flex-shrink:0;">
                <h2 style="margin:0; padding-top:40px; font-size:24px; font-weight:600; color:#212529;">
                    Form Edit Legalitas SPK/TOR
                </h2>
                <button type="button" onclick="closeModalEditSpktor()" style="background:none; border:none; cursor:pointer; padding:4px; line-height:1; border-radius:20px; width:32px; height:32px; display:flex; align-items:center; justify-content:center;" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                    </svg>
                </button>
            </div>
            <div style="padding:32px; flex:1; overflow-y:auto; scrollbar-width:thin; scrollbar-color:#B8B8B8 #f1f1f1;">
                @include('po.legalitas_spktor.edit', ['legalitas' => $legalitas, 'risetPotensials' => $risetPotensials])
            </div>
            <div style="padding:24px 32px; display:flex; gap:12px; justify-content:flex-end; background:#fff; border-radius:0 0 12px 12px; flex-shrink:0;">
                <button type="submit" form="form-legalitas-spktor-edit"
                    style="padding:12px 24px; background:#0D4690; border:none; border-radius:8px; color:white; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.2s ease; min-width:80px;"
                    onmouseover="this.style.backgroundColor='#0A3A75'"
                    onmouseout="this.style.backgroundColor='#0D4690'">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
    <!-- Modal Hapus -->
    <div id="deleteModal" class="modal" style="display: none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div style="background-color: #fff; margin: 15% auto; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,.5);">
            <h4 style="margin-top: 0; color: #1F1F1F;">Hapus Data Legalitas SPK/TOR</h4>
            <p style="color: #666;">Apakah Anda yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.</p>
            <form id="deleteForm" method="POST" action="{{ route('legalitas_spktor.destroy', $legalitas->id) }}">
                @csrf
                @method('DELETE')
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="closeModal()" style="background-color: #f2f2f2; color: #1F1F1F; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Batal</button>
                    <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalEditSpktor() {
            document.getElementById('modalEditSpktor').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        function closeModalEditSpktor() {
            document.getElementById('modalEditSpktor').style.display = 'none';
            document.body.style.overflow = '';
        }
        function showDeleteModal(id) {
            document.getElementById('deleteModal').style.display = 'block';
        }
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            const editModal = document.getElementById('modalEditSpktor');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
            if (event.target == editModal) {
                editModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }
        function showDeleteModal(id) {
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
@endsection