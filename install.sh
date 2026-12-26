#!/usr/bin/env bash
set -euo pipefail

PANEL_DIR="${1:-/var/www/pterodactyl}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PAYLOAD="$SCRIPT_DIR/payload"
BACKUP_DIR="/root/theme-studio-backup-$(date +%Y%m%d-%H%M%S)"

if [ ! -d "$PANEL_DIR/app" ] || [ ! -d "$PANEL_DIR/resources/views" ]; then
  echo "Panel Pterodactyl tidak ditemukan di: $PANEL_DIR"
  exit 1
fi

echo "[1/5] Backup file yang akan ditimpa ke $BACKUP_DIR"
mkdir -p "$BACKUP_DIR"
for f in \
  "resources/views/templates/wrapper.blade.php" \
  "resources/views/layouts/admin.blade.php" \
  "routes/base.php" \
  "routes/admin.php" \
  "app/Http/Controllers/Admin/LiquidGlassController.php" \
  "resources/views/admin/liquid-glass.blade.php" \
  "resources/views/partials/liquid-head.blade.php"
do
  if [ -f "$PANEL_DIR/$f" ]; then
    mkdir -p "$BACKUP_DIR/$(dirname "$f")"
    cp -a "$PANEL_DIR/$f" "$BACKUP_DIR/$f"
  fi
done

echo "[2/5] Copy payload tema ke $PANEL_DIR"
cp -a "$PAYLOAD/." "$PANEL_DIR/"

echo "[3/5] Pastikan route /liquid-api/vps-info terdaftar di routes/base.php"
python3 - "$PANEL_DIR/routes/base.php" <<'PY'
import re, sys
from pathlib import Path

p = Path(sys.argv[1])
s = p.read_text(encoding='utf-8')
line = "Route::get('/liquid-api/vps-info', [\\Pterodactyl\\Http\\Controllers\\Base\\LiquidVpsController::class, 'show'])->name('base.liquid-vps');\n"
if 'base.liquid-vps' not in s:
    m = re.search(r"Route::get\('/\{react\}'", s)
    s = (s[:m.start()] + line + "\n" + s[m.start():]) if m else (s.rstrip() + "\n\n" + line)
    p.write_text(s, encoding='utf-8')
    print("  + route base.liquid-vps ditambahkan")
else:
    print("  = route base.liquid-vps sudah ada")
PY

echo "[4/5] Pastikan partial liquid-head di-include di wrapper & layout admin"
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

echo "[5/5] Set permission & clear cache Laravel"
chown -R www-data:www-data \
  "$PANEL_DIR/public/vendor" \
  "$PANEL_DIR/public/liquid-dynamic.css" \
  "$PANEL_DIR/public/theme-zine.css" \
  "$PANEL_DIR/public/liquid-brand.js" \
  "$PANEL_DIR/public/liquid-motion.js" \
  "$PANEL_DIR/public/liquid-vps.js" \
  "$PANEL_DIR/app/Http/Controllers/Base/LiquidVpsController.php" \
  "$PANEL_DIR/app/Http/Controllers/Admin/LiquidGlassController.php" \
  "$PANEL_DIR/resources/views/partials/liquid-head.blade.php" \
  "$PANEL_DIR/resources/views/admin/liquid-glass.blade.php" 2>/dev/null || true

if [ -f "$PANEL_DIR/public/liquid-theme.json" ]; then
  chown www-data:www-data "$PANEL_DIR/public/liquid-theme.json"
  chmod 664 "$PANEL_DIR/public/liquid-theme.json"
fi

(cd "$PANEL_DIR" && sudo -u www-data php artisan route:clear && sudo -u www-data php artisan view:clear)
echo "Selesai! Backup ada di: $BACKUP_DIR"
