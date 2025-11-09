<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>

<main class="py-4" style="min-height: 100dvh;">
  <div class="card">
    <div class="card-body">
      <h4 class="mb-3">Create Product</h4>
      <form method="post" action="<?= BASE_URL ?>?action=store" enctype="multipart/form-data" id="createForm" novalidate>
        <div class="mb-3">
          <label class="form-label text-body-secondary">Name</label>
          <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
          <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
          <label class="form-label text-body-secondary">Description</label>
          <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label text-body-secondary">Price</label>
          <div class="input-group">
            <input type="number" step="1000" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($old['price'] ?? '0') ?>">
            <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['price']) ?></div><?php endif; ?>
            <span class="input-group-text">đ</span>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label text-body-secondary">Image (jpg/png/webp) - max 2MB</label>
          <input type="file" name="image" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" accept="image/png, image/jpeg, image/webp">
          <?php if (isset($errors['image'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['image']) ?></div><?php endif; ?>
        </div>

        <div class="d-flex gap-2 justify-content-end">
          <a class="btn btn-secondary" href="<?= BASE_URL ?>">Cancel</a>
          <button class="btn btn-primary" type="submit">Create</button>
        </div>
      </form>
    </div>
  </div>
</main>

<script>
  (() => {
    const form = document.getElementById('createForm')
    if (!form) return;
    form.addEventListener('submit', e => {
      let hasError = false;
      form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
      form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

      const name = form.querySelector('[name="name"]');
      const price = form.querySelector('[name="price"]');

      if (name) {
        if (name.value.trim() === '') {
          showInputError(name, 'Name is required');
          hasError = true;
        }
      }
      if (price) {
        if (price.value.trim() === '') {
          showInputError(price, 'Price is required');
          hasError = true;
        } else if (isNaN(price.value) || Number(price.value) < 0) {
          showInputError(price, 'Price must be a non-negative number');
          hasError = true;
        }
      }

      // optional
      const img = form.querySelector('[name="image"]');
      if (img && img?.files[0]) {
        const f = img.files[0];
        const max = <?= UPLOAD_MAX_SIZE ?>;
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (f.size > max) {
          showInputError(img, 'File size must be less than ' + (max / 1024 / 1024) + 'MB');
          hasError = true;
        }
        if (!allowed.includes(f.type)) {
          showInputError(img, 'Only JPG/PNG/WEBP allowed');
          hasError = true;
        }
      }

      if (hasError) {
        e.preventDefault();
      }
    });

    function showInputError(inputEl, msg) {
      inputEl.classList.add('is-invalid');
      const div = document.createElement('div');
      div.className = 'invalid-feedback';
      div.textContent = msg;
      if (inputEl.parentNode) {
        inputEl.parentNode.appendChild(div);
      }
    }
  })();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>