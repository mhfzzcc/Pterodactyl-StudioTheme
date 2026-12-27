#!/usr/bin/env bash
set -euo pipefail

if [ "${EUID:-$(id -u)}" -ne 0 ]; then
  echo "Jalankan script ini dengan sudo / root."
  exit 1
fi

PANEL_DIR="${1:-/var/www/pterodactyl}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PAYLOAD="$SCRIPT_DIR/payload"
BACKUP_DIR="/root/theme-studio-backup-$(date +%Y%m%d-%H%M%S)"

if [ ! -d "$PANEL_DIR/app" ] || [ ! -d "$PANEL_DIR/resources/views" ]; then
  echo "Panel Pterodactyl tidak ditemukan di: $PANEL_DIR"
  exit 1
fi

if [ ! -d "$PAYLOAD" ]; then
  echo "Folder payload tidak ditemukan di: $PAYLOAD"
  exit 1
fi

echo "[1/6] Backup file yang akan ditimpa ke $BACKUP_DIR"
mkdir -p "$BACKUP_DIR"
for f in \
  "resources/views/templates/wrapper.blade.php" \
  "resources/views/layouts/admin.blade.php" \
  "routes/base.php" \
  "routes/admin.php" \
  "app/Http/Controllers/Admin/LiquidGlassController.php" \
  "app/Http/Controllers/Base/LiquidVpsController.php" \
  "app/Http/Controllers/HfzzStoreController.php" \
  "resources/views/admin/liquid-glass.blade.php" \
  "resources/views/partials/liquid-head.blade.php" \
  "public/liquid-theme.json"
do
  if [ -f "$PANEL_DIR/$f" ]; then
    mkdir -p "$BACKUP_DIR/$(dirname "$f")"
    cp -a "$PANEL_DIR/$f" "$BACKUP_DIR/$f"
  fi
done

echo "[2/6] Copy payload ke $PANEL_DIR"
cp -a "$PAYLOAD/." "$PANEL_DIR/"

# Pertahankan liquid-theme.json lama jika sebelumnya sudah ada (agar update tidak mereset tema)
if [ -f "$BACKUP_DIR/public/liquid-theme.json" ]; then
  cp -a "$BACKUP_DIR/public/liquid-theme.json" "$PANEL_DIR/public/liquid-theme.json"
  echo "  = liquid-theme.json lama dipertahankan (backup tersimpan)"
fi

echo "[3/6] Patch routes/base.php (/liquid-api/vps-info & pengecualian SPA)"
python3 - "$PANEL_DIR/routes/base.php" <<'PY'
import re, sys
from pathlib import Path

p = Path(sys.argv[1])
s = p.read_text(encoding='utf-8')
changed = False

line = "Route::get('/liquid-api/vps-info', [\\Pterodactyl\\Http\\Controllers\\Base\\LiquidVpsController::class, 'show'])->name('base.liquid-vps');\n"
if 'base.liquid-vps' not in s:
    m = re.search(r"Route::get\('/\{react\}'", s)
    s = (s[:m.start()] + line + "\n" + s[m.start():]) if m else (s.rstrip() + "\n\n" + line)
    changed = True
    print("  + route base.liquid-vps ditambahkan")
else:
    print("  = route base.liquid-vps sudah ada")

def patch_react_where(m):
    global changed
    q1, q2, pat = m.group(1), m.group(2), m.group(3)
    needed = ["register", "store", "support-chat"]
    missing = [x for x in needed if not re.search(rf"(?<![a-z0-9-]){re.escape(x)}(?![a-z0-9-])", pat)]
    if not missing:
        return m.group(0)
    gm = re.search(r"(\((?:api|auth|admin|daemon)[^)]*)\)", pat)
    if gm:
        new_pat = pat[:gm.end(1)] + "|" + "|".join(missing) + pat[gm.end(1):]
        changed = True
        print("  + pengecualian SPA ditambahkan:", ", ".join(missing))
        return f"->where({q1}react{q1}, {q2}{new_pat}{q2})"
    return m.group(0)

s = re.sub(r"->where\(\s*(['\"])react\1\s*,\s*(['\"])([^'\"]+)\2\s*\)", patch_react_where, s)

if changed:
    p.write_text(s, encoding='utf-8')
PY

echo "[4/6] Patch routes/admin.php (/admin/liquid-glass)"
python3 - "$PANEL_DIR/routes/admin.php" <<'PY'
import sys
from pathlib import Path

p = Path(sys.argv[1])
s = p.read_text(encoding='utf-8')

if 'admin.liquid-glass' not in s:
    block = """
/*
|--------------------------------------------------------------------------
| Liquid Glass Theme Customizer Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'liquid-glass'], function () {
    Route::get('/', [\\Pterodactyl\\Http\\Controllers\\Admin\\LiquidGlassController::class, 'index'])->name('admin.liquid-glass');
    Route::post('/', [\\Pterodactyl\\Http\\Controllers\\Admin\\LiquidGlassController::class, 'update'])->name('admin.liquid-glass.update');
    Route::post('/reset', [\\Pterodactyl\\Http\\Controllers\\Admin\\LiquidGlassController::class, 'reset'])->name('admin.liquid-glass.reset');
});
"""
    p.write_text(s.rstrip() + "\n" + block, encoding='utf-8')
    print("  + route admin.liquid-glass ditambahkan")
else:
    print("  = route admin.liquid-glass sudah ada")
PY

echo "[5/6] Pastikan partial liquid-head di-include di wrapper & layout admin"
python3 - "$PANEL_DIR" <<'PY'
import sys
from pathlib import Path

root = Path(sys.argv[1])
targets = [
    root / "resources/views/templates/wrapper.blade.php",
    root / "resources/views/layouts/admin.blade.php",
]
inc = "@include('partials.liquid-head')"
for t in targets:
    if not t.exists():
        continue
    s = t.read_text(encoding='utf-8')
    if inc in s:
        print(f"  = sudah ada di {t.name}")
        continue
    if "</head>" in s:
        s = s.replace("</head>", f"    {inc}\n</head>", 1)
        t.write_text(s, encoding='utf-8')
        print(f"  + ditambahkan ke {t.name}")
    else:
        print(f"  ! </head> tidak ketemu di {t.name}, cek manual")
PY

echo "[6/6] Set permission & refresh cache Laravel"
mkdir -p "$PANEL_DIR/public/liquid-assets"

for rel in \
  "public/vendor" \
  "public/liquid-assets" \
  "public/liquid-dynamic.css" \
  "public/theme-zine.css" \
  "public/liquid-glass.css" \
  "public/liquid-glass-admin.css" \
  "public/liquid-v2.css" \
  "public/liquid-v2.js" \
  "public/liquid-console.css" \
  "public/liquid-console.js" \
  "public/liquid-brand.js" \
  "public/liquid-motion.js" \
  "public/liquid-vps.js" \
  "public/liquid-theme.json" \
  "public/hfzz-store.css" \
  "public/hfzz-drawer.js" \
  "public/hfzz-links.js" \
  "app/Http/Controllers/Base/LiquidVpsController.php" \
  "app/Http/Controllers/Admin/LiquidGlassController.php" \
  "app/Http/Controllers/HfzzStoreController.php" \
  "resources/views/partials/liquid-head.blade.php" \
  "resources/views/admin/liquid-glass.blade.php" \
  "resources/views/hfzz"
do
  if [ -e "$PANEL_DIR/$rel" ]; then
    chown -R www-data:www-data "$PANEL_DIR/$rel"
  fi
done

chmod -R 775 "$PANEL_DIR/public/liquid-assets"
if [ -f "$PANEL_DIR/public/liquid-theme.json" ]; then
  chmod 664 "$PANEL_DIR/public/liquid-theme.json"
fi

# Catatan: route HfzzStoreController & php artisan migrate belum disisipkan otomatis di sini.
(cd "$PANEL_DIR" && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear && sudo -u www-data php artisan view:cache)
echo "Selesai! Backup ada di: $BACKUP_DIR"
