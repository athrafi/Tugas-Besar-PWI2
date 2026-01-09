@extends('layouts.app')

@section('title', 'My Projects')
@section('subtitle', 'Kelola semua file audio dan rekaman Anda di sini.')

@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4 text-center">
                <div class="mb-4">
                    <div style="width: 80px; height: 80px; background: #eff6ff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-cloud-arrow-up text-primary fa-2x"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-3">Upload Audio Baru</h5>
                <p class="text-muted mb-4 small">Mendukung format MP3, WAV. Maksimal ukuran file 10MB.</p>
                
                <form id="formUpload" onsubmit="handleUpload(event)" class="text-start">
                    <input type="hidden" name="project_id" value="1">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama File</label>
                        <input type="text" name="name" class="form-control bg-light border-0 py-3 px-3" placeholder="Contoh: Dubbing Scene 1" required style="border-radius: 12px;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">File Audio</label>
                        <input type="file" name="audio_file" class="form-control bg-light border-0" required style="border-radius: 12px;">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-4">
                        <i class="fa-solid fa-paper-plane me-2"></i> Upload Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0 text-dark"><i class="fa-solid fa-list me-2"></i> File Library</h6>
                <button onclick="loadAudios()" class="btn btn-sm btn-light text-primary fw-bold"><i class="fa-solid fa-rotate"></i> Refresh</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Detail Audio</th>
                            <th>Preview Player</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="audioList">
                        <tr><td colspan="3" class="text-center py-5 text-muted">Loading data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    async function loadAudios() {
        const listBody = document.getElementById('audioList');
        try {
            const response = await fetch('/api/projects/1');
            const result = await response.json();
            
            if(result.status === 'success') {
                const audios = result.data.audios;
                if(audios.length === 0) {
                    listBody.innerHTML = '<tr><td colspan="3" class="text-center py-5 text-muted"><img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" width="150"><br>Belum ada audio. Yuk upload!</td></tr>';
                    return;
                }
                let html = '';
                audios.sort((a, b) => b.id - a.id).forEach(audio => {
                    const fileUrl = window.location.origin + audio.file_path;
                    html += `
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded p-2 me-3"><i class="fa-solid fa-music text-primary"></i></div>
                                    <div>
                                        <div class="fw-bold text-dark">${audio.name}</div>
                                        <div class="text-muted" style="font-size: 11px;">${new Date(audio.created_at).toLocaleDateString()}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <audio controls style="height: 35px; width: 100%; border-radius: 20px; background: #f1f5f9;">
                                    <source src="${fileUrl}" type="audio/mpeg">
                                </audio>
                            </td>
                            <td class="text-end">
                                <a href="${fileUrl}" download class="btn btn-light btn-sm text-primary rounded-circle" style="width: 35px; height: 35px;"><i class="fa-solid fa-download"></i></a>
                                <button onclick="deleteAudio(${audio.id})" class="btn btn-light btn-sm text-danger rounded-circle" style="width: 35px; height: 35px;"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                listBody.innerHTML = html;
            }
        } catch (error) { listBody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Error Server.</td></tr>'; }
    }

    async function handleUpload(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button');
        btn.innerHTML = '⏳ Uploading...'; btn.disabled = true;
        try {
            const res = await fetch('/api/audio/upload', { method: 'POST', body: new FormData(e.target) });
            const data = await res.json();
            if(data.status === 'success') { alert('✅ Upload Sukses!'); e.target.reset(); loadAudios(); } 
            else { alert('❌ Gagal: ' + JSON.stringify(data)); }
        } catch(err) { alert('Error koneksi'); }
        btn.innerHTML = '<i class="fa-solid fa-paper-plane me-2"></i> Upload Sekarang'; btn.disabled = false;
    }

    async function deleteAudio(id) {
        if(confirm('Hapus file ini?')) { await fetch(`/api/audio/${id}`, { method: 'DELETE' }); loadAudios(); }
    }

    loadAudios();
</script>
@endsection