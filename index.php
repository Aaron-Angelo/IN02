<?php
require __DIR__ . '/includes/db.php';
$page_title = 'QF-IN02 • Table of Specifications';
require __DIR__ . '/partials/header.php';
?>
<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center">
    <h5 class="mb-0">All TOS Forms (QF-IN02)</h5>
    <a class="btn btn-slsu" href="create.php">➕ New TOS</a>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>#</th><th>Subject</th><th>Instructor</th><th>Sem</th><th>SY</th><th>Versions</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $res = $mysqli->query("SELECT f.*, COUNT(v.id) AS versions
                             FROM tos_forms f LEFT JOIN tos_versions v ON v.form_id=f.id
                             GROUP BY f.id ORDER BY f.created_at DESC");
      while($row = $res->fetch_assoc()):
      ?>
        <tr>
          <td><?= (int)$row['id'] ?></td>
          <td><?= htmlspecialchars($row['subject']) ?></td>
          <td><?= htmlspecialchars($row['instructor']) ?></td>
          <td><?= htmlspecialchars($row['semester']) ?></td>
          <td><?= htmlspecialchars($row['school_year']) ?></td>
          <td><span class="badge text-bg-info"><?= (int)$row['versions'] ?></span></td>
          <td class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="view.php?form=<?= (int)$row['id'] ?>">View</a>
            <a class="btn btn-sm btn-outline-success" href="create.php?form=<?= (int)$row['id'] ?>">New Version</a>
            <a class="btn btn-sm btn-outline-danger"
               href="delete_form.php?id=<?= (int)$row['id'] ?>"
               onclick="return confirm('Delete this entire form and all its versions? This cannot be undone.');">
               Delete Form
            </a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
