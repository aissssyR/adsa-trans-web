<?php
namespace App\Console\Commands;

use App\Models\Package;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class AmbilFoto extends Command
{
    protected $signature = 'adsa:foto';
    protected $description = 'Unduh foto contoh dari Wikimedia Commons untuk tempat yang masih kosong';
    private array $kredit = [];
    private array $terpakai = [];

    public function handle(): void
    {
        if (!is_dir(public_path('uploads'))) mkdir(public_path('uploads'), 0755, true);
        $file = public_path('uploads/kredit.json');
        $this->kredit = is_file($file) ? json_decode(file_get_contents($file), true) ?: [] : [];

        foreach (['hero' => 'Mount Bromo sunrise', 'tentang' => 'Borobudur temple morning'] as $slot => $cari) {
            if (!glob(public_path("uploads/$slot.*"))) $this->unduh($cari, $slot);
        }

        $kata = ['Bromo' => 'Bromo Tengger caldera', 'Jogja' => 'Prambanan temple', 'Bali' => 'Ulun Danu Bratan temple', 'Commuter' => 'Toyota HiAce van', 'Premio' => 'Toyota Innova', 'Elf' => 'Isuzu Elf microbus', 'Bus' => 'tourist bus Indonesia'];
        foreach (Package::whereNull('photo')->get() as $p) {
            foreach ($kata as $k => $cari) {
                if (str_contains($p->name, $k)) {
                    if ($nama = $this->unduh($cari, 'paket-'.$p->id)) $p->update(['photo' => $nama]);
                    break;
                }
            }
        }
        file_put_contents($file, json_encode($this->kredit, JSON_PRETTY_PRINT));
    }

    private function unduh(string $cari, string $nama): ?string
    {
        try {
            $http = Http::withUserAgent('AdsaTransWisata/1.0')->timeout(60);
            $pages = $http->get('https://commons.wikimedia.org/w/api.php', [
                'action' => 'query', 'format' => 'json', 'generator' => 'search',
                'gsrsearch' => "$cari filetype:bitmap", 'gsrnamespace' => 6, 'gsrlimit' => 20,
                'prop' => 'imageinfo', 'iiprop' => 'url|size|mime|extmetadata', 'iiurlwidth' => 1280,
            ])->throw()->json('query.pages') ?? [];

            foreach (collect($pages)->sortBy('index') as $page) {
                $i = $page['imageinfo'][0];
                if ($i['mime'] !== 'image/jpeg' || $i['width'] < 1280 || $i['width'] < $i['height']
                    || in_array($i['descriptionurl'], $this->terpakai)) continue;
                file_put_contents(public_path("uploads/$nama.jpg"), $http->get($i['thumburl'])->throw()->body());
                $this->terpakai[] = $i['descriptionurl'];
                $this->kredit[$nama] = [
                    'oleh' => trim(strip_tags($i['extmetadata']['Artist']['value'] ?? 'Wikimedia Commons')),
                    'lisensi' => $i['extmetadata']['LicenseShortName']['value'] ?? '',
                    'url' => $i['descriptionurl'],
                ];
                $this->info("$nama: {$i['descriptionurl']}");
                return "$nama.jpg";
            }
            $this->warn("$nama: foto tidak ditemukan");
        } catch (\Throwable $e) {
            $this->error("$nama: ".$e->getMessage());
        }
        return null;
    }
}
