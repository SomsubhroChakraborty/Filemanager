<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage; 

class FileController extends Controller
{
    // Show all files
    public function index(Request $request)
    {
       $path = $request->get('path', '/');

    $files = File::where('user_id', Auth::id())
        ->where('path', $path)
        ->get();

    return Inertia::render('Files/Index', [
        'files' => $files,
        'currentPath' => $path
    ]); 
    }

    // Store new file/folder
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'path' => 'required',
        'type' => 'required|in:file,folder',
        'file' => 'nullable|file'
    ]);

    $filePath = null;

    // store file if exists
    if ($request->type === 'file' && $request->hasFile('file')) {
        $filePath = $request->file('file')->store(
            trim($validated['path'], '/'),
            'public'
        );
    }

    File::create([
        'name' => $validated['name'],
        'path' => $validated['path'],
        'type' => $validated['type'],
        'user_id' => Auth::id(),
        // optional but IMPORTANT
        'file_path' => $filePath
    ]);

    return redirect()->back();
}

    // Show single file (optional page)
    public function show($id)
    {
        $file = File::where('user_id', Auth::id())->findOrFail($id);

        return Inertia::render('Files/Show', [
            'file' => $file
        ]);
    }

    // Update file/folder
    public function update(Request $request, $id)
    {
        $file = File::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'path' => 'required',
            'type' => 'required|in:file,folder',
        ]);

        $file->update($validated);

        return redirect()->back();
    }

    // Delete file/folder
    public function destroy($id)
    {
         $file = File::where('user_id', Auth::id())->findOrFail($id);

    if ($file->file_path) {
        Storage::disk('public')->delete($file->file_path);
    }

    $file->delete();

    return redirect()->back();
    }
}