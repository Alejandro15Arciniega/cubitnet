<?php /* Maquetado W5 - Colaboración > Reuniones siguiendo el estilo de W1 */?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Colaboración - Reuniones</title>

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

/* SIDEBAR (heredado de W1) */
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

/* LOGO DOS COLORES (heredado de W1) */
.logo-text{
  font-size:22px;
  font-weight:700;
  letter-spacing:1px;
  margin-bottom:20px;
  pointer-events:none;
}

.logo-white{color:#FFFFFF}
.logo-blue{color:#3AA6D8}

/* MAIN */
.main{flex:1;padding:30px}

/* CARD (heredado de W1) */
.card{
  background:var(--card);
  border-radius:18px;
  padding:30px;
  box-shadow:0 6px 20px rgba(0,0,0,.06);
}

.card h1{font-size:28px;margin-bottom:10px}

/* TABS para Colaboración */
.tabs{display:flex;gap:8px;border-bottom:1px solid var(--border);margin:10px 0 20px}
.tab{
  display:inline-block;
  padding:10px 14px;
  color:#555;
  text-decoration:none;
  border-radius:10px 10px 0 0;
}
.tab:hover{background:#F3F4F6}
.tab.active{
  background:var(--card);
  color:var(--text);
  border:1px solid var(--border);
  border-bottom:none;
}

/* Toolbar superior */
.toolbar{display:flex;justify-content:flex-start;gap:12px;margin:6px 0 18px}
.add-btn{background:var(--primary);color:#fff;border:none;border-radius:10px;font-size:16px;cursor:pointer;padding:10px 12px}

/* TABLA (heredado de W1) */
.table{width:100%;border-collapse:collapse}
.table thead th{ text-align:left; padding:14px; font-weight:600; background:#F9FAFB; border-bottom:1px solid var(--border)}
.table tbody td{ padding:14px; border-bottom:1px solid var(--border)}

/* Badge (heredado) */
.badge{padding:6px 12px;border-radius:20px;font-size:12px;background:#E6F4FB;color:var(--primary);font-weight:600}

/* Inputs (heredado y extendido) */
.input,.select, .textarea{
  width:100%;
  background:#F9FAFB;
  border:1px solid var(--border);
  border-radius:10px;
  padding:10px;
}
.textarea{min-height:64px;resize:vertical}

/* Formulario detalle */
.form-group{margin-bottom:12px}
.form-label{display:block;font-size:13px;color:#555;margin-bottom:6px}
.form-actions{display:flex;justify-content:flex-end;margin-top:10px}
.btn-secondary{background:var(--primary);color:white;border:none;padding:10px 16px;border-radius:8px;cursor:pointer}

/* Subpanel visual dentro de la card */
.panel{
  border:1px solid var(--border);
  border-radius:12px;
  padding:18px;
  background:#fff;
}
.panel-title{font-size:18px;margin:0 0 14px}

/* Utilidades */
.m-0{margin:0}
.mt-10{margin-top:10px}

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

    <h1 class="m-0">Colaboración</h1>

    <nav class="tabs">
      <a class="tab" href="colabmensajes.php">Mensajes</a>
      <a class="tab" href="colabchattiemporeal.php">Chat en Tiempo Real</a>
      <a class="tab active" href="colabreuniones.php">Reuniones</a>
      <a class="tab" href="colabnoti.php">Notificaciones</a>
    </nav>

    <div class="toolbar">
      <button id="btnNueva" class="add-btn">+ Nueva Reunión</button>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>Proyecto</th>
          <th>Fecha</th>
          <th>Hora</th>
          <th>Participantes</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Proyecto Alfa</td>
          <td>10/07/2023</td>
          <td>10:00 AM</td>
          <td>Juan, Ana</td>
          <td><span class="badge">Programado</span></td>
          <td>
            <button class="btn-secondary view-btn"
              data-titulo="Reunión de Avance"
              data-proyecto="Proyecto Alfa"
              data-fechahora="10/07/2023 10:00 AM"
              data-participantes="Juan Pérez, Ana Gómez"
              data-agenda="Revisar avances, definir próximos pasos."
              data-acuerdos="Acuerdo 1, Acuerdo 2"
              data-acciones="Acción 1, Acción 2"
            >Ver</button>
          </td>
        </tr>
        <tr>
          <td>Proyecto Beta</td>
          <td>15/07/2023</td>
          <td>03:30 PM</td>
          <td>Carlos, María</td>
          <td><span class="badge">Reprogramado</span></td>
          <td>
            <button class="btn-secondary view-btn"
              data-titulo="Kickoff Sprint"
              data-proyecto="Proyecto Beta"
              data-fechahora="15/07/2023 03:30 PM"
              data-participantes="Carlos Ruiz, María León"
              data-agenda="Presentación de objetivos del sprint."
              data-acuerdos="Definir alcance, Asignar tareas iniciales"
              data-acciones="Configurar tablero, Crear issues"
            >Ver</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div class="panel mt-10">
      <h2 class="panel-title">Detalle de Reunión</h2>
      <form id="frmReunion" onsubmit="event.preventDefault()">
        <div class="form-group">
          <label class="form-label" for="titulo">Título:</label>
          <input id="titulo" class="input" type="text" placeholder="Reunión de Avance" />
        </div>

        <div class="form-group">
          <label class="form-label" for="proyecto">Proyecto asociado:</label>
          <input id="proyecto" class="input" type="text" placeholder="Proyecto Alfa" />
        </div>

        <div class="form-group">
          <label class="form-label" for="fechahora">Fecha y hora:</label>
          <input id="fechahora" class="input" type="text" placeholder="10/07/2023 10:00 AM" />
        </div>

        <div class="form-group">
          <label class="form-label" for="participantes">Participantes:</label>
          <input id="participantes" class="input" type="text" placeholder="Juan Pérez, Ana Gómez" />
        </div>

        <div class="form-group">
          <label class="form-label" for="agenda">Agenda:</label>
          <textarea id="agenda" class="textarea" placeholder="Revisar avances, definir próximos pasos."></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="acuerdos">Acuerdos:</label>
          <textarea id="acuerdos" class="textarea" placeholder="Acuerdo 1, Acuerdo 2"></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="acciones">Próximas acciones:</label>
          <textarea id="acciones" class="textarea" placeholder="Acción 1, Acción 2"></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-secondary">Guardar</button>
        </div>
      </form>
    </div>

  </section>
</main>

</div>

<script>
(function(){
  const toInput = (id, v) => { const el = document.getElementById(id); if(el) el.value = v || ''; }
  const toText = (id, v) => { const el = document.getElementById(id); if(el) el.textContent = v || ''; }

  // Cargar datos al hacer clic en "Ver"
  document.querySelectorAll('.view-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      toInput('titulo', btn.dataset.titulo || '');
      toInput('proyecto', btn.dataset.proyecto || '');
      toInput('fechahora', btn.dataset.fechahora || '');
      toInput('participantes', btn.dataset.participantes || '');
      document.getElementById('agenda').value   = btn.dataset.agenda   || '';
      document.getElementById('acuerdos').value = btn.dataset.acuerdos || '';
      document.getElementById('acciones').value = btn.dataset.acciones || '';
      // Desplazar hacia el detalle
      document.querySelector('.panel').scrollIntoView({behavior:'smooth', block:'start'});
    });
  });

  // Nueva reunión: limpiar formulario
  document.getElementById('btnNueva').addEventListener('click', ()=>{
    ['titulo','proyecto','fechahora','participantes'].forEach(id=>toInput(id, ''));
    document.getElementById('agenda').value='';
    document.getElementById('acuerdos').value='';
    document.getElementById('acciones').value='';
    document.getElementById('titulo').focus();
  });
})();
</script>
</body>
</html>