<div class="rosbankPayment__prepare-images">
    <img src="/inno-verstka-site/src/img/inno-logo.svg" alt="Inno-logo">
    <img src="/local/templates/inno-2025/images/icons/payment/sbp.svg" style="width: 100px;"/>
</div>
<p>
    Уважаемый клиент,<br/><br/>
    Нажмите кнопку "Оплатить", чтобы выполнить оплату заказа на сумму <strong><?php echo $order->getField('PRICE'); ?> р.</strong><br/><br/>
    Вы будете перенаправлены на страницу оплаты
</p>
<form action="<?php echo $link; ?>" method="get">
    <input class="submit" name="BuyButton" value="Оплатить" type="submit" />
</form>
