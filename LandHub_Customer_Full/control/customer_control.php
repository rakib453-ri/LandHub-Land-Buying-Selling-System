<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../model/customer_model.php';
$db=openDatabase(); $user=requireRole($db,'customer'); $owner=(int)$user['id'];
$tab=$_GET['tab'] ?? 'mylands';
if (!in_array($tab,['mylands','browse','requests','profile'],true)) $tab='mylands';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost(); $action=post('action'); $id=(int)post('id');
    try {
        if ($action==='add_land' || $action==='edit_land') {
            $category=(int)post('category'); $title=post('title'); $location=post('location'); $area=post('area'); $price=post('price');
            if ($category<1 || $title==='' || strlen($title)>120 || $location==='' || strlen($location)>150 || !is_numeric($area) || !is_numeric($price) || $area<0.01 || $price<0.01 || $area>9999999999.99 || $price>999999999999.99) throw new InvalidArgumentException('Enter valid land details and positive area and price.');
            if ($action==='add_land') $count=addLand($db,$owner,$category,$title,$location,(float)$area,(float)$price);
            else $count=editLand($db,$owner,$id,$category,$title,$location,(float)$area,(float)$price);
        } elseif ($action==='delete_land') $count=deleteOwnLand($db,$owner,$id);
        elseif ($action==='request_land') {
            $note=post('message'); if ($note==='' || strlen($note)>500) throw new InvalidArgumentException('Enter a message of up to 500 characters.');
            $count=requestLand($db,$owner,$id,$note);
        } elseif ($action==='cancel_request') $count=cancelRequest($db,$owner,$id);
        elseif ($action==='edit_profile') {
            $name=post('fullname'); $phone=post('phone'); $address=post('address');
            if (!validName($name) || !validPhone($phone) || strlen($address)<10 || strlen($address)>500) throw new InvalidArgumentException('Enter valid name, phone and address.');
            $count=editProfile($db,$owner,$name,$phone,$address);
        } else throw new InvalidArgumentException('Invalid operation.');
        flash($count>0?'Operation completed.':'No record changed.');
    } catch (InvalidArgumentException $ex) { flash($ex->getMessage()); }
    catch (Exception $ex) { flash('Operation failed. Check category or duplicate purchase request.'); }
    $db->close(); go('customer.php?tab='.$tab);
}
$message=takeMessage();
if ($tab==='mylands') { $lands=ownLands($db,$owner); $categories=customerCategories($db); }
if ($tab==='browse') $lands=browseLands($db,$owner);
if ($tab==='requests') $requests=myRequests($db,$owner);
$db->close();
