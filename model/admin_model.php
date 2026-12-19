<?php
require_once __DIR__ . '/db.php';
function addCategory($db,$name) { return changeRows($db,'INSERT INTO categories(name) VALUES (?)','s',$name); }
function listCategories($db) { return readRows($db,'SELECT * FROM categories ORDER BY name'); }
function renameCategory($db,$id,$name) { return changeRows($db,'UPDATE categories SET name=? WHERE id=?','si',$name,$id); }
function removeCategory($db,$id) { return changeRows($db,'DELETE FROM categories WHERE id=?','i',$id); }
