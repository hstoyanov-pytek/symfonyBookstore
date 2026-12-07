composer install
docker compose up -d
symfony console doctrine:database:create
rm -rf src/migrations/*
symfony console doctrine:schema:drop --force
symfony console make:migration
symfony console doctrine:migrations:migrate
symfony console doctrine:fixtures:load
