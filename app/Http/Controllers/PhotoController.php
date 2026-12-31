<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Setiap pengguna hanya dapat melihat dan mengubah fotonya sendiri.
class PhotoController extends Controller
{
    public function edit()
    {
        return view('profile-photo');
    }

    public function show(Request $request)
    {
        $photo = DB::table('user_photos')->where('user_id', $request->user()->id)->first();
        abort_unless($photo, 404);

        return response(base64_decode($photo->content), 200, [
            'Content-Type' => $photo->mime,
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function update(Request $request)
    {
        $request->validate(['photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:1024']);
        $file = $request->file('photo');

        DB::table('user_photos')->updateOrInsert(
            ['user_id' => $request->user()->id],
            ['mime' => $file->getMimeType(), 'content' => base64_encode($file->get())],
        );
        $request->user()->forceFill(['photo_updated_at' => now()])->save();

        return back()->with('success', 'Foto profil diperbarui.');
    }

    public function destroy(Request $request)
    {
        DB::table('user_photos')->where('user_id', $request->user()->id)->delete();
        $request->user()->forceFill(['photo_updated_at' => null])->save();

        return back()->with('success', 'Foto profil dihapus.');
    }
}
