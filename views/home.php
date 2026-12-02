<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 09 - Travel Photo Portal</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
  <style>
    :root {
      --dark: #131516; --surface: #1f2223; --card: #181a1b; --border: #3b4043;
      --text: #e8e6e3; --primary: #e0ddd8; --accent: #f59e0b;
      --space: clamp(12px, 2.5vw, 24px); --radius: 8px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body { margin: 0; font-family: "Poppins", Arial, sans-serif; background: var(--surface); color: var(--text); line-height: 1.6; }

    /* using theme and css code from the previous labs */
    header, footer { padding: var(--space); text-align: center; background: linear-gradient(135deg, var(--dark), #3c4144); }
    header h1 { margin: 0; font-size: clamp(1.6rem, 5vw, 3rem); }
    header p, footer p { margin: 0; color: #ccc; }
    header p::first-letter { color: var(--accent); font-weight: bold; }

    main { max-width: 1000px; margin: 0 auto; padding: var(--space); }
    .card { margin-bottom: var(--space); padding: var(--space); border: 2px solid var(--border); border-radius: var(--radius); background: var(--card); }
    .card h2 { margin-top: 0; color: var(--primary); font-size: clamp(1.2rem, 3vw, 1.75rem); }
    .msg { padding: 10px 14px; margin-bottom: var(--space); border: 2px solid #f87171; border-radius: var(--radius); color: #fca5a5; background: #2a1517; }

    .tasks { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: var(--space); }
    a.task {
      display: flex; flex-direction: column; gap: 6px; padding: var(--space);
      color: var(--text); text-decoration: none;
      border: 2px solid var(--border); border-radius: var(--radius); background: var(--card);
      transition: border-color .2s, transform .2s;
    }
    a.task:hover { border-color: var(--accent); transform: translateY(-4px); }
    .task .num {
      display: grid; place-items: center; width: 48px; height: 48px; border-radius: 50%;
      font-size: 1.4rem; font-weight: 600; color: var(--dark); background: var(--accent);
    }
    .task h3 { margin: 6px 0 0; color: var(--primary); }
    .task p { margin: 0; color: #ccc; font-size: .95rem; flex: 1; }
    .task .go { color: var(--accent); font-weight: 600; font-size: .9rem; }
    .task code { color: #ccc; font-size: .8rem; }
  </style>
</head>
<body>

  <header>
    <h1>Lab 09: Travel Photo Portal</h1>
    <p>Faiz Prasla | CPS530</p>
  </header>

  <main>
    <?php if (!empty($missing)): ?>
      <p class="msg">That page does not exist. Choose one of the sub-tasks below.</p>
    <?php endif; ?>

    <section class="card">
      <h2>About this application</h2>
      <p>This portal is the entry point for my Lab 09 travel photo application. The photos and
         their details (description, location, date and file name) are stored in a MySQL database
         on the departmental <strong>webdev</strong> server and displayed with PHP using procedural
         <code>mysqli_</code> queries. This landing page itself is served by the
         <strong>FlightPHP</strong> micro-framework on external hosting. Pick a sub-task below to open it.</p>
      <p><small>Note: the webdev server is only reachable on campus or through the CS VPN.</small></p>
    </section>

    <section class="tasks">
      <?php foreach ($tasks as $t): ?>
        <a class="task" href="<?= htmlspecialchars($base . $t['code']) ?>">
          <span class="num"><?= $t['num'] ?></span>
          <h3><?= $t['title'] ?></h3>
          <p><?= $t['text'] ?></p>
          <code><?= $t['code'] ?>.php</code>
          <span class="go">Open problem <?= $t['num'] ?> &rarr;</span>
        </a>
      <?php endforeach; ?>
    </section>
  </main>

  <footer><p>&copy; 2026 Faiz Prasla</p></footer>

</body>
</html>
