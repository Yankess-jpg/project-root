<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8" />
  <title>JavaScript</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    nav a { margin-right: 10px; }
    pre { background: #f6f8fa; padding: 12px; border-radius: 8px; overflow: auto; }
    code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
  </style>
</head>
<body>
  

  <h1>JavaScript</h1>
  <p>Przykład funkcji + pobranie danych (fetch). Kod jest tylko pokazany, nie uruchamia się.</p>

  <h2>Przykład kodu</h2>
  <pre><code>// Funkcja formatująca cenę:
function formatPrice(value) {
  return value.toFixed(2) + " PLN";
}

// Przykład fetch:
async function loadUsers() {
  const res = await fetch("/api/users");
  const users = await res.json();
  console.log(users);
}</code></pre>
</body>
</html>