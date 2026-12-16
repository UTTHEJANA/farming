<?php
require_once __DIR__ . '/../includes/crud.php';
crud_page(['table'=>'weather_records','title'=>'Manage Weather Records','singular'=>'Weather record',
 'fields'=>[
  'location'=>['label'=>'Location','required'=>true,'max'=>100],
  'record_date'=>['label'=>'Date','type'=>'date','required'=>true,'default'=>date('Y-m-d')],
  'temperature'=>['label'=>'Temperature (C)','type'=>'number','required'=>true],
  'humidity'=>['label'=>'Humidity (%)','type'=>'number','required'=>true],
  'rainfall'=>['label'=>'Rainfall (mm)','type'=>'number','required'=>true,'default'=>'0'],
  'wind_speed'=>['label'=>'Wind speed (km/h)','type'=>'number','required'=>true,'default'=>'0'],
  'conditions'=>['label'=>'Conditions','required'=>true,'max'=>100],
  'forecast'=>['label'=>'Forecast text'],
  'data_type'=>['label'=>'Data type','type'=>'select','required'=>true,'default'=>'sample','options'=>['sample'=>'Sample','verified'=>'Verified']],
 ],
 'list'=>['id','location','record_date','temperature','conditions','data_type']]);
