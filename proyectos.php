<?php /* Maquetado W1 - Gestión de Proyectos con estilo tipo Win Planner moderno */?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Gestión de Proyectos</title>

<style>
:root{
  --sidebar:#4b4b4b;
  --sidebar-hover:#5a5a5a;
  --primary:#3AA6D8;
  --bg:#F3F4F6;
  --card:#FFFFFF;
  --border:#E5E7EB;
  --text:#2d2d2d;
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

.logo-white{
  color:#FFFFFF;
}

.logo-blue{
  color:#3AA6D8;
}

/* MAIN */
.main{
  flex:1;
  padding:30px;
}

/* CARD */
.card{
  background:var(--card);
  border-radius:18px;
  padding:30px;
  box-shadow:0 6px 20px rgba(0,0,0,.06);
}

/* Título */
.card h1{
  font-size:28px;
  margin-bottom:20px;
}

/* Filtros */
.filters{
  display:grid;
  grid-template-columns:1.6fr repeat(4,1fr) 44px;
  gap:12px;
  margin-bottom:20px;
}

.input,.select{
  background:#F9FAFB;
  border:1px solid var(--border);
  border-radius:10px;
  padding:10px;
}

.add-btn{
  background:var(--primary);
  color:white;
  border:none;
  border-radius:10px;
  font-size:18px;
  cursor:pointer;
}

/* TABLA */
.table{
  width:100%;
  border-collapse:collapse;
}

.table thead th{
  text-align:left;
  padding:14px;
  font-weight:600;
  background:#F9FAFB;
  border-bottom:1px solid var(--border);
}

.table tbody td{
  padding:14px;
  border-bottom:1px solid var(--border);
}

/* Badge */
.badge{
  padding:6px 12px;
  border-radius:20px;
  font-size:12px;
  background:#E6F4FB;
  color:var(--primary);
  font-weight:600;
}

/* Progreso */
.progress{
  background:#E5E7EB;
  height:14px;
  width:150px;
  border-radius:20px;
  overflow:hidden;
}

.progress .bar{
  background:var(--primary);
  height:100%;
  transition:.4s;
}

/* Botón */
.btn-secondary{
  background:var(--primary);
  color:white;
  border:none;
  padding:8px 14px;
  border-radius:8px;
  cursor:pointer;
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

<a href="dashboard.php">Dashboard</a>
<a class="active" href="proyectos.php">Proyectos</a>
<a href="planeacionycontrol.php">Planeación y Control</a>
<a href="colabmensajes.php">Colaboración</a>
<a href="iayanalitica.php">IA y Analítica</a>
<a href="integracionerp.php">Integración ERP</a>

</nav>
</aside>

<main class="main">
<section class="card">

<h1>Gestión de Proyectos</h1>

<div class="filters">
<input class="input" type="search" placeholder="Buscar proyecto" />
<select class="select">
<option>Estado</option>
<option>Activo</option>
<option>En Progreso</option>
<option>Completado</option>
</select>
<input class="input" type="text" placeholder="Responsable" />
<input class="input" type="date" />
<input class="input" type="date" />
<button class="add-btn">+</button>
</div>

<table class="table">
<thead>
<tr>
<th>Nombre</th>
<th>Objetivo</th>
<th>Responsable</th>
<th>Inicio</th>
<th>Fin</th>
<th>Progreso</th>
<th>Estado</th>
<th></th>
</tr>
</thead>
<tbody>

<tr>
<td>Proyecto A</td>
<td>Lanzar producto X</td>
<td>Juan Pérez</td>
<td>2023-01-01</td>
<td>2023-03-31</td>
<td>
<div class="progress">
<div class="bar" style="width:65%"></div>
</div>
</td>
<td><span class="badge">Activo</span></td>
<td><button class="btn-secondary">Ver</button></td>
</tr>

<tr>
<td>Proyecto B</td>
<td>Mejorar UX</td>
<td>Ana Gómez</td>
<td>2023-02-15</td>
<td>2023-06-30</td>
<td>
<div class="progress">
<div class="bar" style="width:35%"></div>
</div>
</td>
<td><span class="badge">En Progreso</span></td>
<td><button class="btn-secondary">Ver</button></td>
</tr>

</tbody>
</table>

</section>
</main>

</div>
</body>
</html>