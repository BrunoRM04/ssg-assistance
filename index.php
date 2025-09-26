<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafío Técnico | SSG Assistance</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
<!-- AGREGO FONT AWESOME PARA USAR ICONOS -->
</head>

<body>

    <header class="header-dashboard">
        <button class="menu-toggle"><i class="fas fa-bars"></i></button>
        <a href=""><img src="img/LOGO-SSG.png" alt="Logo SSG Assistance" class="logo-header"></a>
        <div class="usuario-info">Hola, Gonzalo 👋</div>
    </header>

    <main class="dashboard">

        <aside class="sidebar" id="sidebar">
            <nav>
                <ul>
                    <li onclick="document.getElementById('filtros').scrollIntoView()"><i class="fas fa-filter"></i> Filtros</li>
                    <li onclick="document.getElementById('snapshots').scrollIntoView()"><i class="fas fa-save"></i> Snapshots</li>
                    <li onclick="document.getElementById('metricas').scrollIntoView()"><i class="fas fa-percentage"></i> Métricas</li>
                    <li onclick="document.getElementById('grafico').scrollIntoView()"><i class="fas fa-chart-pie"></i> Gráfico</li>
                </ul>
            </nav>
        </aside>

        <section class="contenido">

            <section id="filtros" class="tarjeta filtros">
                <h2>Filtros</h2>
                <form id="filtros-form" class="filtros-grid">
                    <label>Fecha Inicio:
                        <input type="date" id="fecha_inicio" name="fecha_inicio">
                    </label>
                    <label>Fecha Fin:
                        <input type="date" id="fecha_fin" name="fecha_fin">
                    </label>

                    <label>Campaña:
                        <select id="campaign" name="campaign">
                            <option value="">Todas</option>
                            <?php
                            $res = $conn->query("SELECT id, nombre FROM campaigns");
                            while ($row = $res->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
                            }
                            ?>
                        </select>
                    </label>

                    <label>Agente:
                        <select id="broker" name="broker">
                            <option value="">Todos</option>
                            <?php
// AQUI CARGO TODOS LOS BROKERS (USUARIOS TIPO 1)
                            $res = $conn->query("SELECT id, nombre, apellido FROM users WHERE id_tipo = 1");
                            while ($row = $res->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . " " . $row['apellido'] . "</option>";
                            }
                            ?>
                        </select>
                    </label>

                    <div class="botones-filtros">
                        <button type="button" onclick="aplicarFiltros()">Aplicar</button>
                        <button type="button" onclick="resetearFiltros()">Reset</button>
                    </div>
                </form>
            </section>

            <section id="snapshots" class="tarjeta">
                <h2>📂 Snapshots</h2>
                <div class="acciones-snapshots">
                    <button type="button" onclick="guardarSnapshot()">💾 Guardar Snapshot</button>
                    <button type="button" class="btn-ver" onclick="listarSnapshots()">📂 Ver Snapshots</button>
                </div>
                <div id="lista_snapshots" class="lista-snapshots">

                </div>
            </section>

            <section id="metricas" class="tarjeta metricas">
                <div class="caja-metrica">
                    <h3>Contactabilidad</h3>
                    <p id="contactabilidad">0%</p>
                </div>
                <div class="caja-metrica">
                    <h3>Penetración Bruta</h3>
                    <p id="penetracion_bruta">0%</p>
                </div>
                <div class="caja-metrica">
                    <h3>Penetración Neta</h3>
                    <p id="penetracion_neta">0%</p>
                </div>
            </section>

            <section id="grafico" class="tarjeta grafico">
                <canvas id="graficoResultados" width="600" height="300"></canvas>
            </section>

        </section>

        <div id="notificacion" class="notificacion"></div>

    </main>

    <footer>

    </footer>

    <script src="js/funciones.js"></script>

    <script>
        function mostrarMensaje(msg, tipo = "exito") {
            const notif = document.getElementById("notificacion");
            notif.innerText = msg;

            notif.className = "notificacion " + tipo;

            notif.classList.add("mostrar");

            setTimeout(() => {
                notif.classList.remove("mostrar");
            }, 3000);
        }

        document.querySelector('.menu-toggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const icon = this.querySelector('i');

            sidebar.classList.toggle('active');

            if (sidebar.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        function resetearFiltros() {
            document.getElementById('filtros-form').reset();
            aplicarFiltros();
        }

        obtenerMetricas();
        obtenerDistribucion();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- LIBRERIA PARA GRAFICOS -->
</body>

</html>