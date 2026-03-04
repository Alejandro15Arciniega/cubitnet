<?php /* Maquetado Dashboard - Inicio de Win Planner */?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard - Win Planner</title>

<style>
:root{
  --sidebar:#4b4b4b;
  --sidebar-hover:#5a5a5a;
  --primary:#3AA6D8;
  --bg:#F3F4F6;
  --card:#FFFFFF;
  --border:#E5E7EB;
  --text:#2d2d2d;
  --muted:#6b7280;
  --success:#22c55e;
  --warning:#f59e0b;
}

*{box-sizing:border-box}
body{
  margin:0;
  font-family:"Segoe UI",Roboto,Arial;
  background:var(--bg);
  color:var(--text);
}

.app{display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{
  width:240px;
  background:var(--sidebar);
  color:white;
  padding:25px 18px;
}

.nav a{
  display:block;
  padding:12px 14px;
  border-radius:8px;
  color:white;
  text-decoration:none;
  margin-bottom:6px;
  transition:.2s;
}

.nav a:hover{background:var(--sidebar-hover)}
.nav a.active{background:#5f5f5f}

/* LOGO DOS COLORES */
.logo-text{
  font-size:22px;
  font-weight:700;
  letter-spacing:1px;
  margin-bottom:20px;
  pointer-events:none;
}

.logo-white{color:#FFFFFF}
.logo-blue{color:var(--primary)}

/* MAIN */
.main{
  flex:1;
  padding:30px;
}

/* WIDGETS */
.dashboard-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.dashboard-header h1{
    margin:0;
    font-size:28px;
}

.kpi-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:20px;
    margin-bottom:30px;
}

.kpi-card{
    background:var(--card);
    border-radius:18px;
    padding:20px;
    box-shadow:0 6px 15px rgba(0,0,0,.04);
    border-top:4px solid var(--primary);
}

.kpi-title{
    color:var(--muted);
    font-size:14px;
    font-weight:600;
    text-transform:uppercase;
    margin-bottom:10px;
}

.kpi-value{
    font-size:32px;
    font-weight:700;
    color:var(--text);
}

.kpi-desc{
    margin-top:8px;
    font-size:13px;
    color:var(--success);
    font-weight:600;
}
.kpi-desc.warning{
    color:var(--warning);
}

/* CARDS SECUNDARIAS */
.content-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

@media(max-width:900px){
    .content-grid{
        grid-template-columns:1fr;
    }
}

.card{
  background:var(--card);
  border-radius:18px;
  padding:25px;
  box-shadow:0 6px 20px rgba(0,0,0,.06);
}

.card h2{
    margin-top:0;
    font-size:20px;
    margin-bottom:20px;
    border-bottom:1px solid var(--border);
    padding-bottom:10px;
}

/* TABLA RESUMEN */
.table{
  width:100%;
  border-collapse:collapse;
}

.table thead th{
  text-align:left;
  padding:10px;
  font-weight:600;
  color:var(--muted);
  border-bottom:1px solid var(--border);
}

.table tbody td{
  padding:12px 10px;
  border-bottom:1px solid var(--border);
  font-size:14px;
}

.badge{
  padding:4px 10px;
  border-radius:20px;
  font-size:12px;
  background:#E6F4FB;
  color:var(--primary);
  font-weight:600;
}
.badge.success{
  background:#dcfce7;
  color:var(--success);
}
.badge.warning{
  background:#fef3c7;
  color:var(--warning);
}

/* ACTIVIDAD RECIENTE */
.activity-list{
    list-style:none;
    padding:0;
    margin:0;
}
.activity-item{
    padding:12px 0;
    border-bottom:1px solid var(--border);
    font-size:14px;
}
.activity-item:last-child{
    border-bottom:none;
}
.activity-time{
    font-size:12px;
    color:var(--muted);
    margin-bottom:4px;
    display:block;
}
.activity-text{
    color:var(--text);
}

</style>
</head>

<body>
<div class="app">

<aside class="sidebar">
<nav class="nav">
<a href="#" class="logo-text">
  <span class="logo-white">WIN</span><span class="logo-blue">PLANNER</span>
</a>

<a href="dashboard.php" class="active">Dashboard</a>
<a href="proyectos.php">Proyectos</a>
<a href="planeacionycontrol.php">Planeación y Control</a>
<a href="colabmensajes.php">Colaboración</a>
<a href="iayanalitica.php">IA y Analítica</a>
<a href="integracionerp.php">Integración ERP</a>

</nav>
</aside>

<main class="main">
    
<div class="dashboard-header">
    <h1>Resumen General</h1>
</div>

<!-- KPIs -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-title">Proyectos Activos</div>
        <div class="kpi-value">12</div>
        <div class="kpi-desc">+2 este mes</div>
    </div>
    <div class="kpi-card" style="border-color:var(--warning)">
        <div class="kpi-title">Tareas Pendientes</div>
        <div class="kpi-value">34</div>
        <div class="kpi-desc warning">5 por vencer pronto</div>
    </div>
    <div class="kpi-card" style="border-color:var(--success)">
        <div class="kpi-title">Reuniones Hoy</div>
        <div class="kpi-value">3</div>
        <div class="kpi-desc">Siguiente a las 11:00 AM</div>
    </div>
    <div class="kpi-card" style="border-color:#8b5cf6">
        <div class="kpi-title">Nuevos Mensajes</div>
        <div class="kpi-value">8</div>
        <div class="kpi-desc" style="color:#8b5cf6">En 2 canales</div>
    </div>
</div>

<div class="content-grid">
    <!-- Tabla de Proyectos -->
    <div class="card">
        <h2>Proyectos Destacados</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Proyecto</th>
                    <th>Estado</th>
                    <th>Progreso</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Implementación ERP Cliente Sur</td>
                    <td><span class="badge success">En Tiempo</span></td>
                    <td>75%</td>
                </tr>
                <tr>
                    <td>Actualización de Servidores Alfa</td>
                    <td><span class="badge warning">Retrasado</span></td>
                    <td>40%</td>
                </tr>
                <tr>
                    <td>Campaña Marketing Q3</td>
                    <td><span class="badge">Iniciando</span></td>
                    <td>10%</td>
                </tr>
                <tr>
                    <td>Desarrollo App Móvil WIN</td>
                    <td><span class="badge success">En Tiempo</span></td>
                    <td>90%</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Actividad Reciente -->
    <div class="card">
        <h2>Actividad Reciente</h2>
        <ul class="activity-list">
            <li class="activity-item">
                <span class="activity-time">Hace 15 min</span>
                <span class="activity-text"><strong>Ana Gómez</strong> subió un archivo a <em>Proyecto Alfa</em>.</span>
            </li>
            <li class="activity-item">
                <span class="activity-time">Hace 1 hora</span>
                <span class="activity-text"><strong>Carlos Ruiz</strong> programó una reunión para <em>Mañana 10 AM</em>.</span>
            </li>
            <li class="activity-item">
                <span class="activity-time">Hoy 09:00 AM</span>
                <span class="activity-text">Se completó la tarea <em>Fase 1 - Diseño</em> con éxito.</span>
            </li>
            <li class="activity-item">
                <span class="activity-time">Ayer 18:30 PM</span>
                <span class="activity-text">Nuevo usuario <strong>María León</strong> invitado al espacio de trabajo.</span>
            </li>
        </ul>
    </div>
</div>

</main>

</div>
</body>
</html>
