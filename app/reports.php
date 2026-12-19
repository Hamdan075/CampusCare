<?php
$sql='SELECT c.*,u.name,u.email FROM complaints c JOIN users u ON u.id=c.student_id';
$rows=queryDb($sql.($admin?'':' WHERE c.student_id=?').' ORDER BY c.id DESC',
    $admin?[]:[$user['id']])->fetchAll();
$counts=array_count_values(array_column($rows,'status'));
$byCategory=array_count_values(array_column($rows,'category'));
$total=count($rows);
$percent=$total?round(100*($counts['Resolved']??0)/$total):0;
