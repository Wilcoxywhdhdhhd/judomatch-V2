
# JudoMatch — PHP + JSON Store

Backend en **PHP** que guarda datos en **archivos JSON** (sin base de datos). Perfecto para Hostinger.

## Estructura
```
/ (raíz pública)
├─ api/               # endpoints PHP
│  ├─ bootstrap.php
│  ├─ login.php
│  ├─ me.php
│  ├─ me_photo.php
│  ├─ events.php
│  ├─ join_event.php
│  ├─ leave_event.php
│  ├─ events_mine.php
│  ├─ deck.php
│  ├─ like.php
│  └─ users.php
├─ api_data/          # JSONs persistentes (se crean automáticamente)
├─ uploads/           # fotos subidas
├─ shared/
│  ├─ ui.css
│  └─ core.js
├─ login.html
├─ profile.html
├─ events.html
├─ match.html
└─ matches.html
```

## Subida e instalación (Hostinger)
1. Sube todo al **public_html** (o al raíz de tu sitio).
2. Asegúrate de que los directorios **/api_data** y **/uploads** son escribibles (permisos 755/775).
3. Abre `https://tu-dominio/login.html` e inicia sesión por nombre.

## Seguridad (MVP)
- Se usa un **token propio** almacenado en `api_data/tokens.json`. El frontend lo envía como `Authorization: Bearer <token>`.
- Para producción real: limitar tamaño de subida, validar tipos de archivo, rate limiting, etc.
