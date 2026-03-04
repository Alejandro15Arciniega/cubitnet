<?php
// Vista: Colaboración -> Chat en Tiempo Real
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>Colaboración - Chat en Tiempo Real</title>

<style>
:root{
  --blue:#3AA6D8;
  --blue-light:#E6F6FD;
  --blue-hover:#2c90bf;
  --dark:#4A4A4A;
  --dark-hover:#3a3a3a;
  --gray-100:#f5f7fa;
  --gray-200:#e9edf2;
  --gray-300:#d6dce3;
  --white:#ffffff;
}

*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Inter',system-ui;
  background:var(--gray-100);
  color:#222;
}

/* Layout */
.app{
  display:grid;
  grid-template-columns:240px 1fr;
  grid-template-rows:60px 1fr;
  grid-template-areas:
  "sidebar topbar"
  "sidebar main";
  height:100vh;
}

/* Sidebar */
.sidebar{
  grid-area:sidebar;
  background:var(--dark);
  padding:20px 15px;
}
.logo{
  color:#fff;
  font-weight:700;
  font-size:18px;
  letter-spacing:1px;
  margin-bottom:25px;
}
.logo span{
  color:var(--blue);
}

.sidebar nav a{
  display:block;
  padding:10px 14px;
  border-radius:8px;
  color:#ccc;
  text-decoration:none;
  margin-bottom:6px;
  transition:.3s;
}
.sidebar nav a:hover,
.sidebar nav a.active{
  background:rgba(255,255,255,.08);
  color:#fff;
}

/* Topbar */
.topbar{
  grid-area:topbar;
  background:var(--white);
  display:flex;
  align-items:center;
  padding:0 20px;
  border-bottom:1px solid var(--gray-300);
  gap:10px;
}
.address-bar{
  flex:1;
  background:var(--gray-200);
  padding:8px 12px;
  border-radius:8px;
  color:#666;
}

/* Botones superiores */
.btn{
  padding:8px 14px;
  border-radius:8px;
  border:none;
  background:var(--dark);
  color:#ffffff;
  cursor:pointer;
  transition:.2s;
  font-weight:500;
}
.btn:hover{
  background:var(--dark-hover);
  box-shadow:0 6px 15px rgba(0,0,0,.15);
}

/* Botón Enviar */
.btn.primary{
  background:var(--blue);
}
.btn.primary:hover{
  background:var(--blue-hover);
  box-shadow:0 6px 18px rgba(58,166,216,.35);
}

/* Main */
.main{
  grid-area:main;
  padding:25px;
}
.card{
  background:var(--white);
  border-radius:16px;
  padding:20px;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
}

/* Título */
h1{
  color:#000000;
  margin-bottom:15px;
}

/* Tabs */
.tabs{
  display:flex;
  gap:10px;
  margin-bottom:15px;
}
.tab{
  padding:8px 16px;
  border-radius:10px;
  background:transparent;
  border:none;
  cursor:pointer;
  font-weight:500;
  color:#555;
}

/* Pestaña activa */
.tab.active{
  background:var(--blue-light);
  color:var(--blue);
  font-weight:700; /* NEGRITA */
}

/* Toolbar */
.toolbar{
  display:flex;
  gap:10px;
  margin-bottom:15px;
}
.select{
  padding:8px 12px;
  border-radius:8px;
  border:1px solid var(--gray-300);
}

/* Usuario Conectado estilo igual que pestaña activa */
.status{
  margin-left:auto;
  padding:6px 12px;
  background:var(--blue-light);
  color:var(--blue);
  border-radius:10px;
  font-size:13px;
  font-weight:700; /* NEGRITA */
}

/* Chat */
.chat-box{
  height:380px;
  background:var(--gray-100);
  border-radius:16px;
  padding:15px;
  overflow-y:auto;
  display:flex;
  flex-direction:column;
  gap:12px;
}

.msg{
  max-width:70%;
  width:fit-content;
  padding:10px 14px;
  font-size:14px;
}

/* Recibido */
.msg.in{
  margin-right:auto;
  background:var(--gray-200);
  color:#111;
  border-radius:16px 16px 16px 6px;
  border:1px solid var(--gray-300);
}

/* Enviado */
.msg.out{
  margin-left:auto;
  background:var(--blue);
  color:#fff;
  border-radius:16px 16px 6px 16px;
  box-shadow:0 6px 18px rgba(58,166,216,.35);
}

/* Composer */
.composer{
  margin-top:15px;
  display:grid;
  grid-template-columns:1fr auto;
  gap:10px;
}
.input{
  padding:10px 14px;
  border-radius:14px;
  border:1px solid var(--gray-300);
}
.input:focus{
  outline:none;
  border-color:var(--blue);
  box-shadow:0 0 0 3px rgba(58,166,216,.2);
}

@media(max-width:900px){
  .app{
    grid-template-columns:1fr;
    grid-template-rows:60px auto 1fr;
    grid-template-areas:
    "topbar"
    "sidebar"
    "main";
  }
}
</style>
</head>

<body>
<div class="app">

<aside class="sidebar">
  <div class="logo">WIN<span>PLANNER</span></div>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="proyectos.php">Proyectos</a>
    <a href="planeacionycontrol.php">Planeación y Control</a>
    <a href="colabmensajes.php" class="active">Colaboración</a>
    <a href="iayanalitica.php">IA y Analítica</a>
    <a href="integracionerp.php">Integración ERP</a>
  </nav>
</aside>

<header class="topbar">
  <div class="address-bar">https://winplanner.com/colaboracion</div>
  <button class="btn">Nuevo</button>
  <button class="btn">Anclar</button>
  <button class="btn">Usuario</button>
</header>

<main class="main">
<div class="card">

<h1>Colaboración</h1>

<div class="tabs">
  <button class="tab" onclick="window.location.href='colabmensajes.php'">Mensajes</button>
  <button class="tab active" onclick="window.location.href='colabchattiemporeal.php'">Chat en Tiempo Real</button>
  <button class="tab" onclick="window.location.href='colabreuniones.php'">Reuniones</button>
  <button class="tab" onclick="window.location.href='colabnoti.php'">Notificaciones</button>
</div>

<div class="toolbar">
  <select class="select"><option>Selector Proyecto</option></select>
  <select class="select"><option>Selector Canal</option></select>
  <span class="status">Usuario Conectado</span>
</div>

<div class="chat-box">
  <div class="msg in">Mensaje de otro usuario.</div>
  <div class="msg out">Mi mensaje de respuesta.</div>
</div>

<div class="composer">
  <input class="input" placeholder="Escribir mensaje...">
  <button class="btn primary">Enviar</button>
</div>

</div>
</main>

</div>
</body>
</html>