<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8" />
  <title>PHP + CodeIgniter</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    nav a { margin-right: 10px; }
    pre { background: #f6f8fa; padding: 12px; border-radius: 8px; overflow: auto; }
    code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
  </style>
</head>
<body>
  

  <h1>PHP + CodeIgniter</h1>
  <p>Przykład routingu i prostego kontrolera w CI4.</p>

  <h2>Przykład kodu</h2>
  <pre><code>// app/Config/Routes.php
$routes-&gt;get('hello', 'Hello::index');

// app/Controllers/Hello.php
namespace App\Controllers;

class Hello extends BaseController
{
    public function index()
    {
        return "Hello from CodeIgniter!";
    }
}</code></pre>
</body>
</html>