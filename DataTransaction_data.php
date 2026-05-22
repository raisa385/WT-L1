<?php
header("Content-Type: application/json");//doesnt consider it text, only as json
$data=["NAME"=>"Raisa", "ID"=>"23-53251-3","DEPARTMENT"=>"CSE","CGPA"=>"3.97"];
echo json_encode($data); //formats $data into json format
?> 