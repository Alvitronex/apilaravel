tienene que escribir los siguientes comandos una vez descarguen el repositorio
#### Importante, pasos para correr el proyecto 🚀



    1. para ingresar al proyecto
        cd apiLaravel 
    2. Actualizar dependencias de Composer
        composer update
    3. Actualizar dependencias de Composer
        composer install
    4. Generar una nueva clave de aplicación
        php artisan key:generate
    5. Configurar el archivo .env:
        Copia el archivo .env.example y renómbralo como .env.
        Completa los detalles de configuración necesarios, como la configuración de la base de datos y cualquier otra configuración específica de tu entorno.
        comando = `cp .env.example .env`
    6. Crear la base de datos en MySQL y ejecutar migraciones
        php artisan migrate
    7. Iniciar el servidor de desarrollo
        php artisan serve