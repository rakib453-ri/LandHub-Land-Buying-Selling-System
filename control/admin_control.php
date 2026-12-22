<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../model/admin_model.php';
$db=openDatabase(); $user=requireRole($db,'admin');
$tab=$_GET['tab'] ?? 'categories';
if (!in_array($tab,['categories','customers','lands'],true)) $tab='categories';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost(); $action=post('action'); $id=(int)post('id'); $name=post('name');
    try {
        if ($action==='add_category' || $action==='rename_category') {
            if ($name==='' || strlen($name)>80) throw new InvalidArgumentException('Enter a category name of up to 80 characters.');
            if ($action==='add_category') $count=addCategory($db,$name); else $count=renameCategory($db,$id,$name);
        } elseif ($action==='delete_category') $count=removeCategory($db,$id);
        elseif ($action==='customer_status' && in_array(post('status'),['active','blocked'],true)) $count=changeCustomerStatus($db,$id,post('status'));
        elseif ($action==='delete_customer') $count=removeCustomer($db,$id);
        elseif ($action==='land_status' && in_array(post('status'),['approved','rejected'],true)) $count=moderateLand($db,$id,post('status'));
        elseif ($action==='delete_land') $count=removeLand($db,$id);
        else throw new InvalidArgumentException('Invalid operation.');
        flash($count>0?'Operation completed.':'No record changed.');
    } catch (InvalidArgumentException $ex) { flash($ex->getMessage()); }
    catch (Exception $ex) { flash('Operation failed. Check duplicate names or linked records.'); }
    $db->close(); go('admin.php?tab='.$tab);
}
$message=takeMessage();
if ($tab==='categories') $categories=listCategories($db);
if ($tab==='customers') $customers=listCustomers($db);
if ($tab==='lands') $lands=listAllLands($db);
$db->close();
