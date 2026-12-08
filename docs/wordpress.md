# Архитектура WordPress сайта `maska-print.ru`

Сводка по внутреннему устройству боевого сайта на основе анализа файлов и дампа БД от `2026-12-08`.

---

## 1. Основные параметры WordPress

- **Название сайта (`blogname`):** Издательство «Маска» (`издание и печать книг в Москве`)
- **URL сайта (`siteurl` / `home`):** `http://maska-print.ru` (без HTTPS)
- **Версия ядра WordPress:** `6.8.13`
- **Корень сайта (Document Root):** `/home/h906171815/maska-print.ru/docs`
- **База данных:** `h906171815_db`, префикс таблиц: `$table_prefix = 'wp_';`, кодировка `utf8`
- **Структура постоянных ссылок (`permalink_structure`):** `/%category%/%postname%/`
- **Особые константы в `wp-config.php`:** `define('WPCF7_AUTOP', false);` (отключена автоподстановка `<p>` в Contact Form 7).
- **Объём сайта:** ~`772 МБ` (`11 549` файлов, основную часть занимают медиафайлы в `wp-content/uploads/`), дамп БД в сжатом виде — ~`754 КБ`.

---

## 2. Тема оформления

- **Активная тема (`template` и `stylesheet`):** **`poloray`** (`wp-content/themes/poloray`)
- **Дочерняя тема (Child Theme):** не используется — все шаблоны и правки находятся непосредственно в `wp-content/themes/poloray` (датирована 2019 годом, вероятно содержит кастомные доработки под типографию).
- В `wp-content/themes/` также лежит много неактивных тем (`busiprof`, `lawyeria-lite`, `lazyprof`, `one-page-express`, `rara-academic`, `twenty*`).

---

## 3. Плагины

### Активные плагины (16 шт.)
1. `advanced-custom-fields-pro` (`acf.php`) — произвольные поля страниц и шаблонов (ACF PRO).
2. `autoptimize` (`autoptimize.php`) — агрегация, минификация и кэширование CSS/JS.
   > [!WARNING]
   > Из-за **Autoptimize** любые ручные изменения CSS/JS могут не отображаться сразу, пока не очищен кэш Autoptimize (`wp-content/cache/autoptimize/` или через админку / `wp transient` / очистку папки кэша). При переносе на тестовый домен кэш Autoptimize нужно обязательно очищать!
3. `callback-request-form` (`cms30.php`) — форма заказа обратного звонка.
4. `compact-wp-audio-player` (`sc_audio_player.php`) — аудиоплеер.
5. `contact-form-7` (`wp-contact-form-7.php`) — формы заявок и обратной связи (отправляют письма клиентам/менеджерам на боевые адреса, основной `admin_email`: `hypermaska@yandex.ru`).
6. `easy-svg` (`easy-svg.php`) — поддержка SVG.
7. `header-and-footer-scripts` (`shfs.php`) — вставка скриптов в `<head>` и футер.
8. `insert-headers-and-footers` (`ihaf.php`) — дополнительная вставка кода в шапку/подвал (счётчики аналитики и т.п.).
9. `ml-slider` (`ml-slider.php`) — слайдеры (MetaSlider).
10. `morf-recaptcha` (`morf-recaptcha.php`) — капча для форм (привязана к домену `maska-print.ru`, на тестовом домене ключи reCAPTCHA могут выдавать ошибку домена).
11. `page-list` (`page-list.php`) — вывод списков подстраниц шорткодами.
12. `popup-maker` (`popup-maker.php`) — всплывающие окна (связаны с формами CF7).
13. `raw-html` (`raw_html.php`) — вставка сырого HTML/CSS/JS внутри записей без фильтрации WordPress.
14. `wordpress-seo` (`wp-seo.php`) — Yoast SEO.
15. `wp-maintenance-mode` (`wp-maintenance-mode.php`) — режим техработ / заглушка.
16. `wp-smushit` (`wp-smush.php`) — оптимизация изображений.

### Неактивные плагины в `wp-content/plugins/`
`akismet`, `custom-css-js-php`, `jivochat`, `media-library-plus`, `optinmonster`, `php-everywhere`, `tweet-old-post`, `ultimate-product-catalogue`, `wp-product-review`, `wp-svg-images`.

### Замечания безопасности (CVE из сканера хостинга)
Встроенный сканер RU-CENTER отмечает устаревшие версии плагинов (`Advanced Custom Fields PRO`, `Yoast SEO`, `SVG Images` и др.). Обновлять их на боевом сайте «вслепую» нельзя — сначала любые обновления проверяются на **тестовом стенде (Staging)**, так как старые шаблоны темы `poloray` (2019) могут зависеть от поведения текущих версий плагинов.

---

## 4. Учётные записи администраторов и WP-CLI

- **Существующие пользователи в `wp_users`:** `admin` (`hypermaska@yandex.ru`) и `aventon` (`aventon@maska.su`). **Их пароли и права на боевом сайте не изменять и не удалять.**
- При необходимости доступа в `wp-admin` создаётся отдельный пользователь с ролью `administrator` через WP-CLI по SSH.

### Важный нюанс запуска `wp-cli` на сервере (`PHP 8.2`)
Установленный на хостинге `/usr/bin/wp` устарел относительно PHP 8.2 и выводит в `stdout` десятки строк `PHP Deprecated: Creation of dynamic property...`.
- **Никогда не перенаправляйте вывод `wp db export -` напрямую в `.sql` файл** (иначе `Deprecated:` попадёт внутрь SQL-дампа — для дампов используйте `mysqldump`, см. [backups-and-workflow.md](backups-and-workflow.md)).
- Для запуска любых команд `wp` на сервере подавляйте `E_DEPRECATED`:
  ```bash
  php -d error_reporting='E_ALL & ~E_DEPRECATED' /usr/bin/wp --path=/home/h906171815/maska-print.ru/docs core version
  ```
