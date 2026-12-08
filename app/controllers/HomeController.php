<?php
class HomeController extends Controller
{
    public function index()
    {
        $model=new ShopContent();
        $this->view('home/index',['title'=>'Home','metaDesc'=>'Discover electronics, fashion and everyday essentials at Fashion Center.','shop'=>$model->settings(),'products'=>$model->products()]);
    }
}
