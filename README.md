composer install
docker compose up -d
symfony console doctrine:database:drop --force
symfony console doctrine:database:create
rm -rf src/Migrations/*
symfony console doctrine:schema:drop --force
symfony console make:migration
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load
symfony serve -d
cd ~/Code/WorkGit/symfonyAuthenticator/Authenticator
composer install
docker compose up -d
symfony console doctrine:database:create
rm -rf src/Migrations/*
symfony console doctrine:schema:drop --force
symfony console make:migration
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load
symfony server:start --port=8002 -d
cd ~/Code/WorkGit/symfonyBookstore
