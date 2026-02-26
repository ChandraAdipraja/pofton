<?php
require "../app/db.php";
require "../app/helpers.php";

$pageTitle = "Edit Product • Product CRUD";
$active = "manage";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
  header("Location: manage.php");
  exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
  header("Location: manage.php");
  exit;
}

$errors = [];
$values = [
  "name" => $data["name"] ?? "",
  "category" => $data["category"] ?? "",
  "price" => (string)($data["price"] ?? ""),
  "stock" => (string)($data["stock"] ?? ""),
  "description" => $data["description"] ?? "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $values["name"] = trim($_POST["name"] ?? "");
  $values["category"] = trim($_POST["category"] ?? "");
  $values["price"] = trim($_POST["price"] ?? "");
  $values["stock"] = trim($_POST["stock"] ?? "");
  $values["description"] = trim($_POST["description"] ?? "");

  if ($values["name"] === "") $errors[] = "Product name is required.";
  if ($values["category"] === "") $errors[] = "Category is required.";
  if ($values["price"] === "" || !ctype_digit($values["price"])) $errors[] = "Price must be a number (integer).";
  if ($values["stock"] === "" || !ctype_digit($values["stock"])) $errors[] = "Stock must be a number (integer).";

  if (empty($errors)) {
    $image = $data["image"]; // default tetap gambar lama

    // kalau user upload gambar baru
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== 4) {
      // hapus file lama jika ada
      if (!empty($image) && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image);
      }
      $image = uploadImage($_FILES["image"]);
    }

    $update = $conn->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, description=?, image=? WHERE id=?");
    $update->bind_param(
      "ssisssi",
      $values["name"],
      $values["category"],
      $values["price"],
      $values["stock"],
      $values["description"],
      $image,
      $id
    );
    $update->execute();

    header("Location: manage.php");
    exit;
  }
}

include "partials/header.php";
?>

<section class="flex items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-bold">Edit Product</h1>
    <p class="text-slate-600 text-sm">Update data produk dan opsional ganti gambar.</p>
  </div>
  <a href="manage.php" class="text-sm font-semibold text-slate-700 hover:text-slate-900">← Back to Management</a>
</section>

<?php if (!empty($errors)): ?>
  <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
    <p class="font-semibold mb-2">Please fix these:</p>
    <ul class="list-disc ml-5 text-sm space-y-1">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-5 gap-6">
  <!-- Form -->
  <div class="lg:col-span-3 rounded-2xl border bg-white p-6 shadow-sm">
    <form method="POST" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label class="text-sm font-semibold">Product Name</label>
        <input
          type="text"
          name="name"
          value="<?= htmlspecialchars($values["name"]) ?>"
          required
          class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
        />
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold">Category</label>
          <input
            type="text"
            name="category"
            value="<?= htmlspecialchars($values["category"]) ?>"
            required
            class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
          />
        </div>
        <div>
          <label class="text-sm font-semibold">Price (Rp)</label>
          <input
            type="number"
            name="price"
            value="<?= htmlspecialchars($values["price"]) ?>"
            min="0"
            required
            class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
          />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold">Stock</label>
          <input
            type="number"
            name="stock"
            value="<?= htmlspecialchars($values["stock"]) ?>"
            min="0"
            required
            class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
          />
        </div>
        <div>
          <label class="text-sm font-semibold">Replace Image (optional)</label>
          <input
            id="imageInput"
            type="file"
            name="image"
            accept="image/png,image/jpeg,image/webp"
            class="mt-2 w-full rounded-xl border bg-white px-3 py-2"
          />
          <p class="mt-1 text-xs text-slate-500">Kalau kosong, gambar lama tetap.</p>
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold">Description (optional)</label>
        <textarea
          name="description"
          rows="4"
          class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
        ><?= htmlspecialchars($values["description"]) ?></textarea>
      </div>

      <div class="flex flex-col sm:flex-row gap-3">
        <button class="rounded-xl bg-slate-900 text-white px-5 py-3 font-semibold hover:bg-slate-800">
          Update Product
        </button>
        <a href="manage.php" class="rounded-xl border px-5 py-3 font-semibold text-center hover:bg-slate-50">
          Cancel
        </a>
      </div>
    </form>
  </div>

  <!-- Preview -->
  <div class="lg:col-span-2 rounded-2xl border bg-white p-6 shadow-sm">
    <h2 class="font-bold">Current / New Preview</h2>
    <p class="text-sm text-slate-600 mt-1">Kalau pilih file baru, preview akan berubah.</p>

    <div class="mt-4 aspect-[16/10] rounded-2xl border bg-slate-50 overflow-hidden flex items-center justify-center">
      <?php if (!empty($data["image"])): ?>
        <img id="previewImg" src="uploads/<?= htmlspecialchars($data["image"]) ?>" class="h-full w-full object-cover" alt="Current image" />
        <div id="previewEmpty" class="hidden text-slate-400 text-sm">No image</div>
      <?php else: ?>
        <img id="previewImg" class="hidden h-full w-full object-cover" alt="Preview" />
        <div id="previewEmpty" class="text-slate-400 text-sm">No image</div>
      <?php endif; ?>
    </div>

    <?php if (!empty($data["image"])): ?>
      <p class="mt-3 text-xs text-slate-500 break-all">Current file: <?= htmlspecialchars($data["image"]) ?></p>
    <?php endif; ?>
  </div>
</div>

<script>
  const input = document.getElementById("imageInput");
  const img = document.getElementById("previewImg");
  const empty = document.getElementById("previewEmpty");

  if (input) {
    input.addEventListener("change", (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) return; // kalau batal pilih, biarin tetap gambar lama
      const url = URL.createObjectURL(file);
      img.src = url;
      img.classList.remove("hidden");
      empty.classList.add("hidden");
    });
  }
</script>

<?php include "partials/footer.php"; ?>