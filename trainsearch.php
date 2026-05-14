<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Search</title>
</head>
<body>
     <form method="post" action="">
        <h1>Train Search</h1>
        <label for="train">Train Name : </label>
        <input type="text" name="train" id="train">
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <?php
    include("db.php");
    if(isset($_POST['submit'])){
        $train_name=$_POST['train'];
        $result=$train->aggregate([
            [
                '$match'=>[
                    'train_name'=>$train_name
                ]
            ],
            [
                '$project'=>[
                    '_id'=>0,
                    'train_id'=>1,
                    'train_name'=>1,
                    'train_no'=>1
                ]
            ]
        ]);
        $data=iterator_to_array($result);
        if(count($data)>0){
            $train_id=$data[0]['train_id'];
            $result2=$station->aggregate([
                [
                    '$match'=>[
                        'train_id'=>$train_id
                    ]
                ]
            ]);
            echo "<br><br><b>Train No : </b>{$data[0]['train_no']} <br><b>Train Name :</b> {$data[0]['train_name']} <br>";
            $data2=iterator_to_array($result2);
            echo "<b>Source Station : </b>{$data2[0]['station_name']}  <br> <b>Destination Station :</b> {$data2[count($data2)-1]['station_name']} <br><br>";
            echo "<hr>";
        }
    }
    
    
    ?>
    
</body>
</html>