<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Routing\Route;

use Illuminate\Support\ServiceProvider;

use App\Models\Rombel;
use Illuminate\Support\Facades\Auth;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    View::composer('*', function ($view) {
      $verticalMenuData   = json_decode(file_get_contents(base_path('resources/menu/verticalMenu.json')));
      $horizontalMenuData = json_decode(file_get_contents(base_path('resources/menu/horizontalMenu.json')));


      if (Auth::check()) {
        // Filter menu berdasarkan fitu
        $verticalMenuData->menu   = $this->filterMenuFitur($verticalMenuData->menu);
        $horizontalMenuData->menu = $this->filterMenuFitur($horizontalMenuData->menu);
        // Inject menu rombel dinamis untuk Guru
        if (Auth::user()->hasRole('Guru Kelas') && Auth::user()->ptk) {
          $rombels = Rombel::where('ptk_id', Auth::user()->ptk->id)->get();

          if ($rombels->isNotEmpty()) {
            $verticalMenuData->menu   = $this->injectMenuRombel($verticalMenuData->menu, $rombels);
            $horizontalMenuData->menu = $this->injectMenuRombel($horizontalMenuData->menu, $rombels);
          }
        }
      }

      $view->with('menuData', [$verticalMenuData, $horizontalMenuData]);
    });
  }

  private function injectMenuRombel(array $menu, $rombels): array
  {
    $menuBaru = [];

    foreach ($menu as $item) {
      $menuBaru[] = $item;

      if (isset($item->menuHeader) && $item->menuHeader === 'Wali Kelas') {
        foreach ($rombels as $rombel) {
          $menuBaru[] = $this->buildMenuRombel($rombel);
        }
      }
    }

    return $menuBaru;
  }

  private function buildMenuRombel(Rombel $rombel): object
  {
    return (object) [
      'icon'    => 'menu-icon icon-base ri ri-door-open-line',
      'name'    => $rombel->nama_rombel,
      'slug'    => 'wali.kelas',
      'roles'   => ['Guru Kelas'],
      'submenu' => [
        (object) [
          'url'  => '/wali-kelas/' . $rombel->id . '/siswa',
          'name' => 'Data Siswa',
          'slug' => 'wali.kelas.siswa',
          'url_check' => '/wali-kelas/' . $rombel->id . '/siswa',
        ],
        (object) [
          'url'  => '/wali-kelas/' . $rombel->id . '/absensi',
          'name' => 'Absensi',
          'slug' => 'wali.kelas.absensi',
          'url_check' => '/wali-kelas/' . $rombel->id . '/absensi',
        ],
      ],
    ];
  }

  private function filterMenuFitur(array $menu): array
  {
    return array_filter($menu, function ($item) {
      // Jika menu tidak punya key 'fitur', tampilkan (menu biasa)
      if (!isset($item->fitur)) return true;

      // Jika punya key 'fitur', cek apakah sekolah user punya fitur itu
      return \App\Helpers\FiturHelper::punya($item->fitur);
    });
  }
}
