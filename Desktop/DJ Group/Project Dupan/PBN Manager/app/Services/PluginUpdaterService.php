<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use stdClass;

class PluginUpdaterService
{
    /**
     * Info Class
     *
     * @var stdClass
     */
    protected stdClass $info;

    /**
     * COnstruct
     */
    public function __construct()
    {
        $this->info = json_decode(Storage::disk('updater')->get('info.json'));
    }

    /**
     * Get Info
     *
     * @return stdClass
     */
    public function get(): stdClass
    {
        return $this->info;
    }

    /**
     * Update Info
     *
     * @param array $data
     * @return boolean
     */
    public function update(array $data): bool
    {
        $update = [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'author' => $data['author'],
            'author_profile' => $data['author_profile'],
            'version' => $data['version'],
            'download_url' => $this->info->download_url,
            'requires' => $data['requires'],
            'tested' => $data['tested'],
            'requires_php' => $data['requires_php'],
            'last_updated' => Carbon::parse($data['last_updated'])->format('Y-m-d H:i:s'),
            'sections' => [
                'description' => $data['sections']['description'],
                'installation' => $data['sections']['installation'],
                'changelog' => $data['sections']['changelog'],
            ],
            'banners' => [
                'low' => $this->info->banners->low,
                'high' => $this->info->banners->high,
            ]
        ];

        if (isset($data['plugin'])) {
            $oldFile = basename($this->info->download_url);
            Storage::disk('updater')->delete($oldFile);

            $ext = $data['plugin']->getClientOriginalExtension();
            $fileName = 'pbn-manager.' . $ext;
            $filePath = $data['plugin']->storeAs('/', $fileName, 'updater');

            $update['download_url'] =  Storage::disk('updater')->url($filePath);
        }

        if (isset($data['banners']['low'])) {
            $oldFile = basename($this->info->banners->low);
            Storage::disk('updater')->delete($oldFile);

            $ext = $data['banners']['low']->getClientOriginalExtension();
            $fileName = 'banner-772x250.' . $ext;
            $filePath = $data['banners']['low']->storeAs('/', $fileName, 'updater');

            $update['banners']['low'] =  Storage::disk('updater')->url($filePath);
        }

        if (isset($data['banners']['high'])) {
            $oldFile = basename($this->info->banners->high);
            Storage::disk('updater')->delete($oldFile);

            $ext = $data['banners']['high']->getClientOriginalExtension();
            $fileName = 'banner-1544x500.' . $ext;
            $filePath = $data['banners']['high']->storeAs('/', $fileName, 'updater');

            $update['banners']['high'] =  Storage::disk('updater')->url($filePath);
        }

        return Storage::disk('updater')->put('info.json', json_encode($update));
    }
}
