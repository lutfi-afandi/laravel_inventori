<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     */

    public $links;

    public function __construct()
    {
        $this->links = [
            [
                'label' => 'Dashboard Analitics',
                'route' => 'home',
                'is-active' => request()->routeIs('home'),
                'is_dropdown' => false,
                'icon' => 'fas fa-chart-line',
            ],
            [
                'label' => 'Master Data',
                'route' => '#',
                'is-active' => request()->routeIs('master-data.*'),
                'icon' => 'fas fa-cloud',
                'is_dropdown' => true,
                'items' => [
                    [
                        'label' => 'Kategori Produk',
                        'route' => 'master-data.kategori-produk.index',
                    ],
                    [
                        'label' => 'Data Produk',
                        'route' => 'master-data.produk.index',
                    ],
                    [
                        'label' => 'Stok Barang',
                        'route' => 'master-data.stok-barang.index',
                    ],
                ]
            ],
            [
                'label' => 'Transaksi Masuk',
                'route' => '#',
                'is-active' => request()->routeIs('transaksi-masuk.*'),
                'icon' => 'fas fa-truck-loading',
                'is_dropdown' => true,
                'items' => [
                    [
                        'label' => 'Transaksi Baru',
                        'route' => 'transaksi-masuk.create',
                    ],
                    [
                        'label' => 'Data Transaksi',
                        'route' => 'transaksi-masuk.index',
                    ],
                ]
            ],
        ];

        // dd($this->links);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }
}
