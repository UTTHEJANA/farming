<?php
require_once __DIR__ . '/../includes/crud.php';
crud_page(['table'=>'crops','title'=>'Manage Crops','singular'=>'Crop',
 'fields'=>[
  'crop_name'=>['label'=>'Crop name','required'=>true,'max'=>100],
  'icon'=>['label'=>'Emoji icon','max'=>10,'help'=>'e.g. 🌾 shown when there is no image'],
  'image_url'=>['label'=>'Image path/URL','help'=>'e.g. assets/images/rice.jpg (optional)'],
  'season'=>['label'=>'Suitable season','required'=>true,'max'=>80],
  'soil'=>['label'=>'Soil requirements','required'=>true],
  'description'=>['label'=>'Short description','type'=>'textarea'],
  'seed_info'=>['label'=>'Seed information','type'=>'textarea'],
  'irrigation'=>['label'=>'Irrigation methods','type'=>'textarea'],
  'fertilizer_req'=>['label'=>'Fertilizer requirements','type'=>'textarea'],
  'cultivation'=>['label'=>'Cultivation process','type'=>'textarea'],
  'harvesting'=>['label'=>'Harvesting methods','type'=>'textarea'],
 ],
 'list'=>['id','crop_name','season','soil']]);
