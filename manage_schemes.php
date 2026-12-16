<?php
require_once __DIR__ . '/../includes/crud.php';
crud_page(['table'=>'schemes','title'=>'Manage Government Schemes','singular'=>'Scheme',
 'fields'=>[
  'scheme_name'=>['label'=>'Scheme name','required'=>true,'max'=>150],
  'website_url'=>['label'=>'Official website link','type'=>'url'],
  'description'=>['label'=>'Description','type'=>'textarea','required'=>true],
  'eligibility'=>['label'=>'Eligibility','type'=>'textarea','required'=>true],
  'benefits'=>['label'=>'Benefits','type'=>'textarea','required'=>true],
  'procedure_text'=>['label'=>'Application procedure','type'=>'textarea','required'=>true],
 ],
 'list'=>['id','scheme_name','website_url']]);
