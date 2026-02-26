<?php
require "../app/db.php";

$pageTitle = "Management • Product CRUD";
$active = "manage";

$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$searchSql = "";
if ($q !== "") {
  $safe = $conn->real_escape_string($q);
  $searchSql = "WHERE name LIKE '%$safe%' OR category LIKE '%$safe%'";
}

$result = $conn->query("SELECT * FROM products $searchSql ORDER BY id DESC");
include "partials/header.php";
?>

<section class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
  <div>
    <h1 class="text-2xl font-bold">Management</h1>
    <p class="text-slate-600 text-sm">Kelola data produk: tambah, edit, hapus.</p>
  </div>

  <div class="flex flex-col sm:flex-row gap-2">
    <form method="GET" class="flex gap-2">
      <input
        name="q"
        value="<?= htmlspecialchars($q) ?>"
        placeholder="Search..."
        class="border rounded-xl px-4 py-2 bg-white w-56"
      />
      <button class="rounded-xl bg-slate-900 text-white px-4 py-2 font-semibold hover:bg-slate-800">Search</button>
    </form>

    <a href="create.php" class="rounded-xl bg-blue-600 text-white px-4 py-2 font-semibold hover:bg-blue-700 text-center">
      + Add Product
    </a>
  </div>
</section>

<div class="mt-6 rounded-2xl border bg-white overflow-hidden shadow-sm">
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-slate-700">
        <tr>
          <th class="text-left p-3">Image</th>
          <th class="text-left p-3">Name</th>
          <th class="text-left p-3">Category</th>
          <th class="text-left p-3">Price</th>
          <th class="text-left p-3">Stock</th>
          <th class="text-left p-3">Created</th>
          <th class="text-left p-3">Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($result->num_rows === 0): ?>
        <tr>
          <td colspan="7" class="p-6 text-slate-600">Tidak ada data.</td>
        </tr>
      <?php else: ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr class="border-t">
            <td class="p-3">
              <?php if($row['image']): ?>
                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="h-12 w-12 object-cover rounded-lg border" alt="img">
              <?php else: ?>
                <span class="text-slate-400">-</span>
              <?php endif; ?>
            </td>
            <td class="p-3 font-semibold"><?= htmlspecialchars($row['name']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['category']) ?></td>
            <td class="p-3">Rp <?= number_format((int)$row['price']) ?></td>
            <td class="p-3"><?= (int)$row['stock'] ?></td>
            <td class="p-3 text-slate-600"><?= htmlspecialchars($row['created_at']) ?></td>
            <td class="p-3">
              <div class="flex gap-2">
                <a href="edit.php?id=<?= (int)$row['id'] ?>" class="rounded-lg border px-3 py-1.5 font-semibold hover:bg-slate-50">
                  Edit
                </a>
                <a
                  href="delete.php?id=<?= (int)$row['id'] ?>"
                  class="rounded-lg bg-rose-600 text-white px-3 py-1.5 font-semibold hover:bg-rose-700"
                  onclick="return confirm('Hapus produk ini?')"
                >
                  Delete
                </a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "partials/footer.php"; ?>