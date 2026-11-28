# Chart.js vs ApexCharts

Proyecto comparativo de visualización de datos: **6 tipos de gráfica construidos dos veces**, una con Chart.js y otra con ApexCharts, usando exactamente los mismos datos.

## Contenido

| # | Tipo | Chart.js | ApexCharts |
|---|------|----------|------------|
| 01 | Barras agrupadas | `bar` | `bar` |
| 02 | Líneas | `line` | `line` |
| 03 | Dona | `doughnut` | `donut` |
| 04 | Radar | `radar` | `radar` |
| 05 | Área apilada | `line` + `fill` + `stacked` | `area` + `stacked` |
| 06 | Dispersión | `scatter` | `scatter` |

Cada sección incluye una tabla desplegable con los datos compartidos y una nota que indica la sección exacta del JSON que se está usando.

## Cómo ejecutar

El archivo `data/charts-data.json` se carga con `fetch`, por lo que el navegador bloquea su lectura si abres `index.html` con doble clic (`file://`). Sirve la carpeta con un servidor local:

```bash
cd "parcial 3 actividad 3 interactivas"
python3 -m http.server 8000
```

Después abre:

```text
http://localhost:8000
```

También funciona con cualquier otro servidor estático (Live Server de VS Code, `npx serve`, etc.).

## Estructura

```text
.
├── index.html
├── css/
│   └── styles.css
├── js/
│   ├── chartjs-charts.js      # Las 6 gráficas de Chart.js
│   ├── apexcharts-charts.js   # Las 6 gráficas de ApexCharts
│   └── main.js                # Carga el JSON y genera las tablas
├── data/
│   └── charts-data.json       # Fuente única de datos y paleta
└── README.md
```

## Fuente única de datos

`data/charts-data.json` contiene:

- `tema`: colores base (fondo, texto, cuadrícula) usados por ambas librerías.
- `paleta.categorica`: los mismos colores para las dos implementaciones.
- `graficas`: los seis conjuntos de datos.

Los módulos `chartjs-charts.js` y `apexcharts-charts.js` reciben el **mismo objeto** `datos`, de modo que cualquier cambio en el JSON se refleja automáticamente en las 12 gráficas y en las tablas.

## Librerías

- [Chart.js 4.6.1](https://www.chartjs.org/) — CDN de jsDelivr.
- [ApexCharts 4.7.0](https://apexcharts.com/) — CDN de jsDelivr.

Requiere conexión a internet para cargar ambas librerías desde el CDN.
