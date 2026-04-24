@extends('layouts.main')

@section('title', 'Detail Legalitas Atas Nama Instansi')

@section('content')
    <div style="max-width: 800px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">
        <h2 style="text-align: center; color: #333;">Detail Legalitas Spk/Tor Atas Nama Instansi</h2>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <p><strong>Jenis Legalitas:</strong> {{ $legalitas->jenis_legalitas }}</p>
                <p><strong>Jenis Instansi:</strong> {{ $legalitas->jenis_instansi }}</p>
                <p><strong>Nama Instansi:</strong> {{ $legalitas->nama_instansi }}</p>
                <p><strong>Divisi Instansi:</strong> {{ $legalitas->divisi_instansi }}</p>
                <p><strong>Program Kerjasama:</strong> {{ $legalitas->program_kerjasama }}</p>
            </div>
            
            <div>
                <p><strong>Status Spk/Tor:</strong> {{ $legalitas->status_spktor }}</p>
                <p><strong>Nomor Surat BCF:</strong> {{ $legalitas->nomor_surat_bcf ?? '-' }}</p>
                <p><strong>Nomor Surat Mitra:</strong> {{ $legalitas->nomor_surat_mitra }}</p>
                <p><strong>Tanggal TTD:</strong> {{ $legalitas->tanggal_ttd ? $legalitas->tanggal_ttd->format('d M Y') : '-' }}</p>
                <p><strong>Jangka Waktu:</strong> {{ $legalitas->jangka_waktu }} tahun</p>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <p><strong>Detail Kerjasama:</strong></p>
            <p style="white-space: pre-wrap;">{{ $legalitas->detail_kerjasama }}</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <p><strong>Jatuh Tempo:</strong> {{ $legalitas->jatuh_tempo ? $legalitas->jatuh_tempo->format('d M Y') : '-' }}</p>
                <p><strong>Pihak BCF:</strong> {{ $legalitas->nama_pihak_bcf }}</p>
            </div>
            
            <div>
                <p><strong>Pihak Mitra:</strong> {{ $legalitas->nama_pihak_mitra }}</p>
                <p><strong>Dokumen MoU:</strong> 
                    @if($legalitas->link_file_spktor)
                        <a href="{{ $legalitas->link_file_spktor }}" target="_blank" style="color: #007bff;">Lihat Dokumen</a>
                    @else
                        -
                    @endif
                </p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <a href="{{ route('legalitas_spktor.main') }}" 
                style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                Kembali
            </a>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('legalitas_spktor.edit_instansi', $legalitas->id) }}" 
                    style="background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                    Edit
                </a>
                <button onclick="showDeleteModal({{ $legalitas->id }})" class="btn btn-danger">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div id="modalHapusSpkTor" class="modal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); border-radius: 8px; width: 300px;">
        <h3 style="text-align: center;">Hapus SPK/TOR?</h3>
        <p style="text-align: center;">Apakah Anda yakin ingin menghapus SPK/TOR ini?</p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                <button type="button" onclick="document.getElementById('modalHapusSpkTor').style.display='none'" style="background: #6c757d; color: white; padding: 8px 12px;">Batal</button>
                <button type="submit" style="background: #dc3545; color: white; padding: 8px 12px;">Hapus</button>
            </div>
        </form>
    </div>

<script>
    function showDeleteModal(id) {
        if (confirm("Apakah Anda yakin ingin menghapus legalitas ini?")) {
            document.getElementById('deleteForm').action = '/po/legalitas-spktor/' + id;
            document.getElementById('deleteForm').submit();
        }
    }
</script>
@endsection
