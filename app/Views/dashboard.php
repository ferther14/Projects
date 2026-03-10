<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QataMe+ App - DepEd Kidapawan City Division</title>
  <style>
    :root {
      --pink: #e03997;
      --bg: #f4f4f6;
      --soft: #e8e8ea;
      --text: #6e6e73;
    }

    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: var(--bg);
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 18px 14px 28px;
    }

    .header {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      align-items: center;
      color: var(--text);
      margin-bottom: 12px;
    }

    .brand {
      text-align: center;
      font-size: 44px;
      line-height: 1;
      color: var(--pink);
      font-weight: 700;
    }

    .icon-btn {
      font-size: 30px;
      color: #6b6b6b;
    }

    .icon-right { text-align: right; }

    .tabs {
      background: #e6e6e8;
      border-radius: 18px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      padding: 5px;
      margin: 18px 0;
    }

    .tab {
      border: 0;
      padding: 12px;
      border-radius: 15px;
      background: transparent;
      font-weight: 700;
      color: #444;
    }

    .tab.active {
      background: var(--pink);
      color: #fff;
    }

    .notice {
      background: #d9f0df;
      border-radius: 16px;
      padding: 14px 18px;
      color: #35a14d;
      display: flex;
      gap: 12px;
      margin-bottom: 22px;
    }

    .notice h3 {
      margin: 0;
      font-size: 30px;
    }

    .section-title {
      color: var(--pink);
      font-size: 34px;
      margin: 18px 0 12px;
      font-weight: 700;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .card {
      background: #e6e6e8;
      border-radius: 16px;
      padding: 20px;
    }

    .stat {
      text-align: center;
      min-height: 190px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      color: #7b7b7f;
    }

    .stat .value {
      font-size: 74px;
      font-weight: 700;
      line-height: 1;
    }

    .center-banner {
      text-align: center;
      color: #75757a;
      padding: 28px;
    }

    .center-banner .date { color: #2f2f35; font-size: 34px; font-weight: 700; }

    .search {
      margin: 10px 0 14px;
      background: #e6e6e8;
      border-radius: 14px;
      padding: 12px 14px;
      color: #a2a2a6;
    }

    .meta { color: #76767b; font-weight: 700; margin-bottom: 10px; }

    .training-list { display: grid; gap: 14px; }

    .training {
      background: #e9e9ea;
      border-radius: 15px;
      padding: 14px;
    }

    .row-top {
      display: flex;
      justify-content: space-between;
      color: #9b9ba1;
      margin-bottom: 8px;
      font-size: 22px;
    }

    .badge {
      border-radius: 20px;
      color: white;
      font-size: 18px;
      font-weight: 700;
      padding: 6px 14px;
    }

    .badge.approved { background: #23b44f; }
    .badge.rejected { background: #d92d2d; }

    .training h4 {
      margin: 0 0 10px;
      font-size: 34px;
      line-height: 1.2;
    }

    .row-bottom {
      display: flex;
      justify-content: space-between;
      color: #a3a3a8;
      font-size: 24px;
    }

    @media (max-width: 760px) {
      .brand { font-size: 28px; }
      .section-title { font-size: 24px; }
      .stats { grid-template-columns: 1fr; }
      .training h4 { font-size: 20px; }
      .row-top, .row-bottom { font-size: 14px; }
      .stat .value { font-size: 48px; }
      .notice h3 { font-size: 24px; }
      .center-banner .date { font-size: 24px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="icon-btn">⌗</div>
      <div class="brand">QataMe<sup>+</sup></div>
      <div class="icon-btn icon-right">🔑</div>
    </div>

    <div class="tabs">
      <button class="tab active">Dashboard</button>
      <button class="tab">Trainings</button>
    </div>

    <div class="notice">
      <h3>💬</h3>
      <div>
        <strong>Welcome to QataMe+ Ver.2.0.</strong><br>
        We have moved some functions on this version of QataMe+. To get you started, REQUEST QATAME is moved to Trainings.
      </div>
    </div>

    <h2 class="section-title">Dashboard</h2>
    <div class="stats">
      <div class="card stat"><div class="value"><?= htmlspecialchars($stats['requested']) ?></div>Requested</div>
      <div class="card stat"><div class="value"><?= htmlspecialchars($stats['approved']) ?></div>Approved</div>
      <div class="card stat"><div class="value"><?= htmlspecialchars($stats['completed']) ?></div>Completed</div>
    </div>

    <h2 class="section-title">Ongoing Trainings</h2>
    <div class="card center-banner">
      <div>🗓️</div>
      <div class="date">Today is March 10, 2026</div>
      <div>No On-going trainings today!</div>
    </div>

    <h2 class="section-title">Recent Added Trainings</h2>
    <div class="search">🔎 Search trainings...</div>
    <div class="meta">Showing 1 - 5 of 73</div>

    <div class="training-list">
      <?php foreach ($trainings as $training): ?>
        <article class="training">
          <div class="row-top">
            <div>📅 <?= htmlspecialchars($training['date']) ?></div>
            <div class="badge <?= htmlspecialchars($training['statusColor']) ?>">✓ <?= htmlspecialchars($training['status']) ?></div>
          </div>
          <h4><?= htmlspecialchars($training['title']) ?></h4>
          <div class="row-bottom">
            <div>👤 <?= htmlspecialchars($training['author']) ?></div>
            <div>👥 <?= htmlspecialchars((string) $training['participants']) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
