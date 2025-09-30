<?php
// connect to the database
require_once('init_admin.php');
$sql = "SELECT * FROM woo_files";
     foreach($PDO->query($sql) as $row)
     {
		 
	 }
// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file
    $filename = $_FILES['myfile']['name'];

    // destination of the file on the server
    $destination = 'uploads/' . $filename;

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);

    // the physical file on a temporary uploads directory on the server
    echo "<br />FILE=".$file = $_FILES['myfile']['tmp_name'];
    echo "<br />SIZE=".$size = $_FILES['myfile']['size'];

    if (!in_array($extension, ['csv'])) 
	{
        echo "You file extension must be .csv";
    } 
	elseif ($_FILES['myfile']['size'] > 1000000) 
	{ // file shouldn't be larger than 1Megabyte
        echo "File too large!";
    } 
	else 
	{
        // move the uploaded (temporary) file to the specified destination
        if (move_uploaded_file($file, $destination)) 
		{
            $sql = "INSERT INTO files (name, size, downloads) VALUES ('$filename', $size, 0)";
                      $PDO->exec($sql);
                      $PDO->commit();
                echo "File uploaded successfully";
            }
        } 
		else 

    }
