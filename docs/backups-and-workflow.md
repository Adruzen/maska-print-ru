# Резервные копии, Git-репозиторий и правила работы со Staging

Руководство по безопасному резервному копированию, версионированию кода и развёртыванию тестового стенда (Staging).

---

## 1. Локальные резервные копии (`backup/`)

Папка `backup/` находится в корне рабочей директории проекта и **исключена из Git** (`.gitignore`).

- **Актуальный базовый снапшот:** `backup/2026-12-08/`
  - `backup/2026-12-08/docs/` — полная файловая копия `/home/h906171815/maska-print.ru/docs/` (`11 549` файлов, `772 МБ`).
  - `backup/2026-12-08/h906171815_db.sql.gz` — чистый сжатый SQL-дамп боевой базы `h906171815_db` (`754 КБ`).

### Как снять свежую резервную копию по SSH (`maska-host`)

1. **Чистый дамп боевой БД (`mysqldump` без PHP-предупреждений, с меткой времени и защитой от битого архива):**
   *(На виртуальном хостинге RU-CENTER у пользователя БД нет глобальной привилегии `PROCESS`, поэтому флаг `--no-tablespaces` предотвращает лишнее предупреждение в `stderr`. Метка времени `ЧЧММСС` и запись через `.tmp` с `pipefail` гарантируют, что дамп не перезапишет более ранние снимки за тот же день и не создаст пустой `.gz` при ошибке сети/БД.)*
   ```bash
   (
     set -euo pipefail
     DATE=$(date +%F)
     STAMP=$(date +%H%M%S)
     DUMP_FILE="backup/$DATE/h906171815_db_${STAMP}.sql.gz"
     mkdir -p "backup/$DATE"
     trap 'rm -f "${DUMP_FILE}.tmp"' EXIT
     ssh maska-host 'bash -se' << 'EOF' > "${DUMP_FILE}.tmp"
   set -euo pipefail
   DB_ENV="$(php -r '
     $c = file_get_contents("/home/h906171815/maska-print.ru/docs/wp-config.php");
     foreach (["DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"] as $k) {
       if (!preg_match("/define\(\s*[\x27\"]" . $k . "[\x27\"]\s*,\s*[\x27\"]([^\x27\"]*)[\x27\"]\s*\)/", $c, $m)) {
         fwrite(STDERR, "Missing $k in wp-config.php\n"); exit(1);
       }
       echo $k . "=" . escapeshellarg($m[1]) . "\n";
     }
   ')"
   eval "$DB_ENV"
   MYSQL_PWD="$DB_PASSWORD" mysqldump --no-tablespaces --single-transaction --quick --add-drop-table \
     -h "$DB_HOST" -u "$DB_USER" "$DB_NAME" | gzip -c
   EOF
     mv "${DUMP_FILE}.tmp" "$DUMP_FILE"
     ls -lh "$DUMP_FILE"
   )
   ```
2. **Полная синхронизация файлов с сервера на локальный NTFS-диск (при снятии полного снапшота, включая медиафайлы):**
   *(Рабочая папка расположена на NTFS-разделе `/run/media/alex/Хранилище 3Гб/...`, поэтому используется `-rltz` вместо `-a`, чтобы `rsync` не пытался менять POSIX-владельцев/права на NTFS.)*
   ```bash
   DATE=$(date +%F)
   mkdir -p "backup/$DATE/docs"
   rsync -rltz --delete maska-host:/home/h906171815/maska-print.ru/docs/ "backup/$DATE/docs/"
   ```

---

## 2. Репозиторий Git (`Adruzen/maska-print-ru`)

- **Remote `origin`:** `git@github.com:Adruzen/maska-print-ru.git` (ветка `main`).
- **Что хранится в Git:** документация (`AGENTS.md`, `docs/`, `notes.md`) и полный код **боевого** сайта (Production) в папке `site/`: ядро WordPress, плагины, темы, а также автономный код в `site/custom/` и `site/test/` (кроме `site/custom/isbn-manager.php`, содержащего открытые пароли к исторической БД, и SQL-дампов `custom/db-backup-*.sql`). Тестовый стенд (Staging) и отдельные ветки под него в Git не хранятся.
- **Исключения и регламент коммитов:** перечень запрещённых к коммиту файлов задан в `.gitignore`, а обязательный порядок действий до/после изменений (Git + дамп БД + синхронизация `site/`) закреплён в [AGENTS.md](../AGENTS.md).

---

## 3. Тестовый стенд (Staging) на хостинге RU-CENTER

Тестовый стенд развёрнут на том же хостинге `h906171815` (100% совпадение версий PHP 8.2, `openresty`, MySQL 5.6 и лимитов памяти) для безопасной проверки изменений кода, темы, плагинов и обновлений.

### 3.1. Параметры развёрнутого Staging-стенда

> [!IMPORTANT]
> Все пароли (HTTP Basic Auth, MySQL `h906171815_stage`, WordPress `stage_admin`) переданы пользователю и **не хранятся в Git-репозитории**.

- **URL сайта и админки:** `http://h906171815.nichost.ru/` (`wp-admin`: `http://h906171815.nichost.ru/wp-admin/`)
- **Корневая директория (Document Root):** `/home/h906171815/h906171815.nichost.ru/docs`
  *(Исходные статические заглушки хостинга `index.html` и `index.html.bak` сохранены в `/home/h906171815/h906171815.nichost.ru/placeholder_backup/`.)*
- **Изолированная база данных:**
  - Сервер: `h906171815.mysql`
  - Имя БД: `h906171815_stage`
  - Пользователь БД: `h906171815_stage` (права выданы строго на `h906171815_stage`, без доступа к `h906171815_db`)
  - Конфигурация подключения: `/home/h906171815/h906171815.nichost.ru/docs/wp-config.php` (`chmod 640`)
- **Защита доступа и блокировка индексации:**
  - **HTTP Basic Auth:** логин `staging`, файл паролей вынесен за пределы веб-корня (`/home/h906171815/h906171815.nichost.ru/.htpasswd`, `chmod 640`), правила размещены вверху `/home/h906171815/h906171815.nichost.ru/docs/.htaccess` в блоке `# BEGIN Staging Protection ... # END Staging Protection`, добавляющем также заголовок `X-Robots-Tag: noindex, nofollow, noarchive`.
  - **Запрет индексации:** в БД выставлено `blog_public = 0`, физический `/home/h906171815/h906171815.nichost.ru/docs/robots.txt` перезаписан на `User-agent: *` / `Disallow: /`, а файлы верификации поисковиков (`google*.html`, `yandex_*.html`, `ktoprodvinul_*.txt`), `sitemap.xml` и старые корневые архивы (`*.zip`) исключены при копировании.
- **Изоляция исходящей почты:**
  - Создан mu-плагин `/home/h906171815/h906171815.nichost.ru/docs/wp-content/mu-plugins/staging-isolation.php`, который:
    - перехватывает все вызовы `wp_mail()` через фильтр `pre_wp_mail` (с резервной очисткой получателей в `phpmailer_init`), записывает письма в `/home/h906171815/h906171815.nichost.ru/logs/staging-mail.log` и возвращает `true` без реальной отправки менеджерам;
    - отключает WP Application Passwords (`wp_is_application_passwords_available`), чтобы заголовок HTTP Basic Auth не конфликтовал с REST API и формами `Contact Form 7`;
    - добавляет красный индикатор `[STAGING — ТЕСТОВЫЙ СТЕНД (почта заглушена)]` в верхний админ-бар WordPress.
  - В унаследованных автономных скриптах вне WP (`custom/isbn-manager.php` и `test/*.php`, `test/calculator.html`) на Staging прямые вызовы `mail()` отключены (логируются без отправки), а каталог `docs/test/` дополнительно закрыт через `docs/test/.htaccess` (`Require all denied`).
- **Администратор WordPress на Staging:** отдельный пользователь `stage_admin` (роль `administrator`; существующие пользователи `admin` и `aventon` не изменялись).
- **Известные особенности на Staging:**
  - Плагин `morf-recaptcha` использует ключи reCAPTCHA, привязанные к домену `maska-print.ru` (на домене `h906171815.nichost.ru` виджет капчи может сообщать об ошибке домена при проверке форм).
  - В шаблоне `wp-content/themes/poloray/footer.php` (строка 35) ссылка «Карта сайта» жёстко зашита на `http://maska-print.ru/karta-sajta/`.
  - В `custom/calculator.css` (строка 12) жёстко указан URL `background-image: url(http://maska-print.ru/custom/banner-back.jpg) !important;` — на Staging фон загружается с боевого домена (учитывать при проверке стилей и возможном переходе на HTTPS).
  - В базе данных Staging после `wp search-replace` ожидаемо сохраняются email-адреса `<wordpress@maska-print.ru>` в метаполях форм `Contact Form 7` (`_mail` / `_mail_2`, ID `913`, `914`, `943`) и `post_content` формы `913`, текстовые упоминания домена `maska-print.ru` на странице ID `324` (и её ревизиях), а также серверные пути `/home/h906171815/maska-print.ru/docs/...` в `wp_options` (`recently_edited`, `_transient_dirsize_cache`) — это штатно и не является ошибкой `search-replace`.

### 3.2. Технические правила работы со Staging

1. **Никогда не подключаться к боевой БД:** перед любыми операциями WP-CLI на Staging проверять `config get DB_NAME` (должно возвращать `h906171815_stage`).
2. **Замена домена в БД только с сохранением PHP-сериализации:**
   - В WordPress (тема `poloray`, виджеты, поля `ACF PRO`) URL хранятся в сериализованных строках `s:N:"..."`. **ЗАПРЕЩЕНО менять домен в `.sql` через `sed` или SQL `REPLACE()`** — используйте только WP-CLI `search-replace` (всегда с подавлением `E_DEPRECATED` в PHP 8.2):
     ```bash
     wp_stage() {
       php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path=/home/h906171815/h906171815.nichost.ru/docs "$@"
     }
     wp_stage search-replace 'http://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     wp_stage search-replace 'https://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     wp_stage search-replace 'https://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     wp_stage search-replace 'http://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     ```
3. **Визуальная проверка фронтенда и `wp-admin` через `/browser`:**
   - Тестовый стенд закрыт HTTP Basic Auth (логин `staging`), а пароли Basic Auth и `stage_admin` в открытом виде не хранятся в репозитории (на сервере только хэши). Поэтому визуальная и функциональная проверка веб-страниц, форм и `wp-admin` выполняется через `/browser` (если в начале задачи на изменение сайта `/browser` не подключён — агент обязан прежде всего напомнить об этом пользователю).

### 3.3. Команды синхронизации и выкладки (Production ↔ Staging ↔ `./site/`)

#### 3.3.1. Обновить Staging свежей копией с Production (`Production → Staging` по SSH, без потери `stage_admin`)
*(Скрипт сохраняет конфиг, защиту `.htaccess`, `robots.txt` и почтовую изоляцию Staging — включая `--filter='P /wp-content/mu-plugins/'`, чтобы не было предупреждения `cannot delete non-empty directory`, и `--exclude='/wp-content/autoptimize_404_handler.php'`, так как этот файл содержит абсолютный путь окружения, удаляется при `wp autoptimize clear` и пересоздаётся локально на каждом окружении (в Git он не хранится); также он исключает возможные конфиги/секреты (`.env*`, `.htpasswd`, `wp-config-local.php`), `/test/` и `/custom/isbn-manager.php`, поэтому правки последних двух с Production на Staging автоматически не переносятся; затем в памяти считывает хэш пароля `stage_admin`, переливает свежий дамп боевой БД в `h906171815_stage`, выполняет `search-replace`, возвращает `stage_admin` и сбрасывает кэш.)*
```bash
ssh maska-host 'bash -se' << 'EOF'
set -euo pipefail
PROD_DOCS="/home/h906171815/maska-print.ru/docs"
STAGE_DOCS="/home/h906171815/h906171815.nichost.ru/docs"

# 1. Проверка, что Staging привязан строго к h906171815_stage
[ "$(php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" config get DB_NAME)" = "h906171815_stage" ]

# 2. Файлы (сохраняем конфиг, защиту и почтовую изоляцию Staging)
rsync -a --delete \
  --exclude='/wp-config.php' \
  --exclude='/wp-config-local.php' \
  --exclude='.env*' \
  --exclude='.htpasswd' \
  --exclude='*.htpasswd' \
  --exclude='/.htaccess' \
  --exclude='/robots.txt' \
  --exclude='/test/' \
  --exclude='/custom/isbn-manager.php' \
  --exclude='/custom/db-backup-*.sql' \
  --filter='P /wp-content/mu-plugins/' \
  --exclude='/wp-content/mu-plugins/staging-isolation.php' \
  --exclude='/wp-content/autoptimize_404_handler.php' \
  --exclude='/*.zip' \
  --exclude='/index.html*' \
  --exclude='/google*.html' \
  --exclude='/yandex_*.html' \
  --exclude='/ktoprodvinul_*.txt' \
  --exclude='/sitemap.xml' \
  --exclude='/wp-content/cache/autoptimize/*' \
  "$PROD_DOCS/" "$STAGE_DOCS/"

# 3. Сохранение хэша пароля stage_admin в памяти и переливка боевой БД -> БД Staging
STAGE_ADMIN_B64="$(php -r '
  function parse_wp_db($path) {
    $c = file_get_contents($path);
    $out = [];
    foreach (["DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"] as $k) {
      if (!preg_match("/define\(\s*[\x27\"]" . $k . "[\x27\"]\s*,\s*[\x27\"]([^\x27\"]*)[\x27\"]\s*\)/", $c, $m)) {
        fwrite(STDERR, "Missing $k in $path\n"); exit(1);
      }
      $out[$k] = $m[1];
    }
    return $out;
  }
  $prod = parse_wp_db($argv[1]);
  $stage = parse_wp_db($argv[2]);
  if ($stage["DB_NAME"] !== "h906171815_stage" || $stage["DB_NAME"] === $prod["DB_NAME"]) {
    fwrite(STDERR, "Refusing unsafe STAGE DB_NAME: " . $stage["DB_NAME"] . "\n"); exit(1);
  }
  $mysqli = new mysqli($stage["DB_HOST"], $stage["DB_USER"], $stage["DB_PASSWORD"], $stage["DB_NAME"]);
  $mysqli->set_charset("utf8");
  $res = $mysqli->query("SELECT user_pass, user_email, display_name FROM wp_users WHERE user_login = \x27stage_admin\x27 LIMIT 1");
  $admin = ($res && $res->num_rows > 0) ? $res->fetch_assoc() : null;
  $mysqli->close();

  $cmd = sprintf(
    "MYSQL_PWD=%s mysqldump --no-tablespaces --single-transaction --quick --add-drop-table -h %s -u %s %s | MYSQL_PWD=%s mysql -h %s -u %s %s >/dev/null",
    escapeshellarg($prod["DB_PASSWORD"]), escapeshellarg($prod["DB_HOST"]), escapeshellarg($prod["DB_USER"]), escapeshellarg($prod["DB_NAME"]),
    escapeshellarg($stage["DB_PASSWORD"]), escapeshellarg($stage["DB_HOST"]), escapeshellarg($stage["DB_USER"]), escapeshellarg($stage["DB_NAME"])
  );
  passthru($cmd, $rc);
  if ($rc !== 0) exit($rc);
  if ($admin) echo base64_encode(json_encode($admin));
' "$PROD_DOCS/wp-config.php" "$STAGE_DOCS/wp-config.php")"

# 4. Замена домена с сохранением PHP-сериализации и запрет индексации
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" search-replace 'http://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" search-replace 'https://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" search-replace 'https://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" search-replace 'http://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" option update blog_public 0

# 5. Восстановление stage_admin с исходным хэшем пароля
if [ -n "$STAGE_ADMIN_B64" ]; then
  STAGE_EMAIL="$(php -r '$a=json_decode(base64_decode($argv[1]),true); echo $a["user_email"];' "$STAGE_ADMIN_B64")"
  if ! php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" user get stage_admin --field=ID >/dev/null 2>&1; then
    php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" user create stage_admin "$STAGE_EMAIL" --role=administrator >/dev/null
  fi
  php -r '
    $c = file_get_contents($argv[1]);
    foreach (["DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"] as $k) {
      preg_match("/define\(\s*[\x27\"]" . $k . "[\x27\"]\s*,\s*[\x27\"]([^\x27\"]*)[\x27\"]\s*\)/", $c, $m);
      $$k = $m[1];
    }
    $a = json_decode(base64_decode($argv[2]), true);
    $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
    $mysqli->set_charset("utf8");
    $stmt = $mysqli->prepare("UPDATE wp_users SET user_pass = ?, display_name = ? WHERE user_login = \x27stage_admin\x27");
    $stmt->bind_param("ss", $a["user_pass"], $a["display_name"]);
    $stmt->execute();
    $mysqli->close();
  ' "$STAGE_DOCS/wp-config.php" "$STAGE_ADMIN_B64"
fi

# 6. Очистка кэша Autoptimize (удаляет также autoptimize_404_handler.php и сбрасывает транзиент) и обновление правил ЧПУ
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" autoptimize clear || \
  { rm -rf "$STAGE_DOCS/wp-content/cache/autoptimize/"*; rm -f "$STAGE_DOCS/wp-content/autoptimize_404_handler.php"; }
php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path="$STAGE_DOCS" rewrite flush
EOF
```

#### 3.3.2. Разработка и проверка кода между локальной папкой `site/` и Staging (`Local ↔ Staging`)
- На локальной NTFS-ФС всегда используйте `-rltz` без `-a`. При отправке файлов **с локального NTFS на Linux-сервер** (`Local → Staging` или `Local → Production`) обязательно добавляйте `--chmod=D755,F644`, чтобы новые папки и файлы (`.php`, `.css`, `.js` и др.) получали штатные серверные права `755`/`644`, а не маску `0777` с NTFS.
- **ЗАПРЕЩЕНО запускать `rsync --delete` из корня `./site/` в корень сервера (`docs/`)**, чтобы не удалить на сервере `wp-config.php`, `wp-content/uploads/`, `audio/`, `custom/isbn-manager.php` и файлы изоляции Staging. Синхронизируйте только конкретную тему, плагин или файл!
- Не коммитьте и не пушьте тестовые правки в `origin/main` до их выкладки на Production.
```bash
# Загрузить локальные правки темы poloray на Staging для проверки (затем очистить кэш Autoptimize):
rsync -rltz --chmod=D755,F644 --delete "./site/wp-content/themes/poloray/" \
  maska-host:/home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/
ssh maska-host 'php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/h906171815.nichost.ru/docs autoptimize clear || { rm -rf /home/h906171815/h906171815.nichost.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/h906171815.nichost.ru/docs/wp-content/autoptimize_404_handler.php; }'

# Скачать изменения темы со Staging обратно в локальную папку кода:
rsync -rltz --delete maska-host:/home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/ \
  "./site/wp-content/themes/poloray/"
```
- **Нюанс работы с `site/custom/` и `site/test/`:**
  - В Git (`site/custom/`, `site/test/`) хранится **боевой** код (кроме `site/custom/isbn-manager.php` с открытыми паролями к старой БД и дампов `custom/db-backup-*.sql`).
  - На Staging каталог `docs/test/` закрыт через `docs/test/.htaccess` (`Require all denied`), а прямые вызовы `mail()` в 6 файлах каталога `test/` (`calculator.html`, `test.php`, `test2.php`, `test3.php`, `test4.php`, `test5.php`) и в `custom/isbn-manager.php` заменены на безопасное логирование (в `test/` используется одноаргументный `error_log(...)`, в `custom/isbn-manager.php` — запись в `logs/staging-mail.log`). Поэтому статические JS/CSS-файлы (например, `custom/pricing.js`, `custom/calculator.css`) можно переносить пофайлово, но **никогда не копируйте `test/` или `custom/` целиком (и не применяйте к ним `rsync --delete`) со Staging на Production, а также не затирайте указанные 6 файлов на Staging прямым `rsync` из `./site/test/`** (иначе вернёте живой `mail()`):
    - для правок `site/test/` берите боевой код из `./site/test/` (или напрямую с Production), сохраняя/повторно применяя заглушку `/* STAGING_BLOCKED */ error_log(...)` в перечисленных 6 файлах на Staging и выкладывая на Production пофайлово чистый боевой вариант без заглушки и без `test/.htaccess`; если нужно проверить `/test/` в `/browser` на Staging, временно ослабьте `STAGE_DOCS/test/.htaccess` — закомментируйте `# Require all denied` или замените на `Require valid-user` (**ни в коем случае не ставьте `Require all granted`**, так как в Apache 2.4 это отменит родительскую HTTP Basic Auth из `STAGE_DOCS/.htaccess` и откроет `/test/` без пароля) — и сразу верните `Require all denied` обратно после проверки;
    - для правок `custom/isbn-manager.php` берите файл **напрямую с Production непосредственно перед редактированием** (предварительно сохранив его резервную копию с меткой времени в `backup/$DATE/`, например `backup/$DATE/isbn-manager_${STAMP}.php`). **Запрещено использовать старый снапшот `backup/<FULL_DATE>/docs/custom/isbn-manager.php` как основу для правок**, так как он может устареть относительно боевого сервера (файл не отслеживается в Git, а перед обычными задачами снимается только дамп БД без `docs/`).

#### 3.3.3. Выкладка проверенных изменений на Production (`Staging → Production` / точечно из Local)
> [!CAUTION]
> **Обязательно перед любой выкладкой на Production:** снимите свежий дамп боевой БД `backup/$DATE/h906171815_db_<ЧЧММСС>.sql.gz` (команда в разделе 1).
>
> **Чёрный список (СТРОГО ЗАПРЕЩЕНО переносить со Staging на Production):**
> - весь корневой каталог `STAGE_DOCS/` целиком;
> - `/wp-config.php`, `/.htaccess`, `/robots.txt`;
> - `/wp-content/mu-plugins/staging-isolation.php` и `/wp-content/autoptimize_404_handler.php`;
> - каталоги `/custom/` и `/test/` целиком (особенно с `--delete`), пропатченные под заглушку почты `/custom/isbn-manager.php` и файлы `/test/` (включая `/test/.htaccess`);
> - папку `/wp-content/uploads/` прямым копированием файлов без регистрации вложений в боевой БД (см. Сценарий В ниже);
> - дамп тестовой базы данных `h906171815_stage` (в ней тестовый домен, `blog_public = 0`, пользователь `stage_admin` и устаревшие относительно прода данные).

- **Сценарий А — Изменения кода и файлов (шаблоны темы, CSS/JS, конкретный плагин, отдельные файлы `custom/` / `test/`, корневые файлы):**
  Точечно перенесите только проверенную директорию темы/плагина (или конкретный файл) и сбросьте кэш `Autoptimize`. Для `custom/` и `test/` выкладка на Production выполняется **строго пофайлово** (без `rsync --delete` каталога целиком, чтобы не затереть боевой `custom/isbn-manager.php` и не удалить исторические `custom/db-backup-*.sql`). Корневые файлы, исключённые при синхронизации Staging (`.htaccess`, `robots.txt`), тестируются на Staging (правила `.htaccess` вносятся вручную ниже блока `# BEGIN Staging Protection ... # END Staging Protection` — **запрещено** перезаписывать `STAGE_DOCS/.htaccess` командой `rsync` из `./site/.htaccess`, чтобы не снести защиту стенда), а на Production выкладываются **пофайлово из чистого локального `./site/.htaccess` / `./site/robots.txt`** с `--chmod=D755,F644`, но ни в коем случае не со Staging.
  ```bash
  # Пример 1: выкладка проверенной темы poloray со Staging на Production (по серверу):
  ssh maska-host 'rsync -a --delete \
    /home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/ \
    /home/h906171815/maska-print.ru/docs/wp-content/themes/poloray/ && \
    (php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs autoptimize clear || \
     { rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/maska-print.ru/docs/wp-content/autoptimize_404_handler.php; })'

  # Пример 2: точечная отправка одного проверенного файла из локального ./site/ на Production (NTFS -> Linux, обязательно --chmod=D755,F644):
  rsync -rltz --chmod=D755,F644 "./site/custom/pricing.js" \
    maska-host:/home/h906171815/maska-print.ru/docs/custom/pricing.js
  ssh maska-host 'php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs autoptimize clear || { rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/maska-print.ru/docs/wp-content/autoptimize_404_handler.php; }'
  ```
- **Сценарий Б — Изменения в базе данных (контент страниц, поля `ACF PRO`, формы `Contact Form 7`, меню, настройки или обновления плагинов):**
  1. Отработайте и проверьте изменения на Staging, зафиксировав их в виде воспроизводимых команд `wp-cli` (`wp post update`, `wp option update`, `wp plugin update <slug> --version=<проверенная_версия>` и т.п.) либо точного пошагового чек-листа действий в `wp-admin`.
  2. Снимите свежий дамп боевой БД `backup/$DATE/h906171815_db_<ЧЧММСС>.sql.gz` (команда в разделе 1).
  3. Убедитесь, что боевой `wp-cli` смотрит в `h906171815_db` (`config get DB_NAME`), и точечно выполните те же команды на Production (с флагом `-d error_reporting='E_ALL & ~E_DEPRECATED'`, фиксируя `--version=...` для плагинов из каталога `wordpress.org`) либо повторите шаги в боевой `wp-admin` под отдельной учётной записью администратора (не изменяя `admin` и `aventon`). Для коммерческих/кастомных плагинов вне каталога `wordpress.org` (`advanced-custom-fields-pro`, `morf-recaptcha`) переносите на Production проверенную на Staging папку/архив плагина и затем выполните необходимые миграции БД в `wp-admin`. *(Обновлять активную тему `poloray` запрещено — см. [docs/wordpress.md](wordpress.md).)*
  4. Очистите кэш `Autoptimize`:
     ```bash
     ssh maska-host 'php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs autoptimize clear || { rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/maska-print.ru/docs/wp-content/autoptimize_404_handler.php; }'
     ```
     Если менялись типы записей или структура ссылок — выполните `rewrite flush` (с тем же флагом `-d error_reporting='E_ALL & ~E_DEPRECATED'`).
  5. Если на Production обновлялись/устанавливались плагины или менялись файлы, синхронизируйте `Production → ./site/` по команде из п. `3.3.4`, сделайте коммит и выполните `git push origin main`.
- **Сценарий В — Добавление или замена медиафайлов (`wp-content/uploads/` и `audio/`):**
  - Папки `wp-content/uploads/` и `audio/` исключены из Git (`.gitignore`). В WordPress файлы в `wp-content/uploads/` привязаны к записям `attachment` в `wp_posts` и `wp_postmeta` (`ID` вложения, сгенерированные миниатюры, ссылки в полях `ACF PRO`).
  - **Не переносите новые файлы `wp-content/uploads/` простым копированием (`rsync`) со Staging на Production** — без записи в боевой БД файлы не появятся в Медиабиблиотеке, не создадутся миниатюры, а `attachment ID` со Staging не совпадут с боевой базой.
  - **Штатный перенос медиафайлов WordPress:** после проверки на Staging загрузите исходные файлы на Production через Медиабиблиотеку боевой `wp-admin` (с помощью `/browser`) либо импортируйте через `wp-cli` (предварительно загрузив исходный файл на сервер или указав уже существующий путь на сервере):
    ```bash
    php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp \
      --path=/home/h906171815/maska-print.ru/docs media import /путь/к/файлу/на/сервере.jpg --porcelain
    ```
    Затем подставьте полученный боевой `attachment ID` / боевой URL (`http://maska-print.ru/wp-content/uploads/...`) в контент страницы или поля `ACF PRO` и очистите кэш `Autoptimize` (`wp ... autoptimize clear`).
  - **Статические файлы в `audio/`** (подключаемые по прямому URL вне Медиабиблиотеки WP): загружаются точечно по конкретному файлу в `/home/h906171815/maska-print.ru/docs/audio/` без `--delete` (с флагом `--chmod=D755,F644` при отправке с локального NTFS).

#### 3.3.4. Синхронизация кода с боевого сервера в локальный Git (`Production → ./site/`)
- **До начала новой задачи (сухая сверка и подготовка Staging):** запустите эту же команду с добавлением флагов `--dry-run --itemize-changes` (сразу после `-rltzO`), чтобы убедиться, что за время между сессиями владельцы сайта не обновили файлы/плагины напрямую на боевом сервере (флаг `-O` / `--omit-dir-times` отсекает ложные расхождения времени модификации каталогов, например `wp-content/`). Если сухая сверка выявила отличия файлов на Production, сначала при необходимости снимите дамп боевой БД, выполните эту синхронизацию без `--dry-run`, сделайте коммит и `git push` в `origin/main`. **Независимо от наличия файловых отличий** (так как `rsync` не проверяет БД и исключает `uploads/`), перед началом новой задачи освежите Staging с Production (п. `3.3.1`), если с прошлого обновления могли меняться БД/`uploads/` через боевую `wp-admin` или на Staging остались следы прежних тестов (кроме случая продолжения уже начатой на Staging проверки).
- **После любых успешных файловых изменений на Production** (выкладки кода или установки/обновления плагинов на проде): запустите без `--dry-run` перед коммитом и `git push origin main`, чтобы `./site/` 1-в-1 соответствовал Production.
```bash
rsync -rltzO --delete \
  --exclude='/.git/' \
  --exclude='/wp-config.php' \
  --exclude='/wp-config-local.php' \
  --exclude='.env*' \
  --exclude='.htpasswd' \
  --exclude='*.htpasswd' \
  --exclude='/audio/' \
  --exclude='/custom/isbn-manager.php' \
  --exclude='/wp-content/uploads/' \
  --exclude='/wp-content/cache/' \
  --exclude='/wp-content/autoptimize_404_handler.php' \
  --exclude='/wp-content/upgrade/' \
  --exclude='/wp-content/upgrade-temp-backup/' \
  --exclude='/wp-content/backup*/' \
  --exclude='/wp-content/wflogs/' \
  --exclude='/wp-content/debug.log' \
  --exclude='/wp-content/mu-plugins/staging-isolation.php' \
  --exclude='*.sql' \
  --exclude='*.sql.gz' \
  --exclude='*.zip' \
  --exclude='*.tar.gz' \
  --exclude='*.log' \
  --exclude='*.tmp' \
  maska-host:/home/h906171815/maska-print.ru/docs/ "./site/"
```

---

## 4. Аварийный откат Production (Rollback)

Если после выкладки или обновления плагина боевой сайт работает некорректно, выполните откат к предрелизному снимку в `backup/`:

1. **Откат боевой базы данных `h906171815_db` из предрелизного дампа `DUMP_FILE`:**
   *(Восстановление идёт напрямую через `mysql` со строгой проверкой `DB_NAME = h906171815_db`, без `wp db import` и без временных файлов в `/tmp`.)*
   ```bash
   (
     set -euo pipefail
     DUMP_FILE="backup/ГГГГ-ММ-ДД/h906171815_db_ЧЧММСС.sql.gz" # путь к предрелизному дампу в backup/
     test -s "$DUMP_FILE"
     gunzip -c "$DUMP_FILE" | ssh maska-host 'php -r '\''
       $c = file_get_contents("/home/h906171815/maska-print.ru/docs/wp-config.php");
       foreach (["DB_NAME", "DB_USER", "DB_PASSWORD", "DB_HOST"] as $k) {
         if (!preg_match("/define\(\s*[\x27\"]" . $k . "[\x27\"]\s*,\s*[\x27\"]([^\x27\"]*)[\x27\"]\s*\)/", $c, $m)) exit(1);
         $$k = $m[1];
       }
       if ($DB_NAME !== "h906171815_db") { fwrite(STDERR, "Wrong DB_NAME: $DB_NAME\n"); exit(1); }
       $cmd = sprintf("MYSQL_PWD=%s mysql -h %s -u %s %s",
         escapeshellarg($DB_PASSWORD), escapeshellarg($DB_HOST), escapeshellarg($DB_USER), escapeshellarg($DB_NAME));
       passthru($cmd, $rc);
       exit($rc);
     '\'''
   )
   ```
2. **Откат файлов затронутой темы или плагина и сброс кэша `Autoptimize`:**
   - *Важно:* если перед выкладкой снимался только дамп БД (`backup/$DATE/h906171815_db_<ЧЧММСС>.sql.gz`) без полного файлового снапшота, папки `backup/$DATE/docs/` за эту дату **нет** — откатывать код следует из чистого эталона Production в Git (`HEAD` в `./site/`) либо из последнего полного файлового бэкапа `backup/<ДАТА_ПОЛНОГО_БЭКАПА>/docs/`.
   - **Вариант А (основной — откат из эталонного боевого кода в Git `./site/`):**
     *(Если в `./site/` остались незакоммиченные локальные правки или новые неотслеживаемые файлы, предварительно сохраните их через `git stash push -u`, либо после `git checkout HEAD` удалите новые untracked-файлы в откатываемом каталоге через `git clean -fd -- "<путь>"`, чтобы `rsync --delete` не отправил незавершённые файлы обратно на Production. Для отката **вновь установленного плагина**, которого нет в `HEAD`, удалите его каталог на Production (`rm -rf .../wp-content/plugins/<slug>`) или откатите целиком `wp-content/plugins/` (и при необходимости `wp-content/languages/`) из `HEAD`. Для отката **одиночных файлов** (`.htaccess`, `robots.txt`, конкретный файл в `custom/` или `test/`) используйте точечный `rsync` без `--delete`.)*
     ```bash
     git checkout HEAD -- "./site/wp-content/themes/poloray/"
     git clean -fd -- "./site/wp-content/themes/poloray/"
     rsync -rltz --chmod=D755,F644 --delete "./site/wp-content/themes/poloray/" \
       maska-host:/home/h906171815/maska-print.ru/docs/wp-content/themes/poloray/
     ssh maska-host 'php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs autoptimize clear || { rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/maska-print.ru/docs/wp-content/autoptimize_404_handler.php; }'
     ```
   - **Вариант Б (из полного файлового снапшота `backup/$FULL_DATE/docs/`, если он реально снимался):**
     *(Перед запуском проверяется, что каталог в бэкапе существует и не пуст, чтобы `rsync --delete` не удалил файлы на сервере.)*
     ```bash
     FULL_DATE="2026-12-08" # дата последнего ПОЛНОГО файлового бэкапа
     test -n "$(ls -A "backup/$FULL_DATE/docs/wp-content/themes/poloray/" 2>/dev/null)" && \
     rsync -rltz --chmod=D755,F644 --delete "backup/$FULL_DATE/docs/wp-content/themes/poloray/" \
       maska-host:/home/h906171815/maska-print.ru/docs/wp-content/themes/poloray/ && \
     ssh maska-host 'php -d error_reporting="E_ALL & ~E_DEPRECATED" /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs autoptimize clear || { rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*; rm -f /home/h906171815/maska-print.ru/docs/wp-content/autoptimize_404_handler.php; }'
     ```
