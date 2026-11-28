/* ============================================================
   Gráficas con ApexCharts
   Reciben el mismo objeto de datos que Chart.js.
   ============================================================ */

(function () {
  "use strict";

  const FUENTE = "'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif";

  function base(datos) {
    const { tema } = datos;

    return {
      chart: {
        background: "transparent",
        foreColor: tema.textoSuave,
        fontFamily: FUENTE,
        toolbar: { show: false },
        animations: {
          enabled: true,
          speed: 550,
          animateGradually: { enabled: true, delay: 80 }
        }
      },
      theme: { mode: "dark" },
      grid: {
        borderColor: tema.cuadricula,
        strokeDashArray: 4,
        padding: { left: 6, right: 6 }
      },
      tooltip: { theme: "dark" },
      dataLabels: { enabled: false },
      legend: {
        position: "bottom",
        horizontalAlign: "center",
        fontSize: "12px",
        labels: { colors: tema.textoSuave },
        markers: { size: 6, shape: "circle" },
        itemMargin: { horizontal: 10, vertical: 4 }
      },
      xaxis: {
        axisBorder: { show: false },
        axisTicks: { show: false },
        labels: {
          style: { colors: tema.textoSuave, fontSize: "11px" }
        }
      },
      yaxis: {
        labels: {
          style: { colors: tema.textoSuave, fontSize: "11px" }
        }
      }
    };
  }

  function crear(id, configuracion) {
    const elemento = document.getElementById(id);
    if (!elemento) return;

    try {
      const grafica = new ApexCharts(elemento, configuracion);
      grafica.render();
    } catch (error) {
      console.error(`ApexCharts · no se pudo crear "${id}"`, error);
    }
  }

  function renderApexCharts(datos) {
    if (typeof ApexCharts === "undefined") {
      console.error("ApexCharts no está disponible (¿falló el CDN?).");
      return;
    }

    const { tema, paleta, graficas } = datos;
    const colores = paleta.categorica;
    const comun = base(datos);

    /* 01 · Barras agrupadas */
    const barras = graficas.barras;
    crear("ap-barras", {
      ...comun,
      chart: { ...comun.chart, type: "bar", height: 340 },
      series: barras.series.map((serie) => ({
        name: serie.nombre,
        data: serie.valores
      })),
      colors: colores,
      plotOptions: {
        bar: {
          borderRadius: 6,
          borderRadiusApplication: "end",
          columnWidth: "72%"
        }
      },
      xaxis: { ...comun.xaxis, categories: barras.labels },
      yaxis: {
        ...comun.yaxis,
        labels: {
          ...comun.yaxis.labels,
          formatter: (valor) => `${Math.round(valor)} M`
        }
      },
      tooltip: {
        ...comun.tooltip,
        y: { formatter: (valor) => `${valor} M` }
      }
    });

    /* 02 · Líneas */
    const lineas = graficas.lineas;
    crear("ap-lineas", {
      ...comun,
      chart: { ...comun.chart, type: "line", height: 340 },
      series: lineas.series.map((serie) => ({
        name: serie.nombre,
        data: serie.valores
      })),
      colors: colores,
      stroke: { curve: "smooth", width: 2.5 },
      markers: {
        size: 4,
        strokeWidth: 2,
        strokeColors: tema.fondo,
        hover: { size: 6 }
      },
      xaxis: { ...comun.xaxis, categories: lineas.labels },
      yaxis: {
        ...comun.yaxis,
        labels: {
          ...comun.yaxis.labels,
          formatter: (valor) => `${Math.round(valor)}k`
        }
      },
      tooltip: {
        ...comun.tooltip,
        y: { formatter: (valor) => `${valor} mil visitas` }
      }
    });

    /* 03 · Dona */
    const dona = graficas.dona;
    const totalDona = dona.valores.reduce((suma, valor) => suma + valor, 0);
    crear("ap-dona", {
      ...comun,
      chart: { ...comun.chart, type: "donut", height: 340 },
      series: dona.valores,
      labels: dona.labels,
      colors: colores,
      stroke: { width: 3, colors: [tema.fondo] },
      dataLabels: {
        enabled: true,
        formatter: (porcentaje) => `${Math.round(porcentaje)}%`,
        style: {
          fontSize: "12px",
          fontWeight: 600,
          colors: ["#0b1220"]
        },
        dropShadow: { enabled: false }
      },
      plotOptions: {
        pie: {
          donut: {
            size: "62%",
            labels: {
              show: true,
              name: {
                color: tema.textoSuave,
                fontSize: "12px",
                offsetY: -4
              },
              value: {
                color: tema.texto,
                fontSize: "20px",
                fontWeight: 700,
                offsetY: 4,
                formatter: (valor) =>
                  `${Number(valor).toLocaleString("es-MX")}`
              },
              total: {
                show: true,
                label: "Total",
                color: tema.textoSuave,
                fontSize: "12px",
                formatter: () =>
                  `${totalDona.toLocaleString("es-MX")} mil`
              }
            }
          }
        }
      },
      legend: { ...comun.legend },
      tooltip: {
        ...comun.tooltip,
        y: {
          formatter: (valor) => {
            const porcentaje = ((valor / totalDona) * 100).toFixed(1);
            return `${valor.toLocaleString("es-MX")} mil (${porcentaje}%)`;
          }
        }
      }
    });

    /* 04 · Radar */
    const radar = graficas.radar;
    crear("ap-radar", {
      ...comun,
      chart: { ...comun.chart, type: "radar", height: 340 },
      series: radar.series.map((serie) => ({
        name: serie.nombre,
        data: serie.valores
      })),
      labels: radar.labels,
      colors: colores,
      stroke: { width: 2 },
      fill: { opacity: 0.18 },
      markers: { size: 4, strokeWidth: 0 },
      yaxis: { show: false, min: 0, max: 100 },
      xaxis: {
        ...comun.xaxis,
        labels: {
          style: { colors: tema.textoSuave, fontSize: "11px" }
        }
      },
      plotOptions: {
        radar: {
          polygons: {
            strokeColors: tema.cuadricula,
            connectorColors: tema.cuadricula,
            fill: { colors: ["transparent"] }
          }
        }
      },
      tooltip: {
        ...comun.tooltip,
        y: { formatter: (valor) => `${valor} pts` }
      }
    });

    /* 05 · Área apilada */
    const area = graficas.area;
    crear("ap-area", {
      ...comun,
      chart: { ...comun.chart, type: "area", height: 340, stacked: true },
      series: area.series.map((serie) => ({
        name: serie.nombre,
        data: serie.valores
      })),
      colors: colores,
      stroke: { curve: "smooth", width: 2 },
      fill: {
        type: "gradient",
        gradient: {
          shadeIntensity: 0.4,
          opacityFrom: 0.42,
          opacityTo: 0.05,
          stops: [0, 90, 100]
        }
      },
      xaxis: { ...comun.xaxis, categories: area.labels },
      yaxis: {
        ...comun.yaxis,
        labels: {
          ...comun.yaxis.labels,
          formatter: (valor) => `${Math.round(valor)}k`
        }
      },
      tooltip: {
        ...comun.tooltip,
        y: { formatter: (valor) => `${valor}k` }
      }
    });

    /* 06 · Dispersión */
    const dispersion = graficas.dispersion;
    crear("ap-dispersion", {
      ...comun,
      chart: { ...comun.chart, type: "scatter", height: 340 },
      series: dispersion.series.map((serie) => ({
        name: serie.nombre,
        data: serie.puntos
      })),
      colors: colores,
      markers: {
        size: 5,
        strokeWidth: 1,
        strokeColors: tema.fondo,
        hover: { size: 7 }
      },
      xaxis: {
        ...comun.xaxis,
        tickAmount: 6,
        title: {
          text: "Precio (miles de $)",
          style: {
            color: tema.textoSuave,
            fontSize: "11px",
            fontWeight: 500
          }
        }
      },
      yaxis: {
        ...comun.yaxis,
        min: 40,
        max: 100,
        tickAmount: 5,
        title: {
          text: "Satisfacción (0-100)",
          style: {
            color: tema.textoSuave,
            fontSize: "11px",
            fontWeight: 500
          }
        }
      },
      tooltip: {
        ...comun.tooltip,
        x: { formatter: (valor) => `${valor} mil $` },
        y: { formatter: (valor) => `${valor} pts` }
      }
    });
  }

  window.renderApexCharts = renderApexCharts;
})();
