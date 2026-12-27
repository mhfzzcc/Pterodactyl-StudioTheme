<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;
use Pterodactyl\Http\Controllers\Controller;

class LiquidGlassController extends Controller
{
    public static function defaults(): array
    {
        return [
            'theme_mode' => 'liquid',
            'allow_user_switch' => true,
            'show_vps_info' => true,
            'vps_provider_label' => 'AWS Cloud VPS',
            'vps_network_label' => 'IPv4 • Public High-Speed',
            'vps_note' => '',
            'zine_kanji' => '記',
            'zine_badge' => 'VOL.01',
            'zine_accent' => '#ffd000',
            'zine_headline_1' => 'YOUR SERVER.',
            'zine_headline_2' => 'YOUR CONTROL.',
            'zine_extra_lines' => "DEPLOY BOT. | ZERO DRAMA.\nFULL POWER. | STAY ONLINE.",
            'zine_sub' => 'Pantau server, console, dan spesifikasi VPS secara real-time.',
            'brand_name' => config('app.name', 'Pterodactyl') ?: 'Pterodactyl',
            'og_description' => 'Control panel server modern dengan tema Liquid Glass & Zine Editorial.',
            'footer_text' => '',
            'bg_color' => '#050814',
            'orb1' => '#0ea5e9',
            'orb2' => '#8b5cf6',
            'orb3' => '#10b981',
            'orb4' => '#f472b6',
            'accent' => '#38bdf8',
            'glass_blur' => 14,
            'glass_alpha' => 16,
            'orb_opacity' => 76,
            'orb_blur' => 76,
            'radius' => 20,
            'orb_speed' => 12,
            'orb_animate' => true,
            'noise' => true,
            'gsap_enabled' => true,
            'parallax_enabled' => true,
            'lenis_enabled' => true,
            'thumbnail_url' => '',
            'logo_url' => '',
            'bg_image_url' => '',
            'bg_dim' => 55,
        ];
    }

    private function loadConfig(): array
    {
        $path = public_path('liquid-theme.json');
        $raw = File::exists($path) ? json_decode((string) File::get($path), true) : [];
        return array_merge(self::defaults(), is_array($raw) ? $raw : []);
    }

    private function saveConfig(array $cfg): void
    {
        
        /* LG-EXT-FIELDS-START */
        if (is_array($cfg) && request()->has('lg_ext_form')) {
            $cfg['login_tw_enabled'] = request()->boolean('login_tw_enabled');
            $cfg['login_tw_log_enabled'] = request()->boolean('login_tw_log_enabled');
            $cfg['login_tw_badge'] = trim((string) request()->input('login_tw_badge', $cfg['login_tw_badge'] ?? 'SYSTEM READY • 24/7'));
            $cfg['login_tw_lines'] = trim((string) request()->input('login_tw_lines', $cfg['login_tw_lines'] ?? ''));
            $cfg['login_tw_sub'] = trim((string) request()->input('login_tw_sub', $cfg['login_tw_sub'] ?? ''));
            $cfg['admin_custom_enabled'] = request()->boolean('admin_custom_enabled');
            $cfg['admin_badge_text'] = trim((string) request()->input('admin_badge_text', $cfg['admin_badge_text'] ?? 'ADMIN STUDIO'));
            $__lgAcc = trim((string) request()->input('admin_accent_color', $cfg['admin_accent_color'] ?? '#ffd000'));
            $cfg['admin_accent_color'] = preg_match('/^#[0-9a-fA-F]{6}$/', $__lgAcc) ? $__lgAcc : '#ffd000';
            $__lgBg = trim((string) request()->input('admin_bg_color', $cfg['admin_bg_color'] ?? '#faf6e8'));
            $cfg['admin_bg_color'] = preg_match('/^#[0-9a-fA-F]{6}$/', $__lgBg) ? $__lgBg : '#faf6e8';
            $cfg['admin_card_radius'] = (string) max(0, min(24, (int) request()->input('admin_card_radius', $cfg['admin_card_radius'] ?? 0)));
            $cfg['admin_border_width'] = (string) max(1, min(4, (int) request()->input('admin_border_width', $cfg['admin_border_width'] ?? 2)));
            $cfg['admin_footer_text'] = trim((string) request()->input('admin_footer_text', $cfg['admin_footer_text'] ?? '© 2026 HFZZ.SITE • Built to run 24/7'));
        }
        /* LG-EXT-FIELDS-END */
File::put(
            public_path('liquid-theme.json'),
            json_encode($cfg, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
        @chmod(public_path('liquid-theme.json'), 0664);
    }

    private function cleanHex(?string $val, string $fallback): string
    {
        $v = trim((string) $val);
        return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtolower($v) : $fallback;
    }

    private function sanitizeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') return '';
        if (str_starts_with($url, '/liquid-assets/') && !str_contains($url, '..') && preg_match('/^\/liquid-assets\/[a-zA-Z0-9._-]+$/', $url)) {
            return $url;
        }
        if (preg_match('/^https?:\/\//i', $url) && filter_var($url, FILTER_VALIDATE_URL) && !preg_match('/[\'"()\\\\\s<>]/', $url)) {
            return $url;
        }
        return '';
    }

    private function deleteLocalAsset(string $url): void
    {
        if (str_starts_with($url, '/liquid-assets/') && !str_contains($url, '..')) {
            $full = public_path(ltrim($url, '/'));
            if (File::exists($full)) File::delete($full);
        }
    }

    private function handleAsset(Request $request, string $field, string $prefix, string $oldUrl, array $mimes): string
    {
        if ($request->boolean('remove_' . $field)) {
            $this->deleteLocalAsset($oldUrl);
            return '';
        }
        if ($request->hasFile($field . '_file')) {
            $file = $request->file($field . '_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
            if (!in_array($ext, $mimes, true)) return $oldUrl;
            $dir = public_path('liquid-assets');
            File::ensureDirectoryExists($dir, 0755, true);
            $name = $prefix . '_' . Str::random(10) . '.' . $ext;
            $file->move($dir, $name);
            @chmod($dir . '/' . $name, 0644);
            $this->deleteLocalAsset($oldUrl);
            return '/liquid-assets/' . $name;
        }
        $manual = trim((string) $request->input($field . '_url', ''));
        if ($manual !== $oldUrl) {
            if ($manual === '') {
                $this->deleteLocalAsset($oldUrl);
                return '';
            }
            $safe = $this->sanitizeUrl($manual);
            if ($safe !== '') {
                if ($oldUrl !== $safe) $this->deleteLocalAsset($oldUrl);
                return $safe;
            }
        }
        return $oldUrl;
    }

    private function syncPanelName(string $name): void
    {
        try {
            app(SettingsRepositoryInterface::class)->set('settings::app:name', $name);
        } catch (\Throwable $e) {
            // Fallback tetap di liquid-theme.json
        }
    }

    public function index(): View
    {
        return view('admin.liquid-glass', ['lg' => $this->loadConfig()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'theme_mode' => 'nullable|in:liquid,zine',
            'brand_name' => 'nullable|string|max:60',
            'og_description' => 'nullable|string|max:200',
            'footer_text' => 'nullable|string|max:140',
            'vps_provider_label' => 'nullable|string|max:80',
            'vps_network_label' => 'nullable|string|max:80',
            'vps_note' => 'nullable|string|max:160',
            'zine_kanji' => 'nullable|string|max:8',
            'zine_badge' => 'nullable|string|max:20',
            'zine_headline_1' => 'nullable|string|max:40',
            'zine_headline_2' => 'nullable|string|max:40',
            'zine_extra_lines' => 'nullable|string|max:800',
            'zine_sub' => 'nullable|string|max:120',
            'thumbnail_file' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif|max:5120',
            'logo_file' => 'nullable|file|mimes:png,jpg,jpeg,webp,ico,gif|max:2048',
            'bg_image_file' => 'nullable|file|mimes:png,jpg,jpeg,webp,gif|max:5120',
        ]);

        $cur = $this->loadConfig();
        $brand = trim((string) $request->input('brand_name', '')) ?: 'Pterodactyl';
        $mode = $request->input('theme_mode') === 'zine' ? 'zine' : 'liquid';
        $kanji = mb_substr(trim((string) $request->input('zine_kanji', '記')), 0, 2) ?: '記';

        $cfg = [
            'theme_mode' => $mode,
            'allow_user_switch' => $request->boolean('allow_user_switch'),
            'show_vps_info' => $request->boolean('show_vps_info'),
            'vps_provider_label' => trim((string) $request->input('vps_provider_label', '')) ?: 'AWS Cloud VPS',
            'vps_network_label' => trim((string) $request->input('vps_network_label', '')) ?: 'IPv4 • Public High-Speed',
            'vps_note' => trim((string) $request->input('vps_note', '')),
            'zine_kanji' => $kanji,
            'zine_badge' => trim((string) $request->input('zine_badge', '')) ?: 'VOL.01',
            'zine_accent' => $this->cleanHex($request->input('zine_accent'), '#ffd000'),
            'zine_headline_1' => trim((string) $request->input('zine_headline_1', '')) ?: 'YOUR SERVER.',
            'zine_headline_2' => trim((string) $request->input('zine_headline_2', '')) ?: 'YOUR CONTROL.',
            'zine_extra_lines' => trim((string) $request->input('zine_extra_lines', '')),
            'zine_sub' => trim((string) $request->input('zine_sub', '')),
            'brand_name' => $brand,
            'og_description' => trim((string) $request->input('og_description', '')),
            'footer_text' => trim((string) $request->input('footer_text', '')),
            'bg_color' => $this->cleanHex($request->input('bg_color'), '#050814'),
            'orb1' => $this->cleanHex($request->input('orb1'), '#0ea5e9'),
            'orb2' => $this->cleanHex($request->input('orb2'), '#8b5cf6'),
            'orb3' => $this->cleanHex($request->input('orb3'), '#10b981'),
            'orb4' => $this->cleanHex($request->input('orb4'), '#f472b6'),
            'accent' => $this->cleanHex($request->input('accent'), '#38bdf8'),
            'glass_blur' => max(0, min(36, (int) $request->input('glass_blur', 14))),
            'glass_alpha' => max(0, min(90, (int) $request->input('glass_alpha', 16))),
            'orb_opacity' => max(0, min(100, (int) $request->input('orb_opacity', 76))),
            'orb_blur' => max(30, min(140, (int) $request->input('orb_blur', 76))),
            'radius' => max(6, min(32, (int) $request->input('radius', 20))),
            'orb_speed' => max(5, min(40, (int) $request->input('orb_speed', 12))),
            'orb_animate' => $request->boolean('orb_animate'),
            'noise' => $request->boolean('noise'),
            'gsap_enabled' => $request->boolean('gsap_enabled'),
            'parallax_enabled' => $request->boolean('parallax_enabled'),
            'lenis_enabled' => $request->boolean('lenis_enabled'),
            'bg_dim' => max(0, min(90, (int) $request->input('bg_dim', 55))),
            'thumbnail_url' => $this->handleAsset($request, 'thumbnail', 'thumb', $cur['thumbnail_url'] ?? '', ['png', 'jpg', 'jpeg', 'webp', 'gif']),
            'logo_url' => $this->handleAsset($request, 'logo', 'logo', $cur['logo_url'] ?? '', ['png', 'jpg', 'jpeg', 'webp', 'ico', 'gif']),
            'bg_image_url' => $this->handleAsset($request, 'bg_image', 'bg', $cur['bg_image_url'] ?? '', ['png', 'jpg', 'jpeg', 'webp', 'gif']),
        ];

        $this->saveConfig($cfg);
        $this->syncPanelName($brand);

        return back()->with('lg_success', 'Pengaturan tema (' . ($mode === 'zine' ? 'Zine Manga' : 'Liquid Glass') . ') & Info VPS berhasil disimpan!');
    }

    public function reset(): RedirectResponse
    {
        $cur = $this->loadConfig();
        $this->deleteLocalAsset($cur['thumbnail_url'] ?? '');
        $this->deleteLocalAsset($cur['logo_url'] ?? '');
        $this->deleteLocalAsset($cur['bg_image_url'] ?? '');

        $def = self::defaults();
        $def['brand_name'] = 'Pterodactyl';
        $this->saveConfig($def);
        $this->syncPanelName('Pterodactyl');

        return back()->with('lg_success', 'Tema dan nama panel dikembalikan ke default.');
    }
}
