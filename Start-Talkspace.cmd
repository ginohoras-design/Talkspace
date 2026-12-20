@echo off
chcp 65001 >nul
cd /d "%~dp0"
set "PATH=%ProgramFiles%\Docker\Docker\resources\bin;%LOCALAPPDATA%\Programs\DockerDesktop\resources\bin;%PATH%"
where docker >nul 2>&1 || (
    echo Установите Docker Desktop и перезагрузите компьютер.
    goto failed
)
docker info >nul 2>&1
if errorlevel 1 (
    echo Откройте Docker Desktop, дождитесь запуска движка и повторите попытку.
    goto failed
)
echo Сборка Talkspace. При первом запуске потребуется интернет.
docker compose up -d --build app
if errorlevel 1 goto failed
echo Проверка главной страницы...
for /L %%i in (1,1,90) do (
    curl.exe --noproxy "*" --fail --silent --max-time 3 --output NUL http://127.0.0.1:8000/ && goto ready
    timeout /t 2 /nobreak >nul
)
docker compose logs --tail 40 app db
:failed
echo Запуск не завершён. Сохраните текст ошибки.
pause
exit /b 1
:ready
echo Форум доступен по адресу http://localhost:8000
start "" "http://localhost:8000"
exit /b 0
