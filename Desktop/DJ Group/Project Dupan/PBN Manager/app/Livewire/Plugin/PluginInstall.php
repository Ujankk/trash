<?php

namespace App\Livewire\Plugin;

use App\Models\Plugin;
use App\Models\TempPlugin;
use App\Services\WordpressApiService;
use Livewire\Component;
use Livewire\WithPagination;

class PluginInstall extends Component
{
    use WithPagination;

    /**
     * Increment control
     *
     * @var integer
     */
    protected int $increment = 0;

    /**
     * Pagination theme
     *
     * @var string
     */
    protected string $paginationTheme = 'bootstrap';

    protected $service;

    public string $search = '';

    public array $installList = [];

    public $modalOpen = false;

    public function boot()
    {
        $this->increment++;
        $this->service = new WordpressApiService;
    }

    public function getListeners()
    {
        return [
            'show-modal' => 'showModal',
            "action-install-plugin" => 'actionInstallPlugin',
        ];
    }

    public function showModal()
    {
        $this->modalOpen = true;
    }

    public function updatingPage($page)
    {
        $this->service->setPage($page);
    }

    public function render()
    {
        return view('livewire.plugin.plugin-install', [
            'plugins' => $this->getPlugins(),
            'customPlugins' => Plugin::all()
        ]);
    }

    public function getPlugins()
    {
        if ($this->modalOpen) {
            if (TempPlugin::first() && $this->search == '') {
                return TempPlugin::paginate(25);
            } else {
                $this->service->setPerPage(25);
                if ($this->search) {
                    $this->service->setSearch($this->search);
                }
                $data = $this->service->getPlugins();
                TempPlugin::setData($data->all());
            }
            return $data;
        }
        return TempPlugin::paginate(25);
    }

    public function searchPlugin()
    {
        $this->render();
    }

    public function add($slug, bool $custom = false)
    {
        if (!$custom) {
            $plugin = TempPlugin::where('slug', $slug)->first();
            $this->installList[$slug] = [
                'id' => $plugin->id,
                'name' => $plugin->name,
                'slug' => $slug,
                'custom' => false,
                'download_link' => $plugin->getDownloadLink()
            ];
        } else {
            $plugin = Plugin::where('slug', $slug)->first();
            $this->installList[$slug] = [
                'id' => $plugin->id,
                'name' => $plugin->name,
                'slug' => $slug,
                'custom' => true,
                'download_link' => $plugin->getDownloadLink()
            ];
        }
    }

    public function remove($slug)
    {
        unset($this->installList[$slug]);
    }

    public function isInList($slug)
    {
        return array_key_exists($slug, $this->installList);
    }
}
