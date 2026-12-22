<?php
require_once __DIR__ . '/db.php';
function addCategory($db,$name) { return changeRows($db,'INSERT INTO categories(name) VALUES (?)','s',$name); }
function listCategories($db) { return readRows($db,'SELECT * FROM categories ORDER BY name'); }
function renameCategory($db,$id,$name) { return changeRows($db,'UPDATE categories SET name=? WHERE id=?','si',$name,$id); }
function removeCategory($db,$id) { return changeRows($db,'DELETE FROM categories WHERE id=?','i',$id); }
function listCustomers($db,$search='') {
    $term='%'.$search.'%';
    return readRows($db,"SELECT id,fullname,email,phone,status FROM users WHERE role='customer' AND (fullname LIKE ? OR email LIKE ?) ORDER BY id DESC",'ss',$term,$term);
}
function changeCustomerStatus($db,$id,$status) { return changeRows($db,"UPDATE users SET status=? WHERE id=? AND role='customer'",'si',$status,$id); }
function removeCustomer($db,$id) { return changeRows($db,"DELETE FROM users WHERE id=? AND role='customer'",'i',$id); }
function listAllLands($db) { return readRows($db,'SELECT l.*,u.fullname,c.name AS category FROM lands l JOIN users u ON l.owner_id=u.id JOIN categories c ON l.category_id=c.id ORDER BY l.id DESC'); }
function moderateLand($db,$id,$status) { return changeRows($db,'UPDATE lands SET status=? WHERE id=?','si',$status,$id); }
function removeLand($db,$id) { return changeRows($db,'DELETE FROM lands WHERE id=?','i',$id); }
