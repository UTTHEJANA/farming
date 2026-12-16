<?php
require_once __DIR__ . '/../includes/crud.php';
$cats = ['Organic Farming','Water Management','Soil Management','Crop Rotation','Pest Control','Modern Techniques'];
crud_page(['table'=>'farming_tips','title'=>'Manage Farming Tips','singular'=>'Tip',
 'fields'=>[
  'category'=>['label'=>'Category','type'=>'select','required'=>true,'options'=>array_combine($cats,$cats)],
  'title'=>['label'=>'Title','required'=>true,'max'=>150],
  'content'=>['label'=>'Content','type'=>'textarea','required'=>true],
 ],
 'list'=>['id','category','title']]);
