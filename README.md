# Talkspace

Русскоязычный форум на Laravel 12. В общей ленте можно искать обсуждения по заголовку и тексту, а на странице тега посмотреть темы одной категории.

После регистрации участник может создавать темы, сохранять черновики, отвечать на комментарии, ставить реакции и подписываться на авторов. В личном кабинете доступны публикации, черновики, комментарии, понравившиеся записи и подписки.

Администратор управляет пользователями и публикациями через Backpack с темой Tabler.

## Локальный запуск

Для запуска нужны Docker Desktop с Linux-контейнерами и интернет при первой сборке. В Windows запустите Docker Desktop, дождитесь готовности движка и откройте **Start-Talkspace.cmd**. Когда сервер ответит, форум откроется в браузере.

Альтернативный запуск из терминала в папке проекта

```sh
docker compose up -d --build app
docker compose logs -f app
```

После сообщения о запуске PHP Development Server откройте [форум](http://localhost:8000). Нажмите Ctrl+C для выхода из просмотра журнала. Сервер продолжит работать.

| Раздел | Тестовый логин | Пароль |
| --- | --- | --- |
| [Форум](http://localhost:8000/login) | test@example.com | password |
| [Админка](http://localhost:8000/admin) | admin@example.com | password |

Эти учётные записи предназначены для локальной демонстрации. Порты привязаны к текущему компьютеру. Для просмотра MySQL через [phpMyAdmin](http://localhost:8080) отдельно выполните `docker compose up -d phpmyadmin`.

Остановка с сохранением данных выполняется командой `docker compose down`. Для повторного запуска после изменения исходников используйте тот же файл или команду сборки.

## Проверка

В запущенном проекте выполните команду ниже. Тесты используют отдельную базу SQLite в памяти, проверяют регистрацию, вход, ленту, создание темы, поиск, комментарии, профиль и доступ к админке.

```sh
docker compose exec -T -e APP_ENV=testing -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: -e SESSION_DRIVER=array -e CACHE_STORE=array app vendor/bin/phpunit tests/Feature/TalkspaceTest.php
```

## Технологии

PHP 8.3, Laravel 12, Breeze, Backpack, MySQL 8.4, Blade, CSS, Alpine.js, Vite, Docker Compose.

За основу взят [проект ForMinds](https://github.com/Dinnoise/ForMinds).
