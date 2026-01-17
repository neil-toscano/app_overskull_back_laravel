# Overskull - API Backend (Laravel)

API REST desarrollada en Laravel para la gestión de inventario de Overskull. Proporciona los endpoints necesarios para el CRUD de productos y categorías.

## 🚀 Requisitos
- PHP 8.2 o superior
- Composer
- MySQL

## 🛠️ Instalación y Configuración

1. **Instalar dependencias**
   ```bash
   composer install 
   ```

2. **Configurar el entorno: renombrar el env.example a .env y poner credenciales de mysql**


3. **Correr migraciones y Seeders**
   ```php artisan migrate --seed ```


3. **Levantar servidor**
   ```php artisan serve ```