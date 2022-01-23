#!/bin/bash
while true
    do
    sleep 10
    sed -i 's/sisinscripcionadm@unsa.edu.pe/sisinscripcion01@unsa.edu.pe/g' .env
    php artisan optimize
    php artisan route:clear
    sleep 10
    sed -i 's/sisinscripcion01@unsa.edu.pe/sisinscripcion02@unsa.edu.pe/g' .env
    #php artisan key:generate --force
    php artisan optimize
    php artisan route:clear
    #PUTENV('MAIL_USERNAME', 'sisinscripcion01@unsa.edu.pe')
    #php artisan queue:work
    sleep 10
    sed -i 's/sisinscripcion02@unsa.edu.pe/sisinscripcion03@unsa.edu.pe/g' .env
    #php artisan key:generate --force
    php artisan optimize
    php artisan route:clear
    #php artisan queue:work
    sleep 10
    sed -i 's/sisinscripcion03@unsa.edu.pe/sisinscripcion04@unsa.edu.pe/g' .env
    #php artisan key:generate --force
    php artisan optimize
    php artisan route:clear
    #php artisan queue:work
    sleep 10
    sed -i 's/sisinscripcion04@unsa.edu.pe/sisinscripcion05@unsa.edu.pe/g' .env
    #php artisan key:generate --force
    php artisan optimize
    php artisan route:clear
    #php artisan queue:work
    sleep 10
    sed -i 's/sisinscripcion05@unsa.edu.pe/sisinscripcion01@unsa.edu.pe/g' .env
    #php artisan key:generate --force
    php artisan optimize
    php artisan route:clear
    #php artisan queue:work
done