<?php
namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;

class Sheet
{
    public static function push(Booking $b): bool
    {
        $ok = false;
        if (config('adsa.sheet_url')) {
            try {
                $res = Http::timeout(10)->post(config('adsa.sheet_url'),
                    ['token' => config('adsa.sheet_token'), 'row' => $b->row()]);
                $ok = $res->successful() && trim($res->body()) === 'OK';
            } catch (\Throwable $e) {
                report($e); // booking tetap tersimpan walau Sheet gagal
            }
        }
        $b->update(['synced' => $ok]);
        return $ok;
    }
}
