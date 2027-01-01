<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Expense Tracker | WambuLabs</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f1f5f9;color:#172033;font:15px system-ui,sans-serif}
header{background:#12332b;color:white;padding:25px 24px}
header a{color:white;text-decoration:none}
header h1{margin:7px 0;font-size:28px}
.wrap{max-width:1120px;margin:auto}
main{padding:24px}
.panel{background:white;border:1px solid #e2e8f0;border-radius:14px;padding:23px;margin-bottom:20px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
h2{font-size:21px;margin-top:0}
.metric{font-size:30px;font-weight:700;color:#047857;margin-top:10px}
.muted{color:#64748b;font-size:14px}
label{display:block;font-weight:600;margin:0 0 7px}
input,select{width:100%;border:1px solid #cbd5e1;border-radius:8px;padding:12px;font:inherit;background:white}
input:focus,select:focus{outline:2px solid #a7f3d0}
button,.button{display:inline-block;background:#047857;color:white;border:0;border-radius:8px;padding:11px 17px;font:inherit;font-weight:600;cursor:pointer;text-decoration:none}
.secondary{background:#e2e8f0;color:#334155}
.danger{background:#fee2e2;color:#b91c1c}
.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.inline{display:inline}
.scroll{overflow:auto}
table{width:100%;border-collapse:collapse;text-align:left}
th,td{padding:12px;border-bottom:1px solid #e2e8f0}
th{background:#f8fafc;color:#64748b}
.row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.notice{background:#d1fae5;color:#065f46;padding:14px;border-radius:8px;margin-bottom:18px}
.error{background:#fef2f2;color:#991b1b;padding:14px;border-radius:8px;margin-bottom:18px}
a{color:#047857}
footer{text-align:center;color:#64748b;padding:20px}
@media(max-width:600px){main{padding:12px}.panel{padding:16px}}
</style>
</head>
<body>

<header>
<div class="wrap">
<strong>WambuLabs</strong>
<h1><a href="/">Expense Tracker</a></h1>
</div>
</header>

<main class="wrap">

@if(session('message'))
<div class="notice">{{ session('message') }}</div>
@endif

@if($errors->any())
<div class="error">
@foreach($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif

@yield('content')

<footer>WambuLabs &middot; Laravel &middot; SQLite</footer>

</main>
</body>
</html>
