<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>spp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root { --primary:#1a73e8; --sidebar-w:250px; }
  body { background:#f0f2f5; font-family:'Segoe UI',sans-serif; }
  .sidebar { width:var(--sidebar-w); min-height:100vh; background:linear-gradient(180deg,#1a73e8,#0d47a1); position:fixed; top:0; left:0; z-index:100; }
  .sidebar .brand { padding:1.5rem 1rem; border-bottom:1px solid rgba(255,255,255,.2); }
  .sidebar .brand h5 { color:#fff; font-weight:700; margin:0; font-size:.95rem; }
  .sidebar .nav-link { color:rgba(255,255,255,.8); padding:.6rem 1rem; border-radius:8px; margin:2px 8px; transition:.2s; }
  .sidebar .nav-link:hover,.sidebar .nav-link.active { background:rgba(255,255,255,.2); color:#fff; }
  .sidebar .nav-link i { width:20px; }
  .main-content { margin-left:var(--sidebar-w); padding:1.5rem; }
  .topbar { background:#fff; border-radius:12px; padding:.75rem 1.25rem; margin-bottom:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.08); display:flex; justify-content:space-between; align-items:center; }
  .card { border:none; border-radius:12px; box-shadow:0 1px 4px rgba(0,0,0,.08); }
  .card-header { border-radius:12px 12px 0 0 !important; }
  .stat-card { border-radius:12px; padding:1.25rem; color:#fff; }
  .table th { font-size:.82rem; text-transform:uppercase; letter-spacing:.5px; }
</style>
</head>
<body>
