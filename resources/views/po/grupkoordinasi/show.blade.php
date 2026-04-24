@extends('layouts.main2')

@section('title', 'Detail Grup Koordinasi')

@section('content')
    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <div style="flex: 1; max-width: 1440px; margin: 0 auto; padding: 32px 20px 20px 20px;">
        <!-- Header Section -->
        <div style="margin-bottom: 24px;">
            <div style="display: flex; margin-bottom: 20px; align-items: center;">
                <a href="{{ route('grupkoordinasi.main') }}" style="text-decoration: none; color: #0D4690; display: flex; align-items: center; margin-right: 10px; font-size: 16px; font-weight: 400;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" style="margin-right: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3539 1.64592C11.4005 1.69236 11.4374 1.74754 11.4626 1.80828C11.4878 1.86903 11.5008 1.93415 11.5008 1.99992C11.5008 2.06568 11.4878 2.13081 11.4626 2.19155C11.4374 2.2523 11.4005 2.30747 11.3539 2.35392L5.70692 7.99992L11.3539 13.6459C11.4478 13.7398 11.5005 13.8671 11.5005 13.9999C11.5005 14.1327 11.4478 14.26 11.3539 14.3539C11.26 14.4478 11.1327 14.5005 10.9999 14.5005C10.8671 14.5005 10.7398 14.4478 10.6459 14.3539L4.64592 8.35392C4.59935 8.30747 4.56241 8.2523 4.5372 8.19155C4.512 8.13081 4.49902 8.06568 4.49902 7.99992C4.49902 7.93415 4.512 7.86903 4.5372 7.80828C4.56241 7.74754 4.59935 7.69236 4.64592 7.64592L10.6459 1.64592C10.6924 1.59935 10.7475 1.56241 10.8083 1.5372C10.869 1.512 10.9341 1.49902 10.9999 1.49902C11.0657 1.49902 11.1308 1.512 11.1916 1.5372C11.2523 1.56241 11.3075 1.59935 11.3539 1.64592Z" fill="#0D4690"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="font-size: 28px; font-weight: 600; color: #1F1F1F; margin: 0;">Detail Grup Koordinasi</h1>
                <div style="display: flex; gap: 12px;">
                    <button onclick="showModalEditGrupKoordinasi()" class="btn" style="background-color: #0D4690; color: white; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 500; display: flex; align-items: center; justify-content: center;">Perbarui</button>
                    <form id="formDeleteGrupKoordinasi" action="{{ route('grupkoordinasi.destroy', $grupKoordinasi->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeleteGrupKoordinasi()" style="background-color: transparent; color: #dc3545; border: 1px solid #dc3545; padding: 8px 20px; width: 160px; height: 44px; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer;">
                            Hapus Data
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div>
            <!-- Top Row: Informasi Grup Koordinasi -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
                <!-- Left Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Nama Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $grupKoordinasi->risetPotensial->nama_instansi ?? 'Data tidak tersedia' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Jenis Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $grupKoordinasi->risetPotensial->jenis_instansi ?? 'Data tidak tersedia' }}</div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Divisi Instansi:</div>
                        <div style="font-size: 16px; font-weight: 400; padding: 12px;">{{ $grupKoordinasi->divisi_instansi ?? '-' }}</div>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Link Grup:</div>
                        <div style="padding: 12px;">
                            <a href="{{ $grupKoordinasi->link_grup }}" target="_blank" style="color: #0D4690; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5z" fill="#0D4690"/>
                                    <path d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0v-5z" fill="#0D4690"/>
                                </svg>
                                Join Grup
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Kontak Section -->
            <div style="margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div style="font-size: 20px; font-weight: 600; color: #1F1F1F;">Daftar Kontak</div>
                    <button onclick="showTambahModal()" style="background-color: #0D4690; color: white; padding: 8px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer;">
                        + Tambah Kontak
                    </button>
                </div>

                <div style="border: 1px solid #BFBFBF; border-radius: 8px; padding: 16px 20px; background-color: #FFFFFF;">
                    @if ($grupKoordinasi->kontaks->isEmpty())
                        <div style="text-align: center; padding: 40px; color: #6c757d;">
                            <div style="font-size: 16px; margin-bottom: 8px;">Belum ada kontak terdaftar</div>
                            <div style="font-size: 14px;">Klik tombol "Tambah Kontak" untuk menambahkan kontak baru</div>
                        </div>
                    @else
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                                <thead>
                                    <tr style="background-color: #E7EDF4; border-bottom: 2px solid #ddd;">
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 50px;">No.</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 150px;">Nama Kontak</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 120px;">Jabatan</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 120px;">No HP</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 150px;">Email</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 100px;">Status Aktif</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 120px;">Status Grup</th>
                                        <th style="padding: 12px; text-align: center; color: #0D4690; font-size: 14px; font-weight: 600; min-width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($grupKoordinasi->kontaks as $index => $kontak)
                                        <tr style="border-bottom: 1px solid #ddd;">
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">{{ $index + 1 }}</td>
                                            <td style="padding: 12px; text-align: left; font-size: 14px; font-weight: 600;">{{ $kontak->nama_kontak }}</td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">{{ $kontak->jabatan }}</td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">
                                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                                    {{ $kontak->no_hp }}
                                                    <a href="https://wa.me/{{ $kontak->no_hp }}" target="_blank" style="color: #0D4690; text-decoration: none;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#25D366">
                                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.465 3.488"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">
                                                <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                                    {{ $kontak->email }}
                                                    <a href="mailto:{{ $kontak->email }}" style="color: #0D4690; text-decoration: none;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" fill="#0D4690"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">
                                                <span style="display: inline-block; padding: 4px 12px; border-radius: 8px; 
                                                    {{ $kontak->status_aktif ? 'background-color: #DFF2E3; color: #28a745;' : 'background-color: #FAE1E3; color: #dc3545;' }}">
                                                    {{ $kontak->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">
                                                <span style="display: inline-block; padding: 4px 12px; border-radius: 8px; 
                                                    {{ $kontak->status == 'Sudah Join Grup' ? 'background-color: #DFF2E3; color: #28a745;' : 'background-color: #E2F0FD; color: #0D6EFD;' }}">
                                                    {{ $kontak->status }}
                                                </span>
                                            </td>
                                            <td style="padding: 12px; text-align: center; font-size: 14px; font-weight: 600;">
                                                <button onclick="showEditModal({{ $kontak }})" style="background-color: #0D4690; color: white; padding: 6px 12px; border: none; border-radius: 6px; font-size: 12px; cursor: pointer;">Edit</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kontak -->
    <div id="modalTambahKontak" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1050; justify-content: center; align-items: center;">
        <div style="background: white; padding: 24px; border-radius: 12px; width: 500px; max-width: 90%; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); max-height: 90vh; overflow-y: auto;">
            <h3 style="font-size: 20px; font-weight: 600; color: #1F1F1F; margin: 0 0 20px 0; text-align: center;">Tambah Kontak</h3>
            
            <form action="{{ route('kontak.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_grup_koordinasis" value="{{ $grupKoordinasi->id }}">

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Nama Kontak:</label>
                    <input type="text" name="nama_kontak" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Jabatan:</label>
                    <input type="text" name="jabatan" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">No HP:</label>
                    <input type="text" name="no_hp" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Email:</label>
                    <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Status Aktif:</label>
                    <select name="status_aktif" style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Status:</label>
                    <select name="status" style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                        <option value="Sudah Join Grup">Sudah Join Grup</option>
                        <option value="Belum Join Grup">Belum Join Grup</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button type="button" onclick="closeTambahModal()" style="background: #6c757d; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; min-width: 100px;">Batal</button>
                    <button type="submit" style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; min-width: 100px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kontak -->
    <div id="modalEditKontak" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1050; justify-content: center; align-items: center;">
        <div style="background: white; padding: 24px; border-radius: 12px; width: 500px; max-width: 90%; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); max-height: 90vh; overflow-y: auto;">
            <h3 style="font-size: 20px; font-weight: 600; color: #1F1F1F; margin: 0 0 20px 0; text-align: center;">Edit Kontak</h3>
            
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="editId" name="id">

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Nama Kontak:</label>
                    <input type="text" id="editNama" name="nama_kontak" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Jabatan:</label>
                    <input type="text" id="editJabatan" name="jabatan" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">No HP:</label>
                    <input type="text" id="editNoHp" name="no_hp" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Email:</label>
                    <input type="email" id="editEmail" name="email" required style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Status Aktif:</label>
                    <select id="editStatusAktif" name="status_aktif" style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-size: 14px; font-weight: 600; color: #1F1F1F; margin-bottom: 6px; display: block;">Status:</label>
                    <select id="editStatus" name="status" style="width: 100%; padding: 10px; border: 1px solid #BFBFBF; border-radius: 6px; font-size: 14px;">
                        <option value="Sudah Join Grup">Sudah Join Grup</option>
                        <option value="Belum Join Grup">Belum Join Grup</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; justify-content: center; margin-bottom: 16px;">
                    <button type="button" onclick="closeEditModal()" style="background: #6c757d; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; min-width: 100px;">Batal</button>
                    <button type="submit" style="background: #0D4690; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; min-width: 100px;">Simpan</button>
                </div>
            </form>
            
            <!-- Delete Button -->
            <div style="text-align: center; border-top: 1px solid #BFBFBF; padding-top: 16px;">
                <button type="button" onclick="showDeleteConfirm()" style="background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer;">Hapus Kontak</button>
            </div>
        </div>
    </div>

   <!-- Modal Edit Grup Koordinasi -->
    <div id="modalEditGrupKoordinasi" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; backdrop-filter: blur(1px); opacity:0; transition:opacity 0.3s ease;">
        <div style="position: relative; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 1116px; height: 826px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.15); display: flex; flex-direction: column;">
                {{-- Header Modal --}}
                <div style="padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; background: #ffffff; border-radius: 12px 12px 0 0; flex-shrink: 0;">
                    <h2 style="margin: 0; font-size: 22px; font-weight: 600; color: #212529;">
                        Edit Grup Koordinasi
                    </h2>
                    <button style="background: none; border: none; cursor: pointer; padding: 4px; line-height: 1; border-radius: 20px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;" onclick="closeModalEditGrupKoordinasi()" onmouseover="this.style.backgroundColor='#f5f5f5'" onmouseout="this.style.backgroundColor='transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20.781 3.21936C20.8508 3.28903 20.9063 3.3718 20.9441 3.46291C20.9819 3.55403 21.0013 3.65171 21.0013 3.75036C21.0013 3.84902 20.9819 3.9467 20.9441 4.03781C20.9063 4.12893 20.8508 4.2117 20.781 4.28136L4.281 20.7814C4.14017 20.9222 3.94916 21.0013 3.75 21.0013C3.55083 21.0013 3.35983 20.9222 3.219 20.7814C3.07817 20.6405 2.99905 20.4495 2.99905 20.2504C2.99905 20.0512 3.07817 19.8602 3.219 19.7194L19.719 3.21936C19.7887 3.14952 19.8714 3.09411 19.9625 3.0563C20.0537 3.01849 20.1513 2.99902 20.25 2.99902C20.3486 2.99902 20.4463 3.01849 20.5374 3.0563C20.6286 3.09411 20.7113 3.14952 20.781 3.21936Z" fill="#212529"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.219 3.21936C3.14915 3.28903 3.09374 3.3718 3.05593 3.46291C3.01812 3.55403 2.99866 3.65171 2.99866 3.75036C2.99866 3.84902 3.01812 3.9467 3.05593 4.03781C3.09374 4.12893 3.14915 4.2117 3.219 4.28136L19.719 20.7814C19.8598 20.9222 20.0508 21.0013 20.25 21.0013C20.4492 21.0013 20.6402 20.9222 20.781 20.7814C20.9218 20.6405 21.0009 20.4495 21.0009 20.2504C21.0009 20.0512 20.9218 19.8602 20.781 19.7194L4.281 3.21936C4.21133 3.14952 4.12857 3.09411 4.03745 3.0563C3.94633 3.01849 3.84865 2.99902 3.75 2.99902C3.65135 2.99902 3.55367 3.01849 3.46255 3.0563C3.37143 3.09411 3.28867 3.14952 3.219 3.21936Z" fill="#212529"/>
                        </svg>
                    </button>
                </div>
                {{-- Content Modal --}}
                <div style="padding: 32px; flex: 1; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #B8B8B8 #f1f1f1;">
                    @include('po.grupkoordinasi.edit', [
                        'grupKoordinasi' => $grupKoordinasi,
                        'risetPotensials' => $risetPotensials
                    ])
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTambahModal() {
        document.getElementById('modalTambahKontak').style.display = 'flex';
    }
    
    function closeTambahModal() {
        document.getElementById('modalTambahKontak').style.display = 'none';
    }

    function showEditModal(kontak) {
        document.getElementById('editId').value = kontak.id;
        document.getElementById('editNama').value = kontak.nama_kontak;
        document.getElementById('editJabatan').value = kontak.jabatan;
        document.getElementById('editNoHp').value = kontak.no_hp;
        document.getElementById('editEmail').value = kontak.email;
        document.getElementById('editStatusAktif').value = kontak.status_aktif;
        document.getElementById('editStatus').value = kontak.status;
        document.getElementById('editForm').action = '/po/grupkoordinasi/kontak/' + kontak.id;
        document.getElementById('modalEditKontak').style.display = 'flex';
        window.currentKontakId = kontak.id;
    }
    
    function closeEditModal() {
        document.getElementById('modalEditKontak').style.display = 'none';
    }
    
    function showDeleteConfirm() {
        if (confirm('Yakin ingin menghapus kontak ini? Tindakan ini tidak dapat dibatalkan.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/po/grupkoordinasi/kontak/' + window.currentKontakId;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Modal Edit Grup Koordinasi
    function showModalEditGrupKoordinasi() {
        const modal = document.getElementById('modalEditGrupKoordinasi');
        modal.style.display = 'block';
        setTimeout(() => { modal.style.opacity = '1'; }, 10);
        document.body.style.overflow = 'hidden';
    }
    function closeModalEditGrupKoordinasi() {
        const modal = document.getElementById('modalEditGrupKoordinasi');
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
    window.addEventListener('click', function(event) {
        const modalEdit = document.getElementById('modalEditGrupKoordinasi');
        if (event.target === modalEdit) {
            closeModalEditGrupKoordinasi();
        }
        const modalTambah = document.getElementById('modalTambahKontak');
        if (event.target === modalTambah) {
            closeTambahModal();
        }
        const modalEditKontak = document.getElementById('modalEditKontak');
        if (event.target === modalEditKontak) {
            closeEditModal();
        }
    });
    function confirmDeleteGrupKoordinasi() {
    if (confirm('Yakin ingin menghapus grup koordinasi ini? Tindakan ini tidak dapat dibatalkan.')) {
        document.getElementById('formDeleteGrupKoordinasi').submit();
    }
}
</script>
@endsection