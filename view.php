<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$formId = (int)($_GET['form'] ?? 0);
$vNo = (int)($_GET['v'] ?? 0);
if (!$formId) header('Location: index.php');

$stmt = $mysqli->prepare("SELECT * FROM tos_forms WHERE id=?");
$stmt->bind_param('i', $formId);
$stmt->execute();
$form = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$form) die('Form not found.');

$query = $vNo ? "SELECT * FROM tos_versions WHERE form_id=? AND version_no=?"
              : "SELECT * FROM tos_versions WHERE form_id=? ORDER BY version_no DESC LIMIT 1";
$stmt = $mysqli->prepare($query);
$vNo ? $stmt->bind_param('ii', $formId, $vNo) : $stmt->bind_param('i', $formId);
$stmt->execute();
$ver = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$ver) die('Version not found.');

$vid = $ver['id'];
$rs = $mysqli->prepare("SELECT * FROM tos_topics WHERE version_id=? ORDER BY id ASC");
$rs->bind_param('i', $vid);
$rs->execute();
$res = $rs->get_result();
$rows = [];
while ($r = $res->fetch_assoc())
  $rows[] = ['topic'=>$r['topic'],'r'=>$r['items_remember'],'u'=>$r['items_understand'],
             'a'=>$r['items_apply'],'an'=>$r['items_analyze'],'e'=>$r['items_evaluate'],'c'=>$r['items_create']];
[$sum,$pct] = compute_totals($rows);
$page_title = 'View – QF-IN02';
require __DIR__ . '/partials/header.php';
?>

<div class="card p-3">
  <div class="d-flex justify-content-between">
    <div>
      <h5>Table of Specifications (QF-IN02)</h5>
      <div class="alert py-2 px-3" style="background:var(--slsu-green-50);border:1px solid #d7eadf;border-radius:12px;">
        <div><b>Subject:</b> <?=htmlspecialchars($form['subject'])?> • <b>Instructor:</b> <?=htmlspecialchars($form['instructor'])?></div>
        <div><b>Sem:</b> <?=$form['semester']?> • <b>SY:</b> <?=$form['school_year']?></div>
      </div>
    </div>
    <div class="text-end">
      <div>Version <span class="badge text-bg-info"><?=$ver['version_no']?></span></div>
      <?php if($ver['note']):?><small class="text-muted"><?=$ver['note']?></small><?php endif;?>
      <div class="mt-2 noprint">
        <a class="btn btn-outline-success btn-sm" href="create.php?form=<?=$form['id']?>">New Version</a>
        <button class="btn btn-slsu btn-sm" onclick="window.print()">🖨 Print</button>
        <a class="btn btn-outline-danger btn-sm" href="delete_version.php?form=<?=$form['id']?>&v=<?=$ver['version_no']?>"
           onclick="return confirm('Delete version v<?=$ver['version_no']?>?')">Delete</a>
      </div>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table class="table align-middle">
      <thead><tr><th>Topic</th><th>Remember</th><th>Understand</th><th>Apply</th><th>Analyze</th><th>Evaluate</th><th>Create</th><th>Total</th></tr></thead>
      <tbody>
        <?php foreach($rows as $r): $t=$r['r']+$r['u']+$r['a']+$r['an']+$r['e']+$r['c']; ?>
        <tr><td><?=htmlspecialchars($r['topic'])?></td>
          <td><?=$r['r']?></td><td><?=$r['u']?></td><td><?=$r['a']?></td><td><?=$r['an']?></td>
          <td><?=$r['e']?></td><td><?=$r['c']?></td><td class="fw-semibold"><?=$t?></td></tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr class="table-secondary"><th>Totals</th>
          <th><?=$sum['r']?></th><th><?=$sum['u']?></th><th><?=$sum['a']?></th><th><?=$sum['an']?></th>
          <th><?=$sum['e']?></th><th><?=$sum['c']?></th><th><?=$sum['all']?></th></tr>
        <tr class="table-light"><th>Percent (%)</th>
          <th><?=$pct['r']?></th><th><?=$pct['u']?></th><th><?=$pct['a']?></th><th><?=$pct['an']?></th>
          <th><?=$pct['e']?></th><th><?=$pct['c']?></th><th>100</th></tr>
      </tfoot>
    </table>
  </div>

  <div class="mt-2 noprint">
    <h6>Versions</h6>
    <?php
    $vlist=$mysqli->prepare("SELECT version_no FROM tos_versions WHERE form_id=? ORDER BY version_no DESC");
    $vlist->bind_param('i',$formId);
    $vlist->execute();
    $list=$vlist->get_result();
    while($v=$list->fetch_assoc()):
      $a=$v['version_no']==$ver['version_no'];
    ?>
      <a class="btn btn-sm <?=$a?'btn-info':'btn-outline-info'?> mb-1" href="view.php?form=<?=$formId?>&v=<?=$v['version_no']?>">v<?=$v['version_no']?></a>
    <?php endwhile; $vlist->close(); ?>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
