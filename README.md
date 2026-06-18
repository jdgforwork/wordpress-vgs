# VGS WordPress Theme

Tema WordPress para la prueba técnica PHP Developer (VGS), basado en [_tw](https://github.com/gregsullivan/_tw) y [Tailwind CSS](https://tailwindcss.com/).

**Diseño:** [Figma WordPress](https://www.figma.com/design/NoUtqQzkKlLvoMAohSoE5X/Wordpress?node-id=0-1)

## Requisitos

- PHP 8.2+
- Node.js 18+
- Docker y Docker Compose (entorno local recomendado)
- WordPress 6.7+

## Estructura del repositorio

```
wordpress/
├── theme/              # Tema WP (se monta como vgs-theme)
├── plugin/             # Plugin a medida (punto extra)
├── demo-content/       # Export XML para importar datos de prueba
├── docker-compose.yml  # Entorno local
├── package.json        # Build Tailwind (_tw)
└── tailwind/           # Configuración y estilos fuente
```

## Instalación rápida

### 1. Entorno WordPress con Docker

```bash
docker compose up -d
```

- **WordPress:** http://localhost:8080
- Completa el asistente de instalación (idioma, usuario admin, etc.)
- Activa el tema **VGS Theme** en Apariencia → Temas

### 2. Compilar estilos

Desde la raíz del proyecto (`wordpress/`):

```bash
npm install
npm run dev      # build inicial
npm run watch    # desarrollo con recarga de CSS
```

### 3. Producción

```bash
npm run bundle   # genera vgs-theme.zip listo para subir
```

## CPT Productos

El tema registra un Custom Post Type `producto` con:

- Título
- Descripción (editor)
- Imagen destacada

Slug público: `/productos/`

## Decisiones técnicas

| Decisión | Elección | Motivo |
|----------|----------|--------|
| Starter theme | _tw | Requisito de la prueba |
| CSS | Tailwind CSS 4 | Requisito; compilación vía PostCSS |
| CPT | Registro nativo en PHP | Admin limpio, sin dependencia de ACF |
| Entorno local | Docker Compose | Reproducible para evaluadores |

## Pendiente

- [ ] Maquetar `front-page.php` según Figma
- [ ] Componente `product-card` reutilizable
- [ ] Slider principal editable desde admin
- [ ] Plugin a medida para gestión de productos
- [ ] Exportar `demo-content/export.xml`
