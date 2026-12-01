<?php
class HomeController extends Controller
{
    public function index()
    {
        $model=new ShopContent();
        $this->view('home/index',['title'=>'Home','metaDesc'=>'Discover electronics, fashion and everyday essentials at ShopZone.','shop'=>$model->settings(),'products'=>$model->products()]);
    }
}
