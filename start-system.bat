@echo off
echo Starting Developer Monitoring System...
echo.

echo [1/3] Starting Backend API...
start cmd /k "cd backend && php artisan serve"

timeout /t 5 /nobreak >nul

echo [2/3] Starting Frontend Dashboard...
start cmd /k "cd dashboard-frontend && npm run dev"

timeout /t 5 /nobreak >nul

echo [3/3] Starting Monitoring Agent...
start cmd /k "cd monitoring-agent && python main.py"

echo.
echo ✅ All components started!
echo.
echo 📍 Backend API: http://localhost:8000
echo 📍 Frontend Dashboard: http://localhost:3000
echo 📍 Monitoring Agent: Running in background
echo.
echo Press any key to exit this window...
pause >nul