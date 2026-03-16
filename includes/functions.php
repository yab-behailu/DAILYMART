<?php

/**
 * Created by PhpStorm.
 * User: mel
 * Date: 4/22/2016
 * Time: 7:03 AM
 */

function redirect_to($new_location)
{
    header("Location: " . $new_location);
    exit;
}

function mysql_prep($string)
{
    global $connection;

    $escaped_string = mysqli_real_escape_string($connection, $string);

    return $escaped_string;
}

function confirm_query($result_set)
{
    if (!$result_set) {
        $_SESSION["art_error"] = ("Database query failed.");
        die(print_r(sqlsrv_errors(), true));
    }
}

function form_errors($errors = array())
{
    $output = "";
    if (!empty($errors)) {
        $output .= "<div class = \"error\">";
        $output .= "Please fix the following errors:";
        $output .= "<ul>";
        foreach ($errors as $key => $error) {
            $output .= "<li>";
            $output .= htmlentities($error);
            $output .= "</li>";
        }
        $output .= "</ul>";
        $output .= "</div>";
    }

    return $output;
}

// function sqlsrv_escape($str)
// {
//     if (get_magic_quotes_gpc()) {
//         $str = stripslashes(trim($str));
//     }
//     return trim(str_replace("'", "''", $str));
// }

// MY CODE TO FIX SQLSRV_ESCAPE ISSUE
function sqlsrv_escape($str) {
    return str_replace("'", "''", $str);
}

//Find View
function find_all_view_category()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_item_catagory] order by catagory_description;";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_Category_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_item_catagory] ";
    $query .= "WHERE code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_view_product_group()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_product_group] order by group_description;";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_product_group_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_product_group] ";
    $query .= "WHERE code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_view_brand()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_brand] order by brand_description;";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_brand_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_brand] ";
    $query .= "WHERE code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_view_item()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_item] order by item_description_english;";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_item_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_item] ";
    $query .= "WHERE item_code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_view_price()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_sales_price];";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_price_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_sales_price] ";
    $query .= "WHERE price_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_view_discount()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_price_discount];";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_view_discount_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[view_price_discount] ";
    $query .= "WHERE discount_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}


//find all
function find_all_admins()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[user] order by role_id;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $admin_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($admin_set);

    return $admin_set;
}

function find_all_customers()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[customer];";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $admin_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($admin_set);

    return $admin_set;
}

function find_all_customers_desc()
{
    global $connection;

    $query = "SELECT [id] ,[first_name] ,[middle_name] ,[last_name] ,[mobile_number] ,[user_name] ,[email] ,[country] ,[city] ";
    $query .= ",[password] ,[role] ,[status] ,[message] ,[tin_number] ,[bill_to_name] ,[gender] ,[date_of_birth] ,[role_level] ";
    $query .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $query .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $query .= "FROM [DailyMart].[dbo].[customer] order by id DESC";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $admin_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($admin_set);

    return $admin_set;
}

function find_all_Category()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_Category_no_image()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] where image != null or image != '' order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_product_group()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] order by title_en;";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_product_group_order_by_cat()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] order by category_id;";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_brand()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] order by title_en;";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_item()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] order by title_en;";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_price()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[price];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_discount()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[price_discount];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_slider()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[slider];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_home_slider()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[slider] where created_for = 'Home Page';";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_category_slider($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[slider] where created_for = '{$id}';";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_top_item()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[top_item];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_top_six_item()
{
    global $connection;

    $query = "SELECT TOP 6 * ";
    $query .= "FROM [dbo].[top_item];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_notification()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[notification];";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_order()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[order] order by date_time DESC";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }

    return $result_set;
}

function find_all_cart()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[cart] order by date_time";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_all_location()
{
    global $connection;

    $query = "SELECT location ,location_desc ";
    $query .= "FROM [dbo].[inventory_by_location] group by location, location_desc";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

//find by id
function find_all_admin_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[user] WHERE  id = '{$id}'";
    $admin_set = sqlsrv_query($connection, $query);
    confirm_query($admin_set);

    if ($admin_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($admin_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_all_customer_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[customer] WHERE  id = '{$id}'";
    $admin_set = sqlsrv_query($connection, $query);
    confirm_query($admin_set);

    if ($admin_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($admin_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_category_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_category_by_cat_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] WHERE category_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_product_group_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_product_group_by_pro_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] WHERE product_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_brand_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_brand_by_brand_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] WHERE brand_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_item_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_item_by_item_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE item_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_price_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[price] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_price_by_price_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[price] WHERE price_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_discount_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[discount] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_discount_by_discount_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[discount] WHERE discount_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_slider_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[slider] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_notification_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[notification] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_order_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[order] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_cart_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[cart] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

//find user
function find_all_user_by_email($email)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[user] WHERE  email = '{$email}'";
    $user_set = sqlsrv_query($connection, $query);
//    confirm_query($user_set);

    if ($user_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($user_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_admin_by_username($username)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[user] WHERE email = '{$username}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_customer_by_mobile($mobile)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[user] WHERE mobile_number = '{$mobile}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_price_by_item_id($id)
{
    global $connection;

    $year = date("Y");
    $month = date("m");
    $day = date("d");

    $date = $year . "-" . $month . "-" . $day;
    // $date = '1753-01-01';

    $query = "SELECT * ";
    // $query .= "FROM [dbo].[price] WHERE item_id = '{$id}' and [start_date] <='{$date}' and [end_date]>='{$date}';";
    $query .= "FROM [dbo].[price] WHERE item_id =  '{$id}' and [start_date] <='{$date}' and [end_date]>='{$date}' and [customer_no] like 'SCO%';";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_discount_by_item_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[price_discount] WHERE item_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_product_group_by_category_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] WHERE category_id = '{$id}'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_brand_by_product_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] WHERE product_id = '{$id}'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_item_by_brand_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE brand_id = '{$id}'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_item_by_product_group_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE product_id = '{$id}' order by brand_id, title_en";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($result_set);

    return $result_set;
}

function find_all_notification_by_mobile($mobile)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[notification] ";
    $query .= "where rtrim(mobile_number) = '{$mobile}';";
    $result_set = sqlsrv_query($connection, $query);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }


}

function find_all_notification_by_mobile_status($mobile)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[notification] ";
    $query .= "where mobile_number = '{$mobile}' and status = 0;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }


}

function find_all_product_group_by_item($item)
{
    global $connection;

    $query = "SELECT product_id ";
    $query .= "FROM [dbo].[item] where title_en like '%{$item}%' group by product_id order by product_id;";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_pcard_sales_by_id($id)
{
    global $connection;

    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Sales] WHERE id = '{$id}';";

    $result_set = sqlsrv_query($connection, $sql);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_pcard_sales_by_qrcode($qrcode)
{
    global $connection;

    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Sales] WHERE pCard_qrcode = '{$qrcode}';";

    $result_set = sqlsrv_query($connection, $sql);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_item_by_product_group_id_search($id, $key)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE title_en like '%{$key}%' and  product_id = '{$id}' order by title_en";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($result_set);

    return $result_set;
}

function check_user($email)
{
    global $connection;

    $email = sqlsrv_escape(trim($email));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[user] ";
    $query .= "WHERE LOWER([email]) = LOWER('{$email}');";
    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($row = sqlsrv_fetch_array($user_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }

}

function check_account($mobile)
{
    global $connection;

    $mobile = sqlsrv_escape(trim($mobile));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[customer] ";
    $query .= "WHERE LOWER([mobile_number]) = LOWER('{$mobile}');";
    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($row = sqlsrv_fetch_array($user_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }

}

function check_item_in_cart($item, $u_id)
{
    global $connection;

    $item = sqlsrv_escape(trim($item));
    $u_id = sqlsrv_escape(trim($u_id));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[cart] ";
    $query .= "WHERE item ='{$item}' and customer_id = '{$u_id}';";

    $result_set = sqlsrv_query($connection, $query);

    confirm_query($result_set);

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }

}

function check_inventory_balance($item, $location, $quantity)
{
    global $connection;

    $item = sqlsrv_escape(trim($item));
    $location = sqlsrv_escape(trim($location));
    $quantity = sqlsrv_escape(trim($quantity));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[inventory_by_location] ";
    $query .= "WHERE item_no ='{$item}' and rtrim(location) = rtrim('{$location}') and convert(decimal,quantity) >= convert(decimal,{$quantity});";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
//        $_SESSION["art_error"] = $query;
        return $result_set;
    }

}

function check_inventory_balance2($item, $location, $quantity)
{
    global $connection;

    $item = sqlsrv_escape(trim($item));
    $location = sqlsrv_escape(trim($location));
    $quantity = sqlsrv_escape(trim($quantity));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[inventory_by_location] ";
    $query .= "WHERE item_no ='{$item}' and rtrim(location) = rtrim('{$location}') and convert(decimal,quantity) >= convert(decimal,{$quantity});";
//     $params = array();
//     $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
//     $result_set = sqlsrv_query($connection, $query, $params, $options);

//     confirm_query($result_set);

//     if ($result_set === false) {
//         return null;
//     } else {
// //        $_SESSION["art_error"] = $query;
//         return $result_set;
//     }
    return $query;

}

function check_customer_by_mobile_and_otp($mobile, $otp)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[customer] WHERE mobile_number = '{$mobile}' and message = '{$otp}';";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}

function find_all_cart_by_customer($id)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[cart] ";
    $query .= "where customer_id = '{$id}' ";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }
}


function find_total_carts_by_customer($id)
{
    global $connection;

    // $query = "SELECT COUNT(CAST(qty as decimal(18,2))) as qty, SUM(CAST(total_price as decimal(18,2))) as total FROM [dbo].[cart] ";
    // $query = "SELECT COUNT(qty) as qty, SUM(CAST(total_price as decimal(18,2))) as total FROM [dbo].[cart] ";
    $query = "SELECT COUNT(qty) as qty, SUM(CAST(total_price as float)) as total FROM [dbo].[cart] ";
    $query .= "where customer_id = '{$id}' group by customer_id;";
    $result_set = sqlsrv_query($connection, $query);

    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_cart_by_customer_group($id, $item)
{
    global $connection;

    $query = "SELECT sum(CAST(qty as decimal(18,2))) as qty FROM [dbo].[cart] ";
    $query .= "where customer_id = '{$id}' and item = '{$item}' group by item ;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row["qty"];
    } else {
        return null;
    }


}

function find_all_order_by_customer($id)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[order] ";
    $query .= "where customer_id = '{$id}';";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }
}

function find_all_order_by_customer_date($id, $year, $month, $day, $hour, $minute)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[order] ";
    $query .= "where customer_id = '{$id}' and datepart(year, [date_time]) = '{$year}' and datepart(month, [date_time]) = '{$month}'
              and datepart(day, [date_time]) = '{$day}' and datepart(hour, [date_time]) = '{$hour}' and datepart(minute, [date_time]) = '{$minute}' ;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }
}

function find_group_order_by_customer_date($id)
{
    global $connection;

    $query = "SELECT DATEPART(year, [date_time]) as year, DATEPART(month, [date_time]) as month, DATEPART(day, [date_time]) as day, DATEPART(hour, [date_time]) as hour, DATEPART(minute, [date_time]) as minute,COUNT(*) AS Totals ";
    $query .= "FROM [dbo].[order] where customer_id = '{$id}' and DATEPART(year, [date_time]) != '' ";
    $query .= "GROUP BY DATEPART(year, [date_time]), DATEPART(month, [date_time]) , DATEPART(day, [date_time]) , DATEPART(hour,
              [date_time]) , DATEPART(minute, [date_time]) ";
    $query .= "order by DATEPART(year, [date_time]) desc, DATEPART(month, [date_time]) desc, DATEPART(day, [date_time]) desc,
               DATEPART(hour, [date_time]) desc, DATEPART(minute, [date_time]) desc;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }


}

function find_order_by_order_id($id)
{
    global $connection;

    $query = "SELECT DATEPART(year, [date_time]) as year, DATEPART(month, [date_time]) as month, DATEPART(day, [date_time]) as day, COUNT(*) AS total,
  SUM(CONVERT(DECIMAL(18,2),replace(total_price, ',', ''))) as total_price, order_id,location ,delivery_method, status ";
    $query .= "FROM [dbo].[order] where customer_id = '{$id}' and DATEPART(year, [date_time]) != '' ";
    $query .= "GROUP BY DATEPART(year, [date_time]), DATEPART(month, [date_time]) , DATEPART(day, [date_time]), order_id,location,delivery_method, status ";
    $query .= "order by order_id desc, DATEPART(year, [date_time]) desc, DATEPART(month, [date_time]) desc, DATEPART(day, [date_time]) desc;";
    $params = array();

    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }


}

function find_my_group_order_by_order_id($id)
{
    global $connection;

    $query = "SELECT DATEPART(year, [date_time]) as year, DATEPART(month, [date_time]) as month, DATEPART(day, [date_time]) as day, COUNT(*) AS total,
  SUM(CONVERT(DECIMAL(18,2),replace(total_price, ',', ''))) as total_price, order_id, name,mobile_no,delivery_method,payment_method,land_mark,time_range,
  delivery_date,tin_number,location ";
    $query .= "FROM [dbo].[order] where order_id = '{$id}' and DATEPART(year, [date_time]) != '' ";
    $query .= "GROUP BY DATEPART(year, [date_time]), DATEPART(month, [date_time]) , DATEPART(day, [date_time]), order_id , name,mobile_no,delivery_method,
    payment_method,land_mark,time_range, delivery_date,tin_number,location ";
    $query .= "order by order_id desc, DATEPART(year, [date_time]) desc, DATEPART(month, [date_time]) desc, DATEPART(day, [date_time]) desc;";
    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($row = sqlsrv_fetch_array($user_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }

}

function find_my_order_by_order_id($id)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[order] ";
    $query .= "where order_id = '{$id}';";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }
}

//create
function create_user($fname, $lname, $name, $email, $pass, $role, $shop) //added shop
{
    global $connection;

    $fname = sqlsrv_escape($fname);
    $lname = sqlsrv_escape($lname);
    $name = sqlsrv_escape($name);
    $email = sqlsrv_escape($email);
    $pass = sqlsrv_escape($pass);
    $role = sqlsrv_escape($role);
    $shop = sqlsrv_escape($shop);

    $query = "INSERT INTO [dbo].[user]([first_name] ,[last_name] ,[user_name] ,[email] ,[password] ,[role_id] ,[shop_location])";
    $query .= " VALUES('{$fname}','{$lname}',N'{$name}','{$email}' ,'{$pass}','{$role}','{$shop}');";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success
        $_SESSION["art_message"] = "User Created.";
        redirect_to('users.php');
    } else {
        // Failure
        $_SESSION["art_error"] = "User creation failed.";
    }
}

function create_customer($fname, $mname, $gender, $mobile, $message, $name, $email, $pass, $role)
{
    global $connection;

    $fname = sqlsrv_escape($fname);
    $mname = sqlsrv_escape($mname);
    $gender = sqlsrv_escape($gender);
    $mobile = sqlsrv_escape($mobile);
    $message = sqlsrv_escape($message);
    $name = sqlsrv_escape($name);
    $email = sqlsrv_escape($email);
    // $date_of_birth = sqlsrv_escape($date_of_birth);
    // $country = sqlsrv_escape($country);
    // $city = sqlsrv_escape($city);
    $pass = sqlsrv_escape($pass);
    $role = sqlsrv_escape($role);

    $query = "INSERT INTO [dbo].[customer]([first_name] ,[middle_name] ,";
    $query .= "[mobile_number] ,[message] ,[user_name] ,[email] ,[gender] ,[password] ,[role])";
    $query .= " VALUES('{$fname}','{$mname}','{$mobile}',{$message},N'{$name}','{$email}',";
    $query .= "'{$gender}','{$pass}','customer');";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success

        return true;
    } else {
        // Failure
        return false;
    }

}

function create_category($cat, $logo, $user)
{
    global $connection;

    $cats = find_view_Category_by_id(sqlsrv_escape($cat));
    $cat = $cats["code"];
    $title_en = $cats["catagory_description"];
    $title_am = $cats["amharic_name"];
    $logo = sqlsrv_escape($logo);
    $user = sqlsrv_escape($user);
    $year = date("Y");
    $month = date("m");
    $day = date("d");

    $date = $year . "-" . $month . "-" . $day;

    $query = "INSERT INTO [DailyMart].[dbo].[category] ([category_id] ,[title_en] ,[title_am] ,[image]  ,[created_by] ,[created_at]) ";
    $query .= "VALUES({$cat},N'{$title_en}',N'{$title_am}',N'{$logo}',{$user},N'{$date}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Category 1 Created.";
        redirect_to("categories.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Category 1 creation failed.";
    }
}

function create_product_group($pro, $logo, $user)
{
    global $connection;

    $pros = find_view_product_group_by_id(sqlsrv_escape($pro));
    $cat = find_category_by_cat_id($pros["item_catagory_code"])["id"];
    $pro = $pros["code"];
    $title_en = $pros["group_description"];
    $title_am = $pros["amharic_name"];
    $logo = sqlsrv_escape($logo);
    $user = sqlsrv_escape($user);
    $year = date("Y");
    $month = date("m");
    $day = date("d");


    $date = $year . "-" . $month . "-" . $day;

    $query = "INSERT INTO [dbo].[product_group] ([product_Id] ,[category_id] ,[title_en] ,[title_am] ,[image] ,[created_by] ,[created_at]) ";
    $query .= "VALUES({$pro},{$cat},N'{$title_en}',N'{$title_am}',N'{$logo}',{$user},N'{$date}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Category 2 Created.";
        redirect_to("productGroup.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Category 2 creation failed.";
    }
}

function create_brand($brand, $logo, $user)
{
    global $connection;

    $brands = find_view_brand_by_id(sqlsrv_escape($brand));
    $pro = find_product_group_by_pro_id($brands["product_group_code"])["id"];
    $brand = $brands["code"];
    $title_en = $brands["brand_description"];
    $title_am = $brands["amharic_name"];
    $logo = sqlsrv_escape($logo);
    $user = sqlsrv_escape($user);
    $year = date("Y");
    $month = date("m");
    $day = date("d");

    $date = $year . "-" . $month . "-" . $day;

    $query = "INSERT INTO [dbo].[brand] ([brand_id] ,[product_id] ,[title_en] ,[title_am] ,[image] ,[created_by] ,[created_at]) ";
    $query .= "VALUES({$brand},{$pro},N'{$title_en}',N'{$title_am}',N'{$logo}',{$user},N'{$date}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Category 3 Created.";
        redirect_to("brand.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Category 3 creation failed.";
    }
}

function create_item($item, $specen, $specam, $logo, $user)
{
    global $connection;

    $item = find_view_item_by_id(sqlsrv_escape($item));
    $items = $item["item_code"];
    $cat = find_category_by_cat_id($item["item_catagory_code"])["id"];
    $pro = find_product_group_by_pro_id($item["product_group_code"])["id"];
    $brand = find_brand_by_brand_id($item["brand_code"])["id"];
    $title_en = $item["item_description_english"];
    $title_am = $item["item_description_amharic"];
    $specen = sqlsrv_escape($specen);
    $specam = sqlsrv_escape($specam);
    $logo = sqlsrv_escape($logo);
    $user = sqlsrv_escape($user);
    $year = date("Y");
    $month = date("m");
    $day = date("d");

    $date = $year . "-" . $month . "-" . $day;

    $query = "INSERT INTO [dbo].[item] ([item_id] ,[category_id] ,[product_id] ,[brand_id] ,[title_en] ,[title_am] ,[image] ,[specifications_en] ,[specifications_am] ,[created_by],[created_at]) ";
    $query .= "VALUES({$items},{$cat},{$pro},{$brand},N'{$title_en}',N'{$title_am}',N'{$logo}',N'{$specen}',N'{$specam}',{$user},N'{$date}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Item Created.";
        redirect_to("item.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Item creation failed.";
    }
}

function create_slider($created_for, $image, $user)
{
    global $connection;

    $created_for = sqlsrv_escape($created_for);
    $image = sqlsrv_escape($image);
    $user = sqlsrv_escape($user);
    $year = date("Y");
    $month = date("m");
    $day = date("d");

    $date = $year . "-" . $month . "-" . $day;

    $query = "INSERT INTO [dbo].[slider] ([created_for] ,[image] ,[created_by] ,[created_at]) ";
    $query .= "VALUES('{$created_for}','{$image}',{$user},'{$date}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Slider Created.";
        redirect_to("slider.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Slider creation failed.";
    }
}

function create_top_item($id)
{
    global $connection;

    $id = sqlsrv_escape($id);


    $query = "INSERT INTO [dbo].[top_item] ([item_id]) ";
    $query .= "VALUES('{$id}');";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Top Product Created.";
        redirect_to("topItem.php");
    } else {
        // Failure
        $_SESSION["art_error"] = "Top Product creation failed.";
    }
}

function find_telephone_by_location($location)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[shop] ";
    $query .= "WHERE location_code = '{$location}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function create_order2($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                       $delivery_method, $payment_method, $bank_name, $dailymart_bank_acc_no, $customer_acc_no, $bank_transaction_id,
                       $payer_name, $status, $delivery, $location, $delivery_date, $time_range, $landmark, $tin_number, $bill_to_name, $order_id, $latitude, $longitude, $street_address)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method],[payment_method],[bank_name],[dailymart_bank_acc_no],[customer_acc_no],[bank_transaction_id],
	[payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number] ,[bill_to_name], [order_id], [latitude], [longitude], [street_address]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}',N'{$delivery_method}',N'{$payment_method}',N'{$bank_name}',N'{$dailymart_bank_acc_no}',N'{$customer_acc_no}',N'{$bank_transaction_id}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}', N'{$latitude}', N'{$longitude}', N'{$street_address}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
//        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function create_order3($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                       $delivery_method, $payment_method, $bank_name, $dailymart_bank_acc_no, $customer_acc_no, $bank_transaction_id,
                       $payer_name, $status, $delivery, $location, $delivery_date, $time_range, $landmark, $tin_number, $bill_to_name, $order_id, $latitude, $longitude, $street_address, $note)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method],[payment_method],[bank_name],[dailymart_bank_acc_no],[customer_acc_no],[bank_transaction_id],
	[payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number] ,[bill_to_name], [order_id], [latitude], [longitude], [street_address], [notes]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}',N'{$delivery_method}',N'{$payment_method}',N'{$bank_name}',N'{$dailymart_bank_acc_no}',N'{$customer_acc_no}',N'{$bank_transaction_id}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}', N'{$latitude}', N'{$longitude}', N'{$street_address}', N'{$note}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
//        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function create_order_with_different_shipment($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                                              $delivery_method, $payment_method, $bank_name, $dailymart_bank_acc_no, $customer_acc_no, $bank_transaction_id,
                                              $payer_name, $status, $delivery, $location, $delivery_date, $time_range, $landmark, $tin_number, $bill_to_name,
                                              $order_id, $latitude, $longitude, $street_address, $note, $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method],[payment_method],[bank_name],[dailymart_bank_acc_no],[customer_acc_no],[bank_transaction_id],
	[payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number] ,[bill_to_name], [order_id], [latitude], [longitude], 
    [street_address], [notes] ,[ship_to_name] ,[ship_to_email] ,[ship_to_phone_number] ,[ship_to_city]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}',N'{$delivery_method}',N'{$payment_method}',N'{$bank_name}',N'{$dailymart_bank_acc_no}',N'{$customer_acc_no}',N'{$bank_transaction_id}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}'
    , N'{$latitude}', N'{$longitude}', N'{$street_address}', N'{$note}', '{$ship_to_name}', '{$ship_to_email}', '{$ship_to_phone}', '{$ship_to_city}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
//        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function create_order($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                      $delivery_method, $payment_method, $bank_name, $dailymart_bank_acc_no, $customer_acc_no, $bank_transaction_id,
                      $payer_name, $status, $delivery, $location, $delivery_date, $time_range, $landmark, $tin_number, $bill_to_name, $order_id)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method],[payment_method],[bank_name],[dailymart_bank_acc_no],[customer_acc_no],[bank_transaction_id],
	[payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number] ,[bill_to_name], [order_id]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}',N'{$delivery_method}',N'{$payment_method}',N'{$bank_name}',N'{$dailymart_bank_acc_no}',N'{$customer_acc_no}',N'{$bank_transaction_id}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
//        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function create_cart($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price)
{

    global $connection;

    $query = "INSERT INTO [dbo].[cart] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[status]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}','1')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Added to cart successfully! " . $query;
        return true;
    } else {
        // Failure
        //    $_SESSION["art_error"] = "Add to cart failed. " . $query;
        return false;
    }

}

function update_cart($customer_id, $item, $qty, $unit_price, $total_price)
{

    global $connection;

    $query = "UPDATE [dbo].[cart] SET ";
    $query .= "[qty] = N'{$qty}', ";
    $query .= "[unit_price] = N'{$unit_price}', ";
    $query .= "[total_price] = N'{$total_price}' ";
    $query .= "WHERE item ='{$item}' and customer_id = '{$customer_id}'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Added to cart successfully! " . $query;
        return true;
    } else {
        // Failure
//        $_SESSION["art_error"] = "Add to cart failed. " . $query;
        return false;
    }

}

function create_notification($title, $description, $date_time)
{

    global $connection;

    $query = "INSERT INTO [dbo].[notification] ([title] ,[description] ,[date_time] ) ";
    $query .= "VALUES(N'{$title}',N'{$description}',N'{$date_time}')";

    $result_set = sqlsrv_query($connection, $query);
    //confirm_query($result_set);

    if ($result_set) {
        // Success
        $_SESSION["art_message"] = "Notification Created.";
        return true;
    } else {
        // Failure
        $_SESSION["art_error"] = "Notification creation failed.";
        return false;
    }

}

//password hash
function password_encrypt($password)
{
    $hash_format = "2y$10$";
    $salt_length = 22;
    $salt = generate_salt($salt_length);
    $format_and_salt = $hash_format . $salt;
    $hash = crypt($password, $format_and_salt);

    return $hash;

}

function generate_salt($length)
{
    $unique_random_string = md5(uniqid(mt_rand(), true));

    // Valid characters for a salt are [a-zA-Z0-9./]
    $base64_string = base64_encode($unique_random_string);

    // But not '+' which is valid in base64 encoding
    $modified_base64_string = str_replace('+', '.', $base64_string);

    // Truncate string to the correct length
    $salt = substr($modified_base64_string, 0, $length);

    return $salt;
}

function password_check($password, $existing_hash)
{
//     existing hash contains format and salt at start
    $hash = "0x" . hash('sha512', $password);

    if (trim($password) === trim($existing_hash)) {
        return true;
    } else {
        $_SESSION['art_error'] = $existing_hash . "            " . $hash;
        return false;
    }

}


//Login customer by account
function find_customer_by_mobile_and_pass($mobile, $password)
{
    global $connection;

    $mobile = sqlsrv_escape($mobile);
    $password = sqlsrv_escape($password);

    // $sql = "select * from [DailyMart].[dbo].[customer] WHERE status = 1 and mobile_number = '{$mobile}' and password = '{$password}';";
    $sql = "select * from [DailyMart].[dbo].[customer] WHERE mobile_number = '{$mobile}' and password = '{$password}';";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return $row;
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function find_customer_by_email_and_pass($email, $password)
{
    global $connection;

    $email = sqlsrv_escape($email);
    $password = sqlsrv_escape($password);


    // $sql = "select * from [DailyMart].[dbo].[customer] WHERE status = 1 and mobile_number = '{$mobile}' and password = '{$password}';";
    $sql = "select * from [DailyMart].[dbo].[customer] WHERE email = '{$email}' and password = '{$password}';";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return $row;
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function attempt_login_customer($mobile, $password)
{
    $admin = find_customer_by_mobile_and_pass($mobile, $password);

    if (isset($admin)) {

        //password matches
        return $admin;

    } else {

        //admin not found
        return false;
    }
}

function attempt_login_customer_by_email($email, $password)
{
    $admin = find_customer_by_email_and_pass($email, $password);

    if (isset($admin)) {

        //password matches
        return $admin;

    } else {

        //admin not found
        return false;
    }
}


//Login customer by coupone
function find_customer_by_coupon($coupon, $pin)
{
    global $connection;

    $coupon = sqlsrv_escape($coupon);
    $pin = sqlsrv_escape($pin);

    $sql = "";

    //if(substr($coupon,0,1) == "E")
    //	$sql = "select * from [DailyMart].[dbo].[eCard_Transfer] WHERE eCard_coupon = '{$coupon}' and eCard_pin = '{$pin}';";
    //else
    $sql = "select * from [DailyMart].[dbo].[pCard_Sales] WHERE pCard_coupon = '{$coupon}' and pCard_pin = '{$pin}';";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return $row;
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function attempt_login_customer_coupon($coupon, $pin)
{
    $customer = find_customer_by_coupon($coupon, $pin);

    if (isset($customer)) {

        //pin matches
        return $customer;

    } else {

        //customer not found
        return false;
    }
}

//Login customer by QR Code
function find_customer_by_qrcode($qrcode, $pin)
{
    global $connection;

    $qrcode = sqlsrv_escape($qrcode);
    $pin = sqlsrv_escape($pin);

    $sql = "";

    if (substr($qrcode, 0, 1) == "E")
        // $sql = "select * from [DailyMart].[dbo].[eCard_Sales] WHERE eCard_qrcode = '{$qrcode}' and eCard_pin = '{$pin}';";
        $sql = "select * from [DailyMart].[dbo].[eCard_Transfer] WHERE eCard_qrcode = '{$qrcode}' and eCard_pin = '{$pin}';";
    else
        $sql = "select * from [DailyMart].[dbo].[pCard_Sales] WHERE pCard_qrcode = '{$qrcode}' and pCard_pin = {$pin} and status = 1;";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return $row;
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function attempt_login_customer_qrcode($qrcode, $pin)
{
    $customer = find_customer_by_qrcode($qrcode, $pin);

    if (isset($customer)) {

        //pin matches
        return $customer;

    } else {

        //customer not found
        return false;
    }
}


//Get Wallet balance using qrcode or coupon number


function customer_logged_in()
{
    return isset($_SESSION['customer_id']);
}

function confirm_customer_logged_in()
{
    if (!logged_in()) {
        $_SESSION["customer_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        redirect_to("login.php");
    }
}


//login admin
function find_admin_by_username_and_pass($username, $password)
{
    global $connection;

    $username = sqlsrv_escape($username);
    $password = sqlsrv_escape($password);

    $sql = "select * from [DailyMart].[dbo].[user] WHERE email = '{$username}' and password = '{$password}';";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_has_rows($stmt)) {
        if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            return $row;
        } else {
            return null;
        }
    } else {

        return null;
    }

}

function attempt_login($username, $password)
{
    $admin = find_admin_by_username_and_pass($username, $password);

    if (isset($admin)) {

        //password matches
        return $admin;

    } else {

        //admin not found
        return false;
    }
}

function logged_in()
{
    return isset($_SESSION['admin_id']);
}

function confirm_logged_in()
{
    if (!logged_in()) {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        redirect_to("../account/login.php");
    }
}

function confirm_user_logged_in()
{
    if (!logged_in() || strtolower($_SESSION['role']) != 'user') {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        $_SESSION['art_error'] = 'Please try again!!';
        redirect_to("../account/login.php");
    }
}

function confirm_sales_supervisor_logged_in()
{
    if (!logged_in() || strtolower(trim($_SESSION['role'])) != 'salessupervisor') {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        $_SESSION['art_error'] = 'Please try again!!';
        redirect_to("../account/login.php");
    }
}

function confirm_admin_logged_in()
{
    // if (!logged_in() && (strtolower(trim($_SESSION["role"])) !== "admin" || trim($_SESSION["role"]) !== "editor")) {
    if (!logged_in() || (strtolower(trim($_SESSION["role"])) === "customer")) {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        redirect_to("../account/login.php");
        $_SESSION['art_error'] = 'Please try again!!';
    }
}

function confirm_company_logged_in()
{
    if (!logged_in() || strtolower($_SESSION['role']) != 'company') {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        redirect_to("../account/login.php");
        $_SESSION['art_error'] = 'Please try again!!';
    }
}

function confirm_sales_logged_in()
{
    if (!logged_in() || strtolower($_SESSION['role']) != 'sales') {
        $_SESSION["admin_id"] = null;
        $_SESSION["username"] = null;
        $_SESSION["role"] = null;
        redirect_to("../account/login.php");
        $_SESSION['art_error'] = 'Please try again!!';
    }
}

function upload_file($name)
{
    $image_url = null;
    $imgFile = $_FILES[$name]['name'];
    $tmp_dir = $_FILES[$name]['tmp_name'];
    $imgSize = $_FILES[$name]['size'];

    if (empty($imgFile)) {

        $_SESSION["art_error"] = "Please Select File.";
    } else {
        $upload_dir = 'user_images/'; // upload directory
        $imgExt = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION)); // get image extension

        // valid image extensions
        $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'pdf'); // valid extensions

        // rename uploading image
        $image_url = rand(1000, 1000000) . $imgFile;

        // allow valid image file formats
        if (in_array($imgExt, $valid_extensions)) {
            // Check file size '5MB'
            if ($imgSize < 100000000) {
                move_uploaded_file($tmp_dir, "admin/" . $upload_dir . $image_url);
                $image_url = $upload_dir . $image_url;
            } else {
                $_SESSION["art_error"] = "Sorry, your file is too large.";
            }
        } else {
            $_SESSION["art_error"] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }
    return $image_url;
}

function upload_image($name)
{
    $image_url = null;
    $imgFile = $_FILES[$name]['name'];
    $tmp_dir = $_FILES[$name]['tmp_name'];
    $imgSize = $_FILES[$name]['size'];

    if (empty($imgFile)) {

        //$_SESSION["art_error"] = "Please Select Image File.";
    } else {
        $upload_dir = 'user_images/'; // upload directory
        $imgExt = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION)); // get image extension

        // valid image extensions
        $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'pdf'); // valid extensions

        // rename uploading image
        $image_url = rand(1000, 1000000) . $imgFile;

        // allow valid image file formats
        if (in_array($imgExt, $valid_extensions)) {
            // Check file size '5MB'
            if ($imgSize < 100000000) {
                move_uploaded_file($tmp_dir, $upload_dir . $image_url);
                $image_url = $upload_dir . $image_url;
            } else {
                $_SESSION["art_error"] = "Sorry, your file is too large.";
            }
        } else {
            $_SESSION["art_error"] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }
    return $image_url;
}

function upload_image_with_title($title, $name)
{
    $image_url = null;
    $imgFile = $_FILES[$name]['name'];
    $tmp_dir = $_FILES[$name]['tmp_name'];
    $imgSize = $_FILES[$name]['size'];

    if (empty($imgFile)) {

        //$_SESSION["art_error"] = "Please Select Image File.";
    } else {
        $upload_dir = 'user_images/'; // upload directory
        $imgExt = strtolower(pathinfo($imgFile, PATHINFO_EXTENSION)); // get image extension

        // valid image extensions
        $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'pdf'); // valid extensions

        // rename uploading image
        $image_url = $title . "." . $imgExt;

        // allow valid image file formats
        if (in_array($imgExt, $valid_extensions)) {
            // Check file size '5MB'
            if ($imgSize < 100000000) {
                unlink($upload_dir . $image_url); //remove the file

                move_uploaded_file($tmp_dir, $upload_dir . $image_url);
                $image_url = $upload_dir . $image_url;
                //$_SESSION["art_error"] = "Please Select Image File.";
            } else {
                $_SESSION["art_error"] = "Sorry, your file is too large.";
            }
        } else {
            $_SESSION["art_error"] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }
    return $image_url;
}

function image_gallery_from_folder($folder_path)
{
    $num_files = glob($folder_path . "*.{JPG,jpg,gif,png,bmp}", GLOB_BRACE);

    $folder = opendir($folder_path);

    $output = "";
    if ($num_files > 0) {
        while (false !== ($file = readdir($folder))) {
            $file_path = $folder_path . $file;
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($extension == 'jpg' || $extension == 'png' || $extension == 'gif' || $extension == 'bmp') {

                $output = "<a href= \" ";
                $output .= $file_path;
                $output .= "\"> <img src = \"";
                $output .= $file_path;
                $output .= "\"";
                $output .= "height = \"250\" width = \"250\" /></a >";

            }
        }
    } else {
        $output = null;
    }
    closedir($folder);

    return $output;
}

function sendMail($email, $company, $location, $startAt, $endAt, $date, $userId, $duration)
{
    $to = $email; /* '. ',';  separated by comma for another email (useful if you want to keep records(sending to yourself))*/;
    $subject = 'INSERT_SUBJECT_HERE';

    $bound_text = "----*%$!$%*";
    $bound = "--" . $bound_text . "\r\n";
    $bound_last = "--" . $bound_text . "--\r\n";

    $headers = "From: noreply@somewhere.com\r\n";
    $headers .= "MIME-Version: 1.0\r\n" .
        "Content-Type: multipart/mixed; boundary=\"$bound_text\"" . "\r\n";

    $message = " you may wish to enable your email program to accept HTML \r\n" .
        $bound;

    $message .=
        'Content-Type: text/html; charset=UTF-8' . "\r\n" .
        'Content-Transfer-Encoding: 7bit' . "\r\n\r\n" .
        '
<!-- here is where you format the email to what you need, using html you can use whatever style you want (including the use of images)-->
            <BODY BGCOLOR="White">
            <body>
            <div Style="align:center;">
            <p>
            <img src="IMAGE_URL" alt= "IMAGE_NAME">
            </p>
            </div>
            </br>
            <div style=" height="40" align="left">

            <font size="3" color="#000000" style="text-decoration:none;font-family:Lato light">
            <div class="info" Style="align:left;">

            <p>information here<!--(im sure you know how to write html ;))--></p>

            <br>

            <p>Location:  ' . $location . ' <!-- $location is the variable you wish to insert as is $date etc --> </p>

            <p>Date:      ' . $date . '      </p>

            <p>Time:      ' . $startAt . '   </p>

            <p>Duration:  ' . $duration . '  </p>

            <p>Company:   ' . $company . '   </p>

                ' . /* <p>Charge:    '.$charge.'    </p> */
        '
            <br>

                <p>Reference Number: ' . $userId . '</p>

                            </div>

            </br>
            <p>-----------------------------------------------------------------------------------------------------------------</p>
            </br>
            <p>( This is an automated message, please do not reply to this message, if you have any queries please contact someone@someemail.com )</p>
            </font>
            </div>
            </body>
        ' . "\n\n" .
        $bound_last;

    $sent = mail($to, $subject, $message, $headers); // finally sending the email


}

function send_mail($message_body)
{
    //$mailhost, $musername, $mpassword, $mport,
    $mailhost = "localhost";
    $musername = 'mel@local';
    $mpassword = '12345678';
    $mport = 25;
    $site_root = 'http://localhost/mailer.php';
    $mpassword = trim($mpassword);
    $musername = trim($musername);
    try {
        require_once("PHPMailer-5.2.4\class.phpmailer.php");

        $mail = new PHPMailer();
        $mail->IsSMTP();
        //$mail->SMTPDebug = 1; // for debug purpose
        $mail->SMTPAuth = true;
        //$mail->SMTPSecure = 'tls';
        $mail->Host = $mailhost;
        $mail->Port = $mport; // or 587
        $mail->IsHTML(true);
        $mail->Username = $musername;
        $mail->Password = $mpassword;
        $mail->SetFrom($musername);
        // $mail->SetFrom("test@example.com");
        $mail->Subject = "Contact Form DMM website";
        $mail->Body = $message_body;
        // $mail->AddAddress('postmaster@localhost');
        $mail->AddAddress('billdisek@gmail.com');

    } catch (Exception $e) {
        return false;
        //echo "We tried sending you a confirmation email. But we were unable to do so.";
    }
    if (!$mail->Send()) {
        echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    } else {
        return true;
        //echo "We have sent a reservation email to you.  <a href='index.php'>Return Back</a>";
        //header('Location: index.php');
        //exit();
    }
    return true;
}

function email_to_admin($user_name, $user_email, $message)
{
    global $connection;

    $safe_user_name = mysqli_real_escape_string($connection, $user_name);
    $safe_user_email = mysqli_real_escape_string($connection, $user_email);
    $safe_message = mysqli_real_escape_string($connection, $message);

    $qurey = "INSERT INTO `contact`(`username`, `emial`, `message`)";
    $qurey .= " VALUES ('{$safe_user_name}','{$safe_user_email}','{$safe_message}')";

    $contact_set = mysqli_query($connection, $qurey);
    confirm_query($contact_set);
    if ($contact_set) {
        $_SESSION["art_message"] = "Successfully Send Message.";
    } else {
        $_SESSION["art_error"] = "Please try again.";
    }

}

function validatePhone($string)
{
    $numbersOnly = ereg_replace("[^0-9]", "", $string);
    $numberOfDigits = strlen($numbersOnly);
    if ($numberOfDigits == 10 || $numberOfDigits = 12) {
        echo $numbersOnly;
    } else {
        echo 'Invalid Phone Number';
    }
}

/**
 * Storing new user
 * returns user details
 */
function storeUser($name, $email, $mobile)
{
    global $connection;

    $query = "INSERT INTO users(username,email,mobile) VALUES('{$name}','{$email}' ,'{$mobile}' )";
    $user_set = mysqli_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {

        $u_query = "SELECT * FROM users WHERE email = '{$email}'";
        $user_stmt = mysqli_query($connection, $u_query);

        $user = mysqli_fetch_assoc($user_stmt);

        return $user;

    } else {
        return false;
    }

}


//fro abdi

function find_category_ids()
{

    global $connection;
    $category_ids = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($category_ids, $row['category_id']);

    }
//}
    return $category_ids;
}

function find_category_names()
{

    global $connection;
    $category_names = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[category] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($category_names, $row['title_en']);

    }
//}
    return $category_names;
}

function find_product_ids()
{

    global $connection;
    $product_ids = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($product_ids, $row['product_Id']);

    }
//}
    return $product_ids;
}

function find_product_names()
{

    global $connection;
    $product_names = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($product_names, $row['title_en']);

    }
//}
    return $product_names;

}

function find_brand_ids()
{

    global $connection;
    $brand_ids = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($brand_ids, $row['brand_id']);

    }
//}
    return $brand_ids;
}

function find_brand_names()
{

    global $connection;
    $brand_names = array();

    $query = "SELECT * ";
    $query .= "FROM [dbo].[brand] order by title_en";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    //if($query) {
    while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        array_push($brand_names, $row['title_en']);

    }
//}
    return $brand_names;

}


function find_items($header_ids)
{
    global $connection;

//$find_header_ids = find_header_ids();
    $find_header_ids = $header_ids;
    $size_find_header_ids = count($find_header_ids);
    $items_all = array();
    for ($v = 0; $v < $size_find_header_ids; $v++) {
        $items = array();
        $query = "SELECT * ";
        $query .= "FROM [dbo].[item] where category_id='" . $find_header_ids[$v][0] . "' and product_id='" . $find_header_ids[$v][1] . "' and brand_id='" . $find_header_ids[$v][2] . "'";
        $result_set = sqlsrv_query($connection, $query);

        if ($result_set === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {

            array_push($items, $row['title_en']);


        }
        array_push($items_all, $items);

    }

    return $items_all;

}

//echo find_items();
function in_not_multi_array($element, $array)
{
    $size_array = count($array);
    if ($size_array > 0) {
        for ($b = 0; $b < $size_array; $b++) {
            if ($array[$b][0] == $element[0] && $array[$b][1] == $element[1] && $array[$b][2] == $element[2]) {
                return false;
            } else {
                return true;
            }
        }
    } else {
        return true;
    }
}

function find_headers()
{
    global $connection;
    $category_names = find_category_names();
    $product_names = find_product_names();
    $brand_names = find_brand_names();
    $category_ids = find_category_ids();
    $product_ids = find_product_ids();
    $brand_ids = find_brand_ids();
    $size_category_names = count($category_names);
    $size_product_names = count($product_names);
    $size_brand_names = count($brand_names);
    $header_names = array();
    $header_ids = array();
    $header_names_ids = array();
    for ($z = 0; $z < $size_category_names; $z++) {
        for ($j = 0; $j < $size_product_names; $j++) {
            for ($x = 0; $x < $size_brand_names; $x++) {
                $headers_single_names = array();
                $headers_single_ids = array();
                $query = "SELECT * ";
                $query .= "FROM [dbo].[item] where category_id='" . $category_ids[$z] . "' and product_id='" . $product_ids[$j] . "' and brand_id='" . $brand_ids[$x] . "'";
                $result_set = sqlsrv_query($connection, $query);
                //$row_count = sqlsrv_num_rows($result_set);
                $row_count = 0;
                //echo $category_ids[$z]. " ". $product_ids[$j]. " ". $brand_ids[$x] . " ".$row_count. "<br>";
                if ($result_set === false) {
                    die(print_r(sqlsrv_errors(), true));
                }
                //if($query) {
                //if($row_count > 0){
                //echo "1";
                while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {


                    array_push($headers_single_names, $category_names[$z]);
                    array_push($headers_single_names, $product_names[$j]);
                    array_push($headers_single_names, $brand_names[$x]);
                    if (in_not_multi_array($headers_single_names, $header_names)) {
                        array_push($header_names, $headers_single_names);
                    }

                    array_push($headers_single_ids, $category_ids[$z]);
                    array_push($headers_single_ids, $product_ids[$j]);
                    array_push($headers_single_ids, $brand_ids[$x]);
                    if (in_not_multi_array($headers_single_ids, $header_ids)) {
                        array_push($header_ids, $headers_single_ids);
                    }


                }


            }

        }
    }

    array_push($header_names_ids, $header_ids);
    array_push($header_names_ids, $header_names);
    return $header_names_ids;
}

function find_header_ids()
{
    global $connection;

    $category_ids = find_category_ids();
    $product_ids = find_product_ids();
    $brand_ids = find_brand_ids();
    $size_category_ids = count($category_ids);
    $size_product_ids = count($product_ids);
    $size_brand_ids = count($brand_ids);
    $headers = array();
    for ($z = 0; $z < $size_category_ids; $z++) {
        for ($j = 0; $j < $size_product_ids; $j++) {
            for ($x = 0; $x < $size_brand_ids; $x++) {
                $headers_single = array();
                $query = "SELECT * ";
                $query .= "FROM [dbo].[item] where category_id='" . $category_ids[$z] . "' and product_id='" . $product_ids[$j] . "' and brand_id='" . $brand_ids[$x] . "'";
                $result_set = sqlsrv_query($connection, $query);

                $row_count = 0;

                if ($result_set === false) {
                    die(print_r(sqlsrv_errors(), true));
                }

                while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {


                    array_push($headers_single, $category_ids[$z]);
                    array_push($headers_single, $product_ids[$j]);
                    array_push($headers_single, $brand_ids[$x]);
                    if (in_not_multi_array($headers_single, $headers)) {
                        array_push($headers, $headers_single);
                    }

                }

            }

        }
    }
    return $headers;
}

function find_all_land_mark_price()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[land_mark_price] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;

}

function find_land_mark_by_entry_no($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[land_mark] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_land_mark_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[land_mark] WHERE code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_land_mark_price_by_entry_no($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[land_mark_price] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_shop_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[shop] WHERE location_code = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_all_Date()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[date] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_Time_range()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[time_range] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_Land_mark()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[land_mark] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_shops()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[shop] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;

}

function find_date_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[date] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_time_range_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[time_range] WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_land_mark_price_by_id($date, $time_range, $land_mark_code, $shop_code)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[land_mark_price] WHERE date = '{$date}' and time_range = '{$time_range}' and land_mark_code='{$land_mark_code}' and shop_code='{$shop_code}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }


}

function create_land_mark_price($date, $time_range, $land_mark_code, $shop_code, $price)
{

    global $connection;

    $query = "INSERT INTO [dbo].[land_mark_price] ([date] ,[time_range]   ,[land_mark_code],
	[shop_code],[price]) ";

//$query .= "VALUES(N'hello',N'hello',N'hello',N'hello',N'hello',N'hello',N'hello',N'hello'
//	,N'hello')";

    $query .= "VALUES(N'{$date}',N'{$time_range}',N'{$land_mark_code}',N'{$shop_code}'
	,N'{$price}')";

    $result_set = sqlsrv_query($connection, $query);
    //confirm_query($result_set);

    if ($result_set) {
        // Success
        // $_SESSION["art_message"] = "Category 1 Created.";
        // redirect_to("categories.php");
    } else {
        // Failure
        // $_SESSION["art_error"] = "Category 1 creation failed.";
    }
    return "success";
}

function find_date_by_date($title_en)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[date] WHERE title_en = '{$title_en}'";
    $result_set = sqlsrv_query($connection, $query);
    // confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}


//beka

function find_all_order_by_order_grouping($shop_id)
{
    global $connection;

    $query = "SELECT order_id, CAST(date_time AS DATE) as order_date, name, mobile_no, payment_method, delivery_method, SUM(CAST(total_price as decimal(18,2))) as 'total_price', SUM(CAST(qty as decimal(18,2))) as 'total_quantity', customer_id, location, status, delivery_date, time_range, land_mark ";
    if ($shop_id == null || $shop_id === 'all') {
        $query .= "FROM [dbo].[order] where status != '1' and status != '-1' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    } else {
        $query .= "FROM [dbo].[order] where status != '1' and status != '-1' and location = '$shop_id' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    }
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_delivered_order_by_order_grouping($shop_id)
{
    global $connection;

    $query = "SELECT order_id, CAST(date_time AS DATE) as order_date, name, mobile_no, payment_method, delivery_method, SUM(CAST(total_price as decimal(18,2))) as 'total_price', SUM(CAST(qty as decimal(18,2))) as 'total_quantity', customer_id, location, status, delivery_date, time_range, land_mark ";
    if ($shop_id == null || $shop_id === 'all') {
        $query .= "FROM [dbo].[order] where status = '1' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    } else {
        $query .= "FROM [dbo].[order] where status = '1' and location = '$shop_id' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    }
    // $query .= "FROM [dbo].[order] where status = '1' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_canceled_order_by_order_grouping($shop_id)
{
    global $connection;

    $query = "SELECT order_id, CAST(date_time AS DATE) as order_date, name, mobile_no, payment_method, delivery_method, SUM(CAST(total_price as decimal(18,2))) as 'total_price', SUM(CAST(qty as decimal(18,2))) as 'total_quantity', customer_id, location, status, delivery_date, time_range, land_mark ";
    if ($shop_id == null || $shop_id === 'all') {
        $query .= "FROM [dbo].[order] where status = '-1' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    } else {
        $query .= "FROM [dbo].[order] where status = '-1' and location = '$shop_id' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    }
    // $query .= "FROM [dbo].[order] where status = '1' GROUP BY name, order_id, mobile_no, payment_method, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark order by CAST(date_time AS DATE) DESC, order_id DESC";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_order_by_order_id($order_id, $customer_id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[order] where order_id = '$order_id' AND customer_id = '$customer_id'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_single_order_by_order_id($order_id, $customer_id)
{
    global $connection;

    $query = "SELECT TOP 1 * ";
    $query .= "FROM [dbo].[order] where order_id = '$order_id' AND customer_id = '$customer_id'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_max_order_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(order_id as decimal(18))) as order_id FROM [dbo].[order]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_faq()
{
    global $connection;

    $query = "SELECT * FROM [dbo].[faq]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_faq_by_id($id)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[faq] where id='$id'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_time_range_and_price_by_shop_id($shop, $landmark, $time)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[land_mark_price] where shop_code = '$shop' AND land_mark_code = '$landmark' AND date = '$time' ";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_product_group_by_product_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[product_group] WHERE product_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;

}

function check_inventory_total_balance($item, $quantity)
{
    global $connection;

    $item = sqlsrv_escape(trim($item));
    $quantity = sqlsrv_escape(trim($quantity));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[inventory_by_location] ";
    $query .= "WHERE item_no ='{$item}' and convert(decimal,quantity) >= convert(decimal,{$quantity});";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
//        $_SESSION["art_error"] = $query;
        return $result_set;
    }

}

function find_item_by_category_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[item] WHERE category_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

//Billion
function find_order_list_by_order_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[order] WHERE order_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $result_set;
}

function find_all_cart_by_status($status)
{
    global $connection;
    $query = "SELECT count(*) as 'items', [customer_id], [name], [mobile_no], MAX ([date_time]) as date_time FROM [dbo].[cart] WHERE [status] = '{$status}' GROUP BY customer_id, name, mobile_no ORDER BY date_time DESC";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_all_cart_by_status_no_group($status)
{
    global $connection;
    $query = "SELECT * FROM [dbo].[cart] WHERE [status] = '{$status}'";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_all_cart_by_customer_and_status($customer_id, $status)
{
    global $connection;

    $query = "SELECT * FROM [dbo].[cart] ";
    $query .= "where customer_id = '{$customer_id}' and status = '{$status}';";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);

    confirm_query($result_set);

    if ($result_set === false) {
        return null;
    } else {
        return $result_set;
    }


}

function find_admin_by_username_and_role($username, $role)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[user] WHERE user_name = '{$username}' AND role = '{$role}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function update_product_status($status, $id)
{
    global $connection;

    $query = "UPDATE [dbo].[cart] SET status = '{$status}' WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    return 'success';
}

function update_shorter_orders_cart($short_carts)
{
    while ($row = sqlsrv_fetch_array($short_carts, SQLSRV_FETCH_ASSOC)) {
        $id = $row['id'];
        update_product_status(0, $id);
    }
}


function find_single_cart_by_id($cart_id)
{
    global $connection;

    $query = "SELECT TOP 1 * FROM [dbo].[cart] where id = '{$cart_id}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $result_set;
}

function update_order_status($status, $id)
{
    global $connection;

    $query = "UPDATE [dbo].[order] SET status = '{$status}' WHERE order_id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Added to cart successfully! " . $query;
        return true;
    } else {
        // Failure
        //    $_SESSION["art_error"] = "Changing status failed " . $query;
        return false;
    }
}

function assign_order_to_shop($order_id, $shop_id)
{
    global $connection;

    $query = "UPDATE [dbo].[order] SET location = '{$shop_id}' WHERE order_id = '{$order_id}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set) {
        // Success
        //$_SESSION["art_message"] = "Added to cart successfully! " . $query;
        return true;
    } else {
        // Failure
        $_SESSION["art_error"] = "Changing status failed " . $query;
        return false;
    }
}

function find_all_operating_shops()
{
    global $connection;

    $query = "SELECT [location_code], [title_en]";
    $query .= "FROM [DailyMart].[dbo].[shop] WHERE [location_code] < 200 GROUP BY [location_code], [title_en]";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;

}

function find_single_status_by_name_pick($name)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[order_status] where [name_pick] = '{$name}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_single_status_by_code($code)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[order_status] where [code] = '{$code}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_admin_by_admin_username($username)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[user] WHERE user_name = '{$username}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function checkUrl($url)
{
    $res = "";
    if (substr($url, 0, 7) == "http://")
        $res = "http";

    if (substr($url, 0, 8) == "https://")
        $res = "https";
    return $res;
}

function find_cart_id_by_item_and_customer($item, $customer)
{
    global $connection;

    $sql = "SELECT [id] FROM [DailyMart].[dbo].[cart] where [customer_id] = '{$customer}' and [item] = '{$item}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row["id"];
    } else {
        return null;
    }

}

function checkMinCartAvailable($loc)
{
    $cart = find_all_cart_by_customer($_SESSION["customer_id"]);
    $count = 0;
    while ($row = sqlsrv_fetch_array($cart, SQLSRV_FETCH_ASSOC)) {
        $check = sqlsrv_num_rows(check_inventory_balance($row["item"], $loc, $row["qty"]));
        if ($check > 0) {
            $count++;
        }
    }
    return $count > 0;
}

//For Lazy Loading
function find_total_items()
{
    global $connection;

    $query = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[item]";
    $result_set = sqlsrv_query($connection, $query);

    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}


function find_item_and_paginate($offset)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[item]";
    // $query .= "WHERE product_id = '{$id}'";
    $query .= " order by [brand_id], [title_en] OFFSET $offset ROWS Fetch next 20 rows only";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($result_set);

    if ($result_set === false) {
        return null;
        $_SESSION["art_error"] = $query;
    } else {
        return $result_set;
    }

    return $result_set;
}

function find_item_by_product_group_id_paginate($id, $offset)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[item]";
    // $query .= "WHERE product_id = '{$id}'";
    $query .= " WHERE category_id = '{$id}' order by [brand_id], [title_en] OFFSET $offset ROWS Fetch next 20 rows only";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($result_set);

    if ($result_set === false) {
        return null;
        $_SESSION["art_error"] = $query;
    } else {
        return $result_set;
    }

    return $result_set;
}

function find_item_by_sub_id_paginate($id, $offset)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[item]";
    // $query .= "WHERE product_id = '{$id}'";
    $query .= " WHERE product_id = '{$id}' order by [brand_id], [title_en] OFFSET $offset ROWS Fetch next 20 rows only";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $result_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($result_set);

    if ($result_set === false) {
        return null;
        $_SESSION["art_error"] = $query;
    } else {
        return $result_set;
    }

    return $result_set;
}

//ForLazyLoadingEnd

// Privilege Start
function find_all_resources()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[resources];";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $resource_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($resource_set);

    return $resource_set;
}

function create_resource($name)
{
    global $connection;

    $query = "INSERT INTO [dbo].[resources]([name])";
    $query .= " VALUES('{$name}');";

    $resource_set = sqlsrv_query($connection, $query);
    confirm_query($resource_set);

    if ($resource_set) {
        // Success
        $_SESSION["art_message"] = "Resource Created.";
        redirect_to('Resource.php');
    } else {
        // Failure
        $_SESSION["art_error"] = "Resource creation failed.";
    }
}

function find_all_roles()
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[roles]";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $role_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($role_set);

    return $role_set;
}

function create_role($name)
{
    global $connection;

    $query = "INSERT INTO [dbo].[roles]([name])";
    $query .= " VALUES('{$name}');";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success
        $_SESSION["art_message"] = "Role Created.";
        redirect_to('Role.php');
    } else {
        // Failure
        $_SESSION["art_error"] = "Role creation failed.";
    }
}

function find_all_privileges()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[privileges] order by role_id, priv_level desc;";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $role_set = sqlsrv_query($connection, $query, $params, $options);
    confirm_query($role_set);

    return $role_set;
}

function find_role_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[roles] ";
    $query .= "WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_resource_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[resources] ";
    $query .= "WHERE id = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_resource_by_name($name)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[resources] ";
    $query .= "WHERE name = '{$name}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function check_privilege($role_id, $resource_id, $level)
{
    if ($role_id == 3) {
        return true;
    }
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[privileges] ";
    $query .= "WHERE role_id = '{$role_id}' ";
    $query .= "and resource_id = '{$resource_id}' ";
    $query .= "and priv_level >= '{$level}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return true;
        // return $row['priv_level'];
    } else {
        return false;
    }
}

function find_privilege_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[privileges] ";
    $query .= "WHERE id = '{$id}' ";
    // $query .= "and resource_id = '{$resource_id}' ";
    // $query .= "and priv_level >= '{$level}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
        // return $row['priv_level'];
    } else {
        return null;
    }
}

// Privilege end

function check_item_has_image($item_id, $dir)
{
    $files1 = scandir($dir);
    return in_array($item_id . '.png', $files1);
}

function update_status_log($order_id, $old_status, $new_status, $changed_by)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order_status_log]([order_id] ,[old_status] ,[new_status] ,[changed_by])";
    $query .= " VALUES('{$order_id}', '{$old_status}', '{$new_status}', '{$changed_by}');";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
        // return $row['priv_level'];
    } else {
        return null;
    }

}

function update_status_log2($order_id, $old_status, $new_status, $changed_by, $remark)
{

    global $connection;

    $query = "INSERT INTO [dbo].[order_status_log]([order_id] ,[old_status] ,[new_status] ,[changed_by], [remark])";
    $query .= " VALUES('{$order_id}', '{$old_status}', '{$new_status}', '{$changed_by}', '{$remark}');";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
        // return $row['priv_level'];
    } else {
        return null;
    }

}

function find_all_order_log()
{
    global $connection;

    $query = "SELECT id, order_id, CAST(changed_at AS DATE) as changed_at, changed_by, new_status, old_status ";
    $query .= "FROM [dbo].[order_status_log] order by id desc";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_order_log_by_order_id_and_new_status($order_id, $new_status)
{
    global $connection;

    $query = "SELECT top 1 id, order_id, CAST(changed_at AS DATE) as changed_at, changed_by, new_status, old_status, remark ";
    $query .= "FROM [dbo].[order_status_log] where order_id = '{$order_id}' and new_status = '{$new_status}' order by id desc ";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    $row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC);
    return $row;
}

function find_admin_by_admin_id($id)
{
    global $connection;

    $sql = "select * from [DailyMart].[dbo].[user] WHERE id = '{$id}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_single_status_by_id($id)
{
    global $connection;

    $query = "SELECT * FROM [DailyMart].[dbo].[order_status] where [id] = '{$id}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_uom()
{
    global $connection;

    $query = "SELECT uom_code FROM [DailyMart].[dbo].[item_uom_conversion] group by uom_code";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_sms()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[sms_status] order by sms_time;";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;

}

function find_street_address_by_order_id($order_id)
{

    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[order] ";
    $query .= "WHERE order_id = '{$order_id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_sms_by_posts($sms_status, $start_date, $end_date)
{
    global $connection;

    if ($sms_status == "all") {
        $query = "SELECT * ";
        $query .= "FROM [DailyMart].[dbo].[sms_status] where (sms_time between '" . $start_date . "' and '" . $end_date . "')  order by sms_time";
        // sms_time between ('".strtotime($start_date)."' and '".strtotime($end_date)."')
    } else {
        $query = "SELECT * ";
        $query .= "FROM [DailyMart].[dbo].[sms_status] where (sms_time between '" . $start_date . "' and '" . $end_date . "') and status='" . $sms_status . "' order by sms_time";
    }//,sms_time between ('".strtotime($start_date)."' and '".strtotime($end_date)."')
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;

}

// pending order
function create_pending_order($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                              $delivery_method, $payer_name, $status, $delivery, $location, $delivery_date, $time_range,
                              $landmark, $tin_number, $bill_to_name, $order_id, $lat, $lng, $street_address, $note)
{

    global $connection;

    $query = "INSERT INTO [dbo].[pending_online_order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method], [payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number] ,[bill_to_name], [order_id], [lat], [lng], [street_address], [note]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}',N'{$total_price}',N'{$delivery_method}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}', N'{$lat}', N'{$lng}', N'{$street_address}', N'{$note}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        //    $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function create_pending_order_with_different_shipment($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price,
                                                      $delivery_method, $payer_name, $status, $delivery, $location, $delivery_date, $time_range,
                                                      $landmark, $tin_number, $bill_to_name, $order_id, $lat, $lng, $street_address, $note, $ship_to_name, $ship_to_city, $ship_to_phone, $ship_to_email)
{

    global $connection;

    $query = "INSERT INTO [dbo].[pending_online_order] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[delivery_method], [payer_name],[status],[location],[land_mark] ,[delivery_date] ,[time_range] ,[tin_number], 
    [bill_to_name], [order_id], [lat], [lng], [street_address], [note], [ship_to_name] ,[ship_to_email] ,[ship_to_phone_number] ,[ship_to_city]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}',N'{$total_price}',N'{$delivery_method}'
	,N'{$payer_name}',N'{$status}',N'{$location}',N'{$landmark}',N'{$delivery_date}',N'{$time_range}',N'{$tin_number}',N'{$bill_to_name}', N'{$order_id}' 
    ,N'{$lat}', N'{$lng}', N'{$street_address}', N'{$note}', N'{$ship_to_name}', N'{$ship_to_email}', N'{$ship_to_phone}', N'{$ship_to_city}')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
        //    $_SESSION["art_message"] = "Order Created.";
        return true;
    } else {
        // Failure
        $_SESSION["art_error"] = "Order failed." . $query;
        return false;
    }

}

function find_pending_order_by_order_id($order_id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[pending_online_order] WHERE order_id = '{$order_id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_pending_orders()
{
    global $connection;

    $query = "SELECT name, order_id, mobile_no, delivery_method, CAST(date_time AS DATE) as order_date, customer_id, location, status, delivery_date, time_range, land_mark, SUM(CAST(total_price as decimal(18,2))) as total_price ";
    $query .= "FROM [DailyMart].[dbo].[pending_online_order] ";
    $query .= "GROUP BY name, order_id, mobile_no, delivery_method, CAST(date_time AS DATE), customer_id, location, status, delivery_date, time_range, land_mark ";
    $query .= "order by CAST(date_time AS DATE) DESC, order_id DESC";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_all_pending_orders_without_group()
{
    global $connection;

    $query = "SELECT CAST(date_time AS DATE) as order_date, * ";
    $query .= "FROM [DailyMart].[dbo].[pending_online_order] ";
    $query .= "order by CAST(date_time AS DATE) DESC, order_id DESC";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}


function find_max_pending_order_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(order_id as decimal(18))) as order_id FROM [dbo].[pending_online_order]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function delete_cart_by_customer_id($c_id)
{
    global $connection;

    $query = "Delete from [DailyMart].[dbo].[cart] where customer_id = '{$c_id}' and status = 1;";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function delete_pending_where_order_id($order_id)
{
    global $connection;

    $query = "Delete from [DailyMart].[dbo].[pending_online_order] where order_id = '{$order_id}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

//pendingorderend


// COMBO START 
function find_all_combo()
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_line] ORDER BY header_number ASC";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_all_combo_header()
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_header] ";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_all_active_combo_header()
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_header] WHERE active = 1";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));

    }
    return $result_set;
}

function find_combo_header_by_id($id)
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_header] where id = $id";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_active_combos()
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_line] ORDER BY header_number ASC where active = 1";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $result_set;
}

function find_combo_by_id($id)
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_line] ORDER BY header_number ASC where id = $id";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_combo_by_header($header)
{
    global $connection;
    $query = "SELECT * FROM [dbo].[combo_line] where header_number = $header";

    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $result_set;
}

function find_combo_in_cart_by_user_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[cart] WHERE customer_id = '{$id}' and package = 1";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    return $result_set;
}

function create_package_cart($customer_id, $name, $mobile_no, $item, $item_description, $uom, $qty, $unit_price, $total_price)
{

    global $connection;

    $query = "INSERT INTO [dbo].[cart] ([customer_id] ,[name] ,[mobile_no] ,[item]  ,[item_description] ,[uom],
	[qty],[unit_price],[total_price],[status],[package]) ";
    $query .= "VALUES(N'{$customer_id}',N'{$name}',N'{$mobile_no}',N'{$item}',N'{$item_description}',N'{$uom}',N'{$qty}',N'{$unit_price}'
	,N'{$total_price}','1', '1')";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set) {
        // Success
//        $_SESSION["art_message"] = "Added to cart successfully! " . $query;
        return true;
    } else {
        // Failure
        //    $_SESSION["art_error"] = "Add to cart failed. " . $query;
        return false;
    }

}

//COMBOEND

// get if user is validated
function find_validated_customer_by_mobile($mobile)
{
    global $connection;
    $sql = "select * from [DailyMart].[dbo].[customer] WHERE status = 1 and mobile_number = '{$mobile}';";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

//for delete top item - deleteTop.php
function find_top_item_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [dbo].[top_item] where [id] = '{$id}';";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

// For Handling session when user is back after paying through abyssinia(credit-success.php)
function find_single_pending_order_by_order_id($order_id)
{
    global $connection;

    $query = "SELECT TOP 1 * ";
    $query .= "FROM [dbo].[pending_online_order] WHERE order_id = '{$order_id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

// functions for admin dashboard start 
function find_count_customers()
{
    global $connection;

    $query = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[customer]";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_validated_customer_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[customer] WHERE status = 1";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_items_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[item]";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_latest_items_count()
{
    global $connection;
    $sql = "SET DATEFIRST 1; ";
    $sql .= "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[item] ";
    $sql .= " where created_at <  dateadd(day, 8-datepart(dw, getdate()), CONVERT(date,getdate())) ";
    // $sql .= "where created_at >= dateadd(day, 1-datepart(dw, getdate()), CONVERT(date,getdate())) ";
    // $sql .= "AND created_at <  dateadd(day, 8-datepart(dw, getdate()), CONVERT(date,getdate()));";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_orders_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count, COUNT(*) OVER () AS total FROM [DailyMart].[dbo].[order] group by order_id";
    $params = array();
    $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
    $stmt = sqlsrv_query($connection, $sql, $params, $options);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    } else {
        return null;
    }
}

function find_orders_count_per_month()
{
    global $connection;
    $sql = "SELECT MONTH(date_time) as month, COUNT(*) as count ";
    $sql .= "FROM [DailyMart].[dbo].[order] ";
    $sql .= "WHERE YEAR(date_time) = YEAR(GETDATE()) ";
    $sql .= "GROUP BY MONTH(date_time) order by MONTH(date_time)";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_orders_count_this_week()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[order] ";
    $sql .= "where date_time >= dateadd(day, 1-datepart(dw, getdate()), CONVERT(date,getdate())) ";
    $sql .= "AND date_time <  dateadd(day, 8-datepart(dw, getdate()), CONVERT(date,getdate()))";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_orders_count_last_week()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[order] ";
    $sql .= "where date_time >= dateadd(day, 1-datepart(dw, getdate()), CONVERT(date,getdate())) ";
    $sql .= "AND date_time <  dateadd(day, 8-datepart(dw, getdate()), CONVERT(date,getdate()))";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_delivered_orders_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count, COUNT(*) OVER () AS total FROM [DailyMart].[dbo].[order] where status = 1 group by order_id";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    } else {
        return null;
    }
}

function find_new_orders_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count, COUNT(*) OVER () AS total FROM [DailyMart].[dbo].[order] where status != 1 and status != -1 group by order_id";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['total'];
    } else {
        return null;
    }
}

function find_short_orders_count()
{
    global $connection;
    $sql = "SELECT COUNT(*) as count FROM [DailyMart].[dbo].[cart] where status = 0";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row['count'];
    } else {
        return null;
    }
}

function find_top_customers()
{

    global $connection;
    $sql = "SELECT Top 6 customer_id, name, SUM(CAST(total_price AS float)) as amount, COUNT(*) AS total_orders ";
    $sql .= "FROM [DailyMart].[dbo].[order] ";
    $sql .= "GROUP BY customer_id, name order by total_orders DESC ";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_top_sold_items()
{

    global $connection;
    $sql = "SELECT Top 10 item, item_description, uom, SUM(CAST(qty AS float)) as quantity, COUNT(*) AS total_orders ";
    $sql .= "FROM [DailyMart].[dbo].[order] ";
    $sql .= "GROUP BY item, item_description, uom order by quantity DESC ";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_top_sold_items_by_category()
{

    global $connection;
    $sql = "SELECT substring(item,1,1) as start, SUM(CAST(qty AS float)) as quantity ";
    $sql .= "FROM [DailyMart].[dbo].[order] ";
    $sql .= "group by substring(item,1,1) ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_category_from_initial($initial)
{
    global $connection;
    $sql = "SELECT TOP 1 * FROM [DailyMart].[dbo].[category] where substring(CAST(category_id AS varchar),1,1) = '{$initial}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_item_count_per_category($initial)
{
    global $connection;
    $sql = "SELECT TOP 1 * FROM [DailyMart].[dbo].[category] where substring(CAST(category_id AS varchar),1,1) = '{$initial}'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function is_sales_report($posting_date, $cashier, $branch)
{

    global $connection;

    $sql = "SELECT posting_date,cashier,branch,total_amount_after_vat ";
    $sql .= "FROM [DailyMart].[dbo].[sales_report] ";
    $sql .= "where posting_date = '" . $posting_date . "' and cashier='" . $cashier . "' and  branch='" . $branch . "'";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    $count = 0;
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $count++;
        break;
    }
    if ($count > 0) {
        return 'exists';
    } else {
        return 'not exists';
    }
}

function create_sales_amount()
{
    global $connection;
    if (isset($_SESSION["username"])) {
        $user = find_admin_by_admin_username($_SESSION["username"]);
        // $role = find_role_by_id($user['role_id']);

    }
    $role = rtrim($user["role"]);
    if ($role == 'admin') {
        $location_in = "'SHOP01_02','SHOP02_02','SHOP03_02','SHOP04_02','SHOP05_02','SHOP06_02','SHOP07_02','SHOP08_02','SHOP09_02','SHOP10_02'";
        $sql = "SELECT cashier,posting_date,location_code,sum(amount_including_vat) as total_amount ";
        $sql .= "FROM [DailyMart].[dbo].[view_sales_header_buffer_dailymart] where location_code in ('SHOP01_02','SHOP02_02','SHOP03_02','SHOP04_02','SHOP05_02','SHOP06_02','SHOP07_02','SHOP08_02','SHOP09_02','SHOP10_02')";
        $sql .= " group by cashier,posting_date,location_code";
    } else {
        $location = rtrim(strtoupper($user["first_name"])) . "_02";
        $sql = "SELECT cashier,posting_date,location_code,sum(amount_including_vat) as total_amount ";
        $sql .= "FROM [DailyMart].[dbo].[view_sales_header_buffer_dailymart] where location_code = '" . $location . "'";
        $sql .= " group by cashier,posting_date,location_code";

    }


    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

        // array_push($category_ids, $row['category_id']);
        $posting_date = $row['posting_date'];
        $cashier = $row['cashier'];
        $branch = $row['location_code'];
        $total_amount = $row['total_amount'];
        if (is_sales_report($posting_date->format('Y-m-d'), $cashier, $branch) == 'exists') {

            // do not insert
            //return 'exists';
        } else {

            $query = "INSERT INTO [dbo].[sales_report] ([posting_date] ,[branch] ,[cashier] ,[total_amount_after_vat],confirm) ";
            $query .= "VALUES('" . $posting_date->format('Y-m-d') . "',N'{$branch}','" . $cashier . "',N'{$total_amount}','not confirmed')";
            // return 'doesnt exist';
            $result_set = sqlsrv_query($connection, $query);
            confirm_query($result_set);

            if ($result_set) {
                // Success
//        $_SESSION["art_message"] = "Added to cart successfully! " . $query;
                // return true;
                //   return "right";
            } else {
                // Failure
                //    $_SESSION["art_error"] = "Add to cart failed. " . $query;
                //    return "wrong";
            }
        }

    }

//return $location;
//return $count.$location;
//return $posting_date;

}

function fetch_sales_amount()
{
    global $connection;

    create_sales_amount();
    if (isset($_SESSION["username"])) {
        $user = find_admin_by_admin_username($_SESSION["username"]);
        // $role = find_role_by_id($user['role_id']);

    }
    $role = rtrim($user["role"]);
    if ($role == "admin") {
        $location_in = "'SHOP01_02','SHOP02_02','SHOP03_02','SHOP04_02','SHOP05_02','SHOP06_02','SHOP07_02','SHOP08_02','SHOP09_02','SHOP10_02'";

        $sql = "SELECT id,posting_date, branch, cashier, total_amount_after_vat,confirm ";
        $sql .= "FROM [DailyMart].[dbo].[sales_report] where branch in (" . $location_in . ")";
        $sql .= "";
    } else {
        $location = rtrim(strtoupper($user["first_name"])) . "_02";

        $sql = "SELECT id,posting_date, branch, cashier, total_amount_after_vat,confirm ";
        $sql .= "FROM [DailyMart].[dbo].[sales_report] where branch = '" . $location . "'";
        $sql .= "";
    }

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;


}

function fetch_sales_amount_by_date($start_date, $end_date)
{
    global $connection;

    create_sales_amount();
    if (isset($_SESSION["username"])) {
        $user = find_admin_by_admin_username($_SESSION["username"]);
        // $role = find_role_by_id($user['role_id']);

    }
    $role = rtrim($user["role"]);


    $startDate = $start_date . " " . "00:00:00";
    $endDate = $end_date . " " . "23:59:59";

    if ($role == "admin") {
        $location_in = "'SHOP01_02','SHOP02_02','SHOP03_02','SHOP04_02','SHOP05_02','SHOP06_02','SHOP07_02','SHOP08_02','SHOP09_02','SHOP10_02'";
        $sql = "SELECT id, posting_date, branch, cashier, total_amount_after_vat,confirm  ";
        $sql .= "FROM [DailyMart].[dbo].[sales_report] where branch in (" . $location_in . ") and posting_date BETWEEN '" . $startDate . "' and '" . $endDate . "'";
        $sql .= "";
    } else {
        $location = rtrim(strtoupper($user["first_name"])) . "_02";
        $sql = "SELECT id, posting_date, branch, cashier, total_amount_after_vat,confirm  ";
        $sql .= "FROM [DailyMart].[dbo].[sales_report] where branch = '" . $location . "' and posting_date BETWEEN '" . $startDate . "' and '" . $endDate . "'";
        $sql .= "";
    }


    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;


}

function sales_report_branch()
{
    if (isset($_SESSION["username"])) {
        $user = find_admin_by_admin_username($_SESSION["username"]);
        // $role = find_role_by_id($user['role_id']);

    }
    $role = $user["role"];
    if ($role == "admin") {
        $location_in = "'SHOP01_02','SHOP02_02','SHOP03_02','SHOP04_02','SHOP05_02','SHOP06_02','SHOP07_02','SHOP08_02','SHOP09_02','SHOP10_02'";
        return find_shop_by_location_all($location_in);
    } else {
        $location = rtrim(strtoupper($user["first_name"])) . "_02";
        return find_shop_by_location($location);
    }


}

function find_all_dailymart_location()
{
    global $connection;

    $sql = "select [location_code],[location_name] from [DailyMart].[dbo].[view_dailymart_sales] group by [location_code],[location_name]";
    $stmt = sqlsrv_query($connection, $sql);

    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;

}

function dailymart_sales_by_date($shop, $start_date, $end_date)
{
    global $connection;

    $startDate = $start_date . " " . "00:00:00";
    $endDate = $end_date . " " . "23:59:59";

    if ($shop == "All") {
        $sql = "SELECT [invoice_date], [product_group_code], [product_group_description], sum([amount_before_vat]) as amount, [location_code], [location_name] ";
        $sql .= "FROM [DailyMart].[dbo].[view_dailymart_sales] WHERE invoice_date BETWEEN '" . $startDate . "' and '" . $endDate . "' ";
        $sql .= "GROUP BY [invoice_date], [product_group_code], [product_group_description], [location_code], [location_name] ";
        $sql .= "ORDER BY [invoice_date] DESC, [location_name] ASC, [product_group_description] ASC ";
    } else {
        $sql = "SELECT [invoice_date], [product_group_code], [product_group_description], sum([amount_before_vat]) as amount, [location_code], [location_name] ";
        $sql .= "FROM [DailyMart].[dbo].[view_dailymart_sales] where [location_code] = '" . $shop . "' and invoice_date BETWEEN '" . $startDate . "' and '" . $endDate . "' ";
        $sql .= "GROUP BY [invoice_date], [product_group_code], [product_group_description], [location_code], [location_name] ";
        $sql .= "ORDER BY [invoice_date] DESC, [location_name] ASC, [product_group_description] ASC ";
    }

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;


}

function find_shop_by_location($location)
{
    global $connection;

    $sql = "select * FROM [DailyMart].[dbo].[view_sales_header_buffer_dailymart] where location_code = '" . $location . "'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_shop_by_location_all($location_in)
{
    global $connection;

    $sql = "select * FROM [DailyMart].[dbo].[view_sales_header_buffer_dailymart] where location_code in (" . $location_in . ")";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

function find_cashier_name_by_cashier($cashier)
{
    global $connection;

    $sql = "select * FROM [DailyMart].[dbo].[view_sales_header_buffer_dailymart] where cashier = '" . $cashier . "'";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}

// end dashboard functions

//for report pages

function find_top_customers_report()
{
    global $connection;
    $sql = "SELECT [sell_to_customer_no], [sell_to_customer_name], SUM(CAST([amount] as decimal(18,2))) as amount, SUM(CAST([amount_including_vat] as decimal(18,2))) as amount_including_vat";
    $sql .= ", SUM(CAST([amount_including_vat] as decimal(18,2))) * 100.0 / SUM(SUM(CAST([amount_including_vat] as decimal(18,2)))) OVER () AS contribution ";
    $sql .= "FROM [DailyMart].[dbo].[sales_line_buffer_dailymart] ";
    $sql .= "group by [sell_to_customer_no],[sell_to_customer_name] order by amount DESC, amount_including_vat DESC ";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_sales_locations()
{

    global $connection;
    $sql = "SELECT location_code, location_name ";
    $sql .= "FROM [DailyMart].[dbo].[sales_line_buffer_dailymart] ";
    $sql .= "group by location_code, location_name ";
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_top_customers_filter($shop, $category, $product_group)
{

    global $connection;
    $sql = "SELECT [sell_to_customer_no], [sell_to_customer_name], SUM(CAST([amount] as decimal(18,2))) as amount, SUM(CAST([amount_including_vat] as decimal(18,2))) as amount_including_vat";
    $sql .= ", SUM(CAST([amount_including_vat] as decimal(18,2))) * 100.0 / SUM(SUM(CAST([amount_including_vat] as decimal(18,2)))) OVER () AS contribution ";
    $sql .= "FROM [DailyMart].[dbo].[sales_line_buffer_dailymart] where ";
    if ($shop != -1) {
        $sql .= "location_code = '{$shop}' ";
    }
    if ($category != -1) {
        if ($shop != -1) {
            $sql .= 'and ';
        }
        $sql .= "item_category_code = '{$category}' ";
    }
    if ($product_group != -1) {
        if ($shop != -1 || $category != -1) {
            $sql .= 'and ';
        }
        $sql .= "product_group_code = '{$product_group}' ";
    }
    if ($shop == -1 && $category == -1 && $product_group == -1) $sql .= '1 = 1 ';
    $sql .= "group by [sell_to_customer_no],[sell_to_customer_name] order by amount DESC, amount_including_vat DESC ";
    $stmt = sqlsrv_query($connection, $sql);
    // confirm_query($stmt);

    if ($stmt === false) {
        echo $sql . ' got error. <br> ';
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_featured()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[product_group]  ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

//FAVORITES
function find_all_item_favorites()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where type = 'item' ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_cart_favorites()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where type = 'cart' ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_item_favorites_by_customer_id($customer_id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where customer_id = $customer_id and type = 'item'";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_cart_favorites_by_customer_id($customer_id)
{
    global $connection;
    $sql = "SELECT cart_id, cart_name, DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day, DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute,COUNT(*) AS Totals ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where customer_id = $customer_id and type = 'cart' group by cart_id,DATEPART(year, [created_at]), DATEPART(month, [created_at]), DATEPART(day, [created_at]), DATEPART(hour, [created_at]), DATEPART(minute, [created_at]), cart_name ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_favorites_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where id = $id ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_favorites_by_cart_id($cart_id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where cart_id = $cart_id ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_favorite_by_customer_and_item($customer_id, $item_id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= "FROM [DailyMart].[dbo].[favorites] where customer_id = '{$customer_id}' and item_id = '{$item_id}' and type = 'item'";

    $stmt = sqlsrv_query($connection, $sql);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return true;
    } else {
        return false;
    }
}

function find_max_cart_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(cart_id as decimal(18))) as cart_id FROM [dbo].[favorites]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_card_category()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[card_category] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_card_subcategory()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[card_subcategory] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_max_card_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(id as decimal(18))) as id FROM [dbo].[card_item]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_card_item_code()
{
    global $connection;

    $query = "SELECT MAX(CAST(item_code as decimal(18))) as item_code FROM [dbo].[card_item]";
    // $query = "SELECT item_code as decimal(18))) as item_code FROM [dbo].[card_item]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_ecard_item_code()
{
    global $connection;

    $query = "SELECT MAX(CAST(eCard_item_code as decimal(18))) as eCard_item_code FROM [dbo].[eCard]";
    // $query = "SELECT item_code as decimal(18))) as item_code FROM [dbo].[card_item]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_pcard_item_code()
{
    global $connection;

    //$query = "SELECT MAX(CAST(pCard_item_code as decimal(18))) as pCard_item_code FROM [dbo].[pCard]";
    $query = "SELECT MAX(CAST(item_code as decimal(18))) as item_code FROM [dbo].[pCard_item]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_all_card_item()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[card_item] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_ecard_item()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[eCard] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_ecard_transfer()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[eCard_Transfer] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_ecard_sales()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[eCard_Sales] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_ecard_used()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[eCard_Used] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_item()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_item] ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_purchase()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_purchase] order by status , id desc; ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_active_pcard_purchase()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_purchase] where status = 1 and transfer = 0 order by status , id desc; ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_active_pcard_purchaset()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_purchase] where status = 1 and transfer = 0 order by status , id desc; ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $sql;
}

function find_all_activate_pCard_transfer_by_shop($shop)
{
    global $connection;

    $shops = ($shop == "all") ? "" : " and transfer_to_location_code = '{$shop}' ";

    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] where [activation_status] = 1 and [sales_status] = 0 $shops order by activation_status , id desc; ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_activate_pCard_transfer_by_shop_and_barcode($shop, $barcode)
{
    global $connection;

    $sql = "SELECT *  ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] where [activation_status] = 1 
             and [sales_status] = 0 and transfer_to_location_code = '{$shop}' and pCard_qrcode = '{$barcode}'
             order by activation_status , id desc; ";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_group_amount_all_pcard_transfer_by_date($date)
{
    global $connection;
    $sql = "SELECT Count(*) as total, amount FROM [DailyMart].[dbo].[pCard_Transfer] where [date_recieved] = '{$date}' group by amount";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_purchase_by_doc_group_by_amt()
{
    global $connection;
    $sql = "SELECT amount, CAST(document_date as DATE) as document_date, CAST(created_at as DATE) as created_at, count(*) as value ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Purchase] ";
    $sql .= "group by amount, CAST(document_date as DATE), CAST(created_at as DATE) ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_transfer_by_doc_group_by_amt($doc)
{
    global $connection;
    $sql = "SELECT amount, recieve_document_number, CAST(date_recieved as DATE) as date_recieved, CAST(created_at as DATE) as created_at, count(*) as value ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] ";
    $sql .= "where recieve_document_number = '{$doc}' ";
    $sql .= "group by amount, recieve_document_number, CAST(date_recieved as DATE), CAST(created_at as DATE) ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_transfer_group_by_amt()
{
    global $connection;
    $sql = "SELECT amount FROM [DailyMart].[dbo].[pCard_Transfer] group by amount";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_sales_group_by_amt()
{
    global $connection;
    $sql = "SELECT amount FROM [DailyMart].[dbo].[pCard_Sales] group by amount";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_purchase_group_by_amt()
{
    global $connection;
    $sql = "SELECT amount FROM [DailyMart].[dbo].[pCard_Purchase] group by amount";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_transfer_group()
{
    global $connection;
    $sql = "SELECT recieve_document_number, transfer_from_location_code, transfer_to_location_code, CAST(date_recieved AS DATE) as date_recieved, CAST(created_at AS DATE) as created_at  ";
    // $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    // $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute ";
    $sql .= ",DATEPART(year, [date_recieved]) as year_r, DATEPART(month, [date_recieved]) as month_r, DATEPART(day, [date_recieved]) as day_r ";
    $sql .= ",DATEPART(hour, [date_recieved]) as hour_r, DATEPART(minute, [date_recieved]) as minute_r ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] ";
    $sql .= " group by recieve_document_number, CAST(created_at AS DATE), date_recieved, transfer_from_location_code, transfer_to_location_code order by date_recieved DESC ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_purchase_group()
{
    global $connection;
    $sql = "SELECT location_code, CAST(document_date AS DATE) as document_date2, CAST(created_at AS DATE) as created_at  ";
    // $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    // $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute ";
    $sql .= ",DATEPART(year, [document_date]) as year_r, DATEPART(month, [document_date]) as month_r, DATEPART(day, [document_date]) as day_r ";
    $sql .= ",DATEPART(hour, [document_date]) as hour_r, DATEPART(minute, [document_date]) as minute_r ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Purchase] ";
    $sql .= " group by CAST(created_at AS DATE), document_date, location_code order by document_date DESC ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_transfer_by_date($date)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute ";
    $sql .= ",DATEPART(year, [date_recieved]) as year_r, DATEPART(month, [date_recieved]) as month_r, DATEPART(day, [date_recieved]) as day_r ";
    $sql .= ",DATEPART(hour, [date_recieved]) as hour_r, DATEPART(minute, [date_recieved]) as minute_r ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] where [date_recieved] = '{$date}' ";
    $sql .= " order by created_at DESC ";
    // return $sql;
    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_transfer()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] order by created_at DESC";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_sales()
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Sales] order by id DESC";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_use()
{
    $var = find_admin_by_admin_username($_SESSION['username']);
    $string = '';
    if ($var['shop_location'] != 'all') {
        $string = "where location_code = '" . $var['shop_location'] . "'";
    }
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Used] $string order by id desc;";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_all_pcard_used_by_sales_document_number($sales_document_number)
{
    $var = find_admin_by_admin_username($_SESSION['username']);
    $string = 'where sales_document_number = ' . $sales_document_number;
    // if($var['shop_location'] != 'all'){
    //     $string = " and location_code = '".$var['shop_location']."'";
    // }
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Used] $string order by id desc;";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_pcard_transfer_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Transfer] where id = $id";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_card_category_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $query .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $query .= "FROM [dbo].[card_category] WHERE id = '{$id}' ";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    // return $query;
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_card_subcategory_by_id($id)
{
    global $connection;

    $query = "SELECT * ";
    $query .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $query .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $query .= "FROM [dbo].[card_subcategory] WHERE id = '{$id}' ";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_card_item_by_category($category)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[card_item] where category = $category";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_card_item_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[card_item] where id = $id";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_ecard_item_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[eCard] where id = $id";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_pcard_item_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_item] where id = $id";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_pcard_purchase_by_id($id)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Purchase] where id = $id";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_pcard_by_item_code($code)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_item] where item_code = $code";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_ecard_item_by_code($code)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[eCard] where eCard_item_code = $code";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_eCard_by_category($category)
{
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_date]) as year, DATEPART(month, [created_date]) as month, DATEPART(day, [created_date]) as day ";
    $sql .= ",DATEPART(hour, [created_date]) as hour, DATEPART(minute, [created_date]) as minute, created_date ";
    $sql .= "FROM [DailyMart].[dbo].[eCard] where category = $category";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function find_transfered_card_and_balance_by_user($card_number)
{
    global $connection;
    $query = "select *, (select coalesce(sum(coalesce(total_amount, 0)), 0) from [DailyMart].[dbo].[eCard_Transfer] where document_number = '{$card_number}') - (select coalesce(sum(coalesce(used_amount, 0)), 0) from [DailyMart].[dbo].[eCard_Used] where convert(varchar, eCard_document_number) = '{$card_number}') as balance from [DailyMart].[dbo].[eCard_Transfer] where document_number = '{$card_number}'";
    // $query .= "FROM [DailyMart].[dbo].[customer] where mobile_number = '{$prefix}{$number}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_sales_card_and_balance_by_user($card_number)
{
    global $connection;
    $query = "select *, (select coalesce(sum(coalesce(amount, 0)), 0) from [DailyMart].[dbo].[pCard_Sales] where document_number = '{$card_number}') - (select coalesce(sum(coalesce(used_amount, 0)), 0) from [DailyMart].[dbo].[pCard_Used] where convert(varchar, sales_document_number) = '{$card_number}') as balance from [DailyMart].[dbo].[pCard_Sales] where document_number = '{$card_number}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_sales_card_and_balance_by_transfer_number($card_number)
{
    global $connection;
    $query = "select *, (select coalesce(sum(coalesce(amount, 0)), 0) from [DailyMart].[dbo].[pCard_Sales] where transfer_document_number = '{$card_number}') - (select coalesce(sum(coalesce(used_amount, 0)), 0) from [DailyMart].[dbo].[pCard_Used] where convert(varchar, sales_document_number) = (select document_number from [DailyMart].[dbo].[pCard_Sales] where transfer_document_number = '{$card_number}')) as balance from [DailyMart].[dbo].[pCard_Sales] where transfer_document_number = '{$card_number}'";
    $result_set = sqlsrv_query($connection, $query);
    // return $query;
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_sales_ecard_and_balance_by_user($card_number)
{
    global $connection;
    $query = "select *, (select coalesce(sum(coalesce(amount, 0)), 0) from [DailyMart].[dbo].[eCard_Sales] where document_number = '{$card_number}') - (select coalesce(sum(coalesce(used_amount, 0)), 0) from [DailyMart].[dbo].[eCard_Used] where convert(varchar, sales_document_number) = '{$card_number}') as balance from [DailyMart].[dbo].[eCard_Sales] where document_number = '{$card_number}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function create_used_card($transfer_number, $user, $name, $phone, $email, $order_number, $location, $used_from, $used_amount)
{
    global $connection;

    $document_date = new DateTime('now', new DateTimeZone('+0300'));
    $document_date = $document_date->format('Y-m-d H:i:s');

    $query = "insert into [DailyMart].[dbo].[eCard_Used] ";
    $query .= "([document_date] ,[eCard_document_number] ,[Used_by_cust_id] ,[Used_by_cust_name] ,[used_by_phone_no] ";
    $query .= ",[used_by_email] ,[sales_order_number] ,[shop_location] ,[used_by] ,[used_amount]) ";
    $query .= "values ('{$document_date}', '{$transfer_number}', '{$user}', '{$name}', '{$phone}', '{$email}', '{$order_number}', '{$location}', '0', '{$used_amount}');";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success
        return true;
        // $_SESSION["art_message"] = "User Created.";
    } else {
        // Failure
        return false;
        // $_SESSION["art_error"] = "User creation failed.";
    }
}

function create_used_pcard2($sales_number, $item_code, $item_descr, $user, $name, $phone, $email, $address, $order_number, $location_code, $location, $used_amount, $fs_number)
{
    global $connection;

    $document_date = new DateTime('now', new DateTimeZone('+0300'));
    $document_date = $document_date->format('Y-m-d H:i:s');

    $query = "insert into [DailyMart].[dbo].[pCard_Used] ";
    $query .= "([document_date],[item_code],[item_description],[sales_document_number],[Used_by_cust_id],[Used_by_cust_name],[used_by_cust_phone]
			  ,[used_by_cust_email],[used_by_cust_address],[sales_order_number],[location_code],[location_description]
			  ,[used_by],[created_at],[used_amount],[FS_number]) ";
    $query .= "values ('{$document_date}','{$item_code}','{$item_descr}', '{$sales_number}', '{$user}', '{$name}', '{$phone}', '{$email}', '{$address}', 
			 '{$order_number}', '{$location_code}', '{$location}', '0', '{$document_date}', '{$used_amount}', '{$fs_number}'); ";

    $query .= "update [DailyMart].[dbo].[pCard_Sales] set [use_status] = 1 where document_number = '{$sales_number}';";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success
        return true;
    } else {
        // Failure
        return false;
    }
}

function create_used_pcard($sales_number, $item_code, $item_descr, $user, $name, $phone, $email, $address, $order_number, $location_code, $location, $used_amount)
{
    global $connection;

    $document_date = new DateTime('now', new DateTimeZone('+0300'));
    $document_date = $document_date->format('Y-m-d H:i:s');

    $query = "insert into [DailyMart].[dbo].[pCard_Used] ";
    $query .= "([document_date],[item_code],[item_description],[sales_document_number],[Used_by_cust_id],[Used_by_cust_name],[used_by_cust_phone]
			  ,[used_by_cust_email],[used_by_cust_address],[sales_order_number],[location_code],[location_description]
			  ,[used_by],[created_at],[used_amount]) ";
    $query .= "values ('{$document_date}','{$item_code}','{$item_descr}', '{$sales_number}', '{$user}', '{$name}', '{$phone}', '{$email}', '{$address}', 
			 '{$order_number}', '{$location_code}', '{$location}', '0', '{$document_date}', '{$used_amount}');";

    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($user_set) {
        // Success
        return true;
    } else {
        // Failure
        return false;
    }
}

function find_order_total_price($order_id)
{
    global $connection;
    $query = "select sum(cast(total_price as float)) as totalP FROM [DailyMart].[dbo].[order] where order_id = {$order_id} Group by order_id";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row['totalP'];
    } else {
        // return 0.00;
        return 0.00;
    }
}

function find_all_contact_addresses()
{
    global $connection;
    $query = "select * FROM [DailyMart].[dbo].[appcontact] ";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_single_pending_card_by_id($pending_card_id)
{
    global $connection;

    $query = "SELECT TOP 1 * ";
    $query .= "FROM [dbo].[pending_card_order] WHERE pending_card_id = '{$pending_card_id}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function generate_unique_random_coupon_string()
{
    $length = 6;
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }

    if (check_coupon($randomString)) {
        return generate_unique_random_coupon_string();
    }

    return strtolower($randomString);
}

function check_coupon($coupon)
{
    global $connection;

    $randomString = strtolower(trim($coupon));

    $query = "SELECT * ";
    $query .= "FROM [dbo].[entry] ";
    $query .= "WHERE LOWER([item_coupon]) = LOWER('{$randomString}');";
    $user_set = sqlsrv_query($connection, $query);
    confirm_query($user_set);

    if ($row = sqlsrv_fetch_array($user_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }
}

/**
 *
 * Functions of Inventory app start
 */
function find_all_inventory_accounts()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count_account]";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_inventory_account_by_username($username)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count_account] where username = '$username'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return false;
    }
}

function find_all_count_report()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count]";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_submitted_count_report_group()
{
    global $connection;

    $query = "SELECT date_of_count as date, location, count(*) as count,  SUM(CAST(qty as decimal(18,2))) as total ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where date_of_count IS NOT NULL group by date_of_count, location order by date_of_count DESC";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_count_report_group()
{
    global $connection;

    $query = "SELECT device_id, date, counted_by, location, count(*) as count,  SUM(CAST(qty as decimal(18,2))) as total, date_of_count ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where date_of_count IS NULL group by date, counted_by, location,  date_of_count, device_id ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}

function find_all_count_report_filter($start_date, $end_date, $by, $location)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where ";
    if ($start_date != -1) {
        $query .= "(date between '" . $start_date . "' and '" . $end_date . "') ";
    }
    if ($by != -1) {
        if ($start_date != -1) {
            $query .= 'and ';
        }
        $query .= "counted_by = '{$by}' ";
    }
    if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
    // return $query;
}

function find_all_count_report_filter2($start_date, $end_date, $by, $location)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where ";
    if ($start_date != -1) {
        $query .= "(date between '" . $start_date . "' and '" . $end_date . "') ";
    }
    if ($by != -1) {
        if ($start_date != -1) {
            $query .= 'and ';
        }
        $query .= "counted_by = '{$by}' ";
    }
    if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    return $query;
}

function find_all_count_report_filter_submitted($start_date, $end_date, $location)
{
    global $connection;
    $by = -1;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where ";
    if ($start_date != -1) {
        $query .= "(date_of_count between '" . $start_date . "' and '" . $end_date . "') ";
    }
    if ($by != -1) {
        if ($start_date != -1) {
            $query .= 'and ';
        }
        $query .= "counted_by = '{$by}' ";
    }
    if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';
    $query .= ' order by item_id ASC ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
    // return $query;
}

function prepare_submitted_count_report($item, $date_)
{
    $items = array();
    while ($row = sqlsrv_fetch_array($item, SQLSRV_FETCH_ASSOC)) {
        $item_no = $row["item_id"];
        $location = $_GET["location"];
        $location_sub = substr($location, -2);
        $date = date('Y-m-d');
        // $nav_result = find_nav_quantity_where_item($item_no, $location_sub, $date_);
        $timestamp = $row['timestamp'];
        if ($row['timestamp'] != null) {
            date_default_timezone_set('utc');
            $date = new DateTime('@' . substr($timestamp, 0, -3));
            $date->setTimezone(new DateTimeZone('Africa/Addis_Ababa'));
        }
        $current_item = find_item_by_item_id($row["item_id"]);
        $shop = find_shop_by_id($row["location"])['title_en'];
        if (!empty($items[$item_no])) {
            $old = $items[$item_no];
            ini_set('display_errors', 0);
            $new = array(
                "id" => $row["id"],
                "item_id" => $row["item_id"],
                "item_code1" => $current_item["item_code1"],
                "title_en" => $current_item["title_en"],
                "qty" => floatval($row["qty"]) + floatval($old['qty']),
                // "qty" => number_format(floatval($row["qty"]), 2) + number_format(floatval($old['qty']), 2),
                // "nav_qty" => number_format($nav_result["quantity"], 2),
            );
            $items[$item_no] = $new;
        } else {
            $items[$item_no] = array(
                "id" => $row["id"],
                "item_id" => $row["item_id"],
                "item_code1" => $current_item["item_code1"],
                "title_en" => $current_item["title_en"],
                "qty" => $row["qty"], 2,
                // "nav_qty" => number_format($nav_result["quantity"], 2),
            );
        }
    }
    return $items;
}

function find_used_pcard_report_filter($start_date, $end_date, $location, $by = null)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[pCard_Used] where ";
    if ($start_date != -1) {
        $query .= "(created_at between '" . $start_date . " 00:00:00.000' and '" . $end_date . " 23:59:59.000') ";
    }
    if ($location == 'all') {

    } else if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location_code = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
    // return $query;
}

function find_single_count_report_filter_submitted($start_date, $end_date, $location)
{
    global $connection;
    $by = -1;
    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where date_of_count IS NOT NULL and ";
    if ($start_date != -1) {
        $query .= "(date_of_count between '" . $start_date . "' and '" . $end_date . "') ";
    }
    if ($by != -1) {
        if ($start_date != -1) {
            $query .= 'and ';
        }
        $query .= "counted_by = '{$by}' ";
    }
    if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

    // return $result_set;
    // return $query;
}

function find_all_pcard_used_by_qrcode($qrcodeused)
{
    $var = find_admin_by_admin_username($_SESSION['username']);
    $string = intval($qrcodeused);
    // if($var['shop_location'] != 'all'){
    //     $string = " and location_code = '".$var['shop_location']."'";
    // }
    global $connection;
    $sql = "SELECT * ";
    $sql .= ",DATEPART(year, [created_at]) as year, DATEPART(month, [created_at]) as month, DATEPART(day, [created_at]) as day ";
    $sql .= ",DATEPART(hour, [created_at]) as hour, DATEPART(minute, [created_at]) as minute, created_at ";
    $sql .= "FROM [DailyMart].[dbo].[pCard_Used] where pCard_qrcode = '" . intval($qrcodeused) . "' order by id desc;";

    $stmt = sqlsrv_query($connection, $sql);
    confirm_query($stmt);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $stmt;
}

function balance_at_date($end_date, $customer_name)
{
    global $connection;
    $by = -1;
    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[pCard_Used] where (created_at < DATEADD(day, 1, '" . $end_date . "')) 
				AND (Used_by_cust_name LIKE '%" . $customer_name . "%' )";
    /* if ($end_date != -1) {
          $query .= "(created_at <'" . $end_date . "') ";
     }

     if ($by != -1) {
         if ($customer_name != -1) {
             $query .= 'and ';
         }
         $query .= "(Used_by_cust_name LIKE '%" . $customer_name . "%' )";
     }
     /*if ($by != -1) {
         if ($start_date != -1) {
             $query .= 'and ';
         }
         $query .= "counted_by = '{$by}' ";
     }*/
    /*if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }*/
    // if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';


    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    $balance_counter = 0;
    if (!(is_null($result_set))) {

        while ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {

            $balance_counter += $row['used_amount'];

        }
        return $balance_counter;
    } else {
        return null;
    }

    // return $result_set;
    // return $query;
}

function find_single_used_pcard_report_filter($start_date, $end_date, $location, $by = null)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[pCard_Used] where created_at IS NOT NULL and ";
    if ($start_date != -1) {
        $query .= "(created_at between '" . $start_date . " 00:00:00.000' and '" . $end_date . " 23:59:59.000') ";
    }
    // if($by != -1){
    //     if($start_date != -1){
    //         $query .= 'and ';
    //     }
    //     // $query .= "counted_by = '{$by}' ";
    // }
    if ($location == 'all') {

    } else if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location_code = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

    // return $result_set;
    // return $query;
}

function find_all_count_report_filter_deep($start_date, $end_date, $by, $location, $item_id, $qty)
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count] where ";
    $query .= "item_id = '{$item_id}' and ";
    $query .= "qty = '{$qty}' and ";
    if ($start_date != -1) {
        $query .= "(date between '" . $start_date . "' and '" . $end_date . "') ";
    }
    if ($by != -1) {
        if ($start_date != -1) {
            $query .= 'and ';
        }
        $query .= "counted_by = '{$by}' ";
    }
    if ($location != -1) {
        if ($by != -1 || $start_date != -1) {
            $query .= 'and ';
        }
        $query .= "location = '{$location}' ";
    }
    if ($start_date == -1 && $by == -1 && $location == -1) $query .= '1 = 1 ';

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
    // return $query;
}

function find_all_inventory_count_devices()
{
    global $connection;

    $query = "SELECT * ";
    $query .= "FROM [DailyMart].[dbo].[inventory_count_device] ";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}


function find_ecard_purchase_by_barcode_and_pin($barcode, $pin)
{
    global $connection;
    $query = "select * from [DailyMart].[dbo].[pCard_Purchase] where pCard_qrcode = '{$barcode}' and pCard_pin = '{$pin}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_pcard_purchase_by_barcode2($barcode, $pin)
{
    global $connection;
    $query = "select * from [DailyMart].[dbo].[pCard_Purchase] where pCard_qrcode = '{$barcode}' and pCard_pin = '{$pin}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_pcard_purchase_by_barcode($barcode)
{
    global $connection;
    $query = "select * from [DailyMart].[dbo].[pCard_Purchase] where pCard_qrcode = '{$barcode}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_pcard_transfer_by_barcode($barcode)
{
    global $connection;
    $query = "select * from [DailyMart].[dbo].[pCard_Transfer] where pCard_qrcode = '{$barcode}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        // return 0.00;
        return null;
    }
}

function find_all_used_pcard_by_sales_document_number($s_doc_no)
{
    global $connection;
    $query = "select * from [DailyMart].[dbo].[pCard_Used] where sales_document_number = '{$s_doc_no}'";

    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    return $result_set;
}


function find_transfer_pcard_by_purchase_document_number($p_doc_no)
{
    global $connection;

    $query = "SELECT TOP 1 * ";
    $query .= "FROM [dbo].[pCard_Transfer] WHERE purchase_document_number = '{$p_doc_no}'";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}


/**
 * Functions of Inventory app end
 */

//  Function for payment-success getting latest customer order
function find_latest_cutstomer_order_order_id($customer)
{
    global $connection;

    $query = "SELECT [customer_id],max(CAST([order_id] as numeric(18,0))) as morder_id ";
    $query .= "FROM [DailyMart].[dbo].[order] where [customer_id] = '{$customer}' group by [customer_id] ";
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_nav_quantity_where_item2($item_no, $location, $date)
{
    global $connection;

    $query = "SELECT item_no, item_description, SUM(quantity) as quantity ";
    $query .= "FROM [DailyMart].[dbo].[view_item_ledger_entry_DailyMart] ";
    $query .= "where physical_location NOT LIKE '%' + '99' and (Physical_Location = 'SHOP{$location}_02' or Physical_Location = 'SHOP{$location}_01' ) and ";
    $query .= "date <= '{$date}' and ";
    $query .= "item_no = '{$item_no}' ";
    $query .= "group by item_no, item_description ";
    return $query;
    ini_set('max_execution_time', 420);
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_nav_quantity_where_item($item_no, $location, $date)
{
    global $connection;

    $query = "SELECT item_no, item_description, SUM(quantity) as quantity ";
    $query .= "FROM [DailyMart].[dbo].[view_item_ledger_entry_DailyMart] ";
    $query .= "where physical_location NOT LIKE '%' + '99' and (Physical_Location = 'SHOP{$location}_02' or Physical_Location = 'SHOP{$location}_01' ) and ";
    $query .= "date <= '{$date}' and ";
    $query .= "item_no = '{$item_no}' ";
    $query .= "group by item_no, item_description ";
    // return $query;
    ini_set('max_execution_time', 420);
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_nav_quantity_where_item_test($item_no, $location, $date)
{
    ini_set('max_execution_time', 420);
    global $connection;

    $query = "SELECT item_no, item_description, SUM(quantity) as quantity ";
    $query .= "FROM [DailyMart].[dbo].[view_item_ledger_entry_DailyMart] ";
    $query .= "where physical_location NOT LIKE '%' + '99' and (Physical_Location = 'SHOP{$location}_02' or Physical_Location = 'SHOP{$location}_01' ) and ";
    $query .= "date <= '{$date}' and ";
    $query .= "item_no = '{$item_no}' ";
    $query .= "group by item_no, item_description ";
    // return $query;
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_nav_quantity_where($location, $date)
{
    global $connection;

    $query = "SELECT item_no, item_description, SUM(quantity) as quantity ";
    $query .= "FROM [DailyMart].[dbo].[view_item_ledger_entry_DailyMart] ";
    $query .= "where physical_location NOT LIKE '%' + '99' and (Physical_Location = 'SHOP{$location}_02' or Physical_Location = 'SHOP{$location}_01' ) and ";
    $query .= "date < '{$date}' ";
    $query .= "group by item_no, item_description ";
    // return $query;
    $result_set = sqlsrv_query($connection, $query);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function find_max_pCard_transfer_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(document_number as decimal(18))) as document_number FROM [dbo].[pCard_Transfer]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_pCard_purchase_id()
{
    global $connection;

    $query = "SELECT (MAX(CAST(document_number as decimal(18))) + 1) as document_number FROM [DailyMart].[dbo].[pCard_Purchase]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_pCard_sales_id()
{
    global $connection;

    $query = "SELECT (MAX(CAST(document_number as decimal(18))) + 1) as document_number FROM [DailyMart].[dbo].[pCard_sales]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_item_last_direct_cost($item_no)
{
    global $connection;

    $query = "SELECT [last_direct_cost] FROM [DailyMart].[dbo].[view_item] where item_code = '{$item_no}'";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }

}


function run_sp_query($sql)
{
    global $connection;
    $result_set = sqlsrv_query($connection, $sql);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return $result_set;
}

function run_sp_single_query($sql)
{
    global $connection;
    $result_set = sqlsrv_query($connection, $sql);
    confirm_query($result_set);

    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        return $row;
    } else {
        return null;
    }
}

function find_max_recieve_id()
{
    global $connection;

    $query = "SELECT MAX(CAST(recieve_document_number as decimal(18))) as recieve_document_number FROM [dbo].[pCard_Transfer]";
    $result_set = sqlsrv_query($connection, $query);
    if ($result_set === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($result_set, SQLSRV_FETCH_ASSOC)) {
        if ($row['recieve_document_number'] == null) {
            return 100000;
        }
        return $row['recieve_document_number'];
    } else {
        return 100000;
    }
}

?>