<?php
if (!$admin && $action==='submit') {
    $category=field('category');
    $location=field('location');
    $description=field('description');
    if (!in_array($category,CATEGORIES,true) || $location==='' || mb_strlen($location)>100
        || $description==='' || mb_strlen($description)>1500) {
        redirectTo('new','Choose a category and complete the location and description.','error');
    }
    queryDb('INSERT INTO complaints(student_id,category,location,description) VALUES(?,?,?,?)',
        [$user['id'],$category,$location,$description]);
    redirectTo('home','Complaint #'.$db->lastInsertId().' submitted.');
}
if ($admin && $action==='update') {
    $id=field('id');
    $status=field('status');
    if (!ctype_digit($id) || !in_array($status,STATUSES,true)
        || !queryDb('SELECT id FROM complaints WHERE id=?',[$id])->fetchColumn()) {
        redirectTo('home','Invalid complaint or status.','error');
    }
    queryDb('UPDATE complaints SET status=? WHERE id=?',[$status,$id]);
    redirectTo('home',"Complaint #$id updated to $status.");
}
http_response_code(403);
exit('Access denied.');
