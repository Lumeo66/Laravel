# Laravel SQLite CRUD

## Install

composer install

## Create SQLite Database

Create:
database/database.sqlite

## Configure .env

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/database/database.sqlite

## Run Migration

php artisan migrate

## Start Server

php artisan serve
