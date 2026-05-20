<?php
    if (isset($_GET['category'])) {
        $category_num = $_GET['category'];
    }
    else {
        echo 'The "category" parameter is missing!<br>';
        echo 'We are done here, sorry.';
        exit(0);
    }

    //I only have 8 categories in my database,
    // so only accept a number between 1 and 8"
    $category_num = filter_var($category_num, FILTER_VALIDATE_INT,
    array("options" => array("min_range" => 1, "max" => 8)));

    if (!$category_num) {
        echo 'Yo, the "category" value must be an integer from 1 to 8!<br>';
        echo 'Please try again.';
        exit(0);
    }
    
    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        echo 'Conection Failed!
        Error #' . mysqli_connect_error() . ':
        '. mysqli_connect_error();
    }

    mysqli_set_charset($connection, 'utf8');


    //create a SELECT query
    $sql = "SELECT products.product_name, products.unit_price, 
                   products.units_in_stock,
                   categories.category_name
                   FROM products
                   INNER JOIN categories
                   ON products.category_id = categories.category_id
                   WHERE products.category_id = $category_num";

    //run the query
    $result = mysqli_query($connection, $sql);
    if (!$result) {
        echo 'Query Failed!
             Error: ' . mysqli_error($connection);
             exit(0);
    }

    //get the query rows as an associative array
   $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    //Since the query returns multiple rows (one per product),
    //$rows is a 2D array. But because the WHERE clause filters
    //by a single category (category=1 from the url
    // www.examples.com/example04.php?category=1), 
    // every row shares the same category_name.
    //So instead of looping through all rows 
    //just to get the category name, we simply grab it once from the 
    //first row for easy reuse
   $category = $rows[0]['category_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Products - <?php echo $category; ?></title>
    <style>
        .align-left {
            text-align: left;
        }

        .align-right {
            text-align: right;
            width: 75px;
        }
    </style>
</head>
<body>
    
    <h2><?php echo $category; ?></h2>
    <table>
    <tr>
    <th class="align-left">Product</th>
    <th class="align-right">Price</th>
    <th class="align-right">In Stock</th>
    </tr>
<?php
    foreach($rows as $row) {
?>
    <tr>
    <td><?php echo $row['product_name']; ?></td>
    <td class="align-right"><?php echo $row['unit_price']; ?></td>
    <td class="align-right"><?php echo $row['units_in_stock']; ?></td>
    </tr>

<?php
    }
?>
    </table>

<?php
$sql = mysqli_close($connection);
?>

</body>
<html>







                    
