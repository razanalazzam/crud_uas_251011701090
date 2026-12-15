<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DessertController extends Controller
{
    public function index(): View
    {
        $desserts = Dessert::latest('id_dessert')->get();
        return view('admin.desserts.index', compact('desserts'));
    }

    public function create(): View
    {
        return view('admin.desserts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dessert' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:Kue,Es,Puding,Gorengan'],
            'harga' => ['required', 'integer', 'min:1000'],
            'komposisi' => ['required', 'string'],
            'asal_daerah' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori harus Kue, Es, Puding, atau Gorengan.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'komposisi.required' => 'Komposisi wajib diisi.',
            'gambar.required' => 'Foto dessert wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug($validated['nama_dessert']) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/desserts'), $filename);
            $validated['gambar'] = $filename;
        }

        Dessert::create($validated);

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Menu dessert baru berhasil ditambahkan.');
    }

    public function show(Dessert $dessert): View
    {
        $komposisiTags = array_values(array_filter(array_map('trim', explode(',', $dessert->komposisi))));
        return view('admin.desserts.show', compact('dessert', 'komposisiTags'));
    }

    public function edit(Dessert $dessert): View
    {
        return view('admin.desserts.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dessert' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:Kue,Es,Puding,Gorengan'],
            'harga' => ['required', 'integer', 'min:1000'],
            'komposisi' => ['required', 'string'],
            'asal_daerah' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori harus Kue, Es, Puding, atau Gorengan.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'komposisi.required' => 'Komposisi wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($dessert->gambar && file_exists(public_path('uploads/desserts/' . $dessert->gambar))) {
                @unlink(public_path('uploads/desserts/' . $dessert->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug($validated['nama_dessert']) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/desserts'), $filename);
            $validated['gambar'] = $filename;
        } else {
            unset($validated['gambar']);
        }

        $dessert->update($validated);

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Data dessert berhasil diperbarui.');
    }

    public function destroy(Dessert $dessert): RedirectResponse
    {
        if ($dessert->gambar && file_exists(public_path('uploads/desserts/' . $dessert->gambar))) {
            @unlink(public_path('uploads/desserts/' . $dessert->gambar));
        }

        $dessert->delete();

        return redirect()
            ->route('desserts.index')
            ->with('success', 'Menu dessert berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $desserts = Dessert::orderBy('kategori')->orderBy('nama_dessert')->get();
        $pdf = Pdf::loadView('admin.desserts.pdf', compact('desserts'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-menu-dessert-kelanacafe.pdf');
    }
}