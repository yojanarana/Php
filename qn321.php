<?php
//check form submission event
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $err = [];
    //check empty data for name field
    if (isset($_POST['title']) && !empty($_POST['title'])
     && trim($_POST['title'])){
        $title = $_POST['title'];
    } else  {
        $err['title'] =   "Enter your title";
    }
    
    if (isset($_POST['publisher']) && !empty($_POST['publisher']) 
    && trim($_POST['publisher'])){
        $publisher =  $_POST['publisher'];
    } else  {
        $err['publisher'] = "Enter  publisher";
    }
 if (isset($_POST['author']) && !empty($_POST['author']) 
    && trim($_POST['author'])){
        $author =  $_POST['author'];
    } else  {
        $err['author'] = "Enter author";
    }

    if (isset($_POST['edition']) && !empty($_POST['edition']) 
    && trim($_POST['edition'])){
        $edition =  $_POST['edition'];
    } else  {
        $err['edition'] = "Choose edition";
    }

    if (isset($_POST['no_of_page']) && !empty($_POST['no_of_page']) 
    && trim($_POST['no_of_page'])){
        $no_of_page =  $_POST['no_of_page'];
    } else  {
        $err['no_of_page'] = "enter no_of_page";
    }

   if (isset($_POST['price']) && !empty($_POST['price']) && is_numeric($_POST['price'])) {
    $price = $_POST['price'];
} else {
    $err['price'] = "Enter a valid numeric price";
}
      if (isset($_POST['publish_date']) && !empty($_POST['publish_date']) && trim($_POST['publish_date'])){
        $publish_date =  $_POST['publish_date'];
    } else  {
        $err['publish_date'] = "Choose  publish_date";
    }
    if (isset($_POST['isbn']) && !empty($_POST['isbn']) && trim($_POST['isbn'])){
        $isbn =  $_POST['isbn'];
    } else  {
        $err['isbn'] = "enter isbn";
    }

    if (count($err) == 0) {
       //process your data
      // $connect = new mysqli(host,db usertitle,db password,dbtitle);
      try {
        //database connection
        $connect = new mysqli('localhost','root','','project');
        //integrate user entered data into sql query
       $sql = "INSERT INTO book (title, publisher, author, edition, no_of_page, price, publish_date, isbn) 
VALUES ('$title', '$publisher', '$author', '$edition', $no_of_page, $price, '$publish_date', '$isbn')";
        //execute query
        $connect->query($sql);
        //check insert state
        if ($connect->affected_rows == 1 && $connect->insert_id > 0 ) {
            echo 'bookDetails Added Successfully';
        }
      } catch (Exception $ex) {
        die('Error' . $ex->getMessage());
      }
       
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta title="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add bookDetails</title>
</head>
<body>
    <h1>Add bookDetails</h1>
    <form action="" method="post">
        <label for="title">Title</label>
        <input type="text" name="title" value="<?php echo isset($title)?$title:'' ?>">
        <?php echo isset($err['title'])?$err['title']:'' ?>
        <br />
        <label for="publisher">publisher</label>
        <input type="text" name="publisher" value="<?php echo isset($publisher)?$publisher:'' ?>">
        <?php echo isset($err['publisher'])?$err['publisher']:'' ?>
        <br />

        <label for="author">author</label>
        <input type="text" name="author" value="<?php echo isset($author)?$author:'' ?>">
        <?php echo isset($err['author'])?$err['author']:'' ?>
        <br />

        <label for="edition">Edition</label>
        <input type="text" name="edition" value="<?php echo isset($edition)?$edition:'' ?>">
        <?php echo isset($err['edition'])?$err['edition']:'' ?>
        <br />
        <label for="no_of_page">no_of_page</label>
        <input type="number" name="no_of_page" 
        value="<?php echo isset($no_of_page)?$no_of_page:'' ?>">
        <?php echo isset($err['no_of_page'])?$err['no_of_page']:'' ?>
        <br />
        <label for="price">price</label>
        <input type="number" name="price" value="<?php echo isset($price)?$price:'' ?>">
        <?php echo isset($err['price'])?$err['price']:'' ?>
        <br />
        <label for="publish_date">publish_date</label>
        <input type="date" name="publish_date" value="<?php echo isset($publish_date)?$publish_date:'' ?>">
        <?php echo isset($err['publish_date'])?$err['publish_date']:'' ?>
        <br />
        <label for="isbn">ISBN</label>
        <input type="text" name="isbn" value="<?php echo isset($isbn)?$isbn:'' ?>">
        <?php echo isset($err['isbn'])?$err['isbn']:'' ?>
        <br />

         <br />
        <input type="submit" name="register" value="Register">
    </form>
</body>
</html>