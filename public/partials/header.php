<?php
// Set default page title if not provided
if (!isset($pageTitle)) $pageTitle = "CRUD Product";
if (!isset($active)) $active = "";

function navLink($href, $label, $activeKey, $active) {
  $isActive = ($activeKey === $active);
  $cls = $isActive
    ? "text-white bg-slate-900 px-3 py-2 rounded-lg"
    : "text-slate-700 hover:text-slate-900 hover:bg-slate-100 px-3 py-2 rounded-lg";
  echo "<a href=\"$href\" class=\"$cls\">$label</a>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">

<!-- NAVBAR -->
<header class="sticky top-0 z-50 border-b bg-white/80 backdrop-blur">
  <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="index.php" class="flex items-center gap-2 font-bold">
      <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white">P</span>
      <span>Pofton</span>
    </a>

    <nav class="flex items-center gap-2 text-sm font-medium">
      <?php navLink("index.php", "Home", "home", $active); ?>
      <?php navLink("manage.php", "Management", "manage", $active); ?>
    </nav>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-8">