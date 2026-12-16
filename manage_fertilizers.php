<?php
require_once __DIR__ . '/../includes/crud.php';
crud_page(['table'=>'fertilizers','title'=>'Manage Fertilizers and Pesticides','singular'=>'Item',
 'fields'=>[
  'name'=>['label'=>'Name','required'=>true,'max'=>120],
  'category'=>['label'=>'Category','type'=>'select','required'=>true,'default'=>'Fertilizer','options'=>['Fertilizer'=>'Fertilizer','Pesticide'=>'Pesticide']],
  'type'=>['label'=>'Type (Chemical / Organic / Bio)','required'=>true,'max'=>60],
  'uses'=>['label'=>'Uses','type'=>'textarea','required'=>true],
  'application_method'=>['label'=>'Application method','type'=>'textarea','required'=>true],
  'safety'=>['label'=>'Safety precautions','type'=>'textarea','required'=>true],
 ],
 'list'=>['id','name','category','type']]);
