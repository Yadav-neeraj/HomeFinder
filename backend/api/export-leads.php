<?php

require_once "../config/database.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=leads.xls");

echo "ID\tName\tPhone\tEmail\tProperty\tSource\tDate\n";

$res = mysqli_query($conn,"SELECT * FROM leads ORDER BY id DESC");

while($row = mysqli_fetch_assoc($res)){

echo $row['id']."\t";
echo $row['name']."\t";
echo $row['phone']."\t";
echo $row['email']."\t";
echo $row['property']."\t";
echo $row['source']."\t";
echo $row['created_at']."\n";

}