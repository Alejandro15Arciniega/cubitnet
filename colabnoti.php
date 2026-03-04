<?php /* Maquetado W2 - Colaboración > Notificaciones (basado en estilos W1/W4/W5) */?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Colaboración - Notificaciones</title>

<style>
:root{
  --sidebar:#4b4b4b;
  --sidebar-hover:#5a5a5a;
  --primary:#3AA6D8;
  --primary-600:#2c90bf;
  --bg:#F3F4F6;
  --card:#FFFFFF;
  --border:#E5E7EB;
  --text:#2d2d2d;
  --muted:#6b7280;
}

*{box-sizing:border-box}
body{
  margin:0;
  font-family:"Segoe UI",Roboto,Arial;
  background:var(--bg);
  color:var(--text);
}

.app{display:flex;min-height:100vh}

/* SIDEBAR - coherente con W1/W5 */
.sidebar{width:240px;background:var(--sidebar);color:white;padding:25px 18px}
.nav a{display:block;padding:12px 14px;border-radius:8px;color:white;text-decoration:none;margin-bottom:6px;transition:.2s}
.nav a:hover{background:var(--sidebar-hover)}
.nav a.active{background:#5f5f5f}
.logo-text{font-size:22px;font-weight:700;letter-spacing:1px;margin-bottom:20px;pointer-events:none}
.logo-white{color:#FFFFFF}
.logo-blue{color:var(--primary)}

/* MAIN */
.main{flex:1;padding:30px}
.card{background:var(--card);border-radius:18px;padding:22px 24px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
.card h1{font-size:28px;margin:0 0 4px}

/* Tabs de Colaboración */
.tabs{display:flex;gap:8px;border-bottom:1px solid var(--border);margin:10px 0 16px}
.tab{display:inline-block;padding:10px 14px;color:#555;text-decoration:none;border-radius:10px 10px 0 0}
.tab:hover{background:#F3F4F6}
.tab.active{background:var(--card);color:var(--text);border:1px solid var(--border);border-bottom:none}

/* Barra de filtros */
.filters{display:grid;grid-template-columns:48px 1fr 220px;gap:12px;margin:8px 0 16px;padding:10px;border:1px solid var(--border);border-radius:12px;background:#F9FAFB}
.badge-icon{display:grid;place-items:center;background:#e5e7eb;border-radius:10px;font-weight:700;color:#555}
.input,.select{background:#FFF;border:1px solid var(--border);border-radius:10px;padding:10px}

/* Lista de notificaciones */
.list{display:grid;gap:12px}
.note{background:#fff;border:1px solid var(--border);border-radius:14px;padding:14px 16px;display:grid;grid-template-columns:1fr auto;gap:10px;align-items:flex-start}
.note-title{font-weight:700;margin:0 0 4px;color:#111}
.note-desc{margin:0;color:var(--muted)}
.note-meta{margin-top:8px;font-size:12px;color:#6b7280}

/* Botón estado leído */
.state-btn{padding:8px 12px;border-radius:10px;border:1px solid var(--border);background:#F3F4F6;color:#374151;cursor:pointer;font-weight:600}
.state-btn.unread{background:#E6F4FB;color:var(--primary);border-color:#bee3f6}
.state-btn.read{background:#eef2f7;color:#4b5563}
.state-btn:hover{filter:brightness(.98)}

/* Utilidades */
.mt-8{margin-top:8px}

@media(max-width:900px){
  .filters{grid-template-columns:1fr;}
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
    <a href="proyectos.php">Proyectos</a>
    <a href="planeacionycontrol.php">Planeación y Control</a>
    <a class="active" href="colabmensajes.php">Colaboración</a>
    <a href="iayanalitica.php">IA y Analítica</a>
    <a href="integracionerp.php">Integración ERP</a>
  </nav>
</aside>

<main class="main">
<section class="card">

  <h1>Colaboración</h1>

  <nav class="tabs">
    <a class="tab" href="colabmensajes.php">Mensajes</a>
    <a class="tab" href="colabchattiemporeal.php">Chat en Tiempo Real</a>
    <a class="tab" href="colabreuniones.php">Reuniones</a>
    <a class="tab active" href="colabnoti.php">Notificaciones</a>
  </nav>

  <div class="filters" role="search">
    <div class="badge-icon">P</div>
    <input class="input" type="text" placeholder="Proyecto" aria-label="Proyecto" />
    <input class="input" type="date" aria-label="Fecha" />
  </div>

  <div class="list" role="feed" aria-busy="false">
    <article class="note" data-read="false">
      <div>
        <h3 class="note-title">Alerta: Proyecto Alfa</h3>
        <p class="note-desc">Desfocalización breve de la alerta.</p>
        <div class="note-meta">Fecha: 01/07/2023</div>
      </div>
      <div>
        <button class="state-btn unread" aria-pressed="false">No leída</button>
      </div>
    </article>

    <article class="note" data-read="true">
      <div>
        <h3 class="note-title">Mensaje: Equipo Finanzas</h3>
        <p class="note-desc">Nuevo mensaje en la conversación.</p>
        <div class="note-meta">Fecha: 30/06/2023</div>
      </div>
      <div>
        <button class="state-btn read" aria-pressed="true">Leída</button>
      </div>
    </article>
  </div>

</section>
</main>

</div>

<script>
// Toggle de estado Leída / No leída
(function(){
  document.querySelectorAll('.note .state-btn').forEach(function(btn){
    btn.addEventListener('click', function(){
      const art = btn.closest('.note');
      const isRead = art.getAttribute('data-read') === 'true';
      if(isRead){
        art.setAttribute('data-read','false');
        btn.classList.remove('read');
        btn.classList.add('unread');
        btn.textContent = 'No leída';
        btn.setAttribute('aria-pressed','false');
      } else {
        art.setAttribute('data-read','true');
        btn.classList.remove('unread');
        btn.classList.add('read');
        btn.textContent = 'Leída';
        btn.setAttribute('aria-pressed','true');
      }
    });
  });
})();
</script>
</body>
</html>
