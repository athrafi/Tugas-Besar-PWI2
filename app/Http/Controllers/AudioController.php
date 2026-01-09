<?php

namespace App\Http\Controllers;

use App\Models\Audio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    // Fungsi untuk Simpan Audio (Upload)
    public function store(Request $request)
    {
        // 1. Cek validasi: Wajib ada file audio & ID Project
        $request->validate([
            'audio_file' => 'required|file|mimes:mp3,wav,ogg,weba|max:10240', // Max 10MB
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string'
        ]);

        try {
            // 2. Ambil file dari upload
            $file = $request->file('audio_file');
            
            // 3. Bikin nama file unik (biar gak bentrok)
            // Contoh hasil: 170988_rekaman-suara.wav
            $filename = time() . '_' . str_replace(' ', '-', $request->name) . '.' . $file->getClientOriginalExtension();

            // 4. Simpan file ke folder: storage/app/public/audios
            $path = $file->storeAs('audios', $filename, 'public');

            // 5. Simpan data ke Database
            $audio = Audio::create([
                'project_id' => $request->project_id,
                'name' => $request->name,
                'file_path' => '/storage/' . $path, // Path untuk diakses browser
                'mime_type' => $file->getClientMimeType(),
                'duration' => '00:00' // Nanti kita update ini pas fitur FFmpeg
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Audio berhasil diupload!',
                'data' => $audio
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal upload: ' . $e->getMessage()
            ], 500);
        }
    }

    // Fungsi Hapus Audio
    public function destroy($id)
    {
        $audio = Audio::find($id);
        
        if (!$audio) return response()->json(['message' => 'Audio not found'], 404);

        // Hapus file fisik di folder
        // Kita perlu ubah path '/storage/audios/...' jadi 'audios/...' untuk fungsi delete
        $realPath = str_replace('/storage/', '', $audio->file_path);
        Storage::disk('public')->delete($realPath);

        // Hapus data di database
        $audio->delete();

        return response()->json(['status' => 'success', 'message' => 'Audio dihapus']);
    }

    // --- FUNGSI GENERATE SUARA (TTS) ---
    public function generateTTS(Request $request)
    {
        // --- TAMBAHAN BARU: Set batas waktu jadi 300 detik (5 menit) ---
        set_time_limit(300);

        // 1. Validasi Input
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'text'       => 'required|string|max:200', // Jangan panjang-panjang dulu
            'lang'       => 'required|string|in:id,en,ja', // Pilihan bahasa (Indo, Inggris, Jepang)
        ]);

        try {
            // 2. Siapkan Teks & URL Google Translate
            $text = urlencode($request->text); // Ubah spasi jadi %20
            $lang = $request->lang;
            
            // Ini URL "rahasia" Google Translate buat ambil suara
            $googleUrl = "https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&q={$text}&tl={$lang}";

            // 3. Download Suaranya
            $audioContent = file_get_contents($googleUrl);

            if ($audioContent === false) {
                return response()->json(['status' => 'error', 'message' => 'Gagal mengambil suara dari Google'], 500);
            }

            // 4. Simpan File ke Folder
            $filename = 'tts_' . time() . '.mp3';
            // Kita pakai Storage Facade biar rapi
            // Pastikan di atas file sudah ada: use Illuminate\Support\Facades\Storage;
            Storage::disk('public')->put('audios/' . $filename, $audioContent);

            // 5. Simpan Data ke Database
            $audio = Audio::create([
                'project_id' => $request->project_id,
                'name'       => substr($request->text, 0, 20) . '...', // Nama file diambil dari potongan teks
                'file_path'  => '/storage/audios/' . $filename,
                'mime_type'  => 'audio/mpeg',
                'duration'   => '00:00'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil convert Teks ke Suara!',
                'data' => $audio
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error TTS: ' . $e->getMessage()
            ], 500);
        }
    }
}