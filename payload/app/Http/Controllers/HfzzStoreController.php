<?php

namespace Pterodactyl\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Nest;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Repositories\Wings\DaemonServerRepository;
use Pterodactyl\Services\Servers\ServerCreationService;
use Ramsey\Uuid\Uuid;

class HfzzStoreController extends Controller
{
    public static function defaults(): array
    {
        return [
            'register_enabled' => '1',
            'auto_server_enabled' => '1',
            'store_enabled' => '1',
            'auto_reply_enabled' => '1',
            'auto_reply_keyword_enabled' => '1',
            'auto_reply_cooldown_min' => '10',
            'check_node_capacity' => '1',
            'max_free_per_ip' => '2',
            'max_ram_units' => '32',
            'max_disk_units' => '100',
            'max_cpu_units' => '16',
            'max_pending_orders' => '2',
            'free_ram_mb' => '1536',
            'free_disk_mb' => '2048',
            'free_cpu' => '50',
            'ram_new_per_500mb' => '1000',
            'ram_upg_per_500mb' => '600',
            'disk_per_500mb' => '500',
            'cpu_per_50' => '500',
            'admin_wa' => '628567897721',
            'default_node_id' => '',
            'default_nest_id' => '',
            'default_egg_id' => '',
            'default_databases' => '0',
            'default_allocations' => '1',
            'default_backups' => '1',
            'default_swap' => '0',
            'default_io' => '500',
            'start_on_completion' => '0',
            'oom_disabled' => '1',
            'global_theme' => 'zine',
            'qris_image_path' => '',
            'qris_updated_at' => '0',
            'payment_info' => 'Pembayaran wajib konfirmasi ke admin melalui Live Chat atau WhatsApp sebelum server diaktifkan.',
            'payment_reply_template' => "Pembayaran :\n"
                . "Via Qris (Cek gambar di menu Store / Japri Whatsapp)\n"
                . "Via Dana (085172200670)\n"
                . "Via Gopay (085172200670)\n"
                . "Via Bank Jago (107800961834)\n"
                . "Via Bank Bca (6811014165)\n\n"
                . "Semua atas nama Muhammad Hafiz Daifulloh\n\n"
                . "Order: {order_code} ({type} - {server_name})\n"
                . "Total: {total}\n"
                . "Setelah bayar, kirim bukti transfer di Live Chat ini atau WhatsApp: https://wa.me/{wa}",
            'register_notice' => 'Setiap pendaftaran baru otomatis mendapatkan 1 server gratis!',
            'store_notice' => '',
        ];
    }

    public function settings(): array
    {
        $rows = [];
        try {
            if (Schema::hasTable('hfzz_store_settings')) {
                $rows = DB::table('hfzz_store_settings')->pluck('value', 'key')->toArray();
            }
        } catch (\Throwable $e) {
            Log::warning('HFZZ settings read warning: ' . $e->getMessage());
        }
        $cfg = array_merge(self::defaults(), $rows);
        $cfg['global_theme'] = (($cfg['global_theme'] ?? 'zine') === 'liquid') ? 'liquid' : 'zine';

        try {
            if (empty($cfg['default_node_id'])) {
                $allocNode = Allocation::whereNull('server_id')->value('node_id');
                $cfg['default_node_id'] = (string) ($allocNode ?: Node::query()->value('id') ?: '');
            }
            if (empty($cfg['default_egg_id'])) {
                $egg = Egg::query()->orderBy('id')->first();
                if ($egg) {
                    $cfg['default_egg_id'] = (string) $egg->id;
                    $cfg['default_nest_id'] = (string) $egg->nest_id;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('HFZZ node/egg lookup warning: ' . $e->getMessage());
        }
        return $cfg;
    }

    /* ================= FILE UPLOAD HELPERS ================= */

    private function uploadBase(string $subDir): string
    {
        $dir = storage_path('app/hfzz_uploads/' . trim($subDir, '/'));
        File::ensureDirectoryExists($dir, 0755, true);
        return $dir;
    }

    private function saveImageUpload(UploadedFile $file, string $subDir, string $prefix): string
    {
        $mime = (string) $file->getMimeType();
        $map = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($map[$mime])) {
            throw new \InvalidArgumentException('Format gambar harus JPG, PNG, atau WEBP.');
        }
        $dir = $this->uploadBase($subDir);
        $name = $prefix . '-' . strtolower(Str::random(14)) . '.' . $map[$mime];
        $file->move($dir, $name);
        return $name;
    }

    private function resolveUploadPath(string $subDir, ?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }
        $base = realpath(storage_path('app/hfzz_uploads/' . trim($subDir, '/')));
        if (!$base) {
            return null;
        }
        $full = realpath($base . DIRECTORY_SEPARATOR . basename($filename));
        if (!$full || !str_starts_with($full, $base . DIRECTORY_SEPARATOR) || !is_file($full)) {
            return null;
        }
        return $full;
    }

    private function deleteUpload(string $subDir, ?string $filename): void
    {
        $full = $this->resolveUploadPath($subDir, $filename);
        if ($full) {
            @unlink($full);
        }
    }

    private function serveUpload(string $subDir, ?string $filename, bool $isPrivate = true)
    {
        $full = $this->resolveUploadPath($subDir, $filename);
        if (!$full) {
            abort(404);
        }
        $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mimeMap = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        $mime = $mimeMap[$ext] ?? (function_exists('mime_content_type') ? (mime_content_type($full) ?: 'application/octet-stream') : 'application/octet-stream');
        return response()->file($full, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => ($isPrivate ? 'private' : 'public') . ', max-age=3600',
        ]);
    }

    private function hasQris(array $cfg): bool
    {
        return !empty($cfg['qris_image_path']) && $this->resolveUploadPath('qris', (string) $cfg['qris_image_path']) !== null;
    }

    /* ================= SERVER HELPERS ================= */

    private function pickImage(Egg $egg): string
    {
        $images = $egg->docker_images;
        if (is_string($images)) {
            $decoded = json_decode($images, true);
            $images = is_array($decoded) ? $decoded : [];
        }
        if (is_array($images) && count($images) > 0) {
            return (string) reset($images);
        }
        return (string) ($egg->docker_image ?? 'ghcr.io/parkervcp/yolks:nodejs_20');
    }

    private function checkNodeCapacity(int $nodeId, int $addRamMb, int $addDiskMb, array $cfg): void
    {
        if (($cfg['check_node_capacity'] ?? '1') !== '1') {
            return;
        }
        $node = Node::find($nodeId);
        if (!$node) {
            throw new \RuntimeException('Node default tidak ditemukan.');
        }
        $usage = DB::table('servers')
            ->where('node_id', $nodeId)
            ->selectRaw('COALESCE(SUM(memory),0) as ram_used, COALESCE(SUM(disk),0) as disk_used')
            ->first();
        $usedRam = (int) ($usage->ram_used ?? 0);
        $usedDisk = (int) ($usage->disk_used ?? 0);

        if ((int) $node->memory > 0 && $node->memory_overallocate !== null && (int) $node->memory_overallocate >= 0) {
            $maxRam = (int) floor((int) $node->memory * (1 + ((int) $node->memory_overallocate / 100)));
            if ($addRamMb > 0 && ($usedRam + $addRamMb) > $maxRam) {
                throw new \RuntimeException("Sisa RAM di node \"{$node->name}\" tidak cukup (terpakai {$usedRam} MB / batas {$maxRam} MB, butuh +{$addRamMb} MB).");
            }
        }
        if ((int) $node->disk > 0 && $node->disk_overallocate !== null && (int) $node->disk_overallocate >= 0) {
            $maxDisk = (int) floor((int) $node->disk * (1 + ((int) $node->disk_overallocate / 100)));
            if ($addDiskMb > 0 && ($usedDisk + $addDiskMb) > $maxDisk) {
                throw new \RuntimeException("Sisa Disk di node \"{$node->name}\" tidak cukup (terpakai {$usedDisk} MB / batas {$maxDisk} MB, butuh +{$addDiskMb} MB).");
            }
        }
    }

    private function createPterodactylServer(User $user, string $name, int $ramMb, int $diskMb, int $cpuPct, ?int $eggId, array $cfg): Server
    {
        $nodeId = (int) ($cfg['default_node_id'] ?? 0);
        if ($nodeId <= 0) {
            throw new \RuntimeException('Node default belum diatur di Admin -> Settings Store.');
        }

        $this->checkNodeCapacity($nodeId, max(128, $ramMb), max(128, $diskMb), $cfg);

        $alloc = Allocation::where('node_id', $nodeId)->whereNull('server_id')->orderBy('id')->first();
        if (!$alloc) {
            throw new \RuntimeException('Slot port (allocation) di Node default sedang penuh. Tambahkan allocation atau hubungi admin.');
        }

        $egg = $eggId ? Egg::with('variables')->find($eggId) : null;
        if (!$egg) {
            $egg = Egg::with('variables')->find((int) ($cfg['default_egg_id'] ?? 0));
        }
        if (!$egg) {
            $egg = Egg::with('variables')->orderBy('id')->first();
        }
        if (!$egg) {
            throw new \RuntimeException('Egg default tidak ditemukan.');
        }

        $env = [];
        foreach (($egg->variables ?? []) as $v) {
            $env[$v->env_variable] = (string) ($v->default_value ?? '');
        }

        /** @var ServerCreationService $creator */
        $creator = app(ServerCreationService::class);
        return $creator->handle([
            'name' => mb_substr(trim($name) ?: ($user->username . '-server'), 0, 60),
            'description' => 'Provisioned via HFZZ Store',
            'owner_id' => $user->id,
            'egg_id' => $egg->id,
            'nest_id' => $egg->nest_id,
            'memory' => max(128, $ramMb),
            'swap' => max(0, (int) ($cfg['default_swap'] ?? 0)),
            'disk' => max(128, $diskMb),
            'io' => max(10, min(1000, (int) ($cfg['default_io'] ?? 500))),
            'cpu' => max(10, $cpuPct),
            'threads' => null,
            'allocation_id' => $alloc->id,
            'allocation_additional' => [],
            'image' => $this->pickImage($egg),
            'startup' => (string) $egg->startup,
            'environment' => $env,
            'database_limit' => max(0, (int) ($cfg['default_databases'] ?? 0)),
            'allocation_limit' => max(0, (int) ($cfg['default_allocations'] ?? 1)),
            'backup_limit' => max(0, (int) ($cfg['default_backups'] ?? 1)),
            'start_on_completion' => ((string) ($cfg['start_on_completion'] ?? '0')) === '1',
            'skip_scripts' => false,
            'oom_disabled' => ((string) ($cfg['oom_disabled'] ?? '1')) === '1',
        ]);
    }

    private function formatRp(int $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    private function renderPaymentReply(array $cfg, User $user, ?object $order = null): string
    {
        $tpl = trim((string) ($cfg['payment_reply_template'] ?? ''));
        if ($tpl === '') {
            $tpl = self::defaults()['payment_reply_template'];
        }
        $wa = preg_replace('/\D+/', '', (string) ($cfg['admin_wa'] ?? '628567897721'));
        $replace = [
            '{username}' => (string) $user->username,
            '{wa}' => $wa !== '' ? $wa : '628567897721',
            '{order_code}' => $order ? (string) $order->order_code : '(belum ada order)',
            '{type}' => $order ? ($order->type === 'new' ? 'Server Baru' : 'Upgrade Server') : 'Order / Upgrade',
            '{server_name}' => $order ? (string) $order->server_name : '-',
            '{ram_mb}' => $order ? (string) $order->ram_mb : '-',
            '{disk_mb}' => $order ? (string) $order->disk_mb : '-',
            '{cpu_pct}' => $order ? (string) $order->cpu_pct : '-',
            '{total}' => $order ? $this->formatRp((int) $order->total_price) : '(cek di menu Store)',
        ];
        return strtr($tpl, $replace);
    }

    private function insertPaymentAutoReply(User $user, ?object $order, array $cfg): void
    {
        $adminId = (int) (User::where('root_admin', true)->orderBy('id')->value('id') ?: 0);
        DB::table('hfzz_chat_messages')->insert([
            'user_id' => $user->id,
            'order_id' => $order ? ($order->id ?? null) : null,
            'sender_role' => 'admin',
            'sender_id' => $adminId,
            'message' => $this->renderPaymentReply($cfg, $user, $order),
            'is_read_admin' => true,
            'is_read_user' => false,
            'created_at' => now(),
        ]);
    }

    private function maybeSendKeywordAutoReply(User $user, string $msg, array $cfg): bool
    {
        if (($cfg['auto_reply_enabled'] ?? '1') !== '1' || ($cfg['auto_reply_keyword_enabled'] ?? '1') !== '1') {
            return false;
        }
        if (preg_match('/\b(sudah|udah|udh|dah)\s*(bayar|tf|transfer|kirim|lunas)|\bbukti\b|\bdone\b|\bmakasih\b|terima\s*kasih/i', $msg)) {
            return false;
        }
        if (!preg_match('/\b(bayar|pembayaran|transfer|tf|qris|dana|gopay|bca|jago|rekening|norek|rek|upgrade|buat\s*server|beli\s*server|order|sewa)\b/i', $msg)) {
            return false;
        }
        $cooldown = max(0, (int) ($cfg['auto_reply_cooldown_min'] ?? 10));
        if ($cooldown > 0) {
            $recentAdmin = DB::table('hfzz_chat_messages')
                ->where('user_id', $user->id)
                ->where('sender_role', 'admin')
                ->where('created_at', '>=', now()->subMinutes($cooldown))
                ->exists();
            if ($recentAdmin) {
                return false;
            }
        }
        $latestOrder = DB::table('hfzz_orders')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->first();

        $this->insertPaymentAutoReply($user, $latestOrder, $cfg);
        return true;
    }

    private function formatMessages($rows)
    {
        return collect($rows)->map(function ($m) {
            $hasFile = !empty($m->attachment_path);
            return [
                'id' => (int) $m->id,
                'order_id' => $m->order_id ? (int) $m->order_id : null,
                'sender_role' => (string) $m->sender_role,
                'message' => (string) $m->message,
                'attachment_url' => $hasFile ? url('/hfzz-media/chat/' . $m->id) : null,
                'created_at' => (string) ($m->created_at ?? ''),
            ];
        })->values();
    }

    private function fetchThreads()
    {
        return DB::table('hfzz_chat_messages as m')
            ->leftJoin('users as u', 'u.id', '=', 'm.user_id')
            ->select(
                'm.user_id',
                'u.username',
                'u.email',
                DB::raw('MAX(m.id) as last_id'),
                DB::raw('MAX(m.created_at) as last_at'),
                DB::raw("SUM(CASE WHEN m.sender_role = 'user' AND m.is_read_admin = 0 THEN 1 ELSE 0 END) as unread_count")
            )
            ->groupBy('m.user_id', 'u.username', 'u.email')
            ->orderByDesc('last_id')
            ->get();
    }

    private function requireAdmin(): User
    {
        $user = Auth::user();
        if (!$user || !$user->root_admin) {
            abort(403, 'Akses khusus admin.');
        }
        return $user;
    }

    /* ================= PUBLIC META & MEDIA ================= */

    public function publicMeta()
    {
        $cfg = $this->settings();
        $unreadUser = 0;
        try {
            if (Auth::check() && Schema::hasTable('hfzz_chat_messages')) {
                $unreadUser = DB::table('hfzz_chat_messages')
                    ->where('user_id', Auth::id())
                    ->where('sender_role', 'admin')
                    ->where('is_read_user', false)
                    ->count();
            }
        } catch (\Throwable $e) {}

        return response()->json([
            'register_enabled' => (($cfg['register_enabled'] ?? '1') === '1'),
            'auto_server_enabled' => (($cfg['auto_server_enabled'] ?? '1') === '1'),
            'store_enabled' => (($cfg['store_enabled'] ?? '1') === '1'),
            'free_ram_mb' => (int) ($cfg['free_ram_mb'] ?? 1536),
            'free_disk_mb' => (int) ($cfg['free_disk_mb'] ?? 2048),
            'free_cpu' => (int) ($cfg['free_cpu'] ?? 50),
            'theme' => $cfg['global_theme'],
            'is_admin' => (bool) (Auth::check() && Auth::user()->root_admin),
            'unread_user_chat' => (int) $unreadUser,
        ]);
    }

    public function chatAttachment(int $id)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        $msg = DB::table('hfzz_chat_messages')->where('id', $id)->first(['user_id', 'attachment_path']);
        if (!$msg || empty($msg->attachment_path)) {
            abort(404);
        }
        if (!$user->root_admin && (int) $msg->user_id !== (int) $user->id) {
            abort(403);
        }
        return $this->serveUpload('chat', (string) $msg->attachment_path, true);
    }

    public function qrisImage()
    {
        $cfg = $this->settings();
        if (empty($cfg['qris_image_path'])) {
            abort(404);
        }
        return $this->serveUpload('qris', (string) $cfg['qris_image_path'], false);
    }

    /* ================= REGISTER ================= */

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        $cfg = $this->settings();
        $freeAlloc = 0;
        if (!empty($cfg['default_node_id'])) {
            $freeAlloc = Allocation::where('node_id', (int) $cfg['default_node_id'])->whereNull('server_id')->count();
        }
        return view('hfzz.register', ['cfg' => $cfg, 'freeAlloc' => $freeAlloc]);
    }

    public function doRegister(Request $request)
    {
        if (Auth::check()) {
            return redirect('/');
        }
        $cfg = $this->settings();
        if (($cfg['register_enabled'] ?? '1') !== '1') {
            return back()->withInput()->with('hfzz_error', 'Pendaftaran akun sedang ditutup sementara oleh admin.');
        }

        $validator = Validator::make($request->all(), [
            'username' => ['required', 'string', 'min:3', 'max:32', 'regex:/^[a-zA-Z0-9][a-zA-Z0-9_.-]*$/', 'unique:users,username'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'name_first' => ['required', 'string', 'min:1', 'max:64'],
            'name_last' => ['nullable', 'string', 'max:64'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'server_name' => ['nullable', 'string', 'max:60'],
        ], [
            'username.regex' => 'Username hanya boleh huruf, angka, titik, strip, atau underscore (tanpa spasi).',
            'username.unique' => 'Username sudah dipakai, coba yang lain.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if ($validator->fails()) {
            return back()->withInput($request->except(['password', 'password_confirmation']))->withErrors($validator);
        }

        $ip = (string) $request->ip();
        $maxPerIp = max(0, (int) ($cfg['max_free_per_ip'] ?? 2));
        if ($maxPerIp > 0 && Schema::hasTable('hfzz_register_logs')) {
            $used = DB::table('hfzz_register_logs')->where('ip_address', $ip)->count();
            if ($used >= $maxPerIp) {
                return back()->withInput($request->except(['password', 'password_confirmation']))
                    ->with('hfzz_error', "Batas pendaftaran gratis untuk jaringan ini sudah tercapai ({$maxPerIp} akun). Hubungi admin jika butuh tambahan akun.");
            }
        }

        $autoServer = (($cfg['auto_server_enabled'] ?? '1') === '1');
        if ($autoServer) {
            $nodeId = (int) ($cfg['default_node_id'] ?? 0);
            $hasAlloc = $nodeId > 0 && Allocation::where('node_id', $nodeId)->whereNull('server_id')->exists();
            if (!$hasAlloc) {
                return back()->withInput($request->except(['password', 'password_confirmation']))
                    ->with('hfzz_error', 'Slot server gratis sedang penuh (allocation habis). Silakan chat admin via WhatsApp.');
            }
            try {
                $this->checkNodeCapacity($nodeId, (int) $cfg['free_ram_mb'], (int) $cfg['free_disk_mb'], $cfg);
            } catch (\Throwable $ce) {
                return back()->withInput($request->except(['password', 'password_confirmation']))
                    ->with('hfzz_error', 'Server gratis sementara penuh: ' . $ce->getMessage());
            }
        }

        $user = new User();
        $user->forceFill([
            'uuid' => Uuid::uuid4()->toString(),
            'username' => trim((string) $request->input('username')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'name_first' => trim((string) $request->input('name_first')),
            'name_last' => trim((string) ($request->input('name_last') ?: 'User')),
            'password' => Hash::make((string) $request->input('password')),
            'language' => 'en',
            'root_admin' => false,
            'use_totp' => false,
        ]);
        $user->save();

        $server = null;
        $serverError = null;
        if ($autoServer) {
            $srvName = trim((string) $request->input('server_name')) ?: ($user->username . '-server');
            try {
                $server = $this->createPterodactylServer(
                    $user,
                    $srvName,
                    (int) $cfg['free_ram_mb'],
                    (int) $cfg['free_disk_mb'],
                    (int) $cfg['free_cpu'],
                    !empty($cfg['default_egg_id']) ? (int) $cfg['default_egg_id'] : null,
                    $cfg
                );
            } catch (\Throwable $e) {
                Log::error('HFZZ auto-server failed for user ' . $user->id . ': ' . $e->getMessage());
                $serverError = $e->getMessage();
            }
        }

        if (Schema::hasTable('hfzz_register_logs')) {
            DB::table('hfzz_register_logs')->insert([
                'user_id' => $user->id,
                'ip_address' => $ip,
                'server_id' => $server ? $server->id : null,
                'created_at' => now(),
            ]);
        }

        Auth::login($user, true);

        if ($server) {
            return redirect('/')->with('hfzz_success', "Akun & server gratis \"{$server->name}\" aktif! (RAM {$cfg['free_ram_mb']} MB • Disk {$cfg['free_disk_mb']} MB • CPU {$cfg['free_cpu']}%).");
        }
        if ($serverError) {
            return redirect('/')->with('hfzz_error', 'Akun berhasil dibuat, tetapi server otomatis gagal diproses: ' . $serverError . '. Hubungi admin lewat menu Live Chat / Store.');
        }
        return redirect('/')->with('hfzz_success', 'Akun berhasil dibuat! Selamat datang di Dashboard.');
    }

    /* ================= USER STORE & LIVE CHAT ================= */

    public function showStore()
    {
        $user = Auth::user();
        $cfg = $this->settings();
        $servers = Server::where('owner_id', $user->id)->orderBy('id')->get();
        $orders = DB::table('hfzz_orders')->where('user_id', $user->id)->orderByDesc('id')->limit(30)->get();
        $myPendingCount = DB::table('hfzz_orders')->where('user_id', $user->id)->where('status', 'pending')->count();
        $eggs = Egg::query()->orderBy('name')->get(['id', 'name', 'nest_id']);
        $unread = DB::table('hfzz_chat_messages')
            ->where('user_id', $user->id)
            ->where('sender_role', 'admin')
            ->where('is_read_user', false)
            ->count();

        return view('hfzz.store', [
            'user' => $user,
            'cfg' => $cfg,
            'servers' => $servers,
            'orders' => $orders,
            'eggs' => $eggs,
            'unread' => $unread,
            'myPendingCount' => $myPendingCount,
            'maxRamUnits' => max(1, (int) ($cfg['max_ram_units'] ?? 32)),
            'maxDiskUnits' => max(1, (int) ($cfg['max_disk_units'] ?? 100)),
            'maxCpuUnits' => max(1, (int) ($cfg['max_cpu_units'] ?? 16)),
            'maxPending' => max(0, (int) ($cfg['max_pending_orders'] ?? 2)),
            'qrisExists' => $this->hasQris($cfg),
            'qrisVersion' => (string) ($cfg['qris_updated_at'] ?? '1'),
        ]);
    }

    public function createOrder(Request $request)
    {
        $user = Auth::user();
        $cfg = $this->settings();
        if (($cfg['store_enabled'] ?? '1') !== '1') {
            return back()->with('hfzz_error', 'Menu order sedang ditutup sementara oleh admin.');
        }

        $maxPending = max(0, (int) ($cfg['max_pending_orders'] ?? 2));
        if ($maxPending > 0) {
            $activePending = DB::table('hfzz_orders')->where('user_id', $user->id)->where('status', 'pending')->count();
            if ($activePending >= $maxPending) {
                return back()->withInput()->with('hfzz_error', "Kamu masih punya {$activePending} order pending (maksimal {$maxPending}). Selesaikan atau batalkan order lama terlebih dahulu.");
            }
        }

        $maxRamUnits = max(1, (int) ($cfg['max_ram_units'] ?? 32));
        $maxDiskUnits = max(1, (int) ($cfg['max_disk_units'] ?? 100));
        $maxCpuUnits = max(1, (int) ($cfg['max_cpu_units'] ?? 16));

        $type = $request->input('type') === 'upgrade' ? 'upgrade' : 'new';
        $ramUnits = max(0, (int) $request->input('ram_units', 0));
        $diskUnits = max(0, (int) $request->input('disk_units', 0));
        $cpuUnits = max(0, (int) $request->input('cpu_units', 0));

        if ($ramUnits > $maxRamUnits) {
            return back()->withInput()->with('hfzz_error', 'Maksimal RAM per order adalah ' . ($maxRamUnits * 500) . ' MB. Untuk spek lebih besar hubungi admin via Live Chat.');
        }
        if ($diskUnits > $maxDiskUnits) {
            return back()->withInput()->with('hfzz_error', 'Maksimal Disk per order adalah ' . ($maxDiskUnits * 500) . ' MB. Untuk spek lebih besar hubungi admin via Live Chat.');
        }
        if ($cpuUnits > $maxCpuUnits) {
            return back()->withInput()->with('hfzz_error', 'Maksimal CPU per order adalah ' . ($maxCpuUnits * 50) . '%. Untuk spek lebih besar hubungi admin via Live Chat.');
        }

        $ramMb = $ramUnits * 500;
        $diskMb = $diskUnits * 500;
        $cpuPct = $cpuUnits * 50;

        $targetServer = null;
        $serverName = trim((string) $request->input('server_name', ''));
        $eggId = $request->filled('egg_id') ? (int) $request->input('egg_id') : (!empty($cfg['default_egg_id']) ? (int) $cfg['default_egg_id'] : null);

        if ($type === 'new') {
            if ($ramUnits < 1 || $diskUnits < 1 || $cpuUnits < 1) {
                return back()->withInput()->with('hfzz_error', 'Untuk server baru minimal pilih 500 MB RAM, 500 MB Disk, dan 50% CPU.');
            }
            if ($serverName === '') {
                $serverName = $user->username . '-' . strtolower(Str::random(4));
            }
            $ramRate = (int) $cfg['ram_new_per_500mb'];
        } else {
            $targetId = (int) $request->input('target_server_id', 0);
            $targetServer = Server::where('id', $targetId)->where('owner_id', $user->id)->first();
            if (!$targetServer) {
                return back()->withInput()->with('hfzz_error', 'Pilih server milik kamu yang ingin di-upgrade.');
            }
            if ($ramUnits < 1 && $diskUnits < 1 && $cpuUnits < 1) {
                return back()->withInput()->with('hfzz_error', 'Pilih minimal 1 tambahan (RAM, Disk, atau CPU) untuk upgrade.');
            }
            $serverName = $targetServer->name;
            $eggId = $targetServer->egg_id;
            $ramRate = (int) $cfg['ram_upg_per_500mb'];
        }

        $diskRate = (int) $cfg['disk_per_500mb'];
        $cpuRate = (int) $cfg['cpu_per_50'];

        $ramPrice = $ramUnits * $ramRate;
        $diskPrice = $diskUnits * $diskRate;
        $cpuPrice = $cpuUnits * $cpuRate;
        $totalPrice = $ramPrice + $diskPrice + $cpuPrice;
        $orderCode = 'ORD-' . strtoupper(Str::random(6));
        $cleanName = mb_substr($serverName, 0, 100);

        $orderId = DB::table('hfzz_orders')->insertGetId([
            'order_code' => $orderCode,
            'user_id' => $user->id,
            'type' => $type,
            'target_server_id' => $targetServer ? $targetServer->id : null,
            'server_name' => $cleanName,
            'egg_id' => $eggId,
            'ram_mb' => $ramMb,
            'disk_mb' => $diskMb,
            'cpu_pct' => $cpuPct,
            'ram_price' => $ramPrice,
            'disk_price' => $diskPrice,
            'cpu_price' => $cpuPrice,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $labelType = $type === 'new' ? 'Server Baru' : 'Upgrade Server';
        $summary = "[ORDER {$orderCode}] {$labelType} — {$cleanName}\n"
            . ($type === 'upgrade' ? '+ ' : '') . "RAM: {$ramMb} MB (" . number_format($ramMb / 1000, 1, ',', '.') . " GB) — " . $this->formatRp($ramPrice) . "\n"
            . ($type === 'upgrade' ? '+ ' : '') . "Disk: {$diskMb} MB (" . number_format($diskMb / 1000, 1, ',', '.') . " GB) — " . $this->formatRp($diskPrice) . "\n"
            . ($type === 'upgrade' ? '+ ' : '') . "CPU: {$cpuPct}% — " . $this->formatRp($cpuPrice) . "\n"
            . "Total Bayar: " . $this->formatRp($totalPrice) . "\n"
            . "Mohon info metode pembayaran ya admin.";

        DB::table('hfzz_chat_messages')->insert([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'sender_role' => 'user',
            'sender_id' => $user->id,
            'message' => $summary,
            'is_read_admin' => false,
            'is_read_user' => true,
            'created_at' => now(),
        ]);

        if (($cfg['auto_reply_enabled'] ?? '1') === '1') {
            $orderObj = (object) [
                'id' => $orderId,
                'order_code' => $orderCode,
                'type' => $type,
                'server_name' => $cleanName,
                'ram_mb' => $ramMb,
                'disk_mb' => $diskMb,
                'cpu_pct' => $cpuPct,
                'total_price' => $totalPrice,
            ];
            $this->insertPaymentAutoReply($user, $orderObj, $cfg);
        }

        return redirect('/store?order=' . $orderCode . '#chat')
            ->with('hfzz_success', "Order {$orderCode} berhasil dibuat! Detail pembayaran sudah otomatis dibalas di Live Chat — kirim bukti transfer langsung lewat tombol lampiran di chat atau WhatsApp admin.");
    }

    public function cancelOrder(int $id)
    {
        $user = Auth::user();
        $order = DB::table('hfzz_orders')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$order) {
            return back()->with('hfzz_error', 'Order tidak ditemukan.');
        }
        if ($order->status !== 'pending') {
            return back()->with('hfzz_error', 'Hanya order pending yang bisa dibatalkan.');
        }

        DB::table('hfzz_orders')->where('id', $id)->update([
            'status' => 'cancelled',
            'admin_note' => 'Dibatalkan oleh member.',
            'updated_at' => now(),
        ]);

        DB::table('hfzz_chat_messages')->insert([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'sender_role' => 'user',
            'sender_id' => $user->id,
            'message' => "[BATAL {$order->order_code}] Order ini dibatalkan oleh saya.",
            'is_read_admin' => false,
            'is_read_user' => true,
            'created_at' => now(),
        ]);

        return back()->with('hfzz_success', "Order {$order->order_code} berhasil dibatalkan.");
    }

    public function userChatMessages()
    {
        $user = Auth::user();
        DB::table('hfzz_chat_messages')
            ->where('user_id', $user->id)
            ->where('sender_role', 'admin')
            ->where('is_read_user', false)
            ->update(['is_read_user' => true]);

        $rows = DB::table('hfzz_chat_messages')
            ->where('user_id', $user->id)
            ->orderBy('id')
            ->limit(150)
            ->get(['id', 'order_id', 'sender_role', 'message', 'attachment_path', 'created_at']);

        return response()->json(['messages' => $this->formatMessages($rows)]);
    }

    public function userChatSend(Request $request)
    {
        $user = Auth::user();
        $cfg = $this->settings();
        $msg = trim((string) $request->input('message', ''));
        $hasFile = $request->hasFile('image');

        if ($msg === '' && !$hasFile) {
            return response()->json(['error' => 'Tulis pesan atau pilih gambar bukti transfer dulu.'], 422);
        }

        $attachmentName = null;
        if ($hasFile) {
            $v = Validator::make($request->all(), [
                'image' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            ], [
                'image.image' => 'File lampiran harus berupa gambar.',
                'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
                'image.max' => 'Ukuran gambar maksimal 6 MB.',
            ]);
            if ($v->fails()) {
                return response()->json(['error' => $v->errors()->first()], 422);
            }
            try {
                $attachmentName = $this->saveImageUpload($request->file('image'), 'chat', 'u' . $user->id);
            } catch (\Throwable $e) {
                return response()->json(['error' => $e->getMessage()], 422);
            }
        }

        if ($msg === '' && $attachmentName) {
            $msg = '[Bukti Transfer / Lampiran Gambar]';
        }
        $msg = mb_substr($msg, 0, 1500);

        $id = DB::table('hfzz_chat_messages')->insertGetId([
            'user_id' => $user->id,
            'order_id' => $request->filled('order_id') ? (int) $request->input('order_id') : null,
            'sender_role' => 'user',
            'sender_id' => $user->id,
            'message' => $msg,
            'attachment_path' => $attachmentName,
            'is_read_admin' => false,
            'is_read_user' => true,
            'created_at' => now(),
        ]);

        // Jangan balas template pembayaran otomatis saat user baru saja mengirim gambar bukti transfer
        $autoReplied = (!$hasFile) ? $this->maybeSendKeywordAutoReply($user, $msg, $cfg) : false;

        return response()->json(['ok' => true, 'id' => $id, 'auto_replied' => $autoReplied]);
    }

    /* ================= ADMIN PANEL ================= */

    public function adminStats()
    {
        $this->requireAdmin();
        $pending = DB::table('hfzz_orders')->where('status', 'pending')->count();
        $unread = DB::table('hfzz_chat_messages')
            ->where('sender_role', 'user')
            ->where('is_read_admin', false)
            ->count();
        return response()->json(['pending_orders' => $pending, 'unread_chats' => $unread]);
    }

    public function adminThreads()
    {
        $this->requireAdmin();
        $threads = $this->fetchThreads()->map(function ($t) {
            return [
                'user_id' => (int) $t->user_id,
                'username' => $t->username ?: null,
                'email' => $t->email ?: null,
                'deleted' => empty($t->username),
                'last_at' => (string) ($t->last_at ?? ''),
                'unread_count' => (int) $t->unread_count,
            ];
        })->values();

        return response()->json([
            'threads' => $threads,
            'pending_orders' => DB::table('hfzz_orders')->where('status', 'pending')->count(),
            'unread_total' => (int) $threads->sum('unread_count'),
        ]);
    }

    public function adminIndex(Request $request)
    {
        $this->requireAdmin();
        $cfg = $this->settings();

        $orders = DB::table('hfzz_orders as o')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->select('o.*', 'u.username', 'u.email')
            ->orderByRaw("CASE WHEN o.status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('o.id')
            ->limit(100)
            ->get();

        $threads = $this->fetchThreads();
        $allUsers = User::query()->orderBy('username')->get(['id', 'username', 'email']);
        $activeChatUser = (int) $request->query('chat', $threads->first()->user_id ?? 0);
        $activeUserObj = $activeChatUser > 0 ? User::find($activeChatUser) : null;
        $unreadTotal = (int) $threads->sum('unread_count');
        $pendingTotal = DB::table('hfzz_orders')->where('status', 'pending')->count();

        return view('hfzz.admin-store', [
            'cfg' => $cfg,
            'orders' => $orders,
            'threads' => $threads,
            'allUsers' => $allUsers,
            'activeChatUser' => $activeChatUser,
            'activeUserObj' => $activeUserObj,
            'unreadTotal' => $unreadTotal,
            'pendingTotal' => $pendingTotal,
        ]);
    }

    public function adminSettings()
    {
        $this->requireAdmin();
        $cfg = $this->settings();
        $nodes = Node::query()->orderBy('name')->get(['id', 'name']);
        $nests = Nest::query()->orderBy('name')->get(['id', 'name']);
        $eggs = Egg::query()->orderBy('name')->get(['id', 'name', 'nest_id']);
        $pendingTotal = DB::table('hfzz_orders')->where('status', 'pending')->count();
        $unreadTotal = DB::table('hfzz_chat_messages')
            ->where('sender_role', 'user')
            ->where('is_read_admin', false)
            ->count();

        return view('hfzz.admin-settings', [
            'cfg' => $cfg,
            'nodes' => $nodes,
            'nests' => $nests,
            'eggs' => $eggs,
            'pendingTotal' => $pendingTotal,
            'unreadTotal' => $unreadTotal,
            'qrisExists' => $this->hasQris($cfg),
            'qrisVersion' => (string) ($cfg['qris_updated_at'] ?? '1'),
            'defaultTemplate' => self::defaults()['payment_reply_template'],
        ]);
    }

    public function adminApproveOrder(Request $request, int $id)
    {
        $admin = $this->requireAdmin();
        $cfg = $this->settings();
        $note = trim((string) $request->input('admin_note', ''));

        $order = DB::table('hfzz_orders')->where('id', $id)->first();
        if (!$order) {
            return back()->with('hfzz_error', 'Order tidak ditemukan.');
        }
        if ($order->status !== 'pending') {
            return back()->with('hfzz_error', 'Order ini sudah diproses atau dibatalkan sebelumnya.');
        }

        $owner = User::find($order->user_id);
        if (!$owner) {
            return back()->with('hfzz_error', 'Akun user sudah dihapus (User #' . $order->user_id . '). Hapus order ini jika tidak dipakai.');
        }

        $execNote = '';
        $createdServerId = null;

        try {
            if ($order->type === 'new') {
                $server = $this->createPterodactylServer(
                    $owner,
                    (string) $order->server_name,
                    (int) $order->ram_mb,
                    (int) $order->disk_mb,
                    (int) $order->cpu_pct,
                    $order->egg_id ? (int) $order->egg_id : null,
                    $cfg
                );
                $createdServerId = $server->id;
                $execNote = "Server baru \"{$server->name}\" berhasil dibuat.";
            } else {
                $server = Server::find($order->target_server_id);
                if (!$server) {
                    return back()->with('hfzz_error', 'Server target upgrade sudah tidak ada.');
                }
                $this->checkNodeCapacity((int) $server->node_id, (int) $order->ram_mb, (int) $order->disk_mb, $cfg);

                $newMem = (int) $server->memory + (int) $order->ram_mb;
                $newDisk = (int) $server->disk + (int) $order->disk_mb;
                $newCpu = (int) $server->cpu + (int) $order->cpu_pct;

                $server->forceFill([
                    'memory' => $newMem,
                    'disk' => $newDisk,
                    'cpu' => $newCpu,
                ])->save();

                $wingsNote = '';
                try {
                    app(DaemonServerRepository::class)->setServer($server)->sync();
                } catch (\Throwable $we) {
                    Log::warning('HFZZ Wings sync warning for server ' . $server->id . ': ' . $we->getMessage());
                    $wingsNote = ' (Catatan: sync Wings sedang menunggu koneksi, restart server agar limit baru terbaca)';
                }

                $createdServerId = $server->id;
                $execNote = "Upgrade \"{$server->name}\" selesai -> RAM {$newMem} MB, Disk {$newDisk} MB, CPU {$newCpu}%{$wingsNote}.";
            }
        } catch (\Throwable $e) {
            Log::error('HFZZ approve order failed #' . $id . ': ' . $e->getMessage());
            return back()->with('hfzz_error', 'Gagal mengeksekusi order: ' . $e->getMessage());
        }

        $finalNote = trim($execNote . ($note !== '' ? ' | ' . $note : ''));

        DB::table('hfzz_orders')->where('id', $id)->update([
            'status' => 'approved',
            'created_server_id' => $createdServerId,
            'admin_note' => $finalNote,
            'updated_at' => now(),
        ]);

        DB::table('hfzz_chat_messages')->insert([
            'user_id' => $owner->id,
            'order_id' => $order->id,
            'sender_role' => 'admin',
            'sender_id' => $admin->id,
            'message' => "[APPROVED {$order->order_code}] {$finalNote} Silakan cek dashboard server kamu.",
            'is_read_admin' => true,
            'is_read_user' => false,
            'created_at' => now(),
        ]);

        return back()->with('hfzz_success', "Order {$order->order_code} disetujui! {$execNote}");
    }

    public function adminRejectOrder(Request $request, int $id)
    {
        $admin = $this->requireAdmin();
        $note = trim((string) $request->input('admin_note', 'Ditolak oleh admin.'));

        $order = DB::table('hfzz_orders')->where('id', $id)->first();
        if (!$order || $order->status !== 'pending') {
            return back()->with('hfzz_error', 'Order tidak ditemukan atau sudah diproses.');
        }

        DB::table('hfzz_orders')->where('id', $id)->update([
            'status' => 'rejected',
            'admin_note' => $note,
            'updated_at' => now(),
        ]);

        DB::table('hfzz_chat_messages')->insert([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'sender_role' => 'admin',
            'sender_id' => $admin->id,
            'message' => "[REJECTED {$order->order_code}] {$note}",
            'is_read_admin' => true,
            'is_read_user' => false,
            'created_at' => now(),
        ]);

        return back()->with('hfzz_success', "Order {$order->order_code} ditolak.");
    }

    public function adminDeleteOrder(int $id)
    {
        $this->requireAdmin();
        $order = DB::table('hfzz_orders')->where('id', $id)->first();
        if (!$order) {
            return back()->with('hfzz_error', 'Order tidak ditemukan.');
        }
        DB::table('hfzz_orders')->where('id', $id)->delete();
        return back()->with('hfzz_success', "Order {$order->order_code} berhasil dihapus.");
    }

    public function adminChatMessages(int $userId)
    {
        $this->requireAdmin();
        DB::table('hfzz_chat_messages')
            ->where('user_id', $userId)
            ->where('sender_role', 'user')
            ->where('is_read_admin', false)
            ->update(['is_read_admin' => true]);

        $rows = DB::table('hfzz_chat_messages')
            ->where('user_id', $userId)
            ->orderBy('id')
            ->limit(200)
            ->get(['id', 'order_id', 'sender_role', 'message', 'attachment_path', 'created_at']);

        return response()->json(['messages' => $this->formatMessages($rows)]);
    }

    public function adminChatSend(Request $request, int $userId)
    {
        $admin = $this->requireAdmin();
        $msg = trim((string) $request->input('message', ''));
        $hasFile = $request->hasFile('image');

        if ($msg === '' && !$hasFile) {
            return response()->json(['error' => 'Tulis pesan atau pilih gambar dulu.'], 422);
        }

        $attachmentName = null;
        if ($hasFile) {
            $v = Validator::make($request->all(), [
                'image' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            ], [
                'image.image' => 'File lampiran harus berupa gambar.',
                'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
                'image.max' => 'Ukuran gambar maksimal 6 MB.',
            ]);
            if ($v->fails()) {
                return response()->json(['error' => $v->errors()->first()], 422);
            }
            try {
                $attachmentName = $this->saveImageUpload($request->file('image'), 'chat', 'a' . $admin->id);
            } catch (\Throwable $e) {
                return response()->json(['error' => $e->getMessage()], 422);
            }
        }

        if ($msg === '' && $attachmentName) {
            $msg = '[Lampiran Gambar Admin]';
        }
        $msg = mb_substr($msg, 0, 1500);

        $id = DB::table('hfzz_chat_messages')->insertGetId([
            'user_id' => $userId,
            'order_id' => null,
            'sender_role' => 'admin',
            'sender_id' => $admin->id,
            'message' => $msg,
            'attachment_path' => $attachmentName,
            'is_read_admin' => true,
            'is_read_user' => false,
            'created_at' => now(),
        ]);

        return response()->json(['ok' => true, 'id' => $id]);
    }

    public function adminClearChat(int $userId)
    {
        $this->requireAdmin();
        $files = DB::table('hfzz_chat_messages')
            ->where('user_id', $userId)
            ->whereNotNull('attachment_path')
            ->pluck('attachment_path');
        foreach ($files as $f) {
            $this->deleteUpload('chat', (string) $f);
        }
        $deleted = DB::table('hfzz_chat_messages')->where('user_id', $userId)->delete();
        return redirect('/admin/hfzz-store#inbox')->with('hfzz_success', "Riwayat chat User #{$userId} ({$deleted} pesan) & lampiran berhasil dihapus.");
    }

    public function adminSaveTheme(Request $request)
    {
        $this->requireAdmin();
        $theme = ($request->input('theme') === 'liquid') ? 'liquid' : 'zine';
        DB::table('hfzz_store_settings')->updateOrInsert(['key' => 'global_theme'], ['value' => $theme]);
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'theme' => $theme]);
        }
        return back()->with('hfzz_success', 'Tema global panel diubah ke ' . strtoupper($theme) . ' (berlaku untuk semua member).');
    }

    public function adminSaveSettings(Request $request)
    {
        $this->requireAdmin();
        $boolKeys = [
            'register_enabled',
            'auto_server_enabled',
            'store_enabled',
            'auto_reply_enabled',
            'auto_reply_keyword_enabled',
            'check_node_capacity',
            'start_on_completion',
            'oom_disabled',
        ];
        $intKeys = [
            'auto_reply_cooldown_min',
            'max_free_per_ip', 'max_pending_orders',
            'free_ram_mb', 'free_disk_mb', 'free_cpu',
            'ram_new_per_500mb', 'ram_upg_per_500mb', 'disk_per_500mb', 'cpu_per_50',
            'default_node_id', 'default_nest_id', 'default_egg_id',
            'default_databases', 'default_allocations', 'default_backups',
            'default_swap', 'default_io',
        ];
        $minOneKeys = ['max_ram_units', 'max_disk_units', 'max_cpu_units'];

        $updates = [];
        foreach ($boolKeys as $k) {
            $updates[$k] = $request->boolean($k) ? '1' : '0';
        }
        foreach ($intKeys as $k) {
            $updates[$k] = (string) max(0, (int) $request->input($k, 0));
        }
        foreach ($minOneKeys as $k) {
            $updates[$k] = (string) max(1, (int) $request->input($k, 1));
        }

        // Handle upload / hapus gambar QRIS
        $oldQris = (string) (DB::table('hfzz_store_settings')->where('key', 'qris_image_path')->value('value') ?? '');
        if ($request->hasFile('qris_image')) {
            $v = Validator::make($request->all(), [
                'qris_image' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            ], [
                'qris_image.image' => 'File QRIS harus berupa gambar.',
                'qris_image.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WEBP.',
                'qris_image.max' => 'Ukuran gambar QRIS maksimal 4 MB.',
            ]);
            if ($v->fails()) {
                return back()->with('hfzz_error', $v->errors()->first());
            }
            try {
                $newQris = $this->saveImageUpload($request->file('qris_image'), 'qris', 'qris');
                if ($oldQris !== '') {
                    $this->deleteUpload('qris', $oldQris);
                }
                $updates['qris_image_path'] = $newQris;
                $updates['qris_updated_at'] = (string) time();
            } catch (\Throwable $e) {
                return back()->with('hfzz_error', 'Gagal upload QRIS: ' . $e->getMessage());
            }
        } elseif ($request->boolean('remove_qris')) {
            if ($oldQris !== '') {
                $this->deleteUpload('qris', $oldQris);
            }
            $updates['qris_image_path'] = '';
            $updates['qris_updated_at'] = '0';
        }

        $wa = preg_replace('/\D+/', '', (string) $request->input('admin_wa', '628567897721'));
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $updates['admin_wa'] = $wa !== '' ? $wa : '628567897721';
        $updates['global_theme'] = ($request->input('global_theme') === 'liquid') ? 'liquid' : 'zine';
        $updates['payment_info'] = mb_substr(trim((string) $request->input('payment_info', '')), 0, 1000);
        $tplRaw = str_replace("\r\n", "\n", (string) $request->input('payment_reply_template', ''));
        $updates['payment_reply_template'] = mb_substr(trim($tplRaw), 0, 2500);
        $updates['register_notice'] = mb_substr(trim((string) $request->input('register_notice', '')), 0, 500);
        $updates['store_notice'] = mb_substr(trim((string) $request->input('store_notice', '')), 0, 500);

        if (!empty($updates['default_egg_id'])) {
            $egg = Egg::find((int) $updates['default_egg_id']);
            if ($egg) {
                $updates['default_nest_id'] = (string) $egg->nest_id;
            }
        }

        foreach ($updates as $k => $v) {
            DB::table('hfzz_store_settings')->updateOrInsert(['key' => $k], ['value' => $v]);
        }

        return redirect('/admin/hfzz-store/settings')->with('hfzz_success', 'Semua Settings Store, QRIS, Limit Order & Template Auto-Reply berhasil disimpan.');
    }
}
