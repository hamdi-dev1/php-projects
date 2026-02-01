<?php
// connect file
include "connect.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insert Student Data</title>

    <style>
        body {
            background: #f2f5ff; 
            font-family: Arial;
        }

        .container{
            width: 450px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #333;
        }

        label{
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button{
            width: 100%;
            padding: 12px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover{
            background: #4338ca;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Insert Data to Database</h2>

    <form action="insert.php" method="POST">
        
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Fasal</label>
        <input type="text" name="fasal" required>

        <label>Semester</label>
        <input type="text" name="semester" required>

        <label>Fee</label>
        <input type="number" step="0.01" name="fee" required>

        <button type="submit">Insert</button>
    </form>
</div>

</body>
</html>
