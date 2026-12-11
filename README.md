# Celestial Cookie Consent

[![Открыть в WordPress Playground](https://img.shields.io/badge/WordPress_Playground-Open_demo-3858e9?logo=wordpress)](https://playground.wordpress.net/#%7B%22landingPage%22%3A%22%2F%22%2C%22steps%22%3A%5B%7B%22step%22%3A%22installPlugin%22%2C%22pluginData%22%3A%7B%22resource%22%3A%22url%22%2C%22url%22%3A%22https%3A%2F%2Fgithub.com%2Fvaleravilks%2Fcelestial-cookie-consent%2Freleases%2Fdownload%2Fv1.1.0%2Fcelestial-cookie-consent-1.1.0.zip%22%7D%2C%22options%22%3A%7B%22activate%22%3Atrue%7D%7D%5D%7D)

WordPress-плагин для получения согласия на запуск настроенных администратором необязательных скриптов.

## Что делает

- автоматически показывает один баннер на публичных страницах;
- при первом посещении показывает текст, ссылку на политику конфиденциальности и кнопку подтверждения;
- после нажатия на кнопку сохраняет согласие в cookie на 180 дней и скрывает баннер;
- позволяет изменить текст, подпись ссылки и кнопки в **Настройки → Cookie Consent**.

## Устройство

- **Баннер:** динамический Gutenberg-блок на WordPress Interactivity API (`src/block/banner/`).
- **Клиентская логика:** `view.js` проверяет и записывает cookie согласия.
- **Админка:** React и компоненты WordPress (`src/backend/`); настройки сохраняются через REST API WordPress.
- **PHP:** подключает блок и страницу настроек (`includes/`).

Требования: WordPress 6.5+ и PHP 7.4+.

## Установка и разработка

Для установки из исходников соберите ассеты:

```sh
npm ci
npm run build
```

Поместите плагин с каталогом `build/` в `wp-content/plugins/` и активируйте его.

Локальная среда:

```sh
npm run env -- start
```

Сайт: http://localhost:8890/ · админка: `admin` / `password`.

## Релизы

GitHub Actions собирает ZIP при теге вида `vMAJOR.MINOR.PATCH`. Локальная сборка:

```sh
bash scripts/package-release.sh vMAJOR.MINOR.PATCH /absolute/output/directory
```

История изменений — [CHANGELOG.md](CHANGELOG.md). Правила разработки — [AGENTS.md](AGENTS.md).
