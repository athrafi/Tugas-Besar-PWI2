<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voxify Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; padding: 20px; }
        .card { margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: none; }
        .audio-item { border-bottom: 1px solid #eee; padding: 10px 0; }
        .audio-item:last-child { border-bottom: none; }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <h1 class="text-center mb-4 fw-bold">🎙️ VOXIFY DASHBOARD</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="text-primary">📤 Upload MP3 Manual</h5>
                <form action="/api/audio/upload" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="project_id" value="1">
                    <div class="mb-2">
                        <label>Nama File:</label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Rekaman 1">
                    </div>
                    <div class="mb-2">
                        <label>File MP3:</label>
                        <input type="file" name="audio_file" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Upload File</button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3" style="background-color: #e8f5e9;">
                <h5 class="text-success">🤖 Robot Text-to-Speech</h5>
                <form action="/api/audio/tts" method="POST">
                    <input type="hidden" name="project_id" value="1">
                    <div class="mb-2">
                        <label>Masukkan Teks:</label>
                        <textarea name="text" class="form-control form-control-sm" rows="2" required placeholder="Halo, saya robot Voxify..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label>Bahasa:</label>
                        <select name="lang" class="form-control form-control-sm">
                            <option value="id">Indonesia</option>
                            <option value="en">Inggris</option>
                            <option value="ja">Jepang</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100">Generate Suara</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card p-4 mt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0">📂 Daftar Audio (Project ID: 1)</h4>
            <button onclick="loadAudios()" class="btn btn-outline-secondary btn-sm">🔄 Refresh List</button>
        </div>
        
        <div id="audioList">
            <p class="text-muted text-center">Sedang memuat data...</p>
        </div>
    </div>

</div>

<script>
    // Fungsi untuk mengambil data dari API Backend kamu
    async function loadAudios() {
        const listDiv = document.getElementById('audioList');
        listDiv.innerHTML = '<p class="text-center">Loading...</p>';

        try {
            // Kita tembak API GET Project Detail
            const response = await fetch('http://127.0.0.1:8000/api/projects/1');
            const result = await response.json();

            if(result.status === 'success') {
                const audios = result.data.audios; // Ambil array audios
                
                if(audios.length === 0) {
                    listDiv.innerHTML = '<p class="text-center text-muted">Belum ada audio. Upload dulu yuk!</p>';
                    return;
                }

                let html = '';
                // Looping data audio
                audios.forEach(audio => {
                    // Trik biar path storage bisa dibaca browser
                    // Backend ngasih: /storage/audios/namafile.mp3
                    // Kita harus pastikan URL-nya lengkap
                    const fileUrl = 'http://127.0.0.1:8000' + audio.file_path;

                    html += `
                        <div class="audio-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${audio.name}</strong><br>
                                <small class="text-muted">${audio.created_at}</small><br>
                                <audio controls class="mt-2" style="height: 30px;">
                                    <source src="${fileUrl}" type="audio/mpeg">
                                    Browser kamu gak support audio player.
                                </audio>
                            </div>
                            <div>
                                <button onclick="deleteAudio(${audio.id})" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                            </div>
                        </div>
                    `;
                });
                listDiv.innerHTML = html;
            } else {
                listDiv.innerHTML = '<p class="text-danger">Gagal mengambil data project.</p>';
            }
        } catch (error) {
            console.error(error);
            listDiv.innerHTML = '<p class="text-danger">Error koneksi ke server. Pastikan "php artisan serve" jalan.</p>';
        }
    }

    // Fungsi Hapus Audio
    async function deleteAudio(id) {
        if(!confirm('Yakin mau hapus audio ini?')) return;

        try {
            await fetch(`http://127.0.0.1:8000/api/audio/${id}`, { method: 'DELETE' });
            alert('Audio berhasil dihapus!');
            loadAudios(); // Refresh list otomatis
        } catch (error) {
            alert('Gagal menghapus audio.');
        }
    }

    // Load data otomatis pas halaman dibuka
    loadAudios();
</script>

</body>
</html>