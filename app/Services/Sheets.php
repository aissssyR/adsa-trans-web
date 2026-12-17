<?php
namespace App\Services;
use App\Models\Booking;
use Illuminate\Support\Facades\Http;

class Sheets {
    public static function sync(Booking $b): void {
        $ok = false;
        if (config('adsa.sheet_url')) {
            try {
                $res = Http::timeout(10)->post(config('adsa.sheet_url'), [
                    'token' => config('adsa.sheet_token'),
                    'row' => [$b->kode, $b->created_at->format('Y-m-d H:i'), $b->nama, $b->telepon,
                        $b->package->nama, $b->tanggal->format('Y-m-d'), $b->peserta,
                        $b->total, $b->dibayar, $b->total - $b->dibayar, $b->status],
                ]);
                $ok = trim($res->body()) === 'ok';
            } catch (\Throwable $e) { report($e); }
        }
        $b->update(['tersinkron' => $ok]);
    }
}
