<?php

namespace App\Livewire\Theme;

use App\Models\Theme;
use App\Models\TempTheme;
use App\Services\WordpressApiService;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class ThemeInstall extends Component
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

    public array $themeInstallList = [];

    public $modalOpen = false;

    public $activeTheme = null;

    public function boot()
    {
        $this->increment++;
        $this->service = new WordpressApiService;
    }

    public function getListeners()
    {
        return [
            'show-modal-theme' => 'showModal',
            "action-install-theme" => 'actionInstallTheme',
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
        return view('livewire.theme.theme-install', [
            'themes' => $this->getThemes(),
            'customThemes' => Theme::all()
        ]);
    }

    public function getThemes()
    {
        if ($this->modalOpen) {
            if (TempTheme::first() && $this->search == '') {
                return TempTheme::paginate(25);
            } else {
                $this->service->setPerPage(25);
                if ($this->search) {
                    $this->service->setSearch($this->search);
                }
                $data = $this->service->getThemes();
                TempTheme::setData($data->all());
            }
            return $data;
        }
        return TempTheme::paginate(25);
    }

    public function searchTheme()
    {
        $this->render();
    }

    public function addTheme($slug, bool $custom = false)
    {
        if (!$custom) {
            $theme = TempTheme::where('slug', $slug)->first();
            $this->themeInstallList[$slug] = [
                'id' => $theme->id,
                'name' => $theme->name,
                'slug' => $slug,
                'custom' => false,
                'download_link' => $theme->getDownloadLink()
            ];
        } else {
            $theme = Theme::where('slug', $slug)->first();
            $this->themeInstallList[$slug] = [
                'id' => $theme->id,
                'name' => $theme->name,
                'slug' => $slug,
                'custom' => true,
                'download_link' => $theme->getDownloadLink()
            ];
        }
    }

    public function removeTheme($slug)
    {
        unset($this->themeInstallList[$slug]);
        $this->removeThemeActive($slug);
    }

    public function isInList($slug)
    {
        return array_key_exists($slug, $this->themeInstallList);
    }

    public function setActive($slug)
    {
        $this->activeTheme = $slug;
    }

    public function removeThemeActive($slug)
    {
        $this->activeTheme = null;
    }
}
