<?php
namespace App\Http\Controllers;
use App\Models\{Booking, Package};
use App\Services\Sheets;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteController extends Controller {
    public function home() { return view('home', ['packages' => Package::all()]); }

    public function book(Request $r) {
        $data = $r->validate([
            'package_id' => 'required|exists:packages,id',
            'nama' => 'required|string|max:80',
            'telepon' => ['required', 'regex:/^[0-9+ \-]{8,20}$/'],
            'tanggal' => 'required|date|after:today',
            'peserta' => 'required|integer|min:1|max:100',
        ]);
        $harga = Package::findOrFail($data['package_id'])->harga;
        $b = Booking::create($data + [
            'kode' => 'ADSA-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
            'harga' => $harga, 'total' => $harga * $data['peserta'], 'status' => 'baru',
        ]);
        Sheets::sync($b);
        return back()->with('ok', "Booking {$b->kode} diterima. Admin akan menghubungi Anda.");
    }

    public function login(Request $r) {
        $pw = (string) config('adsa.password');
        if ($pw === '' || !hash_equals($pw, (string) $r->input('password')))
            return back()->withErrors('Password salah.');
        $r->session()->regenerate();
        $r->session()->put('admin', true);
        return redirect('/admin');
    }
    public function logout(Request $r) { $r->session()->invalidate(); return redirect('/'); }

    public function admin() {
        return view('admin', ['bookings' => Booking::with('package')->latest()->paginate(20), 'packages' => Package::all()]);
    }
    public function update(Request $r, Booking $booking) {
        $booking->update($r->validate([
            'status' => 'required|in:baru,konfirmasi,lunas,batal',
            'dibayar' => "required|integer|min:0|max:{$booking->total}",
        ]));
        Sheets::sync($booking);
        return back()->with('ok', $booking->tersinkron ? 'Tersimpan dan masuk spreadsheet.' : 'Tersimpan, tapi spreadsheet belum tersambung.');
    }
    public function savePackage(Request $r, ?Package $package = null) {
        $data = $r->validate(['nama' => 'required', 'durasi' => 'required', 'harga' => 'required|integer|min:0', 'deskripsi' => 'required']);
        $package ? $package->update($data) : Package::create($data);
        return back()->with('ok', 'Paket tersimpan.');
    }
    public function invoice(Booking $booking) { return view('invoice', ['b' => $booking]); }
}
