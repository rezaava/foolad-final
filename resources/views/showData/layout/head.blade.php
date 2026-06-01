<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title')</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

  <style>
    :root {
      --main-bg: #e9e7e7;
      --sidebar-bg: #0D6EFD;
      --card-bg: #eaeced;
      --card-border: #fff;
      --border-accent: #0D6EFD;
      --word: #0D6EFD;
      --btn: #2A5097;
      --accent-green: #80b3ff;
      --text-main: #2a5097;
      --text-sidebar: #fff;
      --text-secondary: #002261;
      --icon: #002261;
      --hover: #073883;
      --card-radius: 18px;
      --sidebar-width: 220px;
      --sidebar-width-collapsed: 80px;
      --sidebar-icon-size: 1.2rem;
      --transition: 0.3s cubic-bezier(.4, 2, .6, 1);
    }

    @font-face {
      font-family: pinar-md;
      src: url({{asset('fonts/Pinar-DS2-SemiBold.woff2')}});
    }

    @font-face {
      font-family: dana;
      src: url({{asset('fonts/Dana-Black.woff')
    }
    });
    }

    body {
      background-color: #e9e7e7;
      font-family: "pinar-md";
    }

    .container {
      margin-top: 50px;
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    table th,
    table td {
      text-align: center;
      vertical-align: middle;
    }

    th {
      background-color: #0D6EFD !important;
    }

    .btn-group {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 20px;
    }

    .stat-card {
      background: var(--card-bg);
      border-radius: var(--card-radius);
      box-shadow: 0 2px 16px 0 #0003;
      padding: 28px 24px 20px 24px;
      margin-bottom: 24px;
      border: 1px solid var(--card-border);
      color: var(--text-main);
    }

    .stat-card .stat-title {
      color: var(--text-secondary);
      font-size: 1.1rem;
      margin-bottom: 8px;
    }

    .stat-card .stat-value {
      color: var(--text-secondary);
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 6px;
      font-family: pinar-md;
      line-height: 4rem;
    }

    .stat-card .stat-desc {
      color: var(--accent-green);
      font-size: 1rem;
    }
  </style>
</head>