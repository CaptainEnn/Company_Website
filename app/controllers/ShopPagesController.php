<?php
class ShopPagesController extends Controller
{
    public function contact($errors=[],$values=[])
    {
        $user=Auth::user();
        $this->view('contact/index',['title'=>'Contact','metaDesc'=>'Contact Fashion Center customer support.','shop'=>(new ShopContent())->settings(),'errors'=>$errors,'values'=>$values+['name'=>$user['name']??'','email'=>$user['email']??'','phone'=>$user['phone']??'','subject'=>'','message'=>'']]);
    }
    public function send()
    {
        $v=[]; foreach(['name','email','phone','subject','message'] as $key) $v[$key]=$this->input($key);
        $validator=new Validator();
        foreach(['name'=>100,'subject'=>200,'message'=>5000] as $key=>$max) $validator->required($key,$v[$key],$key)->max($key,$v[$key],$max,$key);
        $validator->email('email',$v['email'])->phone('phone',$v['phone']);
        if($validator->fails()) { http_response_code(422); return $this->contact($validator->errors(),$v); }
        if(!empty($_SESSION['shop_contact_time']) && time()-$_SESSION['shop_contact_time']<10) { http_response_code(429); return $this->contact(['Please wait 10 seconds before sending another message.'],$v); }
        (new ShopContent())->send($v,Auth::user()['id']??null);
        $_SESSION['shop_contact_time']=time(); $this->flash('success','Your message has been sent. Thank you!'); $this->redirect('contact');
    }
    public function about()
    {
        $model=new ShopContent(); $page=$model->page('about');
        $this->view('about/index',['title'=>$page['title'],'metaDesc'=>$page['meta_description'],'page'=>$page,'shop'=>$model->settings()]);
    }
    public function faq()
    {
        $model=new ShopContent(); $page=$model->page('faq'); $q=$this->input('q');
        $v=(new Validator())->max('q',$q,150,'Search'); $errors=$v->errors();
        $pagination=new Pagination($errors?0:$model->faqs(true,$q));
        if($errors) http_response_code(422);
        $this->view('faq/index',['title'=>$page['title'],'metaDesc'=>$page['meta_description'],'page'=>$page,'shop'=>$model->settings(),'q'=>$q,'faqs'=>$errors?[]:$model->faqs(true,$q,$pagination),'pagination'=>$pagination,'errors'=>$errors]);
    }
}
