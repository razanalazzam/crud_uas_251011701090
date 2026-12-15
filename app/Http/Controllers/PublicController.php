<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $featured = Dessert::latest('id_dessert')->take(4)->get();
        return view('public.home', compact('featured'));
    }

    public function menu(Request $request): View
    {
        $kategori = $request->query('kategori');
        $daftarKategori = ['Kue', 'Es', 'Puding', 'Gorengan'];

        $query = Dessert::query()->latest('id_dessert');

        if ($kategori && in_array($kategori, $daftarKategori, true)) {
            $query->where('kategori', $kategori);
        }

        $desserts = $query->get();

        return view('public.menu', compact('desserts', 'kategori', 'daftarKategori'));
    }

    public function detail(Dessert $dessert): View
    {
        $komposisiTags = array_values(array_filter(array_map('trim', explode(',', $dessert->komposisi))));
        $rekomendasi = Dessert::where('id_dessert', '!=', $dessert->id_dessert)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('public.detail', compact('dessert', 'komposisiTags', 'rekomendasi'));
    }
}