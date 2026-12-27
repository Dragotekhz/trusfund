@echo off
title TrustedFundsLtd Local Server (http://localhost:8000)
echo Starting TrustedFundsLtd on http://localhost:8000 ...
echo Press Ctrl+C to stop.
php -S localhost:8000 -t public public/index.php
