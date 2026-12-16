<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\View\Composers;

use App\Enums\PageMenu;
use App\Models\Page;
use App\Support\Theme;
use Illuminate\View\View;

/**
 * Data yang dibutuhkan layout publik: tema warna dan menu navigasi.
 */
class SiteComposer
{
    public function compose(View $view): void
    {
        $pages = Page::query()->published()->whereNotNull('menu')->orderBy('sort_order')->orderBy('title')
            ->get(['id', 'title', 'slug', 'menu']);

        $menuPages = fn (PageMenu $menu) => $pages->where('menu', $menu)
            ->map(fn (Page $p) => ['label' => $p->title, 'url' => route('pages.show', $p)])
            ->values()->all();

        $view->with([
            'theme' => Theme::current(),
            'navigation' => $this->navigation($menuPages),
        ]);
    }

    /**
     * @param  callable(PageMenu): array<int, array{label: string, url: string}>  $menuPages
     * @return array<int, array<string, mixed>>
     */
    protected function navigation(callable $menuPages): array
    {
        $item = fn (string $label, string $route, ?string $desc = null, ?string $icon = null) => [
            'label' => $label, 'url' => route($route), 'desc' => $desc, 'icon' => $icon,
        ];

        return [
            ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
            [
                'label' => 'Profil',
                'active' => request()->routeIs('greeting', 'teachers.*', 'facilities.*') || $this->isPageMenu(PageMenu::Profile),
                'children' => [
                    $item('Sambutan Kepala Sekolah', 'greeting', null, 'heroicon-o-chat-bubble-left-right'),
                    ...$menuPages(PageMenu::Profile),
                    $item('Guru & Staf', 'teachers.index', null, 'heroicon-o-user-group'),
                    $item('Fasilitas', 'facilities.index', null, 'heroicon-o-building-library'),
                ],
            ],
            [
                'label' => 'Akademik',
                'active' => request()->routeIs('achievements.*', 'downloads.*') || $this->isPageMenu(PageMenu::Academic),
                'children' => [
                    ...$menuPages(PageMenu::Academic),
                    $item('Prestasi', 'achievements.index', null, 'heroicon-o-trophy'),
                    $item('Unduhan', 'downloads.index', null, 'heroicon-o-arrow-down-tray'),
                ],
            ],
            [
                'label' => 'Kesiswaan',
                'active' => request()->routeIs('extracurriculars.*') || $this->isPageMenu(PageMenu::Student),
                'children' => [
                    $item('Ekstrakurikuler', 'extracurriculars.index', null, 'heroicon-o-sparkles'),
                    ...$menuPages(PageMenu::Student),
                ],
            ],
            [
                'label' => 'Informasi',
                'active' => request()->routeIs('posts.*', 'announcements.*', 'events.*', 'albums.*'),
                'children' => [
                    $item('Berita', 'posts.index', null, 'heroicon-o-newspaper'),
                    $item('Pengumuman', 'announcements.index', null, 'heroicon-o-megaphone'),
                    $item('Agenda', 'events.index', null, 'heroicon-o-calendar-days'),
                    $item('Galeri', 'albums.index', null, 'heroicon-o-photo'),
                ],
            ],
            ...collect([['label' => 'SPMB', 'children' => $menuPages(PageMenu::Admission), 'active' => $this->isPageMenu(PageMenu::Admission)]])
                ->filter(fn ($menu) => filled($menu['children']))->all(),
            ['label' => 'Kontak', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
        ];
    }

    protected function isPageMenu(PageMenu $menu): bool
    {
        $page = request()->route('page');

        return $page instanceof Page && $page->menu === $menu;
    }
}
