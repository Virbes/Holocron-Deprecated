# Sistema de Roles y Permisos - Holocron

## 🎯 Sistema Implementado

He implementado un sistema completo de roles y permisos para tu aplicación Laravel con los siguientes componentes:

### ✅ Roles Creados:
- **Superadmin**: Acceso completo al sistema
- **Organizer**: Crear y gestionar eventos
- **Participant**: Registrarse en eventos

### ✅ Características Implementadas:

1. **Multi-rol por usuario**: Un usuario puede tener múltiples roles
2. **Selección de rol al login**: Si tiene múltiples roles, aparece una pantalla de selección
3. **Dashboards específicos por rol**: `/admin`, `/organizer`, `/participant`
4. **Middlewares de seguridad**: Validación automática de roles
5. **Interfaz React moderna**: Vista de selección de roles y dashboards

## 🚀 Comandos para Configurar

Ejecuta estos comandos en tu terminal:

```bash
# 1. Instalar dependencias (ya hecho)
composer require spatie/laravel-permission

# 2. Publicar configuración de Spatie (ya hecho)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# 3. Ejecutar migraciones
php artisan migrate

# 4. Ejecutar seeders para crear roles y usuarios de prueba
php artisan db:seed --class=RoleAndPermissionSeeder

# 5. (Opcional) Limpiar cache
php artisan config:clear
php artisan cache:clear
```

## 👥 Usuarios de Prueba Creados

Después de ejecutar los seeders, tendrás estos usuarios:

| Email | Password | Roles |
|-------|----------|-------|
| superadmin@holocron.com | password | Superadmin |
| organizer@holocron.com | password | Organizer |
| participant@holocron.com | password | Participant |
| multirole@holocron.com | password | Organizer + Participant |

## 🛣️ Rutas Implementadas

### Selección de Roles:
- `GET /select-role` - Pantalla de selección de roles
- `POST /select-role` - Guardar rol seleccionado
- `POST /clear-role` - Limpiar rol actual

### Rutas del Superadmin (`/admin`):
- `GET /admin/dashboard` - Dashboard principal
- `GET /admin/users` - Gestión de usuarios
- `GET /admin/events` - Gestión de eventos
- `GET /admin/roles` - Gestión de roles y permisos

### Rutas del Organizador (`/organizer`):
- `GET /organizer/dashboard` - Dashboard del organizador
- `GET /organizer/events` - Mis eventos
- `GET /organizer/events/create` - Crear evento
- `GET /organizer/participants` - Gestionar participantes

### Rutas del Participante (`/participant`):
- `GET /participant/dashboard` - Dashboard del participante
- `GET /participant/events` - Eventos disponibles
- `GET /participant/my-registrations` - Mis inscripciones
- `GET /participant/profile` - Mi perfil

## 🔐 Middlewares Implementados

1. **`role.current`**: Verifica que el usuario tenga un rol seleccionado
2. **`role.has:rolename`**: Verifica que el usuario tenga el rol específico

### Uso en rutas:
```php
Route::middleware(['auth', 'verified', 'role.has:superadmin'])->group(function () {
    // Rutas solo para superadmin
});
```

## 🎨 Vistas React Creadas

1. **`auth/RoleSelection.tsx`**: Pantalla de selección de roles
2. **`admin/Dashboard.tsx`**: Dashboard del administrador
3. **`organizer/Dashboard.tsx`**: Dashboard del organizador
4. **`participant/Dashboard.tsx`**: Dashboard del participante

## 🔧 Flujo de Login Modificado

1. Usuario hace login → `AuthenticatedSessionController@store`
2. Redirige a `/select-role` → `RoleSelectionController@show`
3. Si tiene un solo rol → Redirige automáticamente al dashboard correspondiente
4. Si tiene múltiples roles → Muestra pantalla de selección
5. Usuario selecciona rol → Se guarda en BD y redirige al dashboard

## 📁 Archivos Modificados/Creados

### Controladores:
- `app/Http/Controllers/Auth/RoleSelectionController.php`
- `app/Http/Controllers/Admin/AdminDashboardController.php`
- `app/Http/Controllers/Organizer/OrganizerDashboardController.php`
- `app/Http/Controllers/Participant/ParticipantDashboardController.php`

### Middlewares:
- `app/Http/Middleware/CheckCurrentRole.php`
- `app/Http/Middleware/EnsureHasRole.php`

### Modelos:
- `app/Models/User.php` (agregados métodos para roles)

### Migraciones:
- `database/migrations/2025_08_30_171210_add_current_role_to_users_table.php`
- `database/migrations/2025_08_30_171019_create_permission_tables.php`

### Seeders:
- `database/seeders/RoleAndPermissionSeeder.php`

### Rutas:
- `routes/admin.php`
- `routes/organizer.php`
- `routes/participant.php`
- `routes/web.php` (modificado)

### Vistas React:
- `resources/js/pages/auth/RoleSelection.tsx`
- `resources/js/pages/admin/Dashboard.tsx`
- `resources/js/pages/organizer/Dashboard.tsx`
- `resources/js/pages/participant/Dashboard.tsx`

## 🧪 Cómo Probar

1. Ejecuta los comandos de configuración
2. Inicia sesión con cualquiera de los usuarios de prueba
3. Si el usuario tiene múltiples roles, verás la pantalla de selección
4. Selecciona un rol y serás redirigido al dashboard correspondiente
5. Prueba acceder a rutas de otros roles → deberías ver error 403

## 🔄 Cambio de Roles

Los usuarios con múltiples roles pueden cambiar de rol usando:
```php
// En cualquier ruta de rol, hay un endpoint para cambiar:
POST /admin/switch-role
POST /organizer/switch-role  
POST /participant/switch-role
```

## 📝 Próximos Pasos

Para completar el sistema podrías:

1. **Gestión de Usuarios**: Implementar CRUD completo en el admin
2. **Gestión de Eventos**: Permitir a organizadores crear/editar eventos
3. **Asignación de Roles**: Interface para que admin asigne roles
4. **Permisos Granulares**: Usar los permisos específicos además de roles
5. **Notificaciones**: Alertas cuando se cambia de rol
6. **Auditoría**: Log de cambios de roles y acciones importantes

¡El sistema está listo para usar! Solo ejecuta las migraciones y seeders.
