<?php
if($_POST) {
    $data = json_encode($_POST);
    $curl = curl_init(); // Инициализируем запрос
    curl_setopt_array($curl, array(
        //CURLOPT_URL => "https://web.rbsuat.com/ab/applepay/payment.do?", // Полный адрес текстового сервера
        CURLOPT_URL => "https://pay.alfabank.ru/payment/applepay/payment.do", // боевой адрес
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
        CURLOPT_RETURNTRANSFER => true, // Возвращать ответ
        CURLOPT_POST => true, // Метод POST
        CURLOPT_POSTFIELDS => $data // Данные в запросе
    ));
    $response = curl_exec($curl); // Выполняем запрос
    curl_close($curl); // Закрываем соединение
    print($response); // Возвращаем ответ
}