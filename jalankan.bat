@echo off
echo ========================================
echo   Menjalankan Website Monitoring Parkir
echo ========================================
echo.
echo Pastikan MySQL sudah berjalan!
echo.
echo Website akan berjalan di: http://localhost:8000
echo Tekan Ctrl+C untuk menghentikan server
echo.

REM Cek apakah PHP ada di PATH
where php >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    php -S 0.0.0.0:8000
) else (
    REM Jika PHP tidak di PATH, gunakan path XAMPP
    if exist "C:\xampp\php\php.exe" (
        C:\xampp\php\php.exe -S 0.0.0.0:8000
    ) else (
        echo ERROR: PHP tidak ditemukan!
        echo Pastikan XAMPP terinstall atau PHP sudah ditambahkan ke PATH
        pause
    )
)

