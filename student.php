<!DOCTYPE html>
<html>
<head>
    <title>Student Information</title>
</head>
<body>

    <h1>Student Information</h1>

    <?php

    // Creating a class
    class employee1

    {
        public $department;
        public $college="sec";
        function show(){
            echo $this->college;
        }
    }
   $a1=new employee1();
   echo $a1->show();
   ?>
   </body>
   </html>