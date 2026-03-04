<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Planeación y Control</title>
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
    }

    *{box-sizing:border-box}
    body{margin:0;font-family:"Segoe UI",Roboto,Arial;background:var(--bg);color:var(--text)}

    .app{display:flex;min-height:100vh}

    /* SIDEBAR (mismo formato que w6) */
    .sidebar{width:240px;background:var(--sidebar);color:#fff;padding:25px 18px}
    .logo-text{font-size:22px;font-weight:700;letter-spacing:1px;margin-bottom:20px;pointer-events:none}
    .logo-white{color:#FFFFFF}
    .logo-blue{color:var(--primary)}
    .nav a{display:block;padding:12px 14px;border-radius:8px;color:#fff;text-decoration:none;margin-bottom:6px;transition:.2s}
    .nav a:hover{background:var(--sidebar-hover)}
    .nav a.active{background:#5f5f5f}

    /* MAIN */
    .main{flex:1;padding:30px}
    .card{background:var(--card);border-radius:18px;padding:22px 24px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
    .card h1{font-size:28px;margin:0 0 10px}

    /* TABS (mismo estilo que w6) */
    .tabs{display:flex;gap:8px;border-bottom:1px solid var(--border);margin:6px 0 16px}
    .tab{display:inline-block;padding:10px 14px;color:#555;text-decoration:none;border-radius:10px 10px 0 0}
    .tab:hover{background:#F3F4F6}
    .tab.active{background:var(--card);color:var(--text);border:1px solid var(--border);border-bottom:none}

    /* FILTROS (mismo patrón que w6) */
    .filters{display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:12px;margin:8px 0 16px;padding:10px;border:1px solid var(--border);border-radius:12px;background:#F9FAFB}
    .input{background:#FFF;border:1px solid var(--border);border-radius:10px;padding:10px}

    /* TABLA tipo cronograma (simple) */
    .table{width:100%;border-collapse:separate;border-spacing:0}
    .table thead th{background:#F0F2F5;border:1px solid var(--border);text-align:left;padding:10px 12px;font-weight:700}
    .table thead th:first-child{border-top-left-radius:8px}
    .table thead th:last-child{border-top-right-radius:8px}
    .table tbody td{border-left:1px solid var(--border);border-right:1px solid var(--border);border-bottom:1px solid var(--border);padding:12px;background:#fff}

    .task{font-weight:600;color:#111;width:220px}
    .cell{height:34px;border:1px dashed #d5d9df;border-radius:6px;background:#fff}

    /* Utilidades */
    .sr{display:inline-block;min-width:10px}
    @media(max-width:960px){
      .app{flex-direction:column}
      .sidebar{width:100%}
    }
  </style>
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <nav class="nav">
        <a href="#" class="logo-text"><span class="logo-white">WIN</span><span class="logo-blue">PLANNER</span></a>
        <a href="dashboard.php">Dashboard</a>
        <a href="proyectos.php">Proyectos</a>
        <a href="planeacionycontrol.php" class="active">Planeación y Control</a>
        <a href="colabmensajes.php">Colaboración</a>
        <a href="iayanalitica.php">IA y Analítica</a>
        <a href="integracionerp.php">Integración ERP</a>
      </nav>
    </aside>

    <main class="main">
      <section class="card">
        <h1>Planeación y Control</h1>

        <nav class="tabs" role="tablist">
          <a class="tab active" href="#" role="tab" aria-selected="true">Cronograma</a>
          <a class="tab" href="#" role="tab" aria-selected="false">Presupuesto</a>
          <a class="tab" href="#" role="tab" aria-selected="false">Avances</a>
          <a class="tab" href="#" role="tab" aria-selected="false">Indicadores</a>
        </nav>

        <div class="filters">
          <input class="input" placeholder="Proyecto seleccionado" />
          <input class="input" placeholder="Responsable" />
          <input class="input" placeholder="Fecha" />
        </div>

        <table class="table" aria-label="Cronograma">
          <thead>
            <tr>
              <th>Tareas</th>
              <th>Ene</th>
              <th>Feb</th>
              <th>Mar</th>
              <th>Abr</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="task">Tarea 1</td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
            </tr>
            <tr>
              <td class="task">Tarea 2</td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
            </tr>
            <tr>
              <td class="task">Tarea 3</td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
              <td><div class="cell"></div></td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <script>
    // Interacción mínima para resaltar pestaña activa (mismo comportamiento que w6)
    document.querySelectorAll('.tab').forEach((btn)=>{
      btn.addEventListener('click',()=>{
        document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
        btn.classList.add('active');
      });
    });
  </script>
</body>
</html>
