<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mini przewodnik po technologiach</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; line-height: 1.5; }
    nav a { margin-right: 10px; }
    .hero { background:#f6f8fa; padding: 18px; border-radius: 12px; }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-top: 16px; }
    .card { border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px; }
    .card h2 { margin: 0 0 8px; font-size: 18px; }
    .card a { display: inline-block; margin-top: 8px; }
  </style>
</head>
<body>


  <section class="hero">
    <h1>Witaj!</h1>
    <p>
      To jest prosta strona w CodeIgniterze, na której zbieram krótkie opisy technologii
      oraz przykłady kodu (wyświetlane jako tekst, bez wykonywania).
    </p>
    <p>
      Wybierz temat poniżej:
    </p>
  </section>

  <section class="grid">
    <div class="card">
      <h2>HTML + CSS</h2>
      <p>Struktura i wygląd strony: layout, responsywność, podstawy UI.</p>
          <a href="http://localhost:8080/home/podstrona1">Przejdź →</a>
    </div>

    <div class="card">
      <h2>JavaScript</h2>
      <p>Interakcje, walidacja, fetch do API i dynamiczne elementy.</p>
          <a href="http://localhost:8080/home/podstrona2">Przejdź →</a>
    </div>

    <div class="card">
      <h2>PHP + CodeIgniter</h2>
      <p>Backend (MVC): routing, kontrolery, widoki i praca z danymi.</p>
      <a href="http://localhost:8080/home/podstrona3">Przejdź →</a>
    </div>
  </section>
</body>
</html>