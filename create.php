<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$formId = isset($_GET['form']) ? (int)$_GET['form'] : 0;
$header = ['subject'=>'','instructor'=>'','semester'=>'','school_year'=>''];
$rows = [
  ['topic'=>'Topic 1','r'=>0,'u'=>0,'a'=>0,'an'=>0,'e'=>0,'c'=>0]
];

if ($formId) {
  $stmt = $mysqli->prepare("SELECT subject,instructor,semester,school_year FROM tos_forms WHERE id=?");
  $stmt->bind_param('i', $formId);
  $stmt->execute(); $form = $stmt->get_result()->fetch_assoc(); $stmt->close();
  if ($form) $header = $form;

  $stmt = $mysqli->prepare("SELECT v.id as vid FROM tos_versions v WHERE v.form_id=? ORDER BY version_no DESC LIMIT 1");
  $stmt->bind_param('i',$formId);
  $stmt->execute(); $latest = $stmt->get_result()->fetch_assoc(); $stmt->close();

  if ($latest) {
    $vid = (int)$latest['vid'];
    $rs = $mysqli->prepare("SELECT topic,items_remember,items_understand,items_apply,items_analyze,items_evaluate,items_create FROM tos_topics WHERE version_id=?");
    $rs->bind_param('i',$vid);
    $rs->execute(); $tres = $rs->get_result();
    $rows = [];
    while($r=$tres->fetch_assoc()){
      $rows[] = ['topic'=>$r['topic'],'r'=>$r['items_remember'],'u'=>$r['items_understand'],'a'=>$r['items_apply'],'an'=>$r['items_analyze'],'e'=>$r['items_evaluate'],'c'=>$r['items_create']];
    }
    $rs->close();
  }
}

$page_title = 'Create / New Version – QF-IN02';
require __DIR__ . '/partials/header.php';
?>
<form method="post" action="save.php" id="tosForm">
  <input type="hidden" name="form_id" value="<?= (int)$formId ?>">
  <div class="card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Table of Specifications</h5>
      <span class="badge badge-soft">Functional PHP • Immutable versions</span>
    </div>
    <div class="row g-3 mt-1">
      <div class="col-md-3">
        <label class="form-label">Subject</label>
        <input name="subject" class="form-control" value="<?= htmlspecialchars($header['subject']) ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Instructor</label>
        <input name="instructor" class="form-control" value="<?= htmlspecialchars($header['instructor']) ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Semester</label>
        <input name="semester" class="form-control" value="<?= htmlspecialchars($header['semester']) ?>" placeholder="1st / 2nd" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">School Year</label>
        <input name="school_year" class="form-control" value="<?= htmlspecialchars($header['school_year']) ?>" placeholder="2025–2026" required>
      </div>
    </div>
  </div>

  <div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="mb-0">Topics & Items (Bloom’s Taxonomy)</h6>
      <button type="button" class="btn btn-sm btn-outline-light" id="addRow">➕ Add Row</button>
    </div>
    <div class="table-responsive">
      <table class="table align-middle" id="grid">
        <thead>
          <tr>
            <th style="min-width:220px">Topic / Learning Outcome</th>
            <th title="Remember">Remember</th>
            <th title="Understand">Understand</th>
            <th title="Apply">Apply</th>
            <th title="Analyze">Analyze</th>
            <th title="Evaluate">Evaluate</th>
            <th title="Create">Create</th>
            <th>Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $i=>$r): ?>
          <tr>
            <td><input class="form-control" name="rows[<?= $i ?>][topic]" value="<?= htmlspecialchars($r['topic']) ?>" required></td>
            <?php foreach(['r','u','a','an','e','c'] as $k): ?>
              <td><input type="number" min="0" class="form-control num" name="rows[<?= $i ?>][<?= $k ?>]" value="<?= (int)$r[$k] ?>"></td>
            <?php endforeach; ?>
            <td class="tot fw-semibold">0</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger remove">✕</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="table-secondary">
            <th>Column Totals</th>
            <th id="t_r">0</th><th id="t_u">0</th><th id="t_a">0</th><th id="t_an">0</th><th id="t_e">0</th><th id="t_c">0</th>
            <th id="t_all">0</th>
            <th></th>
          </tr>
          <tr class="table-light">
            <th>Percent (%)</th>
            <th id="p_r">0</th><th id="p_u">0</th><th id="p_a">0</th><th id="p_an">0</th><th id="p_e">0</th><th id="p_c">0</th>
            <th id="p_all">100</th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="d-flex gap-2">
      <input class="form-control" name="note" placeholder="Version note (e.g., Midterm coverage)">
      <button class="btn btn-slsu" type="submit">💾 Save Version</button>
      <a class="btn btn-outline-light" href="index.php">Back</a>
    </div>
  </div>
</form>

<script>
const tbody = document.querySelector('#grid tbody');
const addRowBtn = document.getElementById('addRow');

function recalc(){
  let totals = {r:0,u:0,a:0,an:0,e:0,c:0};
  tbody.querySelectorAll('tr').forEach(tr=>{
    let s=0;
    const inputs = tr.querySelectorAll('input.num');
    ['r','u','a','an','e','c'].forEach((k,i)=>{
      const v = parseInt((inputs[i]?.value)||'0',10);
      s += v; totals[k]+=v;
    });
    tr.querySelector('.tot').textContent = s;
  });
  const all = totals.r+totals.u+totals.a+totals.an+totals.e+totals.c;
  const pct = k => all? Math.round((totals[k]/all)*1000)/10 : 0;

  document.getElementById('t_r').textContent=totals.r;
  document.getElementById('t_u').textContent=totals.u;
  document.getElementById('t_a').textContent=totals.a;
  document.getElementById('t_an').textContent=totals.an;
  document.getElementById('t_e').textContent=totals.e;
  document.getElementById('t_c').textContent=totals.c;
  document.getElementById('t_all').textContent=all;

  document.getElementById('p_r').textContent=pct('r');
  document.getElementById('p_u').textContent=pct('u');
  document.getElementById('p_a').textContent=pct('a');
  document.getElementById('p_an').textContent=pct('an');
  document.getElementById('p_e').textContent=pct('e');
  document.getElementById('p_c').textContent=pct('c');
}

tbody.addEventListener('input', e=>{ if(e.target.matches('input')) recalc(); });
tbody.addEventListener('click', e=>{
  if(e.target.classList.contains('remove')){
    e.target.closest('tr').remove(); recalc();
  }
});

addRowBtn.addEventListener('click', ()=>{
  const i = tbody.querySelectorAll('tr').length;
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><input class="form-control" name="rows[${i}][topic]" required></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][r]" value="0"></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][u]" value="0"></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][a]" value="0"></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][an]" value="0"></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][e]" value="0"></td>
    <td><input type="number" min="0" class="form-control num" name="rows[${i}][c]" value="0"></td>
    <td class="tot fw-semibold">0</td>
    <td><button type="button" class="btn btn-sm btn-outline-danger remove">✕</button></td>
  `;
  tbody.appendChild(tr);
});

recalc();
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
