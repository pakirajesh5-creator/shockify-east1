
FROM dunglas/frankenphp:latest

RUN install-php-extensions pdo_mysql

WORKDIR /app

COPY . /app

ENV SERVER_NAME=:8080

EXPOSE 8080
