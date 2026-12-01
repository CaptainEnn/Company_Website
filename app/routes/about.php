<?php
Router::get('/about','ShopPagesController@about');
Router::get('/admin/about','AdminShopController@about',['requireAdmin']);
Router::post('/admin/about','AdminShopController@saveAbout',['requireAdmin']);
