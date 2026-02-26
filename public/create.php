<?php
require "../app/db.php";
require "../app/helpers.php";

$pageTitle = "Add Product • Product CRUD";
$active = "create";

$errors = [];
$values = [
  "name" => "",
  "category" => "",
  "price" => "",
  "stock" => "",
  "description" => "",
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
    $image = uploadImage($_FILES["image"]);

    $stmt = $conn->prepare("INSERT INTO products (name,category,price,stock,description,image) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param(
      "ssisss",
      $values["name"],
      $values["category"],
      $values["price"],
      $values["stock"],
      $values["description"],
      $image
    );
    $stmt->execute();

    header("Location: manage.php");
    exit;
  }
}

include "partials/header.php";
?>

<section class="flex items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl font-bold">Add Product</h1>
    <p class="text-slate-600 text-sm">Tambahkan produk baru ke database.</p>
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
          placeholder="e.g. Wireless Mouse"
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
            placeholder="e.g. Accessories"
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
            placeholder="e.g. 150000"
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
            placeholder="e.g. 10"
            min="0"
            required
            class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
          />
        </div>
        <div>
          <label class="text-sm font-semibold">Image (optional)</label>
          <input
            id="imageInput"
            type="file"
            name="image"
            accept="image/png,image/jpeg,image/webp"
            class="mt-2 w-full rounded-xl border bg-white px-3 py-2"
          />
          <p class="mt-1 text-xs text-slate-500">Allowed: JPG/PNG/WebP • Max 2MB</p>
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold">Description (optional)</label>
        <textarea
          name="description"
          rows="4"
          placeholder="Short description..."
          class="mt-2 w-full rounded-xl border px-4 py-2.5 bg-white"
        ><?= htmlspecialchars($values["description"]) ?></textarea>
      </div>

      <div class="flex flex-col sm:flex-row gap-3">
        <button class="rounded-xl bg-slate-900 text-white px-5 py-3 font-semibold hover:bg-slate-800">
          Save Product
        </button>
        <a href="manage.php" class="rounded-xl border px-5 py-3 font-semibold text-center hover:bg-slate-50">
          Cancel
        </a>
      </div>
    </form>
  </div>

  <!-- Preview -->
  <div class="lg:col-span-2 rounded-2xl border bg-white p-6 shadow-sm">
    <h2 class="font-bold">Image Preview</h2>
    <p class="text-sm text-slate-600 mt-1">Preview gambar yang kamu pilih.</p>

    <div class="mt-4 aspect-[16/10] rounded-2xl border bg-slate-50 overflow-hidden flex items-center justify-center">
      <img id="previewImg" class="hidden h-full w-full object-cover" alt="Preview" />
      <div id="previewEmpty" class="text-slate-400 text-sm">No image selected</div>
    </div>
  </div>
</div>

<script>
  const input = document.getElementById("imageInput");
  const img = document.getElementById("previewImg");
  const empty = document.getElementById("previewEmpty");

  if (input) {
    input.addEventListener("change", (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) {
        img.classList.add("hidden");
        empty.classList.remove("hidden");
        img.src = "";
        return;
      }
      const url = URL.createObjectURL(file);
      img.src = url;
      img.classList.remove("hidden");
      empty.classList.add("hidden");
    });
  }
</script>

<?php include "partials/footer.php"; ?>