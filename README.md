# Holocron - Sistema de Registro de Eventos

Un sistema completo para la gestión y registro de participantes en eventos deportivos, especialmente diseñado para carreras y maratones.

## 🚀 Características

- **Registro de Usuarios**: Sistema completo de autenticación y gestión de perfiles
- **Gestión de Eventos**: Creación y administración de eventos deportivos
- **Categorías de Eventos**: Múltiples categorías por distancia y nivel
- **Sistema de Registro**: Formulario atractivo y funcional para participantes
- **Validaciones**: Sistema robusto de validación tanto en frontend como backend
- **Diseño Responsivo**: Interfaz moderna y atractiva con degradados suaves
- **Notificaciones**: Sistema de notificaciones Toast para mejor UX

## 🛠️ Tecnologías Utilizadas

### Backend
- **Laravel 11** - Framework PHP
- **MySQL/PostgreSQL** - Base de datos
- **Inertia.js** - Para SPA-like experience

### Frontend
- **React 18** - Biblioteca de UI
- **TypeScript** - Tipado estático
- **Tailwind CSS** - Framework de CSS
- **Radix UI** - Componentes accesibles
- **Lucide React** - Iconos

## 📋 Requisitos Previos

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+ o PostgreSQL 13+
- Git

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
git clone <repository-url>
cd holocron
```

### 2. Instalar dependencias de PHP
```bash
composer install
```

### 3. Instalar dependencias de Node.js
```bash
npm install
```

### 4. Configurar variables de entorno
```bash
cp .env.example .env
```

Editar `.env` con tu configuración de base de datos:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=holocron
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

### 5. Generar clave de aplicación
```bash
php artisan key:generate
```

### 6. Ejecutar migraciones
```bash
php artisan migrate
```

### 7. Ejecutar seeders
```bash
php artisan db:seed
```

### 8. Compilar assets
```bash
npm run build
```

### 9. Iniciar servidor de desarrollo
```bash
php artisan serve
npm run dev
```

## 🏃‍♂️ Uso del Sistema

### Registro de Usuarios
1. Los usuarios pueden registrarse en `/register`
2. Verificar su email en `/verify-email`
3. Iniciar sesión en `/login`

### Creación de Eventos
1. Acceder al panel de administración
2. Crear tipos de eventos (ej: Carrera, Trail, etc.)
3. Crear eventos con categorías específicas
4. Configurar fechas, ubicaciones y cupos

### Registro de Participantes
1. Los usuarios navegan a `/events`
2. Seleccionan un evento específico
3. Hacen clic en "Registrarse"
4. Si no están autenticados, son redirigidos al login
5. Después del login, regresan automáticamente al registro
6. Completan el formulario con:
   - Selección de categoría
   - Información de emergencia
   - Condiciones médicas
   - Talla de camiseta
   - Aceptación de términos

## 🏗️ Estructura del Proyecto

```
holocron/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Web/Events/
│   │   │       └── RegisterController.php
│   │   ├── Requests/
│   │   │   └── Events/
│   │   │       └── EventRegistrationRequest.php
│   │   └── Middleware/
│   │       └── EnsureUserIsAuthenticated.php
│   ├── Models/
│   │   ├── Event.php
│   │   ├── EventCategory.php
│   │   ├── EventParticipant.php
│   │   └── User.php
│   └── Enums/
│       ├── EventStatus.php
│       └── EventRegistrationStatus.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── js/
│       ├── pages/events/register/
│       │   └── Register.tsx
│       ├── components/ui/
│       └── hooks/
└── routes/
    └── web/
        └── public.php
```

## 🔐 Autenticación y Autorización

### Middleware
- `EnsureUserIsAuthenticated`: Verifica que el usuario esté autenticado
- `EnsureEmailIsVerified`: Verifica que el email esté verificado

### Flujo de Registro
1. Usuario no autenticado intenta acceder a `/events/{slug}/register`
2. Sistema redirige a `/login` guardando la URL de destino
3. Usuario inicia sesión exitosamente
4. Sistema redirige automáticamente a la página de registro original

## 🎨 Diseño y UX

### Características del Diseño
- **Degradados suaves**: Uso de gradientes azul-púrpura para un look moderno
- **Diseño minimalista**: Interfaz limpia y fácil de usar
- **Responsivo**: Adaptable a todos los dispositivos
- **Accesibilidad**: Componentes que cumplen estándares de accesibilidad

### Componentes UI
- Cards con sombras y efectos de glassmorphism
- Botones con degradados y transiciones suaves
- Formularios con validación visual
- Notificaciones Toast para feedback inmediato

## 📊 Base de Datos

### Tablas Principales
- `users`: Información de usuarios
- `events`: Eventos deportivos
- `event__types`: Tipos de eventos
- `event__categories`: Categorías por evento
- `event__participants`: Registros de participantes

### Relaciones
- Un evento pertenece a un tipo
- Un evento tiene múltiples categorías
- Un usuario puede registrarse en múltiples eventos
- Cada registro tiene una categoría específica

## 🧪 Testing

### Ejecutar Tests
```bash
# Tests de PHP
php artisan test

# Tests de Pest (si está configurado)
./vendor/bin/pest
```

## 🚀 Despliegue

### Producción
1. Configurar variables de entorno para producción
2. Optimizar autoloader: `composer install --optimize-autoloader --no-dev`
3. Compilar assets: `npm run build`
4. Configurar servidor web (Nginx/Apache)
5. Configurar cola de trabajos si es necesario

### Variables de Entorno de Producción
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-dominio.com
DB_CONNECTION=mysql
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
```

## 🤝 Contribución

1. Fork el proyecto
2. Crear una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 📞 Soporte

Para soporte técnico o preguntas:
- Email: soporte@holocron.com
- Documentación: [docs.holocron.com](https://docs.holocron.com)
- Issues: [GitHub Issues](https://github.com/holocron/issues)

## 🔮 Roadmap

- [ ] Sistema de pagos integrado
- [ ] App móvil nativa
- [ ] Analytics y reportes avanzados
- [ ] Integración con redes sociales
- [ ] Sistema de rankings y logros
- [ ] API pública para desarrolladores

---

**Desarrollado con ❤️ por el equipo de Holocron**
