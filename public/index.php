<?php
require "../app/db.php";

$pageTitle = "Home • Product CRUD";
$active = "home";

$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$searchSql = "";
if ($q !== "") {
  $safe = $conn->real_escape_string($q);
  $searchSql = "WHERE name LIKE '%$safe%' OR category LIKE '%$safe%'";
}

$result = $conn->query("SELECT * FROM products $searchSql ORDER BY id DESC");
include "partials/header.php";
?>

<!-- PRODUCTS -->
<section class="mt-10">
  <div class="flex items-end justify-between gap-4">
    <div>
      <h2 class="text-xl font-bold">Products</h2>
      <p class="text-slate-600 text-sm">...</p>
    </div>
    <a href="manage.php" class="text-sm font-semibold text-slate-700 hover:text-slate-900">
      Open Management →
    </a>
  </div>

  <?php if ($result->num_rows === 0): ?>
    <div class="mt-6 rounded-xl border bg-white p-6 text-slate-600">
      Belum ada produk. Klik <b>Add Product</b> untuk mulai.
    </div>
  <?php else: ?>
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="rounded-2xl border bg-white overflow-hidden shadow-sm hover:shadow-md transition">
          <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
            <?php if($row['image']): ?>
              <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="h-full w-full object-cover" alt="Product image">
            <?php else: ?>
              <div class="h-full w-full flex items-center justify-center text-slate-400 text-sm">
                No Image
              </div>
            <?php endif; ?>
          </div>

          <div class="p-5">
            <div class="flex items-start justify-between gap-3">
              <div>
                <h3 class="font-bold text-lg"><?= htmlspecialchars($row['name']) ?></h3>
                <p class="text-sm text-slate-600"><?= htmlspecialchars($row['category']) ?></p>
              </div>
              <span class="text-xs rounded-full bg-slate-100 px-3 py-1 text-slate-700">
                Stock: <?= (int)$row['stock'] ?>
              </span>
            </div>

            <p class="mt-3 font-semibold">
              Rp <?= number_format((int)$row['price']) ?>
            </p>

            <?php if(!empty($row['description'])): ?>
              <p class="mt-2 text-sm text-slate-600 line-clamp-2">
                <?= htmlspecialchars($row['description']) ?>
              </p>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>

<?php include "partials/footer.php"; ?>