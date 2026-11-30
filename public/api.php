<?php
session_start(); header('Content-Type: application/json; charset=utf-8');
$pdo=new PDO('mysql:host=localhost;dbname=foodgo;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$in=json_decode(file_get_contents('php://input'),true)?:[]; $a=$_GET['a']??'';
function q($s,$p=[]){global $pdo;$st=$pdo->prepare($s);$st->execute($p);return $st;}
function out($d){echo json_encode($d,JSON_UNESCAPED_UNICODE);exit;}
function need($r){global $u;if(!$u||$u['role']!=$r){http_response_code(403);out(['error'=>'Дастрасӣ нест']);}}
$u=null; if(!empty($_SESSION['uid'])) $u=q('SELECT id,name,email,role FROM users WHERE id=?',[$_SESSION['uid']])->fetch()?:null;
// Тақсими худкори фармоишҳо байни курйерҳои озод
function assign(){
  foreach(q("SELECT id FROM orders WHERE status='preparing' AND courier_id IS NULL ORDER BY id")->fetchAll() as $o){
    $c=q('SELECT id FROM couriers WHERE is_free=1 ORDER BY last_done LIMIT 1')->fetch(); if(!$c)break;
    q('UPDATE couriers SET is_free=0 WHERE id=?',[$c['id']]);
    q('UPDATE orders SET courier_id=? WHERE id=?',[$c['id'],$o['id']]);
  }
}
function myRest(){global $u;return q('SELECT * FROM restaurants WHERE owner_id=?',[$u['id']])->fetch();}
function myCour(){global $u;return q('SELECT * FROM couriers WHERE user_id=?',[$u['id']])->fetch();}
function items($ids){ if(!$ids)return[]; $m=q('SELECT order_id,CONCAT(qty,"× ",name) t FROM order_items oi JOIN menu_items m ON m.id=oi.menu_item_id WHERE order_id IN ('.implode(',',array_map('intval',$ids)).')')->fetchAll(); $r=[]; foreach($m as $x)$r[$x['order_id']][]=$x['t']; return $r;}
function withItems($rows){$it=items(array_column($rows,'id'));foreach($rows as &$r)$r['items']=$it[$r['id']]??[];return $rows;}

switch($a){
case 'me': out($u);
case 'logout': session_destroy(); out(['ok'=>1]);
case 'login':
  $x=q('SELECT * FROM users WHERE email=?',[trim($in['email']??'')])->fetch();
  if(!$x||!password_verify($in['password']??'',$x['password']))out(['error'=>'Email ё парол нодуруст аст']);
  $_SESSION['uid']=$x['id']; out(['ok'=>1]);
case 'register':
  if(strlen($in['password']??'')<6||!filter_var($in['email']??'',FILTER_VALIDATE_EMAIL)||!trim($in['name']??''))out(['error'=>'Маълумотро дуруст пур кунед (парол ≥ 6)']);
  if(q('SELECT id FROM users WHERE email=?',[$in['email']])->fetch())out(['error'=>'Ин email аллакай ҳаст']);
  q('INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)',[$in['name'],$in['email'],$in['phone']??'',password_hash($in['password'],PASSWORD_DEFAULT)]);
  $_SESSION['uid']=$pdo->lastInsertId(); out(['ok'=>1]);
case 'restaurants':
  out(q('SELECT r.*,ROUND(AVG(v.rating),1) rating,COUNT(v.id) votes FROM restaurants r LEFT JOIN reviews v ON v.restaurant_id=r.id GROUP BY r.id')->fetchAll());
case 'menu': out(q('SELECT * FROM menu_items WHERE restaurant_id=? AND is_active=1',[(int)$_GET['id']])->fetchAll());
case 'order': // фармоиши нав
  need('customer'); $addr=trim($in['address']??''); $rid=(int)($in['restaurant_id']??0);
  if(!$addr||empty($in['items']))out(['error'=>'Суроға ва сабадро пур кунед']);
  $pdo->beginTransaction(); $tot=0; $rows=[];
  foreach($in['items'] as $i){$m=q('SELECT id,price FROM menu_items WHERE id=? AND restaurant_id=? AND is_active=1',[(int)$i['id'],$rid])->fetch(); $n=max(1,min(50,(int)$i['q'])); if($m){$tot+=$m['price']*$n;$rows[]=[$m['id'],$n,$m['price']];}}
  if(!$rows){$pdo->rollBack();out(['error'=>'Сабад холӣ аст']);}
  q('INSERT INTO orders(user_id,restaurant_id,address,total,note,delivery_fee) VALUES(?,?,?,?,?,5)',[$u['id'],$rid,$addr,$tot+5,substr($in['note']??'',0,200)]); $oid=$pdo->lastInsertId();
  foreach($rows as $r)q('INSERT INTO order_items(order_id,menu_item_id,qty,price) VALUES(?,?,?,?)',[$oid,...$r]);
  $pdo->commit(); out(['ok'=>1,'id'=>$oid]);
case 'cancel': need('customer'); q("UPDATE orders SET status='cancelled' WHERE id=? AND user_id=? AND status='accepted'",[(int)$in['id'],$u['id']]); out(['ok'=>1]);
case 'r_cancel': need('restaurant'); $r=myRest(); q("UPDATE orders SET status='cancelled' WHERE id=? AND restaurant_id=? AND status='accepted'",[(int)$in['id'],$r['id']]); out(['ok'=>1]);
case 'r_profile': need('restaurant'); $r=myRest(); q('UPDATE restaurants SET description=?,image=?,category=? WHERE id=?',[$in['description'],$in['image'],$in['category']?:'Дигар',$r['id']]); out(['ok'=>1]);
case 'reviews': out(q('SELECT v.rating,v.comment,u.name FROM reviews v JOIN users u ON u.id=v.user_id WHERE v.restaurant_id=? ORDER BY v.id DESC LIMIT 8',[(int)$_GET['id']])->fetchAll());
case 'my_orders': // утоқи шахсӣ
  need('customer');
  out(withItems(q('SELECT o.*,r.name rname,cu.name cname,(SELECT rating FROM reviews WHERE order_id=o.id) rating FROM orders o JOIN restaurants r ON r.id=o.restaurant_id LEFT JOIN couriers c ON c.id=o.courier_id LEFT JOIN users cu ON cu.id=c.user_id WHERE o.user_id=? ORDER BY o.id DESC',[$u['id']])->fetchAll()));
case 'review':
  need('customer'); $o=q("SELECT * FROM orders WHERE id=? AND user_id=? AND status='delivered'",[(int)$in['order_id'],$u['id']])->fetch();
  if(!$o)out(['error'=>'Баҳо танҳо пас аз расонидан']);
  q('INSERT IGNORE INTO reviews(order_id,user_id,restaurant_id,rating,comment) VALUES(?,?,?,?,?)',[$o['id'],$u['id'],$o['restaurant_id'],max(1,min(5,(int)$in['rating'])),$in['comment']??'']); out(['ok'=>1]);
case 'r_orders': need('restaurant'); $r=myRest(); assign();
  out(['rest'=>$r,'orders'=>withItems(q('SELECT o.*,u.name uname,cu.name cname FROM orders o JOIN users u ON u.id=o.user_id LEFT JOIN couriers c ON c.id=o.courier_id LEFT JOIN users cu ON cu.id=c.user_id WHERE o.restaurant_id=? ORDER BY o.id DESC LIMIT 40',[$r['id']])->fetchAll()),
   'menu'=>q('SELECT * FROM menu_items WHERE restaurant_id=? ORDER BY id DESC',[$r['id']])->fetchAll(),
   'daily'=>q("SELECT DATE(created_at) d,COUNT(*) n,SUM(total) s FROM orders WHERE restaurant_id=? AND status='delivered' GROUP BY d ORDER BY d DESC LIMIT 7",[$r['id']])->fetchAll(),
   'top'=>q("SELECT m.name,SUM(oi.qty) n FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN menu_items m ON m.id=oi.menu_item_id WHERE o.restaurant_id=? AND o.status='delivered' GROUP BY m.id ORDER BY n DESC LIMIT 5",[$r['id']])->fetchAll()]);
case 'r_prepare': need('restaurant'); $r=myRest();
  q("UPDATE orders SET status='preparing' WHERE id=? AND restaurant_id=? AND status='accepted'",[(int)$in['id'],$r['id']]); assign(); out(['ok'=>1]);
case 'r_item': need('restaurant'); $r=myRest();
  if(!empty($in['del']))q('UPDATE menu_items SET is_active=1-is_active WHERE id=? AND restaurant_id=?',[(int)$in['del'],$r['id']]);
  else q('INSERT INTO menu_items(restaurant_id,name,description,price,image) VALUES(?,?,?,?,?)',[$r['id'],$in['name'],$in['description']??'',(float)$in['price'],$in['image']??'']);
  out(['ok'=>1]);
case 'c_orders': need('courier'); $c=myCour(); assign(); $c=myCour();
  out(['done'=>q("SELECT COUNT(*) c FROM orders WHERE courier_id=? AND status='delivered' AND DATE(updated_at)=CURDATE()",[$c['id']])->fetch()['c'],'free'=>(int)$c['is_free'],'orders'=>q("SELECT o.*,r.name rname,u.name uname,u.phone FROM orders o JOIN restaurants r ON r.id=o.restaurant_id JOIN users u ON u.id=o.user_id WHERE o.courier_id=? ORDER BY o.id DESC LIMIT 20",[$c['id']])->fetchAll()]);
case 'c_status': need('courier'); $c=myCour(); $o=q('SELECT * FROM orders WHERE id=? AND courier_id=?',[(int)$in['id'],$c['id']])->fetch();
  if($o&&$o['status']=='preparing')q("UPDATE orders SET status='on_the_way' WHERE id=?",[$o['id']]);
  elseif($o&&$o['status']=='on_the_way'){q("UPDATE orders SET status='delivered' WHERE id=?",[$o['id']]);q('UPDATE couriers SET is_free=1,last_done=NOW() WHERE id=?',[$c['id']]);assign();}
  out(['ok'=>1]);
case 'admin': need('admin'); assign();
  out(['rests'=>q('SELECT r.id,r.name,u.email FROM restaurants r JOIN users u ON u.id=r.owner_id')->fetchAll(),'couriers'=>q('SELECT c.id,u.name,u.email,c.is_free FROM couriers c JOIN users u ON u.id=c.user_id')->fetchAll(),
   'stats'=>q("SELECT COUNT(*) n,COALESCE(SUM(total),0) s FROM orders WHERE status='delivered'")->fetch(),
   'users'=>q("SELECT COUNT(*) c FROM users WHERE role='customer'")->fetch()['c'],
   'orders'=>q('SELECT o.id,o.total,o.status,r.name rname,u.name uname FROM orders o JOIN restaurants r ON r.id=o.restaurant_id JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 12')->fetchAll()]);
case 'admin_add': need('admin'); $t=$in['type']; $role=$t=='courier'?'courier':'restaurant';
  if(q('SELECT id FROM users WHERE email=?',[$in['email']])->fetch())out(['error'=>'Email аллакай ҳаст']);
  q('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)',[$in['name'],$in['email'],password_hash($in['password'],PASSWORD_DEFAULT),$role]); $uid=$pdo->lastInsertId();
  $t=='courier'?q('INSERT INTO couriers(user_id) VALUES(?)',[$uid]):q('INSERT INTO restaurants(owner_id,name,description) VALUES(?,?,?)',[$uid,$in['name'],'Қаҳвахонаи нав']); out(['ok'=>1]);
case 'admin_del': need('admin'); $t=$in['type']; $id=(int)$in['id'];
  $uid=q($t=='courier'?'SELECT user_id x FROM couriers WHERE id=?':'SELECT owner_id x FROM restaurants WHERE id=?',[$id])->fetch()['x']??0;
  try{q('DELETE FROM users WHERE id=?',[$uid]);out(['ok'=>1]);}catch(Exception $e){out(['error'=>'Бо фармоишҳо вобаста аст, нест намешавад']);}
default: out(['error'=>'?']);
}
