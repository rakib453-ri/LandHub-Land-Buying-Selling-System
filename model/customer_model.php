<?php
require_once __DIR__ . '/db.php';
function addLand($db,$owner,$category,$title,$location,$area,$price) {
    return changeRows($db,'INSERT INTO lands(owner_id,category_id,title,location,area,price) VALUES (?,?,?,?,?,?)','iissdd',$owner,$category,$title,$location,$area,$price);
}
function ownLands($db,$owner) { return readRows($db,'SELECT l.*,c.name AS category FROM lands l JOIN categories c ON l.category_id=c.id WHERE owner_id=? ORDER BY l.id DESC','i',$owner); }
function editLand($db,$owner,$id,$category,$title,$location,$area,$price) {
    return changeRows($db,"UPDATE lands SET category_id=?,title=?,location=?,area=?,price=?,status='pending' WHERE id=? AND owner_id=?",'issddii',$category,$title,$location,$area,$price,$id,$owner);
}
function deleteOwnLand($db,$owner,$id) { return changeRows($db,'DELETE FROM lands WHERE id=? AND owner_id=?','ii',$id,$owner); }
function browseLands($db,$owner,$search='') {
    $term='%'.$search.'%';
    return readRows($db,"SELECT l.id,l.title,l.location,l.area,l.price,c.name AS category FROM lands l JOIN categories c ON l.category_id=c.id JOIN users u ON l.owner_id=u.id WHERE l.status='approved' AND u.status='active' AND l.owner_id<>? AND (l.title LIKE ? OR l.location LIKE ?) ORDER BY l.id DESC",'iss',$owner,$term,$term);
}
function requestLand($db,$buyer,$land,$message) {
    return changeRows($db,"INSERT INTO purchase_requests(land_id,buyer_id,message) SELECT l.id,?,? FROM lands l JOIN users u ON l.owner_id=u.id WHERE l.id=? AND l.owner_id<>? AND l.status='approved' AND u.status='active'",'isii',$buyer,$message,$land,$buyer);
}
function myRequests($db,$buyer) { return readRows($db,'SELECT r.id,l.title,r.message,l.status FROM purchase_requests r JOIN lands l ON r.land_id=l.id WHERE r.buyer_id=? ORDER BY r.id DESC','i',$buyer); }
function cancelRequest($db,$buyer,$id) { return changeRows($db,'DELETE FROM purchase_requests WHERE id=? AND buyer_id=?','ii',$id,$buyer); }

function customerCategories($db) {
    return readRows($db, 'SELECT id,name FROM categories ORDER BY name');
}
