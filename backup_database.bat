@echo off
echo 🔄 Sauvegarde de la base de donnees...

REM Remplacez ces valeurs par vos parametres de connexion
set DB_HOST=localhost
set DB_PORT=3306
set DB_NAME=monprojet
set DB_USER=root
set DB_PASS=

REM Creer le dossier de sauvegarde
if not exist "backups" mkdir backups

REM Generer le nom du fichier avec la date
for /f "tokens=2 delims==" %%a in ('wmic OS Get localdatetime /value') do set "dt=%%a"
set "YY=%dt:~2,2%" & set "YYYY=%dt:~0,4%" & set "MM=%dt:~4,2%" & set "DD=%dt:~6,2%"
set "HH=%dt:~8,2%" & set "Min=%dt:~10,2%" & set "Sec=%dt:~12,2%"
set "datestamp=%YYYY%-%MM%-%DD%_%HH%-%Min%-%Sec%"

REM Executer la sauvegarde
mysqldump -h %DB_HOST% -P %DB_PORT% -u %DB_USER% -p%DB_PASS% %DB_NAME% > backups\backup_%datestamp%.sql

if %errorlevel% equ 0 (
    echo ✅ Sauvegarde reussie: backups\backup_%datestamp%.sql
) else (
    echo ❌ Erreur lors de la sauvegarde
)

pause
