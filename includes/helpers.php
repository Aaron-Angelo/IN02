<?php
// includes/helpers.php
/**
 * Pure validation for header fields
 */
function validate_header(array $d): array {
  $errors = [];
  $get = fn($k) => trim($d[$k] ?? '');
  $subject = $get('subject');
  $instructor = $get('instructor');
  $semester = $get('semester');
  $school_year = $get('school_year');

  if ($subject === '')     $errors['subject'] = 'Required';
  if ($instructor === '')  $errors['instructor'] = 'Required';
  if ($semester === '')    $errors['semester'] = 'Required';
  if ($school_year === '') $errors['school_year'] = 'Required';

  return [$errors, compact('subject','instructor','semester','school_year')];
}

/**
 * Pure transform: sanitizes & returns topic rows
 * $rows = [['topic'=>..., 'r'=>1,'u'=>2,'a'=>0,'an'=>0,'e'=>0,'c'=>0], ...]
 */
function normalize_rows(array $rows): array {
  $cleanInt = fn($v) => max(0, (int)($v ?? 0));
  return array_values(array_map(function($row){
    return [
      'topic'   => trim($row['topic'] ?? ''),
      'r'       => max(0,(int)($row['r']  ?? 0)),
      'u'       => max(0,(int)($row['u']  ?? 0)),
      'a'       => max(0,(int)($row['a']  ?? 0)),
      'an'      => max(0,(int)($row['an'] ?? 0)),
      'e'       => max(0,(int)($row['e']  ?? 0)),
      'c'       => max(0,(int)($row['c']  ?? 0)),
    ];
  }, $rows));
}

/**
 * Pure compute totals & percentages
 */
function compute_totals(array $rows): array {
  $sum = ['r'=>0,'u'=>0,'a'=>0,'an'=>0,'e'=>0,'c'=>0,'all'=>0];
  foreach ($rows as $row) {
    $sum['r']  += $row['r'];
    $sum['u']  += $row['u'];
    $sum['a']  += $row['a'];
    $sum['an'] += $row['an'];
    $sum['e']  += $row['e'];
    $sum['c']  += $row['c'];
  }
  $sum['all'] = $sum['r']+$sum['u']+$sum['a']+$sum['an']+$sum['e']+$sum['c'];
  $pct = $sum['all'] > 0 ? array_map(function($v) use($sum){ return round(($v/$sum['all'])*100,1); }, $sum) : ['r'=>0,'u'=>0,'a'=>0,'an'=>0,'e'=>0,'c'=>0,'all'=>0];
  return [$sum, $pct];
}
