<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Services\Sheet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function home() { return view('home', ['packages' => Package::all()]); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+ ]{9,16}$/'],
            'package' => ['required', Rule::exists('packages', 'id')],
            'travel_date' => 'required|date|after:today',
            'qty' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string|max:500',
        ]);
        $p = Package::findOrFail($d['package']);
        $b = Booking::create(array_merge($d, [
            'code' => 'ADSA-'.date('ymd').'-'.Str::upper(Str::random(5)),
            'package' => $p['name'], 'unit' => $p['unit'], 'price' => $p['price'],
        ]));
        Sheet::push($b);
        $msg = "Halo Adsa Trans Wisata, saya sudah booking.\nKode: {$b->code}\nNama: {$b->name}\n"
            ."Paket: {$b->package}\nTanggal: {$b->travel_date->format('d/m/Y')}\nJumlah: {$b->qty} {$b->unit}\n"
            .'Total: Rp'.number_format($b->total, 0, ',', '.')."\nMohon info pembayarannya.";
        return redirect()->away('https://wa.me/'.config('adsa.wa').'?text='.rawurlencode($msg));
    }

    public function send(Booking $booking)
    {
        $phone = preg_replace('/^0/', '62', preg_replace('/\D/', '', $booking->phone));
        $link = URL::signedRoute('invoice', ['booking' => $booking]);
        $msg = "Halo {$booking->name}, berikut invoice {$booking->code} dari Adsa Trans Wisata:\n{$link}";
        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($msg));
    }

    public function index(Request $r)
    {
        $q = Booking::latest()->when($r->q, fn ($x, $s) => $x->where(fn ($w) => $w
            ->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%")));
        return view('admin', ['bookings' => $q->paginate(20)->withQueryString()]);
    }

    public function update(Request $r, Booking $booking)
    {
        $booking->update($r->validate([
            'status' => 'required|in:baru,dikonfirmasi,lunas,selesai,batal',
            'price' => 'required|integer|min:0',
            'paid' => 'required|integer|min:0',
        ]));
        $ok = Sheet::push($booking);
        return back()->with('ok', "{$booking->code} disimpan.".($ok ? ' Spreadsheet diperbarui.' : ' Spreadsheet belum tersambung.'));
    }

    public function invoice(Booking $booking) { return view('invoice', ['b' => $booking]); }
}
