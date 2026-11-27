<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>498 - Session Expired</title>
    <style>
        body { font-family: sans-serif; display: flex; align-items: center;
               justify-content: center; min-height: 100vh; margin: 0; background: #f5f5f9; }
        .box { text-align: center; padding: 2rem; }
        .code { font-size: 6rem; font-weight: 700; color: #696cff; margin: 0; }
        p { color: #697a8d; }
        a { display: inline-block; margin-top: 1rem; padding: .6rem 1.2rem;
            background: #696cff; color: #fff; border-radius: .4rem; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h1 class="code">498</h1>
        <h2>Session Expired</h2>

        <div class="mt-4">
          <img src="{{ asset('assets') }}/img/illustrations/page-misc-under-maintenance.png" alt="page-misc-under-maintenance" width="550" class="img-fluid">
        </div>

        <a href="http://localhost/sstpusat/">Kembali ke ERP</a> / 
        <a href="{{ url('/login') }}">Login</a>
    </div>
</body>
</html>