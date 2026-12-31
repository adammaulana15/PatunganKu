<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $back = redirect()->to(route('home').'#masukan');

        // Kolom jebakan: hanya robot yang mengisinya.
        if ($request->filled('website')) {
            return $back;
        }

        $data = validator($request->all(), [
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
            'category' => 'required|in:kritik,saran,pertanyaan',
            'message' => 'required|string|min:10|max:1000',
        ], [], ['message' => 'pesan', 'category' => 'jenis']);

        if ($data->fails()) {
            return $back->withErrors($data)->withInput();
        }

        DB::table('feedback')->insert($data->validated() + ['created_at' => now()]);

        return $back->with('success', 'Terima kasih, pesan Anda sudah terkirim.');
    }

    public function index(Request $request)
    {
        $category = $request->query('category');
        $items = DB::table('feedback')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('super.feedback', compact('items'));
    }

    public function read(int $id)
    {
        DB::table('feedback')->where('id', $id)->update(['read_at' => now()]);

        return back();
    }

    public function destroy(int $id)
    {
        DB::table('feedback')->where('id', $id)->delete();

        return back()->with('success', 'Pesan dihapus.');
    }
}
