@echo off
start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\htdocs\core\backend-mysql\data\my.ini" --console >> "C:\xampp\htdocs\core\backend-mysql\mysqld.log" 2>&1
