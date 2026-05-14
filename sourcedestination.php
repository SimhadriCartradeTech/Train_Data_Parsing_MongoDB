<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Source Destination</title>
</head>
<body>
    <form method="post" action="">
        <h1>Welcome to TrainWale</h1>
        <label for="from">From : </label>
        <input type="text" name="from" id="from">
        <label for="to">To : </label>
        <input type="text" name="to" id="to">
        <br><br>
        <input type="submit" name="search" id="search" value="Search">
        <br><br><br>
    </form>
    <a href="trainsearch.php">Train Search</a><br><br>

    <?php
    include("db.php");
    if(isset($_POST['search'])){
        $from=$_POST['from'];
        $to =$_POST['to'];

        $result= $train->aggregate([
            [
                '$lookup'=>[
                    'from'=>'station',
                    'localField'=>'train_id',
                    'foreignField'=>'train_id',
                    'as'=>'source_station'
                ]
            ],
            [
                '$lookup'=>[
                    'from'=>'station',
                    'localField'=>'train_id',
                    'foreignField'=>'train_id',
                    'as'=>'destination_station'
                ]
            ],
            [
                '$unwind'=>'$source_station'
            ],
            [
                '$unwind'=>'$destination_station'
            ],
            [
                '$match'=>[
                    'source_station.station_name'=>[
                        '$regex'=>"^".$from,
                        '$options'=>'i'
                    ],
                    'destination_station.station_name'=>[
                        '$regex'=>"^".$to,
                        '$options'=>'i'
                    ],
                    '$expr'=>[
                        '$lt'=>[
                            '$source_station.stop_no',
                            '$destination_station.stop_no'

                        ]
                    ]

                ]
            ],
            [
                '$project'=>[
                    '_id'=>0,
                    'train_no'=>1,
                    'train_name'=>1
                ]
            ]
        ]);
        $data=iterator_to_array($result);

        if(count($data)>0){
            foreach($data as $res){
                echo "Train No : {$res['train_no']}      Train Name : {$res['train_name']} <br><br>";
            }
        }
        else{
            echo "No Specific Trains Available ";
        }
        
    }
    
    ?>
</body>
</html>