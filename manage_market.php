<?php
require_once __DIR__ . '/../includes/crud.php';
crud_page(['table'=>'market_prices','title'=>'Manage Market Prices (Rs per quintal)','singular'=>'Price record',
 'fields'=>[
  'crop_id'=>['label'=>'Crop','type'=>'select','required'=>true,'options_sql'=>'SELECT id, crop_name FROM crops ORDER BY crop_name'],
  'market_name'=>['label'=>'Market name','required'=>true,'max'=>120],
  'price_date'=>['label'=>'Price date','type'=>'date','required'=>true,'default'=>date('Y-m-d')],
  'min_price'=>['label'=>'Minimum price','type'=>'number','required'=>true],
  'max_price'=>['label'=>'Maximum price','type'=>'number','required'=>true],
  'modal_price'=>['label'=>'Modal price','type'=>'number','required'=>true],
  'data_type'=>['label'=>'Data type','type'=>'select','required'=>true,'default'=>'sample','options'=>['sample'=>'Sample (demo data)','verified'=>'Verified (from official source)'],'help'=>'Choose Verified only when copied from an official source such as AGMARKNET.'],
  'source_note'=>['label'=>'Source note','help'=>'e.g. AGMARKNET, Mandya, 10 Dec 2026'],
 ],
 'list'=>['id','crop_id','market_name','modal_price','price_date','data_type']]);
