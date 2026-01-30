<?php
require "db.php";

if (isset($_POST['submit'])) {
    $cat_name = mysqli_real_escape_string($con, $_POST['name']);
    $parent_val = $_POST['parent_id'];
    $parent_id = ($parent_val == "0") ? 0 : base64_decode($parent_val);

    if (!empty($cat_name)) {
        $insert_query = "INSERT INTO category (name, parent_id) VALUES ('$cat_name', '$parent_id')";
        if (mysqli_query($con, $insert_query)) {
            echo "<script>alert('Category added successfully!'); window.location.href=window.location.href;</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "<script>alert('Please enter a category name');</script>";
    }
}

$categories = [];
$cat_res = mysqli_query($con, "SELECT id, name, parent_id FROM category"); 
if ($cat_res) {
    while ($row = mysqli_fetch_assoc($cat_res)) {
        $categories[base64_encode($row['id'])] = ["name" => $row['name'], "parent_id" => $row['parent_id']];
    }
} 

function make_tree($categories, $parentId = 0) {
    $tree = [];

    foreach ($categories as $cat_key => $category) {
        if ($category['parent_id'] == $parentId) {
            $children = make_tree($categories, base64_decode($cat_key));
            if ($children) {
                $category['children'] = $children;
            }
            $tree[] = $category;
        }
    }

    return $tree;
}

function show_category($categories) {
    echo "<ul>";
    foreach ($categories as $category) {
        echo "<li>";
        echo $category['name'];

        if (!empty($category['children'])) {
            show_category($category['children']);
        }

        echo "</li>";
    }
    echo "</ul>";
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Category Tree</title>
    </head>
    <body>
        <div class="category-tree">
            <h3>Category Hierarchy</h3>
            <?php show_category(make_tree($categories)); ?>
        </div>
        <hr>
        <form action="" method="POST">
            <select name="parent_id">
                <option value="0">Select Category (Root)</option>
                <?php 
                foreach ($categories as $cat_key => $cat) {
                    echo "<option value='$cat_key'>".$cat['name']."</option>";
                }
                ?>
            </select>
            Category Name: <input name="name" type="text" required /> 
            <input name="submit" type="submit" value="Submit" />
        </form>
    </body>
</html>