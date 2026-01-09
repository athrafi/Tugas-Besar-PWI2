@extends('layouts.app')

@section('title', 'AI Voice Generator')
@section('subtitle', 'Ubah teks menjadi suara natural dengan teknologi Google AI.')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="card-body">
                
                <div class="text-center mb-5">
                    <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);">
                        <i class="fa-solid fa-wand-magic-sparkles text-white fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Mulai Buat Suara</h3>
                    <p class="text-muted">Ketik naskah di bawah, pilih bahasa, dan biarkan AI bekerja.</p>
                </div>

                <form id="formTTS" onsubmit="handleTTS(event)">
                    <input type="hidden" name="project_id" value="1">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-uppercase small text-muted">1. Naskah / Script</label>
                        <textarea name="text" class="form-control bg-light border-0 p-4" rows="5" placeholder="Halo, Rafi Selamat datang di Voxify..." required style="border-radius: 16px; font-size: 16px; line-height: 1.6;"></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-uppercase small text-muted">2. Bahasa / Aksen</label>
                            <select name="lang" class="form-select bg-light border-0 py-3 px-4" style="border-radius: 12px; cursor: pointer;">
                                <option value="id">🇮🇩 Indonesia (ID)</option>
                                <option value="en">🇺🇸 Inggris (EN)</option>
                                <option value="ja">🇯🇵 Jepang (JP)</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" id="btnTTS" class="btn btn-success w-100 py-3 fw-bold rounded-4 shadow-sm" style="background: #10b981;">
                                <i class="fa-solid fa-play me-2"></i> Generate Audio
                            </button>
                        </div>
                    </div>
                </form>

                <div id="resultArea" style="display: none;" class="mt-5">
                    <div class="alert alert-success border-0 text-center p-4 rounded-4" style="background: #d1fae5; color: #065f46;">
                        <h5 class="fw-bold">🎉 Berhasil!</h5>
                        <p class="mb-3">Audio kamu sudah siap.</p>
                        <audio id="audioPreview" controls class="w-100 mb-3"></audio>
                        <a href="/projects" class="btn btn-sm btn-outline-success rounded-pill px-4">Lihat di My Projects <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    async function handleTTS(event) {
        event.preventDefault();
        const btn = document.getElementById('btnTTS');
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Sedang Memproses...'; btn.disabled = true;

        try {
            const res = await fetch('/api/audio/tts', { method: 'POST', body: new FormData(event.target) });
            const data = await res.json();

            if(data.status === 'success') {
                const resultArea = document.getElementById('resultArea');
                const audioPlayer = document.getElementById('audioPreview');
                
                audioPlayer.src = window.location.origin + data.data.file_path;
                resultArea.style.display = 'block';
                audioPlayer.play();

                event.target.reset(); 
                // Scroll ke hasil
                resultArea.scrollIntoView({ behavior: 'smooth' });
            } else {
                alert('❌ Gagal: ' + data.message);
            }
        } catch(err) { alert('Error koneksi'); }

        btn.innerHTML = originalText; btn.disabled = false;
    }
</script>
@endsection