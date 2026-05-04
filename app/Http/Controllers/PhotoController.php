<?php

namespace App\Http\Controllers;

use App\Models\Installation;
use App\Models\InstallationPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $installations = Installation::latest()->limit(50)->get();
        $selectedId = (int) $request->query('installation_id', 0);
        $selected = $selectedId ? Installation::with('photos')->find($selectedId) : $installations->first();

        if ($selected) {
            $selected->load('photos');
        }

        return view('upload', [
            'installations' => $installations,
            'selected' => $selected,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'installation_id' => ['required', 'integer', 'exists:installations,id'],
            'photos' => ['required'],
            'photos.*' => ['file', 'image', 'max:5120'],
        ]);

        $installation = Installation::findOrFail((int) $data['installation_id']);

        /** @var \Illuminate\Http\UploadedFile[] $files */
        $files = $request->file('photos', []);

        foreach ($files as $file) {
            $path = $file->store("installations/{$installation->id}", 'public');

            InstallationPhoto::create([
                'installation_id' => $installation->id,
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ]);
        }

        $count = is_array($files) ? count($files) : 0;
        $msg = $count > 1 ? "Berhasil upload {$count} foto dokumentasi." : 'Berhasil upload foto dokumentasi.';

        return redirect()->route('instalasi.show', $installation)->with('success', $msg);
    }

    public function destroy(InstallationPhoto $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $installationId = $photo->installation_id;
        $photo->delete();

        return redirect()->route('upload', ['installation_id' => $installationId]);
    }
}

