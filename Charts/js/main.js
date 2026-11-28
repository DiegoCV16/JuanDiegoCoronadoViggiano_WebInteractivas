/* ============================================================
   Orquestador: carga el JSON compartido, construye las tablas
   y manda los mismos datos a Chart.js y ApexCharts.
   ============================================================ */

(function () {
  "use strict";

  const RUTA_DATOS = "data/charts-data.json";
  const formatoNumero = new Intl.NumberFormat("es-MX", {
    maximumFractionDigits: 2
  });

  function mostrarAviso(titulo, detalle) {
    const aviso = document.getElementById("aviso-error");
    if (!aviso) return;

    aviso.hidden = false;
    aviso.innerHTML = `<strong>${titulo}</strong><br>${detalle}`;
  }

  function crearTabla(contenedor, clave, grafica) {
    const tabla = document.createElement("table");
    const thead = document.createElement("thead");
    const tbody = document.createElement("tbody");
    let encabezados = [];
    let filas = [];

    const esDispersion =
      Array.isArray(grafica.series) &&
      grafica.series.every((serie) => Array.isArray(serie.puntos));

    if (esDispersion) {
      encabezados = ["Serie", "Precio (miles de $)", "Satisfacción (0-100)"];
      grafica.series.forEach((serie) => {
        serie.puntos.forEach((punto) => {
          filas.push([
            serie.nombre,
            formatoNumero.format(punto.x),
            formatoNumero.format(punto.y)
          ]);
        });
      });
    } else if (grafica.valores) {
      const total = grafica.valores.reduce((suma, valor) => suma + valor, 0);
      encabezados = [grafica.eje || "Categoría", "Valor", "Porcentaje"];

      grafica.labels.forEach((etiqueta, indice) => {
        const valor = grafica.valores[indice];
        filas.push([
          etiqueta,
          formatoNumero.format(valor),
          `${((valor / total) * 100).toFixed(1)}%`
        ]);
      });

      filas.push(["Total", formatoNumero.format(total), "100.0%"]);
    } else {
      encabezados = [
        grafica.eje || "Categoría",
        ...grafica.series.map((serie) => serie.nombre)
      ];

      grafica.labels.forEach((etiqueta, indice) => {
        filas.push([
          etiqueta,
          ...grafica.series.map((serie) =>
            formatoNumero.format(serie.valores[indice])
          )
        ]);
      });
    }

    const filaEncabezado = document.createElement("tr");
    encabezados.forEach((texto) => {
      const celda = document.createElement("th");
      celda.scope = "col";
      celda.textContent = texto;
      filaEncabezado.appendChild(celda);
    });
    thead.appendChild(filaEncabezado);

    filas.forEach((fila, indiceFila) => {
      const tr = document.createElement("tr");
      const esTotal =
        grafica.valores && indiceFila === filas.length - 1;
      if (esTotal) tr.className = "fila-total";

      fila.forEach((texto, indiceCelda) => {
        const celda = document.createElement(
          indiceCelda === 0 ? "th" : "td"
        );
        if (indiceCelda === 0) celda.scope = "row";
        celda.textContent = texto;
        tr.appendChild(celda);
      });

      tbody.appendChild(tr);
    });

    tabla.append(thead, tbody);
    contenedor.appendChild(tabla);

    const nota = document.createElement("p");
    nota.className = "tabla-datos__nota";
    const unidad = grafica.unidad ? `Unidad: ${grafica.unidad}. ` : "";
    nota.textContent = `${unidad}Fuente única: data/charts-data.json → graficas.${clave}`;
    contenedor.appendChild(nota);
  }

  async function iniciar() {
    try {
      const respuesta = await fetch(RUTA_DATOS, { cache: "no-store" });
      if (!respuesta.ok) {
        throw new Error(
          `No se pudo cargar ${RUTA_DATOS} (HTTP ${respuesta.status}).`
        );
      }

      const datos = await respuesta.json();

      document.querySelectorAll("[data-tabla]").forEach((contenedor) => {
        const clave = contenedor.dataset.tabla;
        const grafica = datos.graficas[clave];
        if (grafica) crearTabla(contenedor, clave, grafica);
      });

      if (typeof Chart === "undefined" || typeof ApexCharts === "undefined") {
        mostrarAviso(
          "No se cargaron las librerías desde el CDN.",
          "Revisa tu conexión a internet y recarga la página. Las tablas de datos siguen disponibles."
        );
      }

      window.renderChartJS(datos);
      window.renderApexCharts(datos);
    } catch (error) {
      console.error(error);
      const detalleTecnico =
        error instanceof TypeError ? "" : `${error.message} `;
      mostrarAviso(
        "No se pudieron cargar los datos compartidos.",
        `${detalleTecnico}Si abriste <code>index.html</code> con doble clic, el navegador bloquea la lectura del JSON por seguridad (CORS). ` +
          "Sirve la carpeta con <code>python3 -m http.server 8000</code> y abre <code>http://localhost:8000</code>."
      );
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", iniciar);
  } else {
    iniciar();
  }
})();
