function obtenerMetricas(fecha_inicio = "", fecha_fin = "", campaign = "", broker = "") {
    const params = new URLSearchParams();

    if (fecha_inicio) params.append("fecha_inicio", fecha_inicio);
    if (fecha_fin) params.append("fecha_fin", fecha_fin);
    if (campaign) params.append("campaign", campaign);
    if (broker) params.append("broker", broker);

    const url = "consultas/metricas.php?" + params.toString();

    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error("Error en la respuesta del servidor");
            return response.json();
        })
        .then(data => actualizarKPIs(data))
        .catch(error => console.error("Error obteniendo métricas:", error));
}

function actualizarKPIs(data) {
    document.getElementById("contactabilidad").innerText = data.contactabilidad + "%";
    document.getElementById("penetracion_bruta").innerText = data.penetracion_bruta + "%";
    document.getElementById("penetracion_neta").innerText = data.penetracion_neta + "%";

    metricasGlobales = {
        contactabilidad: data.contactabilidad,
        penetracion_bruta: data.penetracion_bruta,
        penetracion_neta: data.penetracion_neta,
        total_gestiones: data.total_gestiones,
        gestiones_efectivas: data.gestiones_efectivas,
        gestiones_exitosas: data.gestiones_exitosas
    };
}

function guardarSnapshot() {
    const snapshot = {
        contactabilidad: metricasGlobales.contactabilidad,
        penetracion_bruta: metricasGlobales.penetracion_bruta,
        penetracion_neta: metricasGlobales.penetracion_neta,
        total_gestiones: metricasGlobales.total_gestiones,
        gestiones_efectivas: metricasGlobales.gestiones_efectivas,
        gestiones_exitosas: metricasGlobales.gestiones_exitosas,
        filtro_fecha_inicio: document.getElementById("fecha_inicio").value,
        filtro_fecha_fin: document.getElementById("fecha_fin").value,
        filtro_campaign: document.getElementById("campaign").value,
        filtro_broker: document.getElementById("broker").value
    };

    fetch("snapshot.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(snapshot)
    })
        .then(r => r.json())
        .then(res => {
            mostrarMensaje(res.message);
            listarSnapshots();
        })
        .catch(err => console.error("Error guardando snapshot:", err));
}

function listarSnapshots() {
    fetch("snapshots_list.php")
        .then(r => r.json())
        .then(data => {
            console.log("📂 Datos recibidos:", data); // 👈 agrega esto
            const contenedor = document.getElementById("lista_snapshots");
            contenedor.innerHTML = "<h3>📂 Snapshots guardados</h3>";

            if (data.length === 0) {
                contenedor.innerHTML += "<p>No hay snapshots guardados.</p>";
                return;
            }

            data.forEach(s => {
                const item = document.createElement("div");
                item.classList.add("snapshot-item");

                item.innerHTML = `
    <span>
        <strong>${s.fecha_guardado}</strong><br>
        Contactabilidad: ${s.contactabilidad}% |
        Bruta: ${s.penetracion_bruta}% |
        Neta: ${s.penetracion_neta}%<br>
        Agente: ${s.broker_nombre ? s.broker_nombre + " " + s.broker_apellido : "Todos"}
    </span>
    <button onclick="verSnapshot(${s.id})" class="btn-accion">Ver</button>
    <a href="exportar_pdf.php?id=${s.id}" target="_blank" class="btn-accion">📄 Exportar PDF</a>
`;
                contenedor.appendChild(item);
            });
        })
        .catch(err => console.error("Error listando snapshots:", err));
}

function verSnapshot(id) {
    fetch("snapshots_ver.php?id=" + id)
        .then(r => r.json())
        .then(s => {
            actualizarKPIs(s);

            const labels = ["Contactabilidad", "Penetración Bruta", "Penetración Neta"];
            const valores = [s.contactabilidad, s.penetracion_bruta, s.penetracion_neta];

            if (chartResultados) chartResultados.destroy();

            const ctx = document.getElementById("graficoResultados").getContext("2d");
            chartResultados = new Chart(ctx, {
                type: "pie",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "KPIs del Snapshot",
                        data: valores,
                        backgroundColor: ["#1358B4", "#28a745", "#ffc107"]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: "bottom" }
                    }
                }
            });
        })
        .catch(err => console.error("Error viendo snapshot:", err));
}

let chartResultados = null;

function obtenerDistribucion(fecha_inicio = "", fecha_fin = "", campaign = "", broker = "") {
    const params = new URLSearchParams();
    if (fecha_inicio) params.append("fecha_inicio", fecha_inicio);
    if (fecha_fin) params.append("fecha_fin", fecha_fin);
    if (campaign) params.append("campaign", campaign);
    if (broker) params.append("broker", broker);

    const url = "consultas/distribucion.php?" + params.toString();

    fetch(url)
        .then(r => r.json())
        .then(data => {
            const labels = data.map(d => d.resultado);
            const valores = data.map(d => d.total);

            if (chartResultados) chartResultados.destroy();

            const ctx = document.getElementById("graficoResultados").getContext("2d");
            chartResultados = new Chart(ctx, {
                type: "pie",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Gestiones",
                        data: valores,
                        backgroundColor: [
                            "#1358B4", "#28a745", "#ffc107", "#dc3545", "#6c757d",
                            "#20c997", "#6610f2", "#fd7e14", "#17a2b8", "#e83e8c"
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: "bottom" }
                    }
                }
            });
        })
        .catch(err => console.error("Error obteniendo distribución:", err));
}

function aplicarFiltros() {
    const fi = document.getElementById("fecha_inicio").value;
    const ff = document.getElementById("fecha_fin").value;
    const camp = document.getElementById("campaign").value;
    const broker = document.getElementById("broker").value;

    obtenerMetricas(fi, ff, camp, broker);
    obtenerDistribucion(fi, ff, camp, broker);
}

function resetearFiltros() {
    document.getElementById("filtros").reset();
    obtenerMetricas();
    obtenerDistribucion();
}

function mostrarMensaje(msg) {
    alert(msg);
}
