@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-5 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Audio</small>
                    <h2 class="fw-bold m-0" id="totalCount">0</h2>
                </div>
                <i class="fa-solid fa-music text-primary fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-5 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Project Aktif</small>
                    <h2 class="fw-bold m-0">1</h2>
                </div>
                <i class="fa-solid fa-folder-open text-success fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom p-3 border-start border-5 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Status Server</small>
                    <h5 class="fw-bold m-0 text-success">Online 🟢</h5>
                </div>
                <i class="fa-solid fa-server text-warning fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header bg-white border-0 pt-3">
                <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab"><i class="fa-solid fa-upload"></i> Upload</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tts-tab" data-bs-toggle="tab" data-bs-target="#tts" type="button" role="tab"><i class="fa-solid fa-robot"></i> TTS Robot</button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="myTabContent">
                    
                    <div class="tab-pane fade show active" id="upload" role="tabpanel">
                        <form id="formUpload" onsubmit="handleUpload(event)">
                            <input type="hidden" name="project_id" value="1">
                            <div class="mb-3">
                                <label class="form-label">Nama Audio</label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Dubbing Scene 1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File MP3</label>
                                <input type="file" name="audio_file" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Sekarang</button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tts" role="tabpanel">
                        <form id="formTTS" onsubmit="handleTTS(event)">
                            <input type="hidden" name="project_id" value="1">
                            <div class="mb-3">
                                <label class="form-label">Teks Script</label>
                                <textarea name="text" class="form-control" rows="4" placeholder="Ketik teks yang mau dibaca robot..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bahasa</label>
                                <select name="lang" class="form-select">
                                    <option value="id">Indonesia (ID)</option>
                                    <option value="en">Inggris (EN)</option>
                                    <option value="ja">Jepang (JP)</option>
                                </select>
                            </div>
                            <button type="submit" id="btnTTS" class="btn btn-success w-100"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate Suara</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom h-100">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold">📂 Library Audio</h5>
                <button onclick="loadAudios()" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate"></i> Refresh</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nama Audio</th>
                                <th>Player</th>
                                <th>Dibuat</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="audioList">
                            <tr><td colspan="4" class="text-center py-4">Loading data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. FUNGSI LOAD DATA
    async function loadAudios() {
        const listBody = document.getElementById('audioList');
        try {
            const response = await fetch('/api/projects/1');
            const result = await response.json();
            
            if(result.status === 'success') {
                const audios = result.data.audios;
                document.getElementById('totalCount').innerText = audios.length; // Update angka statistik

                if(audios.length === 0) {
                    listBody.innerHTML = '<tr><td colspan="4" class="text-center py-5 text-muted">Belum ada audio. Coba upload atau generate!</td></tr>';
                    return;
                }

                let html = '';
                // Urutkan dari yang terbaru (ID terbesar di atas)
                audios.sort((a, b) => b.id - a.id).forEach(audio => {
                    const fileUrl = window.location.origin + audio.file_path;
                    html += `
                        <tr>
                            <td class="ps-4 fw-bold text-dark">${audio.name}</td>
                            <td>
                                <audio controls style="height: 30px; width: 200px;">
                                    <source src="${fileUrl}" type="audio/mpeg">
                                </audio>
                            </td>
                            <td><small class="text-muted">${new Date(audio.created_at).toLocaleDateString()}</small></td>
                            <td class="text-end pe-4">
                                <a href="${fileUrl}" download class="btn btn-sm btn-primary me-1" target="_blank" title="Download">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                                <button onclick="deleteAudio(${audio.id})" class="btn btn-sm btn-light text-danger border" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                listBody.innerHTML = html;
            }
        } catch (error) {
            console.error(error);
            listBody.innerHTML = '<tr><td colspan="4" class="text-center text-danger">Gagal koneksi ke server.</td></tr>';
        }
    }

    // 2. FUNGSI HANDLE UPLOAD
    async function handleUpload(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        // Kasih efek loading di tombol
        const btn = e.target.querySelector('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Uploading...';
        btn.disabled = true;

        try {
            const res = await fetch('/api/audio/upload', { method: 'POST', body: formData });
            const data = await res.json();
            
            if(data.status === 'success') {
                alert('✅ Upload Berhasil!');
                e.target.reset(); // Kosongkan form
                loadAudios(); // Refresh tabel
            } else {
                alert('❌ Gagal: ' + JSON.stringify(data));
            }
        } catch(err) { alert('Error koneksi'); }
        
        btn.innerHTML = originalText;
        btn.disabled = false;
    }

    // 3. FUNGSI HANDLE TTS ROBOT
    async function handleTTS(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        const btn = document.getElementById('btnTTS');
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Robot Sedang Berpikir...';
        btn.disabled = true;

        try {
            // Kita pakai form-data biasa, fetch API akan otomatis atur header
            const res = await fetch('/api/audio/tts', { method: 'POST', body: formData });
            const data = await res.json();

            if(data.status === 'success') {
                alert('✅ Suara Berhasil Dibuat!');
                e.target.reset();
                loadAudios();
            } else {
                alert('❌ Gagal: ' + data.message);
            }
        } catch(err) { alert('Error koneksi'); }

        btn.innerHTML = originalText;
        btn.disabled = false;
    }

    // 4. FUNGSI HAPUS
    async function deleteAudio(id) {
        if(!confirm('Yakin mau hapus?')) return;
        await fetch(`/api/audio/${id}`, { method: 'DELETE' });
        loadAudios();
    }

    // Jalanin pas awal buka
    loadAudios();
</script>

@endsection