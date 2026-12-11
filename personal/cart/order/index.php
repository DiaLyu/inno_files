<?php

/**
 * @global CMain $APPLICATION
 */
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$asset = \Bitrix\Main\Page\Asset::getInstance();

$asset->addJs(SITE_TEMPLATE_PATH . '/js/main.js');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');

$asset->addJs(SITE_TEMPLATE_PATH . '/js/order.js');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/order.css');
$asset->addString('<link href="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/css/suggestions.min.css" rel="stylesheet" />');
$asset->addString('<script src="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/js/jquery.suggestions.min.js"></script>');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/phone-mask.js');

$APPLICATION->SetTitle("Оформление заказа");

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();

\CModule::IncludeModule("sale");
\CModule::IncludeModule("catalog");
?>

<!--<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=3b6aa428-afa6-45f3-a5e7-7924ca41a034&suggest_apikey=b270651b-d80a-46c5-ad42-23a7bf7b151d" type="text/javascript"></script>-->

<?php if (empty($request->get('ORDER_ID'))) : ?>

  <h1 class="header">Оформление заказа</h1>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/includes/func/manager_new.php'); ?>
  <h2 class="header">Способ получения</h2>
  <div id="order-container">
    <div class="order-body">
      <div class="order-content">
        <div class="delivery-container">
        </div>

        <h3 class="header">Товары</h3>

        <div class="order-positions">
        </div>

        <h3 class="header">Способ оплаты</h3>

        <div class="payment-methods-outer">
          <div class="payment-methods-inner">
          </div>
        </div>

        <div class="payment--note">
          Данные карты обрабатываются на стороне платёжного провайдера (PCI DSS) с применением 3-D Secure/МИР Accept. Полные реквизиты карты на сайт не передаются.
        </div>

        <h3 class="header">Комментарии к заказу</h3>
        <textarea class="textarea-form order-comment"></textarea>

      </div>
      <div class="order-total">

      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      $(".manager-block").managerInfoAnimator();
      globalContextInno22.placingOrderManager = new PlacingOrderManager(
        '#order-container',
        '.order-positions',
        '.order-total',
        '.delivery-container',
        '.payment-methods-inner',
        dah);
    });
  </script>
<?php else: ?>
  <?php
  $orderId = $request->get('ORDER_ID');
  ?>
  <div class="success-message">
    <h2>Поздравляем, заказ оформлен успешно!</h2>
    <div class="d--policy d--privacy d--privacy-row" style="color:#777">
      Условия возврата — в <a href="/legal/inno_refund_policy.pdf" target="_blank">Политике возврата денежных средств</a>
    </div><br />
    <p>
      Номер вашего заказа <span>№<?= htmlspecialchars($orderId) ?></span>.
    </p>
    <p>
      При необходимости, менеджер свяжется с Вами для уточнения деталей заказа в рабочее время.
    </p>
  </div>
  <?php
  $context = \Bitrix\Main\Application::getInstance()->getContext();
  $request = $context->getRequest();
  $orderNumber = $request->get('ORDER_ID');

  $session = \Bitrix\Main\Application::getInstance()->getSession();
  if (!empty($session->getId()) && $session->get('SALE_ORDER_ID') != $orderNumber) {
    $session->set('SALE_ORDER_ID', $orderNumber);
    $session->save();
  }

  $order = \Bitrix\Sale\Order::load($orderNumber);

  if (!empty($order)) {
    $paymentCollection = $order->getPaymentCollection();
    $arPaySystem = [];
    $bufferedOuput = '';
    foreach ($paymentCollection as $payment) {
      $service = \Bitrix\Sale\PaySystem\Manager::getObjectById($payment->getPaymentSystemId());
      $initResult = $service->initiatePay($payment, $request, \Bitrix\Sale\PaySystem\BaseServiceHandler::STRING);
      $bufferedOuput = $initResult->getTemplate();
      $arPaySystem = $payment->getPaySystem()->getFieldsValues();
      $arPaySystem['PAID'] = $payment->isPaid();
      break;
    }

    if (!empty($arPaySystem) && !empty($bufferedOuput) && !$arPaySystem['PAID']) {
  ?>
      <table data-id="<?= $arPaySystem["ID"] ?>">
        <tr>
          <td class="paysystem_logo">
            <?= CFile::ShowImage($arPaySystem["LOGOTIP"], 100, 100, "", "", false) ?>
            <div class="paysystem_name"><?= $arPaySystem["NAME"] ?></div>
            <br />
          </td>
        </tr>
        <tr>
          <td>
            <?= $bufferedOuput ?>
          </td>
        </tr>
      </table>
      <script>
        /*document.addEventListener("DOMContentLoaded", function () {
                    let but = document.querySelector('.btn.btn-lg.btn-success')
                    if(!!but){
                        but.click()
                    }
                })*/
      </script>
<?php
    }
  }
endif; ?>

<?php
require($_SERVER["DOCUMENT_ROOT"] . '/personal/cart/order/modals/innSelect/index.php');
$asset->addCss('/personal/cart/order/modals/innSelect/style.css');
$asset->addJs('/personal/cart/order/modals/innSelect/main.js', true);
?>
<script>
  (function() {
    var URL_PREFILL = '/local/ajax/get_legal_profile.php';

    // ---------- helpers ----------
    function isVisible(el) {
      if (!el) return false;
      var st = getComputedStyle(el);
      return st.display !== 'none' && st.visibility !== 'hidden' && st.opacity !== '0';
    }

    function isPseudoEmpty(val) {
      var v = (val || '').trim().toLowerCase();
      return !v || v === '(неизвестно)' || v === 'неизвестно' || v === 'unknown' || v === '-';
    }

    function setIfEmptyIn(scope, selector, value) {
      var el = scope.querySelector(selector);
      if (!el) return;
      if (isPseudoEmpty(el.value) && value && String(value).trim()) {
        el.value = String(value).trim();
        el.dispatchEvent(new Event('input', {
          bubbles: true
        }));
        el.dispatchEvent(new Event('change', {
          bubbles: true
        }));
      }
    }
    // ФИО
    function composeFIO(d) {
      return [d.LAST_NAME, d.NAME, d.SECOND_NAME].filter(Boolean).join(' ').replace(/\s{2,}/g, ' ').trim();
    }
    // если в "Получатель" логин/почта/пусто — ставим ФИО
    function setRecipient(scope, fio, login, email) {
      var el = scope.querySelector('#recipient-input');
      if (!el) return;
      var cur = (el.value || '').trim();
      var curL = cur.toLowerCase();
      var isLogin = login && cur === login;
      var isEmail = email && curL === String(email).trim().toLowerCase();
      if (isPseudoEmpty(cur) || isLogin || isEmail) {
        if (fio && fio.trim()) {
          el.value = fio.trim();
          el.dispatchEvent(new Event('input', {
            bubbles: true
          }));
          el.dispatchEvent(new Event('change', {
            bubbles: true
          }));
        }
      }
    }
    // текущий выбранный профиль (если есть)
    function getCurrentProfileId(container) {
      var inside = container && (
        container.querySelector('[name="PROFILE_ID"]:checked') ||
        container.querySelector('[name="PROFILE_ID"] option:checked') ||
        container.querySelector('[name="PROFILE_ID"]')
      );
      var v = inside && (inside.value || inside.getAttribute('value'));
      if (v) return v;

      var globalEl = document.querySelector('[name="PROFILE_ID"]:checked, [name="PROFILE_ID"] option:checked, [name="PROFILE_ID"]');
      return globalEl ? (globalEl.value || globalEl.getAttribute('value')) : '';
    }
    // кэш
    var prefillCache = new Map();

    function fetchPrefill(profileId) {
      var key = String(profileId || '');
      if (prefillCache.has(key)) return Promise.resolve(prefillCache.get(key));
      var url = URL_PREFILL + (key ? ('?profile_id=' + encodeURIComponent(key)) : '');
      return fetch(url, {
          credentials: 'include',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(function(r) {
          return r.json();
        })
        .then(function(j) {
          if (!j || !j.success) throw new Error('prefill failed');
          prefillCache.set(key, j.data || {});
          return j.data || {};
        });
    }
    // ---------- /helpers ----------

    // основная подстановка
    function prefillPopup(popup, d) {
      if (!popup || !d) return;

      // Реквизиты компании — всё как было
      setIfEmptyIn(popup, '#legal-entity-name-input', d.COMPANY);
      setIfEmptyIn(popup, '#inn-input', d.INN);
      setIfEmptyIn(popup, '#kpp-input', d.KPP);
      setIfEmptyIn(popup, '#bic-input', d.BIK);
      setIfEmptyIn(popup, '#bill-input', d.RS);
      setIfEmptyIn(popup, '#ogrn-input', d.OGRN);
      setIfEmptyIn(popup, '#bank-input', d.BANK);

      // Адрес — отдельные поля:
      setIfEmptyIn(popup, '#country-input', d.COUNTRY);
      setIfEmptyIn(popup, '#region-input', d.REGION);
      setIfEmptyIn(popup, '#city-input', d.CITY);
      setIfEmptyIn(popup, '#zip-input', d.ZIP);

      // В #address-input ДОЛЖНО БЫТЬ: "страна, регион, город, улица дом"
      // d.ADDRESS с бэка — это уже "улица, дом". Собираем полную строку:
      var streetHouse = (d.ADDRESS || '').trim();
      if (!streetHouse) {
        var st = (d.STREET || '').trim(),
          hs = (d.HOUSE || '').trim();
        streetHouse = [st, hs].filter(Boolean).join(' ');
      }
      var fullAddress = [
        (d.COUNTRY || '').trim(),
        (d.REGION || '').trim(),
        (d.CITY || '').trim(),
        streetHouse
      ].filter(Boolean).join(', ');

      setIfEmptyIn(popup, '#address-input', fullAddress);

      // Контакты
      setIfEmptyIn(popup, '#phone-input', d.PHONE);
      setIfEmptyIn(popup, '#email-input', d.EMAIL);

      // Получатель (ФИО)
      setRecipient(popup, composeFIO(d), d.LOGIN || '', d.EMAIL || '');
    }

    function tryPrefill(popup) {
      if (!popup || !isVisible(popup)) return;
      if (popup.dataset.prefillPending === '1') return;
      popup.dataset.prefillPending = '1';

      var profileId = getCurrentProfileId(popup);
      fetchPrefill(profileId)
        .then(function(data) {
          prefillPopup(popup, data);
        })
        .catch(function(e) {
          console.warn('prefill error', e);
        })
        .finally(function() {
          delete popup.dataset.prefillPending;
        });
    }

    function wirePopup(popup) {
      if (!popup || popup.__wired) return;
      popup.__wired = true;

      if (isVisible(popup)) tryPrefill(popup);

      // открытие/закрытие
      var obs = new MutationObserver(function() {
        if (isVisible(popup)) tryPrefill(popup);
      });
      obs.observe(popup, {
        attributes: true,
        attributeFilter: ['style', 'class', 'hidden']
      });

      // внутренние подмены инпутов — проверяем, не осталось ли пустых
      var inner = new MutationObserver(function() {
        var need = [
          // реквизиты
          '#legal-entity-name-input', '#inn-input', '#kpp-input', '#bic-input', '#bill-input', '#ogrn-input', '#bank-input',
          // адресные
          '#country-input', '#region-input', '#city-input', '#zip-input', '#address-input',
          // контакты и получатель
          '#phone-input', '#email-input', '#recipient-input'
        ].some(function(sel) {
          var el = popup.querySelector(sel);
          return el && isPseudoEmpty(el.value);
        });
        if (isVisible(popup) && need) tryPrefill(popup);
      });
      inner.observe(popup, {
        childList: true,
        subtree: true
      });
    }

    function scan() {
      document.querySelectorAll('.delivery-addresses-edit').forEach(wirePopup);
    }

    // слежение за появлением попапа
    var rootObs = new MutationObserver(scan);
    rootObs.observe(document.documentElement || document.body, {
      childList: true,
      subtree: true
    });

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan);
    else scan();

    // смена профиля — перезаполнить
    document.addEventListener('change', function(e) {
      var t = e.target;
      if (!t) return;
      if (t.matches('[name="PROFILE_ID"], [name="PROFILE_ID"] *')) {
        var popup = document.querySelector('.delivery-addresses-edit');
        if (popup && isVisible(popup)) tryPrefill(popup);
      }
    });

    // ручной хук
    window.prefillDeliveryAddressesEdit = function(profileId) {
      var popup = document.querySelector('.delivery-addresses-edit');
      if (!popup) return;
      fetchPrefill(profileId || getCurrentProfileId(popup))
        .then(function(data) {
          prefillPopup(popup, data);
        })
        .catch(function(e) {
          console.warn('prefill error', e);
        });
    };
  })();
</script>
<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>