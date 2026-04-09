#!/bin/bash
# Jalankan setelah MySQL running via XAMPP Manager
# Usage: bash setup.sh

MYSQL="/Applications/XAMPP/bin/mysql"
PHP="/Applications/XAMPP/bin/php"
BASE="/Applications/XAMPP/xamppfiles/htdocs/pembayaran_spp"

echo "=== Import Database ==="
$MYSQL -u root --force -e "DROP DATABASE IF EXISTS pembayaran_spp;"
$MYSQL -u root --force < "$BASE/database.sql"
echo "Tables & data: OK"

echo ""
echo "=== Fix mysql.proc & Import Routines ==="
$MYSQL -u root --force mysql -e "REPAIR TABLE proc;"
$MYSQL -u root < "$BASE/routines.sql" 2>&1
echo "Routines: done"

echo ""
echo "=== Run Manual Tests ==="
$PHP "$BASE/tests/manual_test.php"
