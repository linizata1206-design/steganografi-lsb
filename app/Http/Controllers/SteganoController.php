<?php

namespace App\Http\Controllers;

use App\Services\LsbService;
use Illuminate\Http\Request;
use RuntimeException;

class SteganoController extends Controller
{
    public function __construct(private LsbService $lsb)
    {
    }

    public function index()
    {
        return view('stegano');
    }

    public function embed(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:png,jpg,jpeg,bmp|max:5120',
            'pesan'  => 'required|string|max:500',
        ]);

        $output = storage_path('app/stego_' . uniqid() . '.png');

        try {
            $this->lsb->embed(
                $request->file('gambar')->getRealPath(),
                $request->input('pesan'),
                $output
            );
        } catch (RuntimeException $e) {
            return back()->withErrors(['embed' => $e->getMessage()])->withInput();
        }

        return response()->download($output, 'stego.png')->deleteFileAfterSend(true);
    }

    public function extract(Request $request)
    {
        $request->validate([
            'gambar_stego' => 'required|image|mimes:png,bmp|max:5120',
        ]);

        try {
            $pesan = $this->lsb->extract($request->file('gambar_stego')->getRealPath());
        } catch (RuntimeException $e) {
            return back()->withErrors(['extract' => $e->getMessage()]);
        }

        return back()->with('pesan', $pesan);
    }
}