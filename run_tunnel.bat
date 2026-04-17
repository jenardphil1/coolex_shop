@echo off
cd /d "%~dp0"
echo Starting Cloudflare Tunnel...
echo PLEASE WAIT: The link will appear below (it starts with https://...trycloudflare.com)
echo.
bin\cloudflared.exe tunnel --url http://localhost:81
echo.
echo Tunnel has stopped.
pause
