<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Students CRUD')</title>
  <style>
    :root{
      --bg:#0b0b0b;
      --card:#111111;
      --text:#f2f2f2;
      --muted:#bdbdbd;
      --line:rgba(255,255,255,.12);
      --btn:#1a1a1a;
      --btnHover:#222222;
      --shadow: 0 14px 40px rgba(0,0,0,.45);
      --radius: 14px;

      /* color coding */
      --success:#22c55e;
      --successBg: rgba(34,197,94,.14);
      --danger:#ef4444;
      --dangerBg: rgba(239,68,68,.14);
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
      background: var(--bg);
      color: var(--text);
    }
    a{color:var(--text); text-decoration:none}
    a:hover{text-decoration:underline}

    .wrap{max-width:980px; margin:44px auto; padding:0 16px;}
    .topbar{
      display:flex; align-items:center; justify-content:space-between;
      gap:12px;
      margin-bottom:14px;
    }
    .brand{font-weight:700; letter-spacing:.2px}

    .card{
      background: var(--card);
      border:1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding:16px;
    }

    .flash{
      border:1px solid rgba(34,197,94,.45);
      background: var(--successBg);
      color: var(--text);
      padding:10px 12px;
      border-radius: 12px;
      margin-bottom:12px;
    }

    .actions{display:flex; gap:10px; align-items:center; flex-wrap:wrap}

    .btn{
      appearance:none; border:1px solid var(--line); background: var(--btn);
      color:var(--text); padding:9px 12px; border-radius:12px; cursor:pointer;
      font-weight:600; font-size:14px;
    }
    .btn:hover{background: var(--btnHover)}

    .btn.success{
      border:1px solid rgba(34,197,94,.55);
      background: rgba(34,197,94,.16);
    }
    .btn.success:hover{
      background: rgba(34,197,94,.24);
    }

    .btn.danger{
      border:1px solid rgba(239,68,68,.55);
      background: rgba(239,68,68,.16);
    }
    .btn.danger:hover{
      background: rgba(239,68,68,.24);
    }

    table{width:100%; border-collapse:collapse; margin-top:10px}
    th, td{padding:12px 10px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top}
    th{font-size:12px; color:var(--muted); text-transform:uppercase; letter-spacing:.08em}
    tr:hover td{background: rgba(255,255,255,.03)}

    .pill{
      display:inline-block; padding:4px 10px; border-radius:999px;
      border:1px solid var(--line); color:var(--muted); font-size:12px;
      background: #0e0e0e;
    }

    .form-grid{display:grid; grid-template-columns:1fr 1fr; gap:12px}
    .field{display:flex; flex-direction:column; gap:6px}
    label{font-size:12px; color:var(--muted)}

    input{
      padding:10px 12px; border-radius:12px;
      border:1px solid var(--line); background: #0e0e0e;
      color:var(--text); outline:none;
    }
    input:focus{border-color: rgba(255,255,255,.28)}

    .errors{
      border:1px solid rgba(239,68,68,.45);
      background: var(--dangerBg);
      color: var(--text);
      padding:10px 12px;
      border-radius:12px;
      margin-bottom:12px;
    }

    @media (max-width: 720px){
      .form-grid{grid-template-columns:1fr}
      .wrap{margin:24px auto}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">Calaguim - Second Laboratory Exam</div>
      <div class="actions">
        <a class="btn" href="{{ route('students.index') }}">Students</a>
        <a class="btn success" href="{{ route('students.create') }}">Add</a>
      </div>
    </div>

    <div class="card">
      @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
      @endif

      @yield('content')
    </div>
  </div>
</body>
</html>