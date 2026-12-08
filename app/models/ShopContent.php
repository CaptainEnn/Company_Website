<?php
class ShopContent extends Model
{
    public static function fields()
    {
        return [
            'company_name'=>['Brand name',80,'Fashion Center'],
            'home_title'=>['Home headline',200,'Discover More Before You Buy'],
            'home_intro'=>['Home introduction',2000,'Explore electronics, clothing and accessories for everyday life.'],
            'contact_title'=>['Contact headline',200,'We are here to help'],
            'contact_intro'=>['Contact introduction',2000,'Questions about products or your order? Send us a message.'],
            'contact_email'=>['Email',150,'contact@example.com'],
            'contact_phone'=>['Phone',25,''],
            'contact_address'=>['Address',255,''],
            'contact_hours'=>['Business hours',150,'Monday – Saturday, 9 AM – 6 PM'],
        ];
    }
    public function settings()
    {
        $values=[];
        foreach(self::fields() as $key=>$field) $values[$key]=$field[2];
        foreach($this->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll() as $row) $values[$row['setting_key']]=$row['setting_value'];

        return $values;
    }
    public function saveSettings($values)
    {
        $db=$this->db(); $db->beginTransaction();
        try { foreach($values as $key=>$value) $this->query('INSERT INTO site_settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)',[$key,$value]); $db->commit(); }
        catch(Throwable $e) { $db->rollBack(); throw $e; }
    }
    public function page($slug)
    {
        $row=$this->query('SELECT * FROM pages WHERE slug=?',[$slug])->fetch();
        return $row ?: ($slug==='about' ? ['title'=>'Shopping made simpler','body'=>"Fashion Center brings together everyday essentials, electronics and fashion.\nOur goal is to make discovering products simple and convenient.",'image_path'=>'','meta_description'=>'Discover the Fashion Center story.'] : ['title'=>'Frequently asked questions','body'=>'Find answers to common questions about shopping with Fashion Center.','image_path'=>'','meta_description'=>'Answers to common Fashion Center questions.']);
    }
    public function savePage($slug,$v)
    {
        $this->query('INSERT INTO pages (slug,title,body,image_path,meta_description) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),body=VALUES(body),image_path=VALUES(image_path),meta_description=VALUES(meta_description)',[$slug,$v['title'],$v['body'],$v['image_path'],$v['meta_description']]);
    }
    public function products() { return $this->query('SELECT id,slug,name,price,image_path FROM products WHERE is_active=1 ORDER BY created_at DESC,id DESC LIMIT 4')->fetchAll(); }
    public function send($v,$userId) { $this->query('INSERT INTO contacts (user_id,name,email,phone,subject,message) VALUES (?,?,?,?,?,?)',[$userId,$v['name'],$v['email'],$v['phone'] ?: null,$v['subject'],$v['message']]); }
    public function contacts($status,$q,$p=null)
    {
        $where=' WHERE 1=1'; $args=[];
        if($status!=='') { $where.=' AND status=?'; $args[]=$status; }
        if($q!=='') { $where.=' AND (name LIKE ? OR email LIKE ? OR subject LIKE ?)'; for($i=0;$i<3;$i++) $args[]='%'.$q.'%'; }
        if(!$p) return (int)$this->query('SELECT COUNT(*) FROM contacts'.$where,$args)->fetchColumn();
        return $this->query('SELECT * FROM contacts'.$where.' ORDER BY created_at DESC,id DESC LIMIT '.(int)$p->perPage.' OFFSET '.(int)$p->offset(),$args)->fetchAll();
    }
    public function contact($id) { return $this->query('SELECT * FROM contacts WHERE id=?',[$id])->fetch(); }
    public function contactStatus($id,$status) { $this->query('UPDATE contacts SET status=? WHERE id=?',[$status,$id]); }
    public function deleteContact($id) { $this->query('DELETE FROM contacts WHERE id=?',[$id]); }
    public function faqs($public,$q,$p=null)
    {
        $where=$public?' WHERE is_visible=1':' WHERE 1=1'; $args=[];
        if($q!=='') { $where.=' AND (question LIKE ? OR answer LIKE ?)'; $args=['%'.$q.'%','%'.$q.'%']; }
        if(!$p) return (int)$this->query('SELECT COUNT(*) FROM faqs'.$where,$args)->fetchColumn();
        return $this->query('SELECT * FROM faqs'.$where.' ORDER BY sort_order,id LIMIT '.(int)$p->perPage.' OFFSET '.(int)$p->offset(),$args)->fetchAll();
    }
    public function faq($id) { return $this->query('SELECT * FROM faqs WHERE id=?',[$id])->fetch(); }
    public function saveFaq($id,$v) { $args=[$v['question'],$v['answer'],$v['sort_order'],$v['is_visible']]; if($id) { $args[]=$id; $this->query('UPDATE faqs SET question=?,answer=?,sort_order=?,is_visible=? WHERE id=?',$args); } else $this->query('INSERT INTO faqs (question,answer,sort_order,is_visible) VALUES (?,?,?,?)',$args); }
    public function deleteFaq($id) { $this->query('DELETE FROM faqs WHERE id=?',[$id]); }
}
