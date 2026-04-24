@extends('layouts.main2')

@section('title', 'Detail Kolaborasi Riset')

@section('content')

{{-- SIDEBAR --}}
@include('layouts.sidebar')

<div style="max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
    <!-- Header Section -->
    <div style="margin-bottom: 24px;">
        <div style="display: flex; margin-bottom: 20px; align-items: center;">
            <a href="{{ route('riset-kolaborasi.main') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                </svg>
                Kembali
            </a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Detail Kolaborasi Riset</h1>
            <a href="{{ route('riset-kolaborasi.edit', $kolaborasi->id) }}" class="btn" style="background-color: #0D4690; color: white; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 500; display: flex; align-items: center; justify-content: center;">Perbarui</a>
        </div>
    </div>

    <!-- Main Content Section -->
    <div>
        <!-- Informasi Instansi -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Informasi Instansi</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <!-- Left Column -->
                    <div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Nama Instansi</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->nama_instansi ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Jenis Instansi</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->jenis_instansi ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Divisi Instansi</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->divisi_instansi ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Provinsi</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->risetPotensial->region ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Program LSD</div>
                                <div style="font-size: 16px; font-weight: 400;">: {{ is_array($kolaborasi->risetPotensial->program_lsd) ? implode(', ', $kolaborasi->risetPotensial->program_lsd) : $kolaborasi->risetPotensial->program_lsd ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <div style="display: flex;">
                                <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Status Kerja Sama</div>
                                <div style="background-color: #DFF2E3; padding: 8px 12px; border-radius: 8px; display: inline-block; color: #28a745; font-size: 16px; font-weight: 500;">{{ $kolaborasi->status_kerjasama ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak Instansi -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Kontak Instansi</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                @if($kolaborasi->risetPotensial->kontakRiset && count($kolaborasi->risetPotensial->kontakRiset) > 0)
                    @foreach($kolaborasi->risetPotensial->kontakRiset as $kontak)
                    <div style="display: grid; grid-template-columns: 1fr 1fr; margin-bottom: {{ $loop->last ? '0' : '24px' }};">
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
                    @if(!$loop->last)
                        <hr style="border: 0; border-top: 1px solid #e9ecef; margin: 24px 0;">
                    @endif
                    @endforeach
                @else
                    <p style="color: #6c757d; text-align: center; margin: 20px 0; font-style: italic;">
                        Tidak ada kontak tersedia
                    </p>
                @endif
            </div>
        </div>

        <!-- Detail Kolaborasi -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Detail Kolaborasi</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">LSD Kolaborasi</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->lsd_kolaborasi }}</div>
                    </div>
                </div>
                <div>
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Detail Rencana</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->detail_rencana_kolaborasi }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analisis SWOT -->
        <div style="margin-bottom: 24px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Analisis Kolaborasi Program</div>
            <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                @if($kolaborasi->analisis)
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Strengths</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->analisis->strength }}</div>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Weakness</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->analisis->weakness }}</div>
                    </div>
                </div>
                <div style="margin-bottom: 16px;">
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Opportunities</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->analisis->opportunities }}</div>
                    </div>
                </div>
                <div>
                    <div style="display: flex;">
                        <div style="width: 120px; color: #1F1F1F; font-size: 16px; font-weight: 600;">Challenges</div>
                        <div style="font-size: 16px; font-weight: 400;">: {{ $kolaborasi->analisis->challenges }}</div>
                    </div>
                </div>
                @else
                <p style="color: #6c757d; text-align: center; margin: 20px 0; font-style: italic;">
                    Analisis belum tersedia
                </p>
                @endif
            </div>
        </div>

        <!-- Tombol Hapus -->
        <div style="margin-top: 30px;">
            <form action="{{ route('riset-kolaborasi.delete', $kolaborasi->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" 
                    style="border: 1px solid #dc3545; color: #dc3545; background: transparent; padding: 8px 20px; border-radius: 4px; cursor: pointer;" 
                    onclick="return confirm('Apakah Anda yakin ingin menghapus kolaborasi ini?')">
                    Hapus Data
                </button>
            </form>
        </div>
    </div>
</div>
@endsection