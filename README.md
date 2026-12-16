
### Запуск в среде dev-разработки
```dash
docker compose -f docker-compose.dev.yml up -d

composer install
```
ссылка для скачивания [пакетного менеджера](https://getcomposer.org/download/)


### Стартовать сервер с переменными окружения
<!-- ```dash
export MYSQL_HOST=localhost MYSQL_USER=root MYSQL_ROOT_PASSWORD=test
``` -->
### Запуск сервера PHP
```dash
php -S localhost:8080 -t public
```

