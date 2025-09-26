README – SSG ASSISTANCE DESAFÍO TÉCNICO - BRUNO REQUEL MERLA

# Dashboard de gestión con Snapshots


## Contexto
En SSG Assistance, los gerentes de call center necesitan medir el desempeño de sus empleados a través de métricas
y la posibilidad de guardar snapshots para analizar resultados históricos de los mismos.

## Métricas realizadas

### Contactabilidad
Indica en qué medida los intentos de contacto llegan efectivamente a un cliente (%).
Ejemplo: si se hicieron 10 gestiones de llamada y se logró contactar con 2 personas, la contactabilidad es
20%.

Fórmula:
(gestiones_efectivas / gestiones_totales) * 100

### Penetración Bruta
Relaciona la cantidad de gestiones exitosas (ventas realizadas) sobre la base total de gestiones de una
campaña.
Fórmula:
(gestiones_exitosas / gestiones_totales) * 100

### Penetración Neta
Porcentaje de gestiones exitosas sobre las gestiones efectivas (personas que atendieron).
Fórmula:
(gestiones_exitosas / gestiones_efectivas) * 100

### Distribución de resultados
Además de estas métricas, realizó la distribución de resultados de las gestiones (ej.: venta, agendado,
no interesado, teléfono erróneo, etc.), presentada en un gráfico con Chart.js (Una librería sencilla y rápida de implementar).

## Glosario
- Gestión: intento de contacto con un cliente (llamadas salientes).
- Gestión efectiva: cuando el agente logra hablar con alguien.
- Gestión exitosa: cuando la gestión culmina en una venta o activación.
- Campaña: grupo de gestiones con un objetivo común (ejemplo: “SSG Pets”, “SSG Salud”).

## Requerimientos funcionales (considerados como cumplidos de mi parte)
- Visualización de un dashboard con métricas principales.
- Aplicación de filtros (por rango de fechas, agente o campaña).
- Guardado de snapshots en la base de datos (con métricas y parámetros de filtro).
- Consulta de snapshots tal como se guardaron (sin recalcular KPIs).
- Listado y consulta de snapshots previos desde la interfaz.
- Distribución de resultados de gestiones en gráfico.

## Requerimientos técnicos
- Base de datos SQL obligatoria: MySQL (archivo database.sql incluido).
- Stack utilizado: PHP 8.1+ con XAMPP.
- Repositorio incluye:
 I- Script database.sql con tablas y datos de ejemplo.
 II- Consultas SQL para cálculo de métricas.
- Interfaz de usuario (básica) para supervisores: desarrollada en PHP + HTML + CSS + JS.
- Persistencia de snapshots: en tabla snapshots.
- Exportación a PDF: implementada en exportar_pdf.php. (Muy básica, no se utilizó ninguna libreria para realizar el trabajo de forma más rápida sin instalar muchas dependencias o muchas librerias)

## Instalación y ejecución
1. Instalar XAMPP (Apache + MySQL).
2. Clonar el repositorio o utilizar directamente:
 git clone https://github.com/BrunoRM04/dashboard-ssg.git
3. Copiar la carpeta dentro de:
 C:\xampp\htdocs\dashboard-ssg
4. Crear la base de datos en phpMyAdmin:
 CREATE DATABASE proteus_crm;
5. Importar el archivo database.sql. (En el mismo archivo, al final de database.sql, se encuentra la tabla creada)
6. Tomar la conexion.php ya que no tiene credenciales ni contraseñas que tomar en este caso. Y además, ya apunta a la base de datos creada  (proteus_crm) Soy consciente que lo más prolijo es realizar una copia de conexion.php.
7. Abrir Google Chrome o navegador que tenga la persona que revisa el proyecto:
 http://localhost/dashboard-ssg/index.php

 ## Usuario demo (En realidad, es un login básico con PHP y JS, aparece por única vez, pero era una especie de "decoración" para el frontend)
Correo: gonzalo.acosta@ssg-assistance.uy
Contraseña: 12345

## Estructura del proyecto
dashboard-ssg/
├── consultas/metricas.php/distribucion.php
├── css/estilos.css
├── img/LOGO-SSG.png/LOGO-SSG-2.png
├── js/funciones.js
├── conexion.php
├── database.sql
├── exportar_pdf.php
├── index.php
├── login.php
├── README.md
├── snapshot.php
├── snapshots_list.php
├── snapshots_ver.php

## Consultas SQL aplicadas
Total de gestiones:
SELECT COUNT(*) FROM gestiones;
Gestiones efectivas:
SELECT COUNT(*)
FROM gestiones
WHERE id_resultado IN (1,2,8,10,14,15,16);
Gestiones exitosas:
SELECT COUNT(*)
FROM gestiones
WHERE id_resultado = 1;
Distribución de resultados:
SELECT r.nombre AS resultado, COUNT(*) AS total
FROM gestiones g
JOIN gestiones_resultado r ON g.id_resultado = r.id
GROUP BY g.id_resultado;

## Scripts y datos de ejemplo
El archivo database.sql incluye:
- Tablas de usuarios, campañas, contactos, gestiones, resultados, snapshots.
- Gestiones de ejemplo para probar las métricas

## Mejoras o sectores donde estuve "flojo"
- Exportación a PDF implementada manualmente (exportar_pdf.php). Recomendable para mi mismo a futuro utilizar o usar FPDF o DOMPDF.
- Login implementado con usuario fijo (no realicé usuarios múltiples por miedo a no llegar al tiempo estimado).
- Frontend en general básicas, se puede realizar una mejor estrucutra, no quise utilizar librerias externas para tratar de hacerlo lo más órganico posible, pero me preocupé más en el backend (se pueden reforzar).
- Pérdida por momentos de lo realizado entonces fui confundiendome en el paso a paso, no tengo en concreto cuanto % realicé de la prueba en general.

## Defensa de lo realizado en este proyecto
1. Creación de la tabla snapshots: La única cosa que no estaba en la base de datos era un método para almacenar un "estado histórico" de los KPIs. Por esa razón, creé la tabla snapshots, que contiene las métricas que ya se han calculado (como la penetración neta y bruta y la contactabilidad), además de los filtros empleados y el día en que se almacenaron. Lo hice de esta manera porque si volviera a calcular los KPIs, los números podrían cambiar con el tiempo.
2. Uso de filtros dinámicos: Opté por que el snapshot almacene los filtros de campaña, las fechas y el agente. Así, al consultar, no es necesario volver a aplicar filtros a la base (lo que podría modificar los datos), porque ya toda la información está guardada.
3. Cálculo de métricas con la lógica dada: El enunciado pedía tres métricas: contactabilidad, penetración bruta y penetración neta. Yo utilicé las tablas existentes (gestiones y gestiones_resultado) y en el documento se definió qué resultados contaban como “efectivos” y cuáles como “exitosos”. Las efectivas cuando el contacto atendió, pero las exitosas cuando se concretó la venta o activación (id=1 en la tabla de resultados).
4. Interfaz de la web en general con endpoints separados: Dividí las responsabilidades: un archivo calcula métricas, otro muestra la distribución, otro lista instantáneas y otro las almacena, en vez de combinarlas todas en un único archivo PHP. Esto me permite tener más orden y facilita la conservación del proyecto.
5. Seguridad mínima: Me preocupé de validar parámetros de entrada (para evitar SQL injection) y usar sesiones (session_start) para que no se pueda entrar al dashboard sin login. (de única vez)
6. Tuve cierto mareo en el proyecto, así que no sabría exactamente que % llegué a realizar en total. Seguí el paso a paso del doc, pero, puede ocurrir que me haya "comido" una parte que quizás fuera importante para mostrar mis habilidades en el "codeo" o resolución de problemas.

Proyecto desarrollado como Desafío Técnico para SSG Assistance de Bruno Requel Merla.
