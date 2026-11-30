# Carbon Grid

Tema visual para **Pelican Panel** con fondo de microcuadrícula, superficies sólidas, bordes definidos y paletas independientes para modo claro y oscuro.

**Versión:** 0.5.2 · **Autor:** BernyC · **Licencia:** MIT  
**Destino declarado en el manifiesto:** Pelican Panel 1.0.0-rc.4 · API de plugins 1 · paneles `app`, `admin` y `server`.

![Lista de servidores con tarjetas oscuras, indicadores de estado y fondo de cuadrícula](docs/images/servers.png)

## Contenido

- [Funcionalidades](#funcionalidades)
- [Capturas](#capturas)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Identificadores e integración](#identificadores-e-integración)
- [Desarrollo y empaquetado](#desarrollo-y-empaquetado)
- [Solución de problemas](#solución-de-problemas)
- [Licencia](#licencia)

## Funcionalidades

- Integración con el selector nativo de temas mediante `HasTheme`.
- Cuadrícula de 28 × 28 px y franja superior de acento; superficies con bordes de 1 px y sombras discretas.
- Estilos para navegación, tarjetas, tablas, formularios, botones, pestañas, ventanas modales y menús desplegables de Filament.
- Nueve colores configurables por modo: fondo, superficie, acento, secundario, texto, texto secundario, peligro, éxito y advertencia.
- Cuatro paletas iniciales y siete controles de estructura y apariencia.
- Guardado de los ajustes en el `.env` del panel mediante variables `CARBON_GRID_*`.
- CSS limitado al tema activo con `@scope` y el marcador `carbon-grid-active`.
- Reglas para foco visible, reducción de movimiento y reducción de transparencia; ajustes de espaciado bajo 700 px.

Carbon Grid cambia la presentación del panel. La consola, la gestión de archivos, las métricas y los controles de servidores mostrados pertenecen a Pelican o a los plugins instalados. El tema no implementa esas herramientas ni añade un backend de administración.

## Capturas

Las cuatro capturas originales están incluidas en `docs/images/`, sin depender de un alojamiento externo. Muestran una instalación personalizada en modo oscuro con acentos rosa y naranja, coherentes con **Studio Crimson**; los valores iniciales del código son naranja y azul. El nombre «Bexx Studios», los servidores y otros plugins visibles pertenecen a esa instalación.

### Servidores

La imagen de portada muestra el listado de servidores, sus tarjetas y los indicadores de estado y uso de recursos.

### Consola

![Consola de un servidor con controles Start, Restart y Stop, tarjetas de recursos y salida de registros](docs/images/console.png)

### Archivos

![Gestor de archivos con navegación lateral, búsqueda, acciones y tabla de carpetas](docs/images/files.png)

### Ajustes del tema

![Formulario de ajustes con selector de paleta, nueve colores del modo oscuro y comienzo de la sección de modo claro](docs/images/settings.png)

Las capturas documentan el modo oscuro. La paleta clara está implementada en el código, pero no se incluye una captura de ella.

## Instalación

1. Comprueba que tu instalación de Pelican admite la API de temas `HasTheme`. El manifiesto de este paquete declara `1.0.0-rc.4`; no se ha certificado aquí compatibilidad con otras versiones.
2. Usa **`Carbon-Grid-0.5.2.zip`**, el paquete instalable generado en `build/`. El archivo `Carbon-Grid-0.5.2-source.zip` incluye además pruebas y herramientas de desarrollo.
3. En el panel de administración, abre **Plugins** e importa el ZIP instalable.
4. Habilita **Carbon Grid** y selecciónalo mediante el selector de temas del panel.
5. Abre sus ajustes, guarda la apariencia deseada y recarga la página.

Si recibiste el archivo completo `carbon-grid.zip`, descomprímelo primero: el instalable está dentro de `carbon-grid/build/`. No subas ese contenedor completo como plugin.

El tema necesita un navegador con soporte para `@scope`, `:has()` y `color-mix()`. Usa una versión reciente y comprueba el resultado en los navegadores de tus usuarios. El paquete contiene PHP y CSS; no incluye una aplicación independiente ni un proceso propio de compilación con npm.

## Configuración

### Paletas iniciales

En **Starting palette** puedes elegir:

| Opción | Acento / secundario oscuro | Acento / secundario claro |
| --- | --- | --- |
| Signal Amber | `#ff7a3d` / `#60a5fa` | `#d94e1f` / `#2563eb` |
| Blueprint Cobalt | `#38bdf8` / `#818cf8` | `#0369a1` / `#4338ca` |
| Phosphor Mint | `#34d399` / `#2dd4bf` | `#047857` / `#0f766e` |
| Studio Crimson | `#f43f5e` / `#fb923c` | `#be123c` / `#c2410c` |

Elegir una paleta restablece **todos los campos** a los valores iniciales y después aplica sus variaciones. Phosphor Mint también establece la intensidad de cuadrícula en `0.12`. **Custom** deja los valores actuales intactos; no recupera una configuración anterior. El nombre de la paleta no se guarda como ajuste independiente: se guardan los valores resultantes.

### Colores

Los colores aceptan formato hexadecimal de seis dígitos: `#RRGGBB`.

| Campo del formulario | Clave oscura | Valor oscuro | Valor claro |
| --- | --- | --- | --- |
| Canvas background | `bg` | `#0d0e11` | `#f4f3ef` |
| Panel surface | `surface` | `#16181d` | `#ffffff` |
| Primary signal | `accent` | `#ff7a3d` | `#d94e1f` |
| Secondary marker | `secondary` | `#60a5fa` | `#2563eb` |
| Primary ink | `text` | `#f1f3f5` | `#14161a` |
| Muted ink | `muted` | `#8f96a3` | `#575d69` |
| Danger | `danger` | `#fb7185` | `#c81e3a` |
| Success | `success` | `#34d399` | `#137a4b` |
| Warning | `warning` | `#fbbf24` | `#a15c07` |

Las claves claras añaden `light_`, por ejemplo `light_bg`. El CSS aplica esos valores cuando el elemento `html` no tiene la clase `dark`. Los colores semánticos registrados mediante `getThemeColors()` se calculan a partir de las claves oscuras; el CSS adapta los componentes que cubre al modo claro. Los componentes de terceros pueden necesitar ajustes propios.

### Grid & structure

| Control | Clave | Inicial | Rango admitido | Efecto |
| --- | --- | --- | --- | --- |
| Surface density | `opacity` | `0.96` | `0.35–1` | Mezcla del color de superficie con el fondo |
| Overlay frost (px) | `blur` | `6` | `0–48` | Desenfoque de la superposición modal |
| Corner chamfer (px) | `radius` | `6` | `4–32` | Radio base de las superficies; algunos controles usan un radio derivado |
| Sidebar width (px) | `sidebar` | `248` | `200–320` | Ancho de la barra lateral |
| Base text size (px) | `font` | `14` | `12–18` | Tamaño base; algunos componentes tienen tamaños específicos |
| Grid intensity | `glow` | `0.14` | `0–0.5` | Intensidad de las líneas del fondo |
| Frame contrast | `border` | `0.16` | `0.05–0.35` | Contraste de los bordes |

### Persistencia

El formulario valida los datos antes de escribirlos en el `.env` del panel. Guarda y recarga para aplicar los cambios. La configuración es compartida por la instalación, no una paleta individual por usuario.

Cada clave corresponde a `CARBON_GRID_` seguido de su nombre en mayúsculas. Ejemplo para ajustar los acentos manualmente:

```dotenv
CARBON_GRID_ACCENT="#f43f5e"
CARBON_GRID_SECONDARY="#fb923c"
CARBON_GRID_LIGHT_ACCENT="#be123c"
CARBON_GRID_LIGHT_SECONDARY="#c2410c"
CARBON_GRID_RADIUS=6
CARBON_GRID_SIDEBAR=248
```

Conserva las comillas en los colores al editar `.env`. Si se edita ese archivo manualmente y el panel utiliza configuración en caché, actualiza esa caché siguiendo el procedimiento de tu instalación. Si cualquier valor de configuración falla la validación, el tema utiliza el conjunto completo de valores iniciales.

## Identificadores e integración

| Uso | Identificador |
| --- | --- |
| Nombre visible | `Carbon Grid` |
| ID del plugin y carpeta instalada | `carbon-grid` |
| Namespace PHP | `CarbonGrid` |
| Clase | `CarbonGridPlugin` |
| Configuración | `config/carbon-grid.php` y clave `carbon-grid` |
| Variables de entorno | `CARBON_GRID_*` |
| Variables CSS | `--cg-*` |
| Marcador de activación | `carbon-grid-active` |
| Estilo dinámico | `carbon-grid-variables` |
| Entrada CSS en Pelican | `plugins/carbon-grid/resources/css/theme.css` |

El tema mantiene vacíos `register()` y `boot()` y expone sus estilos, colores y marcador mediante `HasTheme`. No incorpora migraciones ni recursos remotos de fuentes en su CSS.

El manifiesto conserva una URL de actualizaciones del Hub de Pelican. Su disponibilidad y publicación no están verificadas; incluirla no garantiza actualizaciones automáticas. Publicar un repositorio o generar un ZIP tampoco publica ese canal por sí solo.

## Desarrollo y empaquetado

```text
carbon-grid/
├── plugin.json
├── src/CarbonGridPlugin.php
├── config/carbon-grid.php
├── resources/css/theme.css
├── docs/images/                  # Cuatro capturas originales
├── tests/                       # Contratos e integración CSS en navegador
├── tools/package.py             # ZIP instalable, fuentes y hashes
├── build/                       # Paquetes generados
├── README.md
├── CHANGELOG.md
└── LICENSE
```

Desde la raíz del proyecto, con Node.js, Python 3.10+ y Chrome/Chromium disponibles:

```sh
node --test tests/theme-switcher.test.mjs tests/browser-css.test.mjs
python tools/package.py
```

La prueba de navegador detecta Chrome/Chromium en Linux y Chrome/Edge en las ubicaciones habituales de Windows. Puedes indicar un ejecutable mediante `CHROME_BIN`.

El empaquetador genera:

- `build/Carbon-Grid-0.5.2.zip`: plugin instalable, documentación, licencia y capturas.
- `build/Carbon-Grid-0.5.2-source.zip`: lo anterior más pruebas y herramientas.
- `build/SHA256SUMS.txt`: hashes SHA-256 de ambos ZIP.

Las capturas se incluyen en **ambos paquetes**, para que el README siga funcionando después de extraerlos. Los paquetes no se incluyen recursivamente dentro de sí mismos.

La opción `--repository propietario/repositorio` genera además `build/update.json` con una URL esperada de release `v0.5.2`; no crea esa release, no sube archivos y no cambia la URL del manifiesto. Úsala únicamente al preparar un canal de distribución real.

Las pruebas incluidas comprueban el manifiesto, el registro del tema y estilos calculados en páginas mínimas claras, oscuras y sin el tema activo. No sustituyen una prueba completa dentro de Pelican ni certifican todos los plugins externos.

## Solución de problemas

| Síntoma | Comprobación |
| --- | --- |
| El tema no aparece | Confirma la API de temas compatible, el ZIP instalable correcto y que el plugin esté habilitado. |
| No se aplica la apariencia | Selecciona Carbon Grid en el selector nativo y recarga; comprueba el soporte CSS del navegador. |
| Los ajustes no se guardan | Comprueba que el proceso del panel puede escribir en su `.env`; el plugin muestra una notificación si falla. |
| Los cambios no se ven | Guarda y recarga; si editaste `.env` manualmente, revisa la caché de configuración del panel. |
| Los colores vuelven a los iniciales | Revisa que todos los colores sean `#RRGGBB` y los números estén dentro de sus rangos. |
| La apariencia difiere de las capturas | Estas usan una paleta personalizada y muestran otros plugins y datos de una instalación concreta. |
| Las imágenes del README no cargan | Conserva `docs/images/` junto al README; no copies únicamente el archivo Markdown. |

## Licencia

Distribuido bajo la [licencia MIT](LICENSE). Copyright © 2026 BernyC. Consulta el [historial de cambios](CHANGELOG.md).
