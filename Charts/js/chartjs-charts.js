/* ============================================================
   Gráficas con Chart.js
   Reciben el mismo objeto de datos que ApexCharts.
   ============================================================ */

(function () {
  "use strict";

  const FUENTE = "'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif";

  function rgba(hex, alfa) {
    const n = parseInt(hex.replace("#", ""), 16);
    const r = (n >> 16) & 255;
    const g = (n >> 8) & 255;
    const b = n & 255;
    return `rgba(${r}, ${g}, ${b}, ${alfa})`;
  }

  function configurarGlobales(datos) {
    const { tema } = datos;
    Chart.defaults.color = tema.textoSuave;
    Chart.defaults.font.family = FUENTE;
    Chart.defaults.font.size = 12;
    Chart.defaults.borderColor = tema.cuadricula;
    Chart.defaults.plugins.legend.position = "bottom";
    Chart.defaults.plugins.legend.labels.color = tema.textoSuave;
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.pointStyle = "circle";
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.legend.labels.boxHeight = 8;
    Chart.defaults.plugins.legend.labels.padding = 16;
    Chart.defaults.plugins.tooltip.backgroundColor = "#0b1220";
    Chart.defaults.plugins.tooltip.borderColor = tema.cuadricula;
    Chart.defaults.plugins.tooltip.borderWidth = 1;
    Chart.defaults.plugins.tooltip.titleColor = tema.texto;
    Chart.defaults.plugins.tooltip.bodyColor = tema.texto;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    Chart.defaults.plugins.tooltip.boxPadding = 4;
  }

  function ejeBase(tema) {
    return {
      grid: { color: tema.cuadricula, drawTicks: false },
      border: { display: false },
      ticks: { color: tema.textoSuave, padding: 8 }
    };
  }

  function ejeX(tema) {
    return { ...ejeBase(tema), grid: { display: false } };
  }

  function ejeY(tema, extra) {
    const opciones = extra || {};
    return {
      ...ejeBase(tema),
      beginAtZero: true,
      ...opciones,
      ticks: { ...ejeBase(tema).ticks, ...(opciones.ticks || {}) }
    };
  }

  function crear(id, configuracion) {
    const elemento = document.getElementById(id);
    if (!elemento) return;

    try {
      new Chart(elemento, configuracion);
    } catch (error) {
      console.error(`Chart.js · no se pudo crear "${id}"`, error);
    }
  }

  function renderChartJS(datos) {
    if (typeof Chart === "undefined") {
      console.error("Chart.js no está disponible (¿falló el CDN?).");
      return;
    }

    configurarGlobales(datos);

    const { tema, paleta, graficas } = datos;
    const colores = paleta.categorica;

    /* 01 · Barras agrupadas */
    const barras = graficas.barras;
    crear("cj-barras", {
      type: "bar",
      data: {
        labels: barras.labels,
        datasets: barras.series.map((serie, i) => ({
          label: serie.nombre,
          data: serie.valores,
          backgroundColor: colores[i],
          hoverBackgroundColor: colores[i],
          borderRadius: 6,
          borderSkipped: false,
          maxBarThickness: 34
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.y} M`
            }
          }
        },
        scales: {
          x: ejeX(tema),
          y: ejeY(tema, {
            ticks: { callback: (valor) => `${valor} M` }
          })
        }
      }
    });

    /* 02 · Líneas */
    const lineas = graficas.lineas;
    crear("cj-lineas", {
      type: "line",
      data: {
        labels: lineas.labels,
        datasets: lineas.series.map((serie, i) => ({
          label: serie.nombre,
          data: serie.valores,
          borderColor: colores[i],
          backgroundColor: rgba(colores[i], 0.12),
          borderWidth: 2.5,
          tension: 0.35,
          pointRadius: 3,
          pointHoverRadius: 6,
          pointBackgroundColor: colores[i],
          pointBorderColor: tema.fondo,
          pointBorderWidth: 2
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: "index", intersect: false },
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.y} mil visitas`
            }
          }
        },
        scales: {
          x: ejeX(tema),
          y: ejeY(tema, {
            ticks: { callback: (valor) => `${valor}k` }
          })
        }
      }
    });

    /* 03 · Dona */
    const dona = graficas.dona;
    const totalDona = dona.valores.reduce((suma, valor) => suma + valor, 0);
    crear("cj-dona", {
      type: "doughnut",
      data: {
        labels: dona.labels,
        datasets: [
          {
            data: dona.valores,
            backgroundColor: colores,
            hoverBackgroundColor: colores,
            borderColor: tema.fondo,
            borderWidth: 3,
            hoverOffset: 8
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "62%",
        plugins: {
          legend: {
            position: "bottom",
            labels: { padding: 14 }
          },
          tooltip: {
            callbacks: {
              label: (ctx) => {
                const valor = ctx.parsed;
                const porcentaje = ((valor / totalDona) * 100).toFixed(1);
                return ` ${ctx.label}: ${valor.toLocaleString("es-MX")} mil (${porcentaje}%)`;
              }
            }
          }
        }
      }
    });

    /* 04 · Radar */
    const radar = graficas.radar;
    crear("cj-radar", {
      type: "radar",
      data: {
        labels: radar.labels,
        datasets: radar.series.map((serie, i) => ({
          label: serie.nombre,
          data: serie.valores,
          borderColor: colores[i],
          backgroundColor: rgba(colores[i], 0.18),
          pointBackgroundColor: colores[i],
          pointBorderColor: tema.fondo,
          pointBorderWidth: 2,
          pointRadius: 3.5,
          borderWidth: 2
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          r: {
            beginAtZero: true,
            min: 0,
            max: 100,
            angleLines: { color: tema.cuadricula },
            grid: { color: tema.cuadricula },
            pointLabels: {
              color: tema.texto,
              font: { size: 11, weight: "500" }
            },
            ticks: { display: false, stepSize: 20 }
          }
        },
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.r} pts`
            }
          }
        }
      }
    });

    /* 05 · Área apilada */
    const area = graficas.area;
    crear("cj-area", {
      type: "line",
      data: {
        labels: area.labels,
        datasets: area.series.map((serie, i) => ({
          label: serie.nombre,
          data: serie.valores,
          borderColor: colores[i],
          backgroundColor: rgba(colores[i], 0.22),
          borderWidth: 2,
          tension: 0.35,
          fill: true,
          pointRadius: 0,
          pointHoverRadius: 5,
          pointBackgroundColor: colores[i]
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: "index", intersect: false },
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.y}k`
            }
          }
        },
        scales: {
          x: ejeX(tema),
          y: ejeY(tema, {
            stacked: true,
            ticks: { callback: (valor) => `${valor}k` }
          })
        }
      }
    });

    /* 06 · Dispersión */
    const dispersion = graficas.dispersion;
    crear("cj-dispersion", {
      type: "scatter",
      data: {
        datasets: dispersion.series.map((serie, i) => ({
          label: serie.nombre,
          data: serie.puntos,
          backgroundColor: colores[i],
          borderColor: tema.fondo,
          borderWidth: 1.5,
          pointRadius: 6,
          pointHoverRadius: 9
        }))
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: "bottom" },
          tooltip: {
            callbacks: {
              label: (ctx) =>
                ` ${ctx.dataset.label}: ${ctx.parsed.x} mil $ · ${ctx.parsed.y} pts`
            }
          }
        },
        scales: {
          x: {
            ...ejeBase(tema),
            title: {
              display: true,
              text: "Precio (miles de $)",
              color: tema.textoSuave,
              font: { size: 11, weight: "500" }
            }
          },
          y: ejeY(tema, {
            min: 40,
            max: 100,
            title: {
              display: true,
              text: "Satisfacción (0-100)",
              color: tema.textoSuave,
              font: { size: 11, weight: "500" }
            }
          })
        }
      }
    });
  }

  window.renderChartJS = renderChartJS;
})();
