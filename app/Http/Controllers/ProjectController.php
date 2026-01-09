<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // 1. Tampilkan semua project
    public function index()
    {
        $projects = Project::with('audios')->latest()->get();
        return response()->json([
            'status' => 'success',
            'data' => $projects
        ]);
    }

    // 2. Simpan project baru (INI YANG TADI HILANG)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id', 
        ]);

        // Simpan ke database
        $project = Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id, 
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Project berhasil dibuat!',
            'data' => $project
        ]);
    }
    
    // 3. Lihat detail satu project
    public function show($id)
    {
        $project = Project::with('audios')->find($id);
        
        if(!$project) {
            return response()->json(['status' => 'error', 'message' => 'Project tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $project
        ]);
    }
}