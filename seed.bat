@echo off
rem Builds the database (runs database\seed.php) without opening a terminal. Double-click this file.
rem Uses php\php.exe if a portable PHP folder sits next to this file, otherwise PHP on the PATH.
cd /d "%~dp0"
if exist "php\php.exe" (
  "php\php.exe" database\seed.php
) else (
  php database\seed.php
)
pause
