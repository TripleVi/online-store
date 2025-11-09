<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
if(!empty($_SESSION['success'])){ ?>
  <div class="alert alert-success d-flex justify-content-between align-items-center mb-0 mt-3">
    <div><?= htmlspecialchars($_SESSION['success']) ?></div>
    <button class="btn btn-sm btn-outline-secondary btn-remove-alert">Dismiss</button>
  </div>
<?php unset($_SESSION['success']); }
if(!empty($_SESSION['error'])){ ?>
  <div class="alert alert-danger d-flex justify-content-between align-items-center mb-0 mt-3">
    <div><?= htmlspecialchars($_SESSION['error']) ?></div>
    <button class="btn btn-sm btn-outline-secondary btn-remove-alert">Dismiss</button>
  </div>
<?php unset($_SESSION['error']); }
?>

<main class="py-4" style="min-height: 100dvh;">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Products <small class="text-muted">(Total: <?= $count ?>)</small></h3>
    <a class="btn btn-primary" href="<?= BASE_URL ?>?action=create">Add product</a>
  </div>
  
  <table class="table table-bordered table-striped align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Modified at</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($products as $index => $p): ?>
      <tr id="product-row-<?= (int)$p['id'] ?>">
        <td><?= $index + 1 ?></td>
        <td style="width:100px;">
          <img src="<?= !empty($p['image']) ? BASE_URL . 'uploads/' . htmlspecialchars($p['image']) : 'https://via.placeholder.com/80x60?text=No+Img' ?>" class="img-fluid" alt="">
        </td>
        <td>
          <?= htmlspecialchars($p['name']) ?>
          <!-- <small class="text-muted"><?= nl2br(htmlspecialchars($p['description'])) ?></small> -->
        </td>
        <td><?= htmlspecialchars(number_format((float)$p['price'],0)) ?> đ</td>
        <td><?= htmlspecialchars($p['updated_at']) ?></td>
        <td style="width:220px;">
          <a class="btn btn-sm btn-outline-info" href="<?= BASE_URL ?>?action=edit&id=<?= (int)$p['id'] ?>">Edit</a>
  
          <form method="post" action="<?= BASE_URL ?>?action=delete" style="display:inline-block;">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn btn-sm btn-danger btn-delete">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  
  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete this product?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
          <button type="button" id="confirmDeleteYes" class="btn btn-danger">Yes</button>
        </div>
      </div>
    </div>
  </div>
</main>


<script type="module">
(() => {
  var deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
  var targetForm = null;
  document.addEventListener('click', e => {
    if(e.target && e.target.matches('.btn-delete')){
      e.preventDefault();
      targetForm = e.target.closest('form');
      deleteModal.show();
    }
  });
  document.getElementById('confirmDeleteYes').addEventListener('click', () => {
    if(targetForm) targetForm.submit();
  });

  // Allow dismissing success alerts using a button that removes them from DOM
  document.addEventListener('click', e => {
    if(e.target && e.target.matches('.alert .btn-remove-alert')){
      e.target.closest('.alert').remove();
    }
  });
})();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
