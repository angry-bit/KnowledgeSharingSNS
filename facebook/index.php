<?php
require 'functions.php';
require '../src/facebook.php';
$facebook = new Facebook(array(
            'appId' => $config["fb_app_id"],
            'secret' => $config["fb_app_secret"],
            'cookie' => true,
        ));

$congratulations = FALSE;
// capture the $_REQUEST coming to this page and check if it's a new user
check_registration($facebook,$config["fb_fields"]);

$session = $facebook->getSession();

$me = null;
// Session based API call.
if ($session) {
    try {
        $uid = $facebook->getUser();
        // We can use a Graph API call from the PHP-SDK
        //$me = $facebook->api('/me');
        // Or just use our Database!
        $me = get_user_by_id($uid);
    } catch (FacebookApiException $e) {
        error_log($e);
    }
}

// login or logout url will be needed depending on current user state.
if ($me) {
    $logoutUrl = $facebook->getLogoutUrl();
} else {
    // we are not using this url in our example
    $loginUrl = $facebook->getLoginUrl();
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:fb="http://www.facebook.com/2008/fbml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>How To:Use Facebook Registration Plugin As Your Registration System</title>
<link rel="stylesheet" type="text/css" href="css/main.css" />
</head>

<body>
    <div id="wrapper">
        <div id="header">
            <div class="head-title"><h1><a href="">How To:Use Facebook Registration Plugin As Your Registration System</a></h1></div>
            <div class="login-status">
            <?php if ($me): ?>
                <div class="profile">
                    <img class="profile-img" src="https://graph.facebook.com/<?php echo $uid; ?>/picture" alt="" />
                    <span><?php echo $me['name']; ?></span>
                    <a href="<?php echo $logoutUrl; ?>">
                        <img src="http://static.ak.fbcdn.net/rsrc.php/z2Y31/hash/cxrz4k7j.gif" />
                    </a>
                </div>
            <?php else: ?>
                    <fb:login-button registration-url="<?php echo $config["base_url"]; ?>register.php" />
            <?php endif ?>
            </div>
        </div>
        <div id="content">
        <?php if ($me): ?>
            <div>
                <?php if ($congratulations): ?>
                <p>Congratulations <?php echo $me['name']; ?>, you are now a member!</p>
                <?php else: ?>
                <p>Welcome back <?php echo $me['name']; ?>!</p>
                <?php endif ?>
            </div>
        <?php else: ?>
            <div>
                <p>You are reading this because you are not logged-in/registered!</p>
                <p>You don't have access to our secret Data!</p>
            </div>
        <?php endif ?>
        </div>
    </div>
<div id="fb-root"></div>
<script type="text/javascript">
    window.fbAsyncInit = function() {
            FB.init({
                    appId   : '<?php echo $facebook->getAppId(); ?>',
                    session : <?php echo json_encode($session); ?>, // don't refetch the session when PHP already has it
                    status  : true, // check login status
                    cookie  : true, // enable cookies to allow the server to access the session
                    xfbml   : true // parse XFBML
            });

            // whenever the user logs in, we refresh the page
            FB.Event.subscribe('auth.login', function() {
                    window.location.reload();
            });
    };

    (function() {
            var e = document.createElement('script');
            e.src = document.location.protocol + '//connect.facebook.net/en_US/all.js';
            e.async = true;
            document.getElementById('fb-root').appendChild(e);
    }());
</script>
</body>
</html>