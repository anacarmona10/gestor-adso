<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>@yield('title','App')</title>
<style>
body{
font-family:system-ui,Segoe UI,Roboto,Arial;
margin:2rem;
}
.danger{color:#b00}
table{
border-collapse:collapse;
width:100%
}
th,td{
border-bottom:1px solid #eee;
padding:.5rem .75rem
}
</style>
</head>
<body>
<a href="{{ route('aprendices.index') }}">Aprendices</a>
@if(session('ok'))
<div style="background:#e6ffed;padding:.5rem;margin:.5rem 0">
{{ session('ok') }}
</div>
@endif

@yield('content')
</body>
</html>