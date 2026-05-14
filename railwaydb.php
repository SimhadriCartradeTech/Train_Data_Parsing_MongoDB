<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Wale</title>
</head>
<body>
    <h4>Please wait records are inserting ....</h4><br>
    
</body>
</html>

<?php
include("db.php");

$check=$station->countDocuments();

if($check>0){
    echo "Documents are alrady existed ! ";
    return;
}

$file=fopen("trains.csv","r");
fgetcsv($file);

$trainMap=[];
$autoinc=1;
$count =0;
$trainBatch=[];
$stationBatch=[];
$batchSize = 1000;

while(($data = fgetcsv($file)) !== FALSE){
    $train_no = $data[0];
    $train_name = $data[1];
    $stop_no = $data[2];
    $station_code = $data[3];
    $station_name = $data[4];
    $arrival = $data[5];
    $departure = $data[6];
    $distance = $data[7];

    if(!isset($trainMap[$train_no])){
        $trainMap[$train_no]=$autoinc;
        $trainBatch[]=[
            'train_id'=> $autoinc,
            'train_no'=>$train_no,
            'train_name'=>$train_name
        ];
        $autoinc++;
    }
    $train_id=$trainMap[$train_no];

    $stationBatch[]=[
        'train_id' => $train_id,
        'station_code' => $station_code,
        'station_name' => $station_name,
        'arrival_time' => $arrival,
        'departure_time' => $departure,
        'distance' => $distance,
        'stop_no' => $stop_no
    ];
     if(count($trainBatch) >= $batchSize){
        $train->insertMany($trainBatch);
        $trainBatch = [];
    }

    if(count($stationBatch) >= $batchSize){
        $station->insertMany($stationBatch);
        $stationBatch = [];
        $count+=$batchSize;
    }

}

if(!empty($trainBatch)){
    $train->insertMany($trainBatch);

}
if(!empty($stationBatch)){
    $station->insertMany($stationBatch);
    $count+=count($stationBatch);
}
fclose($file);
echo "Done Inserted Successfully <b> With count = $count</b>";

?>