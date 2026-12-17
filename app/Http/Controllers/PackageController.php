<?php
namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    private const IMG = 'image|mimes:jpg,jpeg,png,webp|max:2048';

    public function index() { return view('packages', ['packages' => Package::orderBy('name')->get()]); }

    public function save(Request $r, ?Package $package = null)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'unit' => 'required|in:orang,hari',
            'units' => 'nullable|integer|min:1|max:50',
            'photo' => 'nullable|'.self::IMG,
        ]);
        unset($d['photo']);
        if ($f = $r->file('photo')) {
            $name = $f->hashName();
            $f->move(public_path('uploads'), $name);
            $d['photo'] = $name;
        }
        $package ? $package->update($d) : Package::create($d);
        return back()->with('ok', 'Paket disimpan.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return back()->with('ok', 'Paket dihapus.');
    }

    public function logo(Request $r)
    {
        $d = $r->validate(['slot' => 'required|in:logo,hero,tentang', 'logo' => 'required|'.self::IMG]);
        $f = $d['logo'];
        foreach (glob(public_path("uploads/{$d['slot']}.*")) as $old) unlink($old);
        $f->move(public_path('uploads'), $d['slot'].'.'.$f->extension());
        return back()->with('ok', 'Gambar diganti.');
    }
}
