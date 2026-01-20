@echo off
setlocal
echo ========================================================
echo       CONNECTING TO GITHUB (LOGIN CHECK)
echo ========================================================

:: 1. FIND GIT
where git >nul 2>nul
if %ERRORLEVEL% equ 0 (
    set GIT_CMD=git
) else (
    if exist "C:\Program Files\Git\cmd\git.exe" (
        set "GIT_CMD=C:\Program Files\Git\cmd\git.exe"
    ) else (
        echo [ERROR] Git not found. Please install Git.
        pause
        exit /b
    )
)

:: 2. CONFIGURE USER
echo [1/4] Setting User Identity...
"%GIT_CMD%" config --global user.name "sirajnl"
"%GIT_CMD%" config --global user.email "sirajsr7468@gmail.com"

:: 3. CONFIGURE REMOTE WITH PASSWORD
echo [2/4] Authenticating with GitHub...
"%GIT_CMD%" remote remove origin 2>nul
"%GIT_CMD%" remote add origin "https://sirajnl:Sneha%%406218@github.com/sirajnl/personal-app.git"

:: 4. TEST CONNECTION
echo [3/4] Verify Login (Fetching data)...
"%GIT_CMD%" fetch origin
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] LOGIN FAILED. Please Check:
    echo  - Internet Connection
    echo  - Password correctness
    echo  - Repository URL validity
    pause
    exit /b
)

echo.
echo [SUCCESS] Login Verified! Connected to personal-app.
echo.

:: 5. OPTIONAL: PUSH CODE
echo [4/4] Uploading files...
"%GIT_CMD%" branch -M main
"%GIT_CMD%" add .
"%GIT_CMD%" commit -m "Commit from VS Code Agent"
"%GIT_CMD%" push -u origin main
echo.
echo [SUCCESS] Upload Complete!
pause
