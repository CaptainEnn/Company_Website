<?php
class AdminShopController extends Controller
{
    private function admin($view,$data) { $this->view('admin/'.$view,$data,'admin/layouts/main'); }
    private function done($path,$message='Saved successfully.') { $this->flash('success',$message); $this->redirect($path); }
    private function missing() { http_response_code(404); $this->view('errors/404',['title'=>'Not found'],'admin/layouts/main'); exit; }
    private function model() { return new ShopContent(); }
    private function image($key,$old,&$errors)
    {
        if(!isset($_FILES[$key]) || $_FILES[$key]['error']===UPLOAD_ERR_NO_FILE) return $this->input('remove_'.$key)==='1'?'':$old;
        list($ok,$result)=Upload::image($_FILES[$key],'site');
        if(!$ok) { $errors[$key]=$result; return $old; } return $result;
    }
    public function settings($errors=[],$values=[])
    {
        $this->admin('site/index',['title'=>'Home & contact settings','fields'=>ShopContent::fields(),'values'=>$values+$this->model()->settings(),'errors'=>$errors]);
    }
    public function saveSettings()
    {
        $model=$this->model(); $old=$model->settings(); $v=[]; $validator=new Validator();
        foreach(ShopContent::fields() as $key=>$field) { $v[$key]=$this->input($key); $validator->max($key,$v[$key],$field[1],$field[0]); if(!in_array($key,['contact_phone','contact_address','contact_hours'],true)) $validator->required($key,$v[$key],$field[0]); }
        $validator->email('contact_email',$v['contact_email'])->phone('contact_phone',$v['contact_phone']); $errors=$validator->errors();
        if(!$errors) foreach(['logo','home_image','contact_image'] as $key) { $v[$key]=$this->image($key,$old[$key]??'',$errors); if($errors) break; }
        if($errors) { foreach(['logo','home_image','contact_image'] as $key) { if(!empty($v[$key]) && $v[$key]!==($old[$key]??'') && preg_match('#^uploads/site/[a-f0-9]{24}\.(jpg|png|webp|svg)$#D',$v[$key])) @unlink(BASE_PATH.'/public/'.$v[$key]); } http_response_code(422); return $this->settings($errors,array_intersect_key($v,ShopContent::fields())); }
        $model->saveSettings($v); $this->done('admin/site');
    }
    public function contacts()
    {
        $q=$this->input('q'); $status=$this->input('status'); $v=(new Validator())->max('q',$q,150,'Search'); $errors=$v->errors();
        if(!in_array($status,['','unread','read','replied'],true)) $errors['status']='Invalid status.';
        $model=$this->model(); $pagination=new Pagination($errors?0:$model->contacts($status,$q));
        $this->admin('contacts/index',['title'=>'Customer contacts','rows'=>$errors?[]:$model->contacts($status,$q,$pagination),'pagination'=>$pagination,'q'=>$q,'status'=>$status,'errors'=>$errors]);
    }
    private function getContact($id) { $row=preg_match('/^[1-9][0-9]{0,9}$/D',$id)?$this->model()->contact($id):false; if(!$row) $this->missing(); return $row; }
    public function contact($id) { $this->admin('contacts/show',['title'=>'Contact details','row'=>$this->getContact($id)]); }
    public function contactStatus($id) { $this->getContact($id); $status=$this->input('status'); if(!in_array($status,['unread','read','replied'],true)) { http_response_code(422); exit('Invalid status'); } $this->model()->contactStatus($id,$status); $this->done('admin/contacts/'.$id); }
    public function deleteContact($id) { $this->getContact($id); if($this->input('confirm')!=='1') { http_response_code(422); exit('Confirmation required'); } $this->model()->deleteContact($id); $this->done('admin/contacts','Contact deleted.'); }
    public function about() { $this->pageForm('about'); }
    public function faqContent() { $this->pageForm('faq'); }
    public function saveAbout() { $this->savePage('about'); }
    public function saveFaqContent() { $this->savePage('faq'); }
    private function pagePath($slug) { return $slug==='about'?'admin/about':'admin/faq/content'; }
    private function pageForm($slug,$errors=[],$values=[]) { $this->admin('site/page',['title'=>'Edit '.$slug.' page','values'=>$values+$this->model()->page($slug),'path'=>$this->pagePath($slug),'errors'=>$errors]); }
    private function savePage($slug)
    {
        $v=[]; $validator=new Validator(); foreach(['title'=>200,'body'=>20000,'meta_description'=>255] as $key=>$max) { $v[$key]=$this->input($key); $validator->max($key,$v[$key],$max,$key); if($key!=='meta_description') $validator->required($key,$v[$key],$key); }
        $errors=$validator->errors(); if(!$errors) $v['image_path']=$this->image('image_path',$this->model()->page($slug)['image_path'],$errors);
        if($errors) { http_response_code(422); unset($v['image_path']); return $this->pageForm($slug,$errors,$v); }
        $this->model()->savePage($slug,$v); $this->done($this->pagePath($slug));
    }
    public function faqs()
    {
        $q=$this->input('q'); $errors=(new Validator())->max('q',$q,150,'Search')->errors(); $model=$this->model(); $pagination=new Pagination($errors?0:$model->faqs(false,$q));
        $this->admin('faq/index',['title'=>'Manage FAQs','rows'=>$errors?[]:$model->faqs(false,$q,$pagination),'q'=>$q,'pagination'=>$pagination,'errors'=>$errors]);
    }
    private function getFaq($id) { $row=preg_match('/^[1-9][0-9]{0,9}$/D',$id)?$this->model()->faq($id):false; if(!$row) $this->missing(); return $row; }
    public function createFaq() { $this->faqForm(null); }
    public function editFaq($id) { $this->faqForm($id); }
    public function insertFaq() { $this->saveFaq(null); }
    public function updateFaq($id) { $this->saveFaq($id); }
    private function faqForm($id,$errors=[],$values=[]) { $this->admin('faq/form',['title'=>$id?'Edit FAQ':'Create FAQ','id'=>$id,'values'=>$values+($id?$this->getFaq($id):['question'=>'','answer'=>'','sort_order'=>0,'is_visible'=>1]),'errors'=>$errors]); }
    private function saveFaq($id)
    {
        if($id) $this->getFaq($id); $v=[]; $validator=new Validator(); foreach(['question'=>255,'answer'=>10000] as $key=>$max) { $v[$key]=$this->input($key); $validator->required($key,$v[$key],$key)->max($key,$v[$key],$max,$key); }
        $v['sort_order']=$this->input('sort_order'); $v['is_visible']=$this->input('is_visible')==='1'?1:0; $errors=$validator->errors();
        if(!preg_match('/^[0-9]{1,6}$/D',$v['sort_order'])) $errors['sort_order']='Order must be between 0 and 999999.';
        if($errors) { http_response_code(422); return $this->faqForm($id,$errors,$v); }
        $this->model()->saveFaq($id,$v); $this->done('admin/faq');
    }
    public function deleteFaq($id) { $this->getFaq($id); if($this->input('confirm')!=='1') { http_response_code(422); exit('Confirmation required'); } $this->model()->deleteFaq($id); $this->done('admin/faq','FAQ deleted.'); }
}
