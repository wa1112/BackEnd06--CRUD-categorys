<?php
// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$productname = $price = $category = "";
$productname_err = $price_err = $category_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate product name
    $input_productname = trim($_POST["productname"]);
    if (empty($input_productname)) {
        $productname_err = "Please enter a product name.";
    } else {
        $productname = $input_productname;
    }

    // Validate price
    $input_price = trim($_POST["price"]);
    if (empty($input_price)) {
        $price_err = "Please enter a price.";
    } elseif (!is_numeric($input_price) || $input_price <= 0) {
        $price_err = "Please enter a valid positive price.";
    } else {
        $price = $input_price;
    }

    // Validate category
    $input_category = trim($_POST["category"]);
    if (empty($input_category)) {
        $category_err = "Please select a category.";
    } else {
        $category = $input_category;
    }

    // Check input errors before inserting in database
    if (empty($productname_err) && empty($price_err) && empty($category_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO products (productname, price, category) VALUES (?, ?, ?)";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "sss", $param_productname, $param_price, $param_category);

            // Set parameters
            $param_productname = $productname;
            $param_price = $price;
            $param_category = $category;

            // Attempt to execute
            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
        }

        // Close statement
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper {
            width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5">สร้างบันทึก</h2>
                    <p>กรุณากรอกแบบฟอร์มนี้และส่งเพื่อเพิ่มบันทึกผลิตภัณฑ์ลงในฐานข้อมูล</p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        
                        <div class="form-group">
                            <label>ชื่อสินค้า</label>
                            <input type="text" name="productname" class="form-control <?php echo (!empty($productname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($productname); ?>" placeholder="ป้อนชื่อผลิตภัณฑ์">
                            <!-- Error message hidden as requested -->
                        </div>

                        <div class="form-group">
                            <label>ราคา (THB)</label>
                            <input type="text" name="price" class="form-control <?php echo (!empty($price_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($price); ?>" placeholder="ใส่ราคา">
                            <!-- Error message hidden as requested -->
                        </div>

                        <div class="form-group">
                            <label>หมวดหมู่</label>
                            <select name="category" class="form-control <?php echo (!empty($category_err)) ? 'is-invalid' : ''; ?>">
                                <option value="">-- Select category --</option>
                                <option value="food" <?php echo ($category == "food") ? "selected" : ""; ?>>Food</option>
                                <option value="drink" <?php echo ($category == "drink") ? "selected" : ""; ?>>Drink</option>
                                <option value="dessert" <?php echo ($category == "dessert") ? "selected" : ""; ?>>Dessert</option>
                            </select>
                            <!-- Error message hidden as requested -->
                        </div>

                        <input type="submit" class="btn btn-primary" value="Submit">
                        <a href="product.php" class="btn btn-secondary ml-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
