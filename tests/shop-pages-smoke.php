<?php
// Run with PHP CLI; no database needed. Tests render actual views with fixtures.
define('BASE_PATH',dirname(__DIR__));
$_SERVER['SCRIPT_NAME']='/public/index.php'; $_SERVER['REQUEST_URI']='/public/'; $_SERVER['REQUEST_METHOD']='GET';
require BASE_PATH.'/app/core/init.php';
session_start();
ob_start();
set_error_handler(function($level,$message,$file,$line){throw new ErrorException($message,0,$level,$file,$line);});
function renderFixture($fixtureName,$data,$layout='layouts/main') {
    extract($data,EXTR_SKIP); $viewFile=BASE_PATH.'/app/views/'.$fixtureName.'.php'; ob_start(); require BASE_PATH.'/app/views/'.$layout.'.php'; $html=ob_get_clean();
    if(strpos($html,'<!doctype html>')===false || strpos($html,'</html>')===false) throw new RuntimeException('Incomplete HTML: '.$fixtureName);
    if(strpos($html,'<script>alert(1)</script>')!==false) throw new RuntimeException('Unescaped fixture: '.$fixtureName);
    echo "PASS $fixtureName\n";
}
$shop=[]; foreach(ShopContent::fields() as $key=>$f) $shop[$key]=$f[2];
$shop['home_intro']='<script>alert(1)</script>';
$page=['title'=>'Test','body'=>'<script>alert(1)</script>','image_path'=>'','meta_description'=>'Test description'];
$faq=['id'=>1,'question'=>'<script>alert(1)</script>','answer'=>'<script>alert(1)</script>','sort_order'=>0,'is_visible'=>1];
$contact=['id'=>1,'name'=>'Test','email'=>'test@example.test','phone'=>'','subject'=>'Test','message'=>'<script>alert(1)</script>','status'=>'unread','created_at'=>'2026-12-01'];
$pagination=new Pagination(21,10);
renderFixture('home/index',compact('shop')+['products'=>[['id'=>1,'slug'=>'test','name'=>'Test','price'=>10000,'image_path'=>'']]]);
renderFixture('contact/index',compact('shop')+['values'=>$contact]);
renderFixture('about/index',compact('shop','page'));
renderFixture('faq/index',compact('shop','page','pagination')+['q'=>'','faqs'=>[$faq]]);
Auth::login(['id'=>1,'session_version'=>1,'role'=>'admin','name'=>'Test admin','must_change_password'=>0]);
$admin='admin/layouts/main';
renderFixture('admin/site/index',['title'=>'Settings','fields'=>ShopContent::fields(),'values'=>$shop],$admin);
renderFixture('admin/site/page',['title'=>'Edit page','values'=>$page,'path'=>'admin/about'],$admin);
renderFixture('admin/contacts/index',['title'=>'Contacts','rows'=>[$contact],'q'=>'','status'=>'','pagination'=>$pagination],$admin);
renderFixture('admin/contacts/show',['title'=>'Contact','row'=>$contact],$admin);
renderFixture('admin/faq/index',['title'=>'FAQs','rows'=>[$faq],'q'=>'','pagination'=>$pagination],$admin);
renderFixture('admin/faq/form',['title'=>'Edit FAQ','id'=>1,'values'=>$faq],$admin);
renderFixture('admin/faq/form',['title'=>'Create FAQ','id'=>null,'values'=>['question'=>'','answer'=>'','sort_order'=>0,'is_visible'=>1]],$admin);
echo "All view smoke tests passed. Database operations not tested.\n";
