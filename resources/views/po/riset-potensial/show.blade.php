@extends('layouts.main2')

@section('title', 'Detail Riset Potensial')

@section('content')

{{-- SIDEBAR --}}
@include('layouts.sidebar')

<div style="max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
    <!-- Header Section -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; margin-bottom: 20px; align-items: center;">
            <a href="{{ route('riset-potensial.main') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                </svg>
                Kembali
            </a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Data Lengkap {{ $riset->jenis_instansi === 'Universitas' ? 'Universitas' : 'Lembaga' }}</h1>
            <div style="display: flex; gap: 12px;">
                <button onclick="openEditModal()" class="btn" style="background-color: #0D4690; color: white; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 500; border: none; cursor: pointer;">Perbarui</button>
                <button onclick="showDeleteModal({{ $riset->id }})" class="btn btn-outline-danger" style="border: 1px solid #dc3545; color: #dc3545; background: transparent; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer;">Hapus Data</button>
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    <div>
        <!-- Top Row: Nama Instansi, Region, Program LSD, Status -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
            <!-- Left Column -->
            <div>
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nama {{ $riset->jenis_instansi === 'Universitas' ? 'Universitas' : 'Lembaga' }}:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $riset->nama_instansi }}</div>
                </div>

                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Region:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $riset->region }}</div>
                </div>

                @if($riset->cluster)
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Cluster:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $riset->cluster }}</div>
                </div>
                @endif
            </div>

            <!-- Right Column -->
            <div>
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Program LSD:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $riset->program_lsd }}</div>
                </div>

                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Status:</div>
                    <div style="background-color: #DFF2E3; padding: 8px 12px; border-radius: 8px; display: inline-block; color: #28a745; font-size: 16px; font-weight: 500;">{{ $riset->status_kontrak }}</div>
                </div>

                @if($riset->sub_cluster)
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Sub Cluster:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $riset->sub_cluster }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Row for Peran and Wilayah Jangkauan - hanya ditampilkan jika bukan Universitas -->
        @if($riset->jenis_instansi !== 'Universitas')
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
            <!-- Left Column: Peran -->
            <div>
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Peran:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                        {{ $riset->peran ?? '-' }}
                    </div>
                </div>
            </div>

            <!-- Right Column: Wilayah Jangkauan -->
            <div>
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Wilayah Jangkauan:</div>
                    <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                        {{ $riset->wilayah_jangkauan ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Full Width Kontak -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Kontak</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                @foreach($riset->kontakRiset as $kontak)
                <div style="display: grid; grid-template-columns: 1fr 1fr;">
                    <!-- Kolom Kiri -->
                    <div>
                        <div style="display: flex; margin-bottom: 24px;">
                            <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Nama</div>
                            <div style="font-size: 16px; font-weight: 400;">: {{ $kontak->nama }}</div>
                        </div>
                        <div style="display: flex;">
                            <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Jabatan</div>
                            <div style="font-size: 16px; font-weight: 400;">: {{ $kontak->jabatan }}</div>
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan -->
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">No. Telepon</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kontak->no_telp }}</div>
                            </div>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kontak->no_telp) }}" style="color: #0D4690; display: flex; align-items: center;" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 8px;">
                                    <g clip-path="url(#clip0_4380_70892)">
                                        <path d="M13.601 2.32605C12.8675 1.58573 11.9939 0.998793 11.0313 0.599454C10.0687 0.200115 9.03617 -0.00364427 7.994 4.93305e-05C3.627 4.93305e-05 0.068 3.55805 0.064 7.92605C0.064 9.32505 0.43 10.686 1.121 11.891L0 16L4.204 14.898C5.367 15.531 6.66993 15.8627 7.994 15.863H7.998C12.366 15.863 15.924 12.305 15.928 7.93305C15.929 6.89109 15.7238 5.85924 15.3243 4.89693C14.9247 3.93462 14.3387 3.06088 13.6 2.32605H13.601ZM7.994 14.521C6.813 14.5214 5.6537 14.2036 4.638 13.601L4.398 13.457L1.904 14.111L2.57 11.6781L2.414 11.427C1.75381 10.3774 1.40465 9.16208 1.407 7.92205C1.407 4.29605 4.364 1.33805 7.998 1.33805C8.86374 1.3365 9.72123 1.50632 10.521 1.83774C11.3208 2.16916 12.0471 2.65561 12.658 3.26905C13.271 3.8801 13.757 4.60647 14.0879 5.40628C14.4188 6.20609 14.5881 7.06349 14.586 7.92905C14.582 11.568 11.625 14.521 7.994 14.521ZM11.609 9.58705C11.412 9.48805 10.439 9.00905 10.256 8.94105C10.074 8.87605 9.941 8.84205 9.811 9.04005C9.678 9.23705 9.298 9.68605 9.184 9.81505C9.07 9.94805 8.952 9.96305 8.754 9.86505C8.557 9.76505 7.918 9.55705 7.162 8.88005C6.572 8.35505 6.177 7.70505 6.059 7.50805C5.945 7.31005 6.048 7.20405 6.147 7.10505C6.234 7.01705 6.344 6.87305 6.443 6.75905C6.543 6.64505 6.576 6.56105 6.641 6.42905C6.706 6.29505 6.675 6.18105 6.626 6.08205C6.576 5.98305 6.181 5.00605 6.014 4.61205C5.854 4.22305 5.691 4.27705 5.569 4.27205C5.455 4.26505 5.322 4.26505 5.189 4.26505C5.08856 4.26755 4.98973 4.29078 4.89869 4.33328C4.80766 4.37579 4.7264 4.43665 4.66 4.51205C4.478 4.71005 3.969 5.18905 3.969 6.16605C3.969 7.14305 4.679 8.08205 4.779 8.21505C4.877 8.34805 6.173 10.347 8.162 11.207C8.632 11.412 9.002 11.533 9.291 11.625C9.766 11.7771 10.195 11.754 10.537 11.705C10.917 11.647 11.708 11.225 11.875 10.762C12.039 10.298 12.039 9.90205 11.989 9.81905C11.94 9.73505 11.807 9.68605 11.609 9.58705Z" fill="#0D4690"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4380_70892">
                                        <rect width="16" height="16" fill="white"/>
                                        </clipPath>
                                    </defs>
                                    </svg>
                                Kirim Pesan
                            </a>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Email</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kontak->email }}</div>
                            </div>
                            <a href="mailto:{{ $kontak->email }}" style="color: #0D4690; display: flex; align-items: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                                    <path d="M0 4C0 3.46957 0.210714 2.96086 0.585786 2.58579C0.960859 2.21071 1.46957 2 2 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V12C16 12.5304 15.7893 13.0391 15.4142 13.4142C15.0391 13.7893 14.5304 14 14 14H2C1.46957 14 0.960859 13.7893 0.585786 13.4142C0.210714 13.0391 0 12.5304 0 12V4ZM2 3C1.73478 3 1.48043 3.10536 1.29289 3.29289C1.10536 3.48043 1 3.73478 1 4V4.217L8 8.417L15 4.217V4C15 3.73478 14.8946 3.48043 14.7071 3.29289C14.5196 3.10536 14.2652 3 14 3H2ZM15 5.383L10.292 8.208L15 11.105V5.383ZM14.966 12.259L9.326 8.788L8 9.583L6.674 8.788L1.034 12.258C1.09083 12.4708 1.21632 12.6589 1.39099 12.7931C1.56566 12.9272 1.77975 13 2 13H14C14.2201 13 14.4341 12.9274 14.6088 12.7934C14.7834 12.6595 14.909 12.4716 14.966 12.259ZM1 11.105L5.708 8.208L1 5.383V11.105Z" fill="#0D4690"/>
                                </svg>
                                Kirim Email
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Full Width Profil -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Profil:</div>
            <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                {{ $riset->profil }}
            </div>
        </div>

        <!-- Full Width Kebutuhan -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Kebutuhan:</div>
            <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                {{ $riset->kebutuhan }}
            </div>
        </div>

        <!-- Full Width Analisis Program -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Analisis Program</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Strengths</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $riset->analisisProgram->strength }}</div>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Weakness</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $riset->analisisProgram->weakness }}</div>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Opportunities</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $riset->analisisProgram->opportunities }}</div>
                    </div>
                </div>
                <div>
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Challenges</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $riset->analisisProgram->challenges }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Link Dokumen (jika ada) -->
        @if($riset->link_dokumen)
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Link Dokumen:</div>
            <div style="font-size: 16px; font-weight: 400; padding: 12px;">
                <a href="{{ $riset->link_dokumen }}" target="_blank" style="color: #0D4690; text-decoration: none; display: flex; align-items: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-link-45deg" viewBox="0 0 16 16" style="margin-right: 6px;">
                        <path d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z"/>
                        <path d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z"/>
                    </svg>
                    Lihat Dokumen
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Hapus -->
<div id="deleteModal" class="modal" style="display: none; position: fixed; z-index: 1050; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
    <div style="background-color: #fff; margin: 15% auto; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,.5);">
        <h4 style="margin-top: 0; color: #1F1F1F;">Hapus Data {{ $riset->jenis_instansi === 'Universitas' ? 'Universitas' : 'Lembaga' }}</h4>
        <p style="color: #666;">Apakah Anda yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.</p>
        <form id="deleteForm" method="POST" action="{{ route('riset-potensial.destroy', $riset->id) }}">
            @csrf
            @method('DELETE')
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" onclick="closeModal()" style="background-color: #f2f2f2; color: #1F1F1F; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Batal</button>
                <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Hapus</button>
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
                    Form Edit Data {{ $riset->jenis_instansi === 'Universitas' ? 'Universitas' : 'Lembaga Sosial' }}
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
    const jenisInstansi = "{{ $riset->jenis_instansi }}";
    const risetId = "{{ $riset->id }}";
    
    // Tampilkan modal
    modal.style.display = 'block';
    setTimeout(() => {
        modal.style.opacity = '1';
    }, 10);
    
    // Tentukan URL berdasarkan jenis instansi
    let editUrl = '';
    if (jenisInstansi === 'Universitas') {
        editUrl = `/po/riset-potensial/univ/${risetId}/edit`;
    } else {
        editUrl = `/po/riset-potensial/lembaga/${risetId}/edit`;
    }
    
    console.log('Loading from URL:', editUrl);
    
    // Load konten edit melalui AJAX
    fetch(editUrl)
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

// Event listener untuk tombol submit
document.getElementById('submitEditForm').addEventListener('click', function() {
    const form = document.querySelector('#modalEditContent form');
    if (form) {
        // Trigger form submission
        form.submit();
    } else {
        alert('Form tidak ditemukan. Silakan muat ulang halaman.');
    }
});

// Functions untuk modal hapus (sudah ada)
function showDeleteModal(id) {
    document.getElementById('deleteModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Close modal ketika klik di luar modal
window.onclick = function(event) {
    const deleteModal = document.getElementById('deleteModal');
    const editModal = document.getElementById('modalEdit');
    
    if (event.target === deleteModal) {
        closeModal();
    }
    if (event.target === editModal) {
        closeEditModal();
    }
}
</script>

@endsection