<?php include'connection/connection.php' ?>
<?php session_start(); 

        $_SESSION = array();

        if(isset($_COOKIES[session_name()])){
            setcookie(session_name(),'',TIME()-86400,'/');
        }

        session_destroy();

        header('Location: index.php?logout=yes');
?>

<?php mysqli_close($connection) ?>