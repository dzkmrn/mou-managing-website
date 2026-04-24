<div class="row">
    <!-- Detail Instansi -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Detail Instansi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Jenis Instansi</label>
                            <input type="text" id="jenis_instansi" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Program LSD</label>
                            <input type="text" id="program_lsd" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Region</label>
                            <input type="text" id="region" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Status Kontrak</label>
                            <input type="text" id="status_kontrak" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Cluster</label>
                            <input type="text" id="cluster" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Sub Cluster</label>
                            <input type="text" id="sub_cluster" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Peran</label>
                            <input type="text" id="peran" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Wilayah Jangkauan</label>
                            <input type="text" id="wilayah_jangkauan" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profil</label>
                            <textarea id="profil" class="form-control" rows="3" readonly></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kebutuhan</label>
                            <textarea id="kebutuhan" class="form-control" rows="3" readonly></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kontak -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Kontak Instansi</h5>
                    <button type="button" id="tambahKontak" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Tambah Kontak
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="kontakContainer">
                    <!-- Kontak akan diisi otomatis -->
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Kolaborasi -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Detail Kolaborasi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>LSD Kolaborasi <span class="text-danger">*</span></label>
                            <input type="text" name="lsd_kolaborasi" 
                                value="{{ old('lsd_kolaborasi') }}"
                                class="form-control" required
                                placeholder="Contoh: LEAD-CLP-HOL">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Detail Rencana Kolaborasi <span class="text-danger">*</span></label>
                            <textarea name="detail_rencana_kolaborasi" 
                                class="form-control" rows="3" required
                                placeholder="Deskripsikan rencana kolaborasi secara detail">{{ old('detail_rencana_kolaborasi') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analisis SWOT -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Analisis SWOT</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Strength (Kekuatan) <span class="text-danger">*</span></label>
                            <textarea name="analisis[strength]" 
                                class="form-control" rows="3" required>{{ old('analisis.strength') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Weakness (Kelemahan) <span class="text-danger">*</span></label>
                            <textarea name="analisis[weakness]" 
                                class="form-control" rows="3" required>{{ old('analisis.weakness') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Opportunities (Peluang) <span class="text-danger">*</span></label>
                            <textarea name="analisis[opportunities]" 
                                class="form-control" rows="3" required>{{ old('analisis.opportunities') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Challenges (Tantangan) <span class="text-danger">*</span></label>
                            <textarea name="analisis[challenges]" 
                                class="form-control" rows="3" required>{{ old('analisis.challenges') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>