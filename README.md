# VGS WordPress Theme

Tema WordPress para la prueba técnica PHP Developer (VGS), basado en [_tw](https://github.com/gregsullivan/_tw) y [Tailwind CSS](https://tailwindcss.com/).

**Diseño:** [Figma WordPress](https://www.figma.com/design/NoUtqQzkKlLvoMAohSoE5X/Wordpress?node-id=0-1)  
**Repo:** [jdgforwork/wordpress-vgs](https://github.com/jdgforwork/wordpress-vgs)

## Requisitos

- PHP 8.2+
- Node.js 18+
- WordPress 6.7+
- MySQL o MariaDB

## Estructura del repositorio

```
wordpress/
├── theme/              # Tema WP (copiar a wp-content/themes/vgs-theme)
├── plugin/             # Plugin a medida (punto extra, día 3)
├── demo-content/       # Export XML (día 4)
├── package.json        # Build Tailwind (_tw)
└── tailwind/           # Estilos fuente
```

## Instalación

### 1. WordPress local

Instala WordPress con tu método habitual:

- [Local WP](https://localwp.com/) (recomendado)
- XAMPP / LAMP / MAMP
- Docker Compose opcional (`docker compose up -d` en la raíz del proyecto)

### 2. Activar el tema

Copia o enlaza el proyecto de forma que WordPress vea el tema en:

```
wp-content/themes/vgs-theme/
```

En este repo, la carpeta del tema es `theme/`. Opciones:

**Opción A — symlink (desarrollo):**
```bash
ln -s /ruta/al/repo/wordpress/theme /ruta/a/wordpress/wp-content/themes/vgs-theme
```

**Opción B — copiar la carpeta `theme/`** renombrada a `vgs-theme` dentro de `wp-content/themes/`, y ejecutar `npm` desde la raíz del repo (donde está `package.json`).

Activa **VGS Theme** en *Apariencia → Temas*.

### 3. Compilar estilos

Desde la raíz del repo (`wordpress/`):

```bash
npm install
npm run dev      # build inicial
npm run watch    # desarrollo
```

### 4. Configurar la home

1. *Ajustes → Lectura* → página de inicio estática o entradas recientes (el tema usa `front-page.php` automáticamente).
2. *Apariencia → Personalizar → Slider de inicio* → sube imágenes y textos del hero.
3. Crea al menos 6 **Productos** con imagen destacada desde el menú del CPT.

### 5. Producción

```bash
npm run bundle   # genera vgs-theme.zip
```

## Funcionalidades

| Feature | Implementación |
|---------|----------------|
| CPT Productos | Registro nativo PHP (`producto`) |
| Home | `front-page.php` con slider + grid de 6 productos |
| Slider editable | Customizer → *Slider de inicio* |
| Product card | `template-parts/components/product-card.php` |
| Estilos | Tailwind CSS 4 + PostCSS |

## Decisiones técnicas

- **_tw + Tailwind:** requisito de la prueba; build con `npm run dev`.
- **CPT nativo:** sin ACF para mantener el admin ligero.
- **Slider en Customizer:** contenido editable sin page builders ni plugins extra.
- **JS del slider:** vanilla en `javascript/script.js`, compilado con esbuild.

## Pendiente

- [ ] Plugin a medida para productos (día 3)
- [ ] Pulido responsive según Figma (día 3)
- [ ] `demo-content/export.xml` (día 4)
- [ ] Vídeo de demostración (día 4)
