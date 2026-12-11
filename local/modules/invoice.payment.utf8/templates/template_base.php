<html>
<head>
    <title>Оплата заказа</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body class="rosbankWrapper" data-turbo="false">
<link href="https://fonts.googleapis.com/css?family=Inter:regular,500,600,700" rel="stylesheet"/>
<link rel="stylesheet" type="text/css" href="/inno-verstka-site/src/css/rosbank.css">

<div class="rosbankPayment">
    <div class="rosbankPayment__wrapper" style="min-height: 0px;">
        <div class="rosbankPayment__prepare">
            <?php
            if (isset($_REQUEST['paymentPage'])){
                switch ($_REQUEST['paymentPage']){
                    case 'prepare':
                        require_once($_SERVER['DOCUMENT_ROOT'] . '/local/modules/invoice.payment.utf8/templates/prepare.php');
                        break;
                    case 'success':
                        require_once($_SERVER['DOCUMENT_ROOT'] . '/local/modules/invoice.payment.utf8/templates/success.php');
                        break;
                    case 'fail':
                        require_once($_SERVER['DOCUMENT_ROOT'] . '/local/modules/invoice.payment.utf8/templates/fail.php');
                        break;
                }
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>