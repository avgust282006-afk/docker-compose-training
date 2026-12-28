# Docker Compose · MySQL и PostgreSQL

Горб Даниил, ИБ3

PHP 8.3 и Apache выводят две таблицы на одной странице. Каждый запрос
выполняется через отдельное соединение PDO при загрузке страницы.

## Запуск

Нужны Docker с Linux-контейнерами и Compose v2. Сборка проверяется на linux/amd64.

```sh
git clone https://github.com/avgust282006-afk/docker-compose-training.git
cd docker-compose-training
docker compose up -d --build
docker compose ps
```

| Сервис | Назначение |
|---|---|
| www | [Список пользователей](http://127.0.0.1:8001) |
| db | MySQL 5.7.44, таблица myDb.Person из dump |
| phpmyadmin | [Управление MySQL](http://127.0.0.1:8000), вход user / test |
| postgresql | [Образ на Docker Hub](https://hub.docker.com/r/avgust5636/my-postgresql/tags), тег 1.0, таблица training.person |

Веб-порты привязаны к 127.0.0.1. Базы доступны внутри сети Compose.
Пароли по умолчанию предназначены только для локального занятия.
До первого запуска их можно заменить через MYSQL_PASSWORD, MYSQL_ROOT_PASSWORD
и POSTGRES_PASSWORD в локальном файле .env.

## Проверка

```sh
docker compose exec db mysql -u user -p myDb -e "SELECT id, name FROM Person ORDER BY id"
docker compose exec postgresql psql -U student -d training -c "SELECT id, name FROM person ORDER BY id"
```

Ввести пароль MySQL при запросе. Сравнить результаты с двумя таблицами сайта.
Для проверки записи выполнить команду и обновить страницу.

```sh
docker compose exec postgresql psql -U student -d training -c "INSERT INTO person(name) VALUES ('Тестовая запись')"
```

## Собственный образ PostgreSQL

Базовый образ postgres:16-alpine запускает postgresql/init.sql при первом
создании пустой базы. Dockerfile копирует SQL в /docker-entrypoint-initdb.d.
Для локальной сборки вместо загрузки готового образа выполнить до запуска Compose

```sh
docker build -t avgust5636/my-postgresql:1.0 ./postgresql
```

Для публикации владелец репозитория выполняет `docker push avgust5636/my-postgresql:1.0`.

Остановка — `docker compose down`. Данные остаются в томах persistent и pg_data.
При повторном запуске SQL-скрипты не дублируют записи.
