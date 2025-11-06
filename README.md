# We The Folks fullstack-task-2025 Karol Jedrzejak

# Info

This application was Created by Karol Jędrzejak for the recruitment process at "We The Folks"

# Setup

## Project setup
Run below command to setup project:

```
make init
make build
make up ARGS="-d"
make setup
```

## Vue Dependencies
Run to enter Vue bash:

```
make frontend_sh
```

Run below command in frontend_sh to install dependecies:

```
npm install
```

## Laravel Dependencies
Run to enter app bash:

```
make app_bash
```

Run below command in app_bash to install dependecies:

```
composer update
```

## Migrations & Seeders

Run below commands in app bash (run make app_bash to enter app_bash) to run migrations and seed database with some test data.

```
php artisan migrate
php artisan db:seed
```
