@extends('layouts.main2')

@section('title', 'Detail Audiensi')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <!-- Header Section -->
        <div style="margin-bottom: 24px;">
            <div style="display: flex; margin-bottom: 20px; align-items: center;">
                <a href="{{ route('audiensi.main') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Detail Audiensi</h1>
                <div style="display: flex; gap: 12px;">
                    <button onclick="openEditModal()" class="btn" style="background-color: #0D4690; color: white; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; font-size: 16px; font-weight: 500; border: none; cursor: pointer;">Perbarui</button>
                    <button onclick="showDeleteModal({{ $audiensi->id }})" class="btn" style="background-color: transparent; color: #dc3545; border: 1px solid #dc3545; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer;">Hapus Data</button>
                </div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div>
            <!-- Top Row: Informasi Instansi -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
                <!-- Left Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jenis Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                            @if($audiensi->grupKoordinasi && $audiensi->grupKoordinasi->risetPotensial)
                                {{ $audiensi->grupKoordinasi->risetPotensial->jenis_instansi }}
                            @elseif($audiensi->risetPotensial)
                                {{ $audiensi->risetPotensial->jenis_instansi }}
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nama Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                            @if($audiensi->grupKoordinasi && $audiensi->grupKoordinasi->risetPotensial)
                                {{ $audiensi->grupKoordinasi->risetPotensial->nama_instansi }}
                            @elseif($audiensi->risetPotensial)
                                {{ $audiensi->risetPotensial->nama_instansi }}
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Divisi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $audiensi->divisi_instansi ?? '-' }}</div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Tanggal:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $audiensi->tanggal ? $audiensi->tanggal->format('Y-m-d') : '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jam:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $audiensi->jam ? $audiensi->jam->format('H:i') : '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jenis Audiensi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $audiensi->jenis_audiensi }}</div>
                    </div>
                </div>
            </div>

            <!-- Status Section -->
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Status Audiensi:</div>
                <div style="padding: 12px;">
                    <span style="display: inline-block; padding: 8px 16px; border-radius: 8px; font-size: 16px; font-weight: 500;
                        {{ $audiensi->status_audiensi == 'Selesai' ? 'background-color: #DFF2E3; color: #28a745;' : 
                          ($audiensi->status_audiensi == 'Dibatalkan' ? 'background-color: #FAE1E3; color: #dc3545;' : 
                           'background-color: #E2F0FD; color: #0D6EFD;') }}">
                        {{ $audiensi->status_audiensi }}
                    </span>
                </div>
            </div>

            <!-- Tempat Audiensi -->
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Tempat Audiensi:</div>
                <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $audiensi->tempat_audiensi }}</div>
            </div>

            <!-- Link Dokumentasi -->
            @if($audiensi->link_dokumentasi)
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Link Dokumentasi:</div>
                <div style="padding: 12px;">
                    <a href="{{ $audiensi->link_dokumentasi }}" target="_blank" style="color: #0D4690; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5z" fill="#0D4690"/>
                            <path d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0v-5z" fill="#0D4690"/>
                        </svg>
                        Lihat Dokumentasi
                    </a>
                </div>
            </div>
            @endif

            <!-- Catatan Tambahan -->
            @if($audiensi->catatan_tambahan)
            <div style="margin-bottom: 24px;">
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Catatan Tambahan:</div>
                <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                    <div style="font-size: 16px; font-weight: 400; line-height: 1.5;">
                        {{ $audiensi->catatan_tambahan }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Hapus -->
    <div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1050; justify-content: center; align-items: center;">
        <div style="background: white; padding: 24px; border-radius: 12px; width: 400px; max-width: 90%; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);">
            <div style="text-align: center; margin-bottom: 20px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" style="margin-bottom: 16px;">
                    <circle cx="12" cy="12" r="10" stroke="#dc3545" stroke-width="2" fill="none"/>
                    <line x1="15" y1="9" x2="9" y2="15" stroke="#dc3545" stroke-width="2"/>
                    <line x1="9" y1="9" x2="15" y2="15" stroke="#dc3545" stroke-width="2"/>
                </svg>
                <h3 style="font-size: 20px; font-weight: 600; color: #1F1F1F; margin: 0 0 8px 0;">Hapus Audiensi?</h3>
                <p style="font-size: 16px; color: #6C757D; margin: 0;">Apakah Anda yakin ingin menghapus data audiensi ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button type="button" onclick="closeDeleteModal()" style="background: #6c757d; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer; min-width: 100px;">Batal</button>
                    <button type="submit" style="background: #dc3545; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer; min-width: 100px;">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="modalEdit" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; backdrop-filter: blur(1px); opacity: 0; transition: opacity 0.3s ease;">
        <div style="position: relative; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 1116px; height: 826px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.15); display: flex; flex-direction: column;">
                {{-- Header Modal --}}
                <div style="padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; background: #ffffff; border-radius: 12px 12px 0 0; flex-shrink: 0;">
                    <h2 style="margin: 0; padding-top: 40px; font-size: 24px; font-weight: 600; color: #212529;">
                        Form Edit Audiensi
                    </h2>
                    <button style="background: none; border: none; cursor: pointer; padding: 4px; line-height: 1; border-radius: 20px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="closeEditModal()" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                        </svg>
                    </button>
                </div>
                
                {{-- Content Modal --}}
                <div id="modalEditContent" style="padding: 32px; flex: 1; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #B8B8B8 #f1f1f1;">
                    <!-- Konten akan dimuat melalui AJAX -->
                    <div style="text-align: center; padding: 40px 0;">
                        <div style="width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #0D4690; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px auto;"></div>
                        <p style="color: #666; font-size: 16px;">Memuat form edit...</p>
                    </div>
                </div>
                
                {{-- Footer dengan tombol --}}
                <div style="padding: 24px 32px; display: flex; gap: 12px; justify-content: flex-end; background: #ffffff; border-radius: 0 0 12px 12px; flex-shrink: 0;">
                    <button type="button" id="submitEditForm" 
                            style="padding: 12px 24px; background: #0D4690; border: none; border-radius: 8px; color: white; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; min-width: 80px;"
                            onmouseover="this.style.backgroundColor='#0A3A75'"
                            onmouseout="this.style.backgroundColor='#0D4690'">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
    // Function untuk membuka modal edit
    function openEditModal() {
        console.log('Opening edit modal...');
        const modal = document.getElementById('modalEdit');
        const audiensiId = "{{ $audiensi->id }}";
        
        // Tampilkan modal
        modal.style.display = 'block';
        setTimeout(() => {
            modal.style.opacity = '1';
        }, 10);
        
        // Load konten edit melalui AJAX
        fetch(`/po/audiensi/${audiensiId}/edit`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                // Parse HTML response untuk mengambil konten form saja
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const formContent = doc.querySelector('form');
                
                if (formContent) {
                    document.getElementById('modalEditContent').innerHTML = formContent.outerHTML;
                    
                    // Execute scripts that are in the loaded content
                    const scriptTags = doc.querySelectorAll('script');
                    scriptTags.forEach(script => {
                        const newScript = document.createElement('script');
                        if (script.src) {
                            newScript.src = script.src;
                        } else {
                            newScript.textContent = script.textContent;
                        }
                        document.head.appendChild(newScript);
                    });
                    
                    console.log('Form loaded successfully');
                } else {
                    throw new Error('Form not found in response');
                }
            })
            .catch(error => {
                console.error('Error loading edit form:', error);
                document.getElementById('modalEditContent').innerHTML = `
                    <div style="text-align: center; padding: 40px 0;">
                        <p style="color: #dc3545; font-size: 16px;">Gagal memuat form edit. Silakan coba lagi.</p>
                        <button onclick="openEditModal()" style="background: #0D4690; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; margin-top: 10px;">Coba Lagi</button>
                    </div>
                `;
            });
    }

    // Function untuk menutup modal edit
    function closeEditModal() {
        const modal = document.getElementById('modalEdit');
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
            // Reset konten modal
            document.getElementById('modalEditContent').innerHTML = `
                <div style="text-align: center; padding: 40px 0;">
                    <div style="width: 40px; height: 40px; border: 4px solid #f3f3f3; border-top: 4px solid #0D4690; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px auto;"></div>
                    <p style="color: #666; font-size: 16px;">Memuat form edit...</p>
                </div>
            `;
        }, 300);
    }

    // Event listener untuk tombol submit edit
    document.getElementById('submitEditForm').addEventListener('click', function() {
        const form = document.querySelector('#modalEditContent form');
        if (form) {
            // Trigger form submission
            form.submit();
        } else {
            alert('Form tidak ditemukan. Silakan muat ulang halaman.');
        }
    });
    function showDeleteModal(id) {
        document.getElementById('deleteForm').action = '/audiensi/' + id;
        const modal = document.getElementById('deleteModal');
        modal.style.display = 'flex';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endsection