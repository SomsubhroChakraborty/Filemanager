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
        'currentPath' => $path,

    ]); 
    }

    // Store new file/folder
public function store(Request $request)
{
    $validated = $request->validate([
        'path' => 'required',
        'type' => 'required|in:file,folder',
        'file' => 'required_if:type,file|array',
        'file.*' => 'file'
    ]);

    // 📁 Folder creation
    if ($request->type === 'folder') {
        File::create([
            'name' => $request->name,
            'path' => $request->path,
            'type' => 'folder',
            'user_id' => Auth::id(),
        ]);

        return back();
    }

    // 📄 Multiple file upload
    foreach ($request->file('file') as $uploadedFile) {
        $filePath = $uploadedFile->store(
            trim($request->path, '/'),
            'public'
        );

        File::create([
            'name' => $uploadedFile->getClientOriginalName(),
            'path' => $request->path,
            'type' => 'file',
            'user_id' => Auth::id(),
            'file_path' => $filePath
        ]);
    }

    return back();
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