# Резервные копии, Git-репозиторий и правила работы со Staging

Руководство по безопасному резервному копированию, версионированию кода и развёртыванию тестового стенда (Staging).

---

## 1. Локальные резервные копии (`backup/`)

Папка `backup/` находится в корне рабочей директории проекта и **исключена из Git** (`.gitignore`).

- **Актуальный базовый снапшот:** `backup/2026-12-08/`
  - `backup/2026-12-08/docs/` — полная файловая копия `/home/h906171815/maska-print.ru/docs/` (`11 549` файлов, `772 МБ`).
  - `backup/2026-12-08/h906171815_db.sql.gz` — чистый сжатый SQL-дамп боевой базы `h906171815_db` (`754 КБ`).

### Как снять свежую резервную копию по SSH (`maska-host`)

1. **Чистый дамп боевой БД (`mysqldump` без PHP-предупреждений):**
   *(На виртуальном хостинге RU-CENTER у пользователя БД нет глобальной привилегии `PROCESS`, поэтому флаг `--no-tablespaces` предотвращает лишнее предупреждение в `stderr`.)*
   ```bash
   DATE=$(date +%F)
   mkdir -p "backup/$DATE/docs"
   ssh maska-host 'php -r "
     \$c = file_get_contents(\"/home/h906171815/maska-print.ru/docs/wp-config.php\");
     foreach ([\"DB_NAME\",\"DB_USER\",\"DB_PASSWORD\",\"DB_HOST\"] as \$k) {
       preg_match(\"/define\(\s*[\x27\\\"]\" . \$k . \"[\x27\\\"]\s*,\s*[\x27\\\"]([^\x27\\\"]*)[\x27\\\"]\s*\)/\", \$c, \$m);
       echo \$k . \"=\" . escapeshellarg(\$m[1]) . \"\n\";
     }
   " > /tmp/.wp_db_env_$$ && . /tmp/.wp_db_env_$$ && rm -f /tmp/.wp_db_env_$$ && MYSQL_PWD="$DB_PASSWORD" mysqldump --no-tablespaces --single-transaction --quick --add-drop-table -h "$DB_HOST" -u "$DB_USER" "$DB_NAME" | gzip -c' > "backup/$DATE/h906171815_db.sql.gz"
   ```
2. **Синхронизация файлов с сервера на локальный NTFS-диск:**
   *(Рабочая папка расположена на NTFS-разделе `/media/alex/Хранилище 3Гб/...`, поэтому используется `-rltz` вместо `-a`, чтобы `rsync` не пытался менять POSIX-владельцев/права на NTFS.)*
   ```bash
   rsync -rltz --delete maska-host:/home/h906171815/maska-print.ru/docs/ "backup/$DATE/docs/"
   ```

---

## 2. Репозиторий Git (`Adruzen/maska-print-ru`)

- **Remote `origin`:** `git@github.com:Adruzen/maska-print-ru.git` (ветка `main`).
- **Что хранится в Git:** документация (`AGENTS.md`, `docs/`, `notes.md`), скрипты и полный код WordPress-сайта в папке `site/` (ядро, плагины, темы, без секретов, медиафайлов, кэша и архивов — ~`242 МБ`).
- **Что СТРОГО ЗАПРЕЩЕНО коммитить (`.gitignore`):**
  - `wp-config.php`, `.env*`, любые пароли, ключи и `.htpasswd`;
  - дампы БД (`*.sql`, `*.sql.gz`), архивы (`*.zip`, `*.tar.gz`), папки `backup/`, `Archive/`, `site/custom/`, `site/test/`, `site/audio/`;
  - медиафайлы `wp-content/uploads/` и кэш `wp-content/cache/`.

---

## 3. Тестовый стенд (Staging) на хостинге RU-CENTER

Тестовый стенд развёрнут на том же хостинге `h906171815` (100% совпадение версий PHP 8.2, `openresty`, MySQL 5.6 и лимитов памяти) для безопасной проверки изменений кода, темы, плагинов и обновлений.

### Параметры развёрнутого Staging-стенда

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

### Технические правила работы со Staging

1. **Никогда не подключаться к боевой БД:** перед любыми операциями WP-CLI на Staging проверять `config get DB_NAME` (должно возвращать `h906171815_stage`).
2. **Замена домена в БД только с сохранением PHP-сериализации:**
   - В WordPress (тема `poloray`, виджеты, поля `ACF PRO`) URL хранятся в сериализованных строках `s:N:"..."`. **ЗАПРЕЩЕНО менять домен в `.sql` через `sed` или SQL `REPLACE()`** — используйте только WP-CLI `search-replace` (всегда с подавлением `E_DEPRECATED` в PHP 8.2):
     ```bash
     WP_STAGE="php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path=/home/h906171815/h906171815.nichost.ru/docs"
     $WP_STAGE search-replace 'http://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     $WP_STAGE search-replace 'https://www.maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     $WP_STAGE search-replace 'https://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     $WP_STAGE search-replace 'http://maska-print.ru' 'http://h906171815.nichost.ru' --all-tables
     ```

### Команды синхронизации (Production ↔ Staging ↔ локальная папка)

1. **Обновить Staging свежей копией с Production (Production → Staging по SSH):**
   *(Перед запуском убедитесь, что `wp-config.php`, `.htaccess` с Basic Auth, `robots.txt`, `test/` и `mu-plugins/staging-isolation.php` исключены из перезаписи `rsync`, а затем заново перелейте и обновите БД через `search-replace`.)*
   ```bash
   ssh maska-host 'bash -se' << 'EOF'
   set -euo pipefail
   PROD_DOCS="/home/h906171815/maska-print.ru/docs"
   STAGE_DOCS="/home/h906171815/h906171815.nichost.ru/docs"
   WP_STAGE="php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path=$STAGE_DOCS"

   # 1. Проверка, что Staging привязан строго к h906171815_stage
   [ "$($WP_STAGE config get DB_NAME)" = "h906171815_stage" ]

   # 2. Файлы (сохраняем конфиг, защиту и изоляцию Staging)
   rsync -a --delete \
     --exclude='/wp-config.php' \
     --exclude='/.htaccess' \
     --exclude='/robots.txt' \
     --exclude='/test/' \
     --exclude='/custom/isbn-manager.php' \
     --exclude='/wp-content/mu-plugins/staging-isolation.php' \
     --exclude='/*.zip' \
     --exclude='/index.html*' \
     --exclude='/google*.html' \
     --exclude='/yandex_*.html' \
     --exclude='/ktoprodvinul_*.txt' \
     --exclude='/sitemap.xml' \
     --exclude='/wp-content/cache/autoptimize/*' \
     "$PROD_DOCS/" "$STAGE_DOCS/"

   # 3. Дамп боевой БД -> БД Staging (прочитав реквизиты обоих wp-config.php в память)
   # ...далее выполнить search-replace, option update blog_public 0, очистку кэша Autoptimize и wp rewrite flush --hard
   EOF
   ```

2. **Синхронизировать код темы между локальной рабочей папкой и Staging (Local ↔ Staging):**
   *(На локальной NTFS-ФС всегда используйте `-rltz` без `-a`.)*
   ```bash
   # Скачать изменения темы со Staging в локальный репозиторий (например, в worktree/папку разработки):
   rsync -rltz --delete maska-host:/home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/ "./src/themes/poloray/"

   # Загрузить локальные правки темы на Staging для проверки (затем очистить кэш Autoptimize):
   rsync -rltz --delete "./src/themes/poloray/" maska-host:/home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/
   ssh maska-host 'rm -rf /home/h906171815/h906171815.nichost.ru/docs/wp-content/cache/autoptimize/*'
   ```

3. **Выложить проверенные изменения со Staging на Production (Staging → Production):**
   *(Выполнять **только после снятия свежего бэкапа Production** из раздела 1 и проверки изменений на Staging!)*
   ```bash
   # Пример переноса проверенной темы poloray на боевой сайт и сброса кэша Autoptimize:
   ssh maska-host 'rsync -a --delete \
     /home/h906171815/h906171815.nichost.ru/docs/wp-content/themes/poloray/ \
     /home/h906171815/maska-print.ru/docs/wp-content/themes/poloray/ && \
     rm -rf /home/h906171815/maska-print.ru/docs/wp-content/cache/autoptimize/*'
   ```
