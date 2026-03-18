
<?php

include_once './core/utility.php';
include_once __DIR__ . '/core/db.php';
session_start();

$db = new DB('localhost', 'root', '', 'shops');
$db->connect();

// 1. Initialize cURL
$ch = curl_init();

// URL for multiple posts
curl_setopt($ch, CURLOPT_URL, "https://jsonplaceholder.typicode.com/posts");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);


if(curl_errno($ch)){
    echo 'cURL error: ' . curl_error($ch);
} else {
    $posts = json_decode($response, true); // array of posts
    foreach($posts as $post){
        // dd($post);

      echo "title:". $post['title'] ."<br>";
    //   echo "description".$post['body']."<br>";
    }
}

$data =['name'=>'suchana', 'age'=>'20'];
$jsondata= json_encode($data);
print_r( json_decode($jsondata));

  $count = count($posts);
//   dd($posts);
    echo '<br>Total posts: ' . $count;


   

// if (isset($posts['data']) && is_array($posts['data'])){
//     $count= count($posts['data']);
//     echo 'data' . $count;   
// }


die();







// phpinfo();
// function RedirectLoginUserToHomePage()
// {
//     $user = $_SESSION['user'] ?? null;

  
       
//         if ($user['role'] === 'admin') {
//             header('location: /dashboard');
//         } else {
//             header('location: /home');
//         }
//     

    // If this point is reached, user is buyer or super admin
    // The page/function can continue

function OnlySuperAdminCanAccess()
{
  

    $user = $_SESSION['user'] ?? null;

    if (!$user) {
        // Not logged in
        header('Location: /login');
        exit;
    }

    if ($user['role'] !== 'super_admin') {
        // Logged in but not super admin
        header('Location: /dashboard'); // Redirect to normal dashboard
        exit;
    }

    // If this point is reached, user is super admin
    // The function can continue
}


function RedirectLoginUserToHomePage()
{
    $user = $_SESSION['user'] ?? null;
    if (!$user ){
        //   header('location: /login');            // normal user home
            return;

    }

        if ($user['role'] === 'super_admin') {
            header('location: /superadmin_dashboard'); 
            exit;
        } elseif ($user['role'] === 'admin') {
            header('location: /dashboard');       // normal admin dashboard
            exit;
        } else {

            header('location: /home');            // normal user home
            exit;
        }
    }






function RedirectNotLoginUserToLoginPage()
{
    $user = $_SESSION['user'] ?? [];
    if (count($user) == 0) { //n0
        header("location:/login");
    }
}
function fileUpload($name, $destination)
{
    $fileName = $_FILES[$name]['name'];
    $tempPath = $_FILES[$name]["tmp_name"];
    $uploadDir = $destination;
    $to = $uploadDir . $fileName;
    $fileName = $_FILES[$name]['name'];

    return move_uploaded_file($tempPath, $to);
}
function db()
{
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "shops";
    $conn = new mysqli($servername, $username, $password, $database);
    return $conn;
}

$uri = $_SERVER['REQUEST_URI'];
$uri = parse_url($uri, PHP_URL_PATH);

if ($uri === '/home') {
    include './views/home.php';

} elseif ($uri === '/about') {
    include './views/about.php';

} elseif ($uri === '/product') {
    include './views/product.php';

}  elseif ($uri === '/blog') {
    include './views/blog.php';

} elseif ($uri === '/register') {
    include './views/register.php';

} elseif ($uri === '/login') {
    include './views/login.php';

} elseif ($uri === '/edit') {
    include './views/edit.php';

}else if ($uri === '/superadmin_dashboard') {
    include './views/admin/superadmin_dashboard.php';

 }else if ($uri === '/dashboard') {
    include './views/admin/dashboard.php';

} elseif ($uri === '/adminheader') {
    include './views/admin/admin-header.php';

}elseif ($uri === '/order_update') {
    include './controller/sell/order_update.php';

}else if ($uri === '/add') {
    include './views/admin/add.php';

} elseif ($uri === '/admin_edit') {
    include './views/admin/admin_edit.php';

} elseif ($uri === '/post') {
    include './controller/admin/post.php';

} else if ($uri === '/admin_update') {
    include './controller/admin/admin_update.php';

} else if ($uri === '/admindelete') {
    include './controller/admin/admindelete.php';

} else if ($uri === '/dashcontrol') {
    include './controller/admin/dashcontrol.php';

} else if ($uri == '/product_list') {
    include './views/admin/product_list.php';

} else if ($uri === '/check') {
    include './views/user/check.php';

} else if ($uri === '/MyOrder') {
    include './views/orders/MyOrder.php';

}  elseif ($uri === '/buy') {
    include './controller/sell/buy.php';

} elseif ($uri === '/update') {
    include './controller/user/update.php';

} else if ($uri === '/display') {
    include './views/user/display.php';

}else if ($uri === '/transcation') {
    include './controller/admin/transcation.php.php';

  }else if ($uri === '/checkout') {
    include './controller/user/checkout.php';

}else if ($uri === '/delete') {
    include './controller/delete.php';

} elseif ($uri === '/logout') {
    include './controller/user/logout.php';

} elseif ($uri === '/auth') {
    include './controller/user/auth.php';

} else if ($uri === '/user/submit') {
    include './controller/user/submit.php';

} else if ($uri === '/list') {
    include './views/list.php';
    
} elseif ($uri === '/cart') {
    include './views/user/cart.php';

}elseif($uri === '/cart_delete'){
     include './controller/sell/cart_delete.php';

}elseif($uri === '/cart_update'){
     include './controller/sell/cart_update.php';

}elseif ($uri === '/orders') {
    include './views/orders/orders.php';
    
}elseif ($uri === '/superadmin/orders') {
    include './views/superadmin/orders.php';
    
}elseif ($uri === '/superadmin') {
    include './views/superadmin/superadmin.php';
    
}elseif ($uri ==='/pay') {
    include './views/payment/pay.php';

}elseif ($uri === '/pay-khalti') {
    include './controller/payment/khalti.php';

}elseif ($uri === '/pay-esewa') {
    include './controller/payment/esewa.php';

}elseif ($uri === '/search') {
    include './controller/search.php';

}elseif ($uri === '/admin_login') {
    include './views/admin/admin_login.php';

}else {
    include './views/404.php';
}

unset($_SESSION['error'], $_SESSION['data'], $_SESSION['success_msg']);