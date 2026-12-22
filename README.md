# Configuración del proyecto 

## Requisitos
```
- Php 8.2.7
- MariaDB 10.5.21
- Laravel 12.62.0
```

## Creamos un proyecto en laravel 7
```
composer create-project laravel/laravel:^7.0 example-cancionero 
cd gestion-candidatos
php artisan --version (Verifica la versión de laravel)

```

# Instalación docker

1. Crea la imagen
docker compose build

2. Ejecuta el contenedor
docker compose up -d

3. Muestra el contenedor
http://localhost:

4. Detengo y elimino un contenedor
docker stop nombre_o_id_del_contenedor
docker rm nombre_o_id_del_contenedor