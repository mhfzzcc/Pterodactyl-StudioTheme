<?php

namespace Pterodactyl\Http\Controllers\Base;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;
use Pterodactyl\Http\Controllers\Controller;

class LiquidVpsController extends Controller
{
    private function loadTheme(): array
    {
        $path = public_path('liquid-theme.json');$raw = File::exists($path) ? json_decode((string) File::get($path), true) : [];
        return is_array($raw) ?$raw : [];
    }

    private function fmtBytes(float $bytes): string
    {
        if ($bytes <= 0) return '0 B';
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];$i = 0;
        while ($bytes >= 1024 &&$i < count($units) - 1) {$bytes /= 1024;
            $i++;
        }
        return round($bytes,$i >= 3 ? 2 : 1) . ' ' . $units[$i];
    }

    private function fmtUptime(int $seconds): string
    {
        if ($seconds < 60) return $seconds . 's';$days = intdiv($seconds, 86400);$hours = intdiv($seconds % 86400, 3600);$mins = intdiv($seconds % 3600, 60);$parts = [];
        if ($days > 0) $parts[] =$days . 'd';
        if ($hours > 0 ||$days > 0) $parts[] =$hours . 'h';
        $parts[] =$mins . 'm';
        return implode(' ', $parts);
    }

    private function readCpuStat(): ?array
    {
        $raw = @file_get_contents('/proc/stat');
        if (!$raw) return null;
        $first = strtok($raw, "\n");
        if (!$first || !str_starts_with($first, 'cpu ')) return null;
        $cols = preg_split('/\s+/', trim($first));
        if (!$cols || count($cols) < 5) return null;
        $nums = array_map('floatval', array_slice($cols, 1, 8));$total = array_sum($nums);$idle = ($nums[3] ?? 0) + ($nums[4] ?? 0);
        return ['total' => $total, 'idle' =>$idle, 'ts' => microtime(true)];
    }

    private function getCpuUsage(): float
    {
        $cacheFile = storage_path('framework/cache/lg_cpu_stat.json');$prev = @file_exists($cacheFile) ? json_decode((string) @file_get_contents($cacheFile), true) : null;
        $now =$this->readCpuStat();
        if (!$now) return 0.0;

        if (is_array($prev) && isset($prev['total'],$prev['idle'], $prev['ts'])) {$elapsed = $now['ts'] - (float)$prev['ts'];
            $dTotal =$now['total'] - (float) $prev['total'];$dIdle = $now['idle'] - (float)$prev['idle'];
            if ($elapsed >= 0.4 && $elapsed <= 120 &&$dTotal > 0) {
                @file_put_contents($cacheFile, json_encode($now));
                return round(max(0, min(100, (1 - ($dIdle / $dTotal)) * 100)), 1);
            }
        }

        usleep(120000);
        $after =$this->readCpuStat();
        if (!$after) return 0.0;
        @file_put_contents($cacheFile, json_encode($after));
        $dTotal =$after['total'] - $now['total'];$dIdle = $after['idle'] -$now['idle'];
        if ($dTotal <= 0) return 0.0;
        return round(max(0, min(100, (1 - ($dIdle / $dTotal)) * 100)), 1);
    }

    private function getCpuInfo(): array
    {
        $model = 'vCPU Processor';$cores = 0;
        $raw = @file_get_contents('/proc/cpuinfo');
        if ($raw) {
            foreach (explode("\n", $raw) as$line) {
                if (preg_match('/^processor\s*:/i', $line)) {$cores++;
                } elseif ($model === 'vCPU Processor' && preg_match('/^(model name|Hardware|Processor)\s*:\s*(.+)$/i', $line,$m)) {
                    $val = trim($m[2]);
                    if ($val !== '') $model =$val;
                }
            }
        }
        return [
            'model' => $model,
            'cores' => $cores > 0 ?$cores : 1,
            'arch' => php_uname('m') ?: 'x86_64',
        ];
    }

    private function getMemoryInfo(): array
    {
        $map = [];$raw = @file_get_contents('/proc/meminfo');
        if ($raw) {
            foreach (explode("\n", $raw) as$line) {
                if (preg_match('/^([A-Za-z0-9_()]+):\s*(\d+)/', $line, $m)) {$map[$m[1]] = (float)$m[2] * 1024;
                }
            }
        }
        $total =$map['MemTotal'] ?? 0;
        $avail =$map['MemAvailable'] ?? (($map['MemFree'] ?? 0) + ($map['Buffers'] ?? 0) + ($map['Cached'] ?? 0));$used = max(0, $total -$avail);
        $swapTotal =$map['SwapTotal'] ?? 0;
        $swapFree =$map['SwapFree'] ?? 0;
        $swapUsed = max(0, $swapTotal -$swapFree);

        return [
            'total_bytes' => $total,
            'used_bytes' => $used,
            'avail_bytes' => $avail,
            'total' => $this->fmtBytes($total),
            'used' => $this->fmtBytes($used),
            'avail' => $this->fmtBytes($avail),
            'percent' => $total > 0 ? round(($used / $total) * 100, 1) : 0.0,
            'swap_total' => $this->fmtBytes($swapTotal),
            'swap_used' => $this->fmtBytes($swapUsed),
            'swap_percent' => $swapTotal > 0 ? round(($swapUsed / $swapTotal) * 100, 1) : 0.0,
        ];
    }

    private function getDiskInfo(): array
    {
        $total = @disk_total_space('/');$free = @disk_free_space('/');
        if ($total === false ||$free === false || $total <= 0) {
            return ['total' => 'N/A', 'used' => 'N/A', 'free' => 'N/A', 'percent' => 0.0];
        }$used = max(0, $total -$free);
        return [
            'total' => $this->fmtBytes((float)$total),
            'used' => $this->fmtBytes((float)$used),
            'free' => $this->fmtBytes((float)$free),
            'percent' => round(($used / $total) * 100, 1),
        ];
    }

    private function getOsPretty(): string
    {
        $raw = @file_get_contents('/etc/os-release');
        if ($raw && preg_match('/^PRETTY_NAME=(?:"([^"]+)"|(.+))$/m', $raw,$m)) {
            return trim($m[1] !== '' ? $m[1] :$m[2]);
        }
        return php_uname('s') . ' ' . php_uname('r');
    }

    private function getUptime(): array
    {
        $raw = @file_get_contents('/proc/uptime');$secs = $raw ? (int) floor((float) strtok($raw, ' ')) : 0;
        return ['seconds' => $secs, 'human' => $this->fmtUptime($secs)];
    }

    private function getSoftwareInfo(): array
    {
        $cacheFile = storage_path('framework/cache/lg_sw_info.json');$cached = @file_exists($cacheFile) ? json_decode((string) @file_get_contents($cacheFile), true) : null;
        if (is_array($cached) && isset($cached['ts']) && (time() - (int) $cached['ts']) < 600 && isset($cached['data'])) {
            return $cached['data'];
        }

        $sw = [
            'php' => PHP_VERSION,
            'panel' => (string) config('app.version', '1.15.x'),
            'web' => !empty($_SERVER['SERVER_SOFTWARE']) ? (string)$_SERVER['SERVER_SOFTWARE'] : 'Nginx',
        ];

        $disabled = (string) ini_get('disable_functions');
        if (is_callable('shell_exec') && !str_contains($disabled, 'shell_exec')) {$docker = trim((string) @shell_exec('docker --version 2>/dev/null'));
            if ($docker !== '' && preg_match('/([0-9]+\.[0-9]+\.[0-9]+)/',$docker, $m)) {$sw['docker'] = $m[1];
            }$go = trim((string) @shell_exec('go version 2>/dev/null'));
            if ($go !== '' && preg_match('/go([0-9]+\.[0-9]+(?:\.[0-9]+)?)/',$go, $m)) {$sw['go'] = $m[1];
            }$node = trim((string) @shell_exec('node -v 2>/dev/null'));
            if ($node !== '' && preg_match('/v?([0-9]+\.[0-9]+\.[0-9]+)/', $node,$m)) {
                $sw['node'] =$m[1];
            }
        }

        @file_put_contents($cacheFile, json_encode(['ts' => time(), 'data' =>$sw]));
        return $sw;
    }

    private function getPanelStats(): array
    {
        try {
            return [
                'servers' => \Pterodactyl\Models\Server::count(),
                'nodes' => \Pterodactyl\Models\Node::count(),
                'users' => \Pterodactyl\Models\User::count(),
            ];
        } catch (\Throwable $e) {
            return ['servers' => null, 'nodes' => null, 'users' => null];
        }
    }

    public function show(): JsonResponse
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $theme =$this->loadTheme();
        if (array_key_exists('show_vps_info', $theme) && !$theme['show_vps_info']) {
            return response()->json(['enabled' => false]);
        }

        $cpu = $this->getCpuInfo();$load = function_exists('sys_getloadavg') ? sys_getloadavg() : [0, 0, 0];
        $loadFmt = implode(' / ', array_map(fn ($v) => number_format((float) $v, 2), array_slice($load ?: [0, 0, 0], 0, 3)));

        return response()->json([
            'enabled' => true,
            'updated_at' => now()->setTimezone('Asia/Jakarta')->format('H:i:s') . ' WIB',
            'updated_date' => now()->setTimezone('Asia/Jakarta')->format('M d, Y'),
            'provider' => trim((string) ($theme['vps_provider_label'] ?? 'AWS Cloud VPS')),
            'network' => trim((string) ($theme['vps_network_label'] ?? 'IPv4 • Public High-Speed')),
            'note' => trim((string) ($theme['vps_note'] ?? '')),
            'cpu' => [
                'model' => $cpu['model'],
                'cores' => $cpu['cores'],
                'arch' => $cpu['arch'],
                'percent' => $this->getCpuUsage(),
                'load' => $loadFmt,
            ],
            'memory' => $this->getMemoryInfo(),
            'disk' => $this->getDiskInfo(),
            'os' => $this->getOsPretty(),
            'kernel' => php_uname('r') ?: 'Linux',
            'uptime' => $this->getUptime(),
            'software' => $this->getSoftwareInfo(),
            'panel' => $this->getPanelStats(),
        ]);
    }
}
