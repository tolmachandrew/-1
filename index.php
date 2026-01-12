<!DOCTYPE html>
<html lang="en">

<?php
$price1 = 549;
$price2_total = 1048;
$price3_total = 1547;
$price4_total = 1996;

$price2 = round($price2_total / 2); // цена за 1 шт при заказе 2
$price3 = round($price3_total / 3); // при 3 шт
$price4 = round($price4_total / 4); // при 4 шт
$price_old = 1180;
$price_new = 549;
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new2 = $price_new * 2 - 50;   // 2 шт. - скидка 50 грн
$price_new3 = $price_new * 3 - 100;  // 3 шт. - скидка 100 грн
$price_new4 = $price_new * 4 - 200;  // 4 шт. - скидка 200 грн

$product_id = 'id_3';

// ------ НОВЕ: підтримка кількох пікселів ------

// Отримуємо fbp з GET
$fbp_raw = isset($_GET['fbp']) ? trim($_GET['fbp']) : '';

// Якщо кілька значень передано через кому → перетворюємо в масив
$fbp_list = array_map('trim', explode(',', $fbp_raw));

// Фільтруємо порожні значення
$fbp_list = array_filter($fbp_list, function($v){
    return $v !== '';
});

// Зберігаємо масив у сесії
$_SESSION['fbp_list'] = $fbp_list;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>


  <head>
     <!-- TikTok Pixel Code Start -->
<script>
!function (w, d, t) {
  w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(
var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script")
;n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};


  ttq.load('D5HEE5JC77U2AGGFL220');
  ttq.page();
}(window, document, 'ttq');
</script>
<!-- TikTok Pixel Code End -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=430">
    <title>ГОРЩИКИ ДЛЯ ПРИГОТУВАННЯ ЇЖІ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="css2.css?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="css/reset.min.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/plyr.css">
    <link rel="stylesheet" href="npm/@fancyapps/ui/dist/fancybox.css">
    <link rel="stylesheet" href="ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
    <link rel="stylesheet" href="ajax/libs/slick-carousel/1.9.0/slick.min.css">
    <link rel="stylesheet" href="css/style.css">

    <link rel="icon" type="image/png" href="images/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="shortcut icon" href="images/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
    <link rel="manifest" href="images/site.webmanifest">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
      .np-select.open {
        z-index: 7 !important;
      }
      
      .np-select {
        width: 100% !important;
        height: unset !important;
      }
      
      .np-select__input {
        border: 1px solid #ccc !important;
      }
      
      .np-select__button {
        padding: .5rem 1rem !important;
        border-radius: 0px !important;
        height: unset !important;
        min-height: calc(1.5em + 1rem + 2px) !important;
        line-height: 1.25 !important;
        border: 1px solid black !important;
      }
      
      .np-select__button .text {
        display: block !important;
        text-align: left !important;
        font-size: 1.25rem;
        overflow: hidden;
      }
      
      .slick-dots {
        left: 0;
      }
      
      .slick-dots li button:before {
        font-size: 12px;
        color: #502516;
      }
      
      .slick-next:before,
      .slick-prev:before {
        font-size: 27px;
        color: #502516;
      }
      
      .slick-next {
        right: -3px;
      }
      
      .slick-prev {
        left: -8px;
        z-index: 2;
      }
      
      .catalog-item {
        background-color: #ffffff;
        padding: 18px 18px;
        border-radius: 40px;
        box-shadow: 0px 36px 60px 0px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 1px solid #c5c5c5;
        width: 95%;
        margin: 0 auto;
      }
      
      .product-img {
        padding: 0 20px;
      }
      
      .product-img img {
        border-radius: 25px;
        border: 5px solid #f2f2f2;
        /*aspect-ratio: 1/1;*/
        /*object-fit: contain;*/
      }
      
      .catalog-item h4 {
        text-align: center;
        color: #414767;
        /* font-size: 18px; */
        font-size: 25px;
        margin: 15px 0 0px;
        padding-bottom: 9px;
        text-transform: uppercase;
        font-weight: 700;
        border-bottom: 1px solid #c4c4c4;
      }
      
      .catalog-price {
        color: #262626;
        display: flex;
        justify-content: center;
        gap: 8px;
        padding: 4px 5px;
        max-width: 190px;
        margin: -2px auto 25px;
        background-color: white;
        font-family: "Rubik", sans-serif;
        ;
      }
      
      .catalog-price .old-price {
        font-size: 16px;
        text-decoration: line-through;
        opacity: 0.4;
        transform: rotate(0deg);
      }
      
      .catalog-price .new-price {
        font-size: 22px;
        font-weight: 600;
        transform: rotate(0deg);
      }
      
      .wtsp_item {
        max-width: 410px;
        min-height: 770px;
        margin: 0 auto;
        background: url(images/ADhTyuE4T3ar.jpg) 50% 0% repeat;
        font-family: Arial, Helvetica, sans-serif;
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 20px 20px;
        border: 1px solid #a2a2a2;
        box-shadow: 1px 0px 2px #909090;
      }
      
      .wtsp_item .info {
        background: #ffffff url(images/XS6fbttaUIgm.png) 3px 50% no-repeat;
        padding: 16px 110px 13px 50px;
        box-shadow: 0 0 12px 0 rgba(0, 0, 0, 0.35);
        position: relative;
        z-index: 2;
        border-radius: 20px 20px 0px 0px;
        text-align: left;
        background-size: contain;
      }
      
      .wtsp_item .info>img {
        float: left;
        border-radius: 50%;
        width: 42px;
        height: 42px;
        object-fit: cover;
        border: 1px solid #0f3a33;
      }
      
      .wtsp_item .info .text {
        overflow: hidden;
        padding-left: 8px;
        color: #333;
      }
      
      .wtsp_item .info .text>p {
        font-size: 16px;
        line-height: 22px;
        font-weight: 700;
      }
      
      .wtsp_item .info .text>small {
        font-size: 13px;
        line-height: 18px;
        display: block;
      }
      
      .clearfix:after {
        content: "";
        display: block;
        clear: both;
      }
      
      .wtsp_item .date {
        text-align: center;
        margin-top: 10px;
      }
      
      .wtsp_item .date>span {
        display: inline-block;
        vertical-align: top;
        background: #d4ebf3;
        text-transform: uppercase;
        font-size: 12px;
        line-height: 28px;
        color: #3f5250;
        padding: 0 8px;
        border-radius: 7px;
        box-shadow: 0 1px 5px 0 rgba(0, 0, 0, 0.2);
      }
      
      .wtsp_item .message_container {
        margin-top: 10px;
        padding: 0 12px;
      }
      
      .wtsp_item .message {
        display: inline-block;
        max-width: 295px;
        min-width: 70px;
        padding: 6px 10px;
        position: relative;
        font-size: 18px;
        line-height: 22px;
        color: #212121;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.25);
        margin-bottom: 10px;
      }
      
      .wtsp_item .message.client {
        background: #fff;
        border-radius: 0 6px 6px 6px;
      }
      
      .wtsp_item .message.client:before {
        content: "";
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 0 8px 8px 0;
        border-color: transparent #fff transparent transparent;
        position: absolute;
        top: 0;
        left: -6px;
      }
      
      .wtsp_item .message>p {
        margin-bottom: 5px;
        text-align: left;
      }
      
      .wtsp_item .message>img {
        display: block;
        margin: 6px auto;
        border-radius: 4px;
      }
      
      .wtsp_item .message .time {
        text-align: right;
        font-size: 14px;
        line-height: 15px;
        color: #989898;
        padding: 0 5px;
      }
      
      .wtsp_item .message:last-child {
        margin-bottom: 0;
      }
      
      .wtsp_item .message.author {
        background: #c8e2fd;
        border-radius: 10px 0 10px 10px;
        padding: 6px 10px;
        float: right;
      }
      
      .wtsp_item .message.author:before {
        content: "";
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 8px 8px 0 0;
        border-color: #c8e2fd transparent transparent transparent;
        position: absolute;
        top: 0;
        right: -6px;
      }
      
      .wtsp_item .message.author .time {
        padding: 0;
      }
      
      .wtsp_item .message.author .time:after {
        content: "";
        width: 18px;
        height: 12px;
        display: inline-block;
        vertical-align: middle;
        margin: -2px 0 0 4px;
      }
      
      .wtsp_item:after {
        content: "";
        width: 390px;
        height: 57px;
        background: url(images/LKvurt5AgpH6.png) 50% 50% no-repeat;
        position: absolute;
        left: 50%;
        /* margin-left: -202px; */
        transform: translateX(-50%);
        bottom: 7px;
        background-size: contain;
      }
      
      .owl-carousel .owl-stage-outer {
        position: relative;
        overflow: hidden;
        -webkit-transform: translate3d(0, 0, 0);
      }
      
      .no-js .owl-carousel,
      .owl-carousel.owl-loaded {
        display: block;
        position: relative;
      }
      
      .owl-carousel .owl-item {
        min-height: 1px;
        float: left;
        -webkit-backface-visibility: hidden;
        -webkit-touch-callout: none;
        -webkit-backface-visibility: hidden;
        -moz-backface-visibility: hidden;
        -ms-backface-visibility: hidden;
        -webkit-transform: translate3d(0, 0, 0);
        -moz-transform: translate3d(0, 0, 0);
        -ms-transform: translate3d(0, 0, 0);
        -webkit-tap-highlight-color: transparent;
        position: relative;
      }
      
      .wtsp_rev .owl-prev,
      .wtsp_rev .owl-next {
        width: 47px;
        height: 47px;
        background: #000000 url(images/g9nXtD5LDSge.jpg) no-repeat;
        position: absolute;
        top: 50%;
        margin-top: -23px;
      }
      
      .wtsp_rev .owl-prev {
        background-position: left center;
        -webkit-border-radius: 0 6px 6px 0;
        -moz-border-radius: 0 6px 6px 0;
        border-radius: 0 6px 6px 0;
        left: -15px;
      }
      
      .owl-carousel .owl-dot,
      .owl-carousel .owl-nav .owl-next,
      .owl-carousel .owl-nav .owl-prev {
        cursor: pointer;
        cursor: hand;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
      
      .owl-carousel .owl-dot,
      .owl-carousel .owl-nav .owl-next,
      .owl-carousel .owl-nav .owl-prev {
        cursor: pointer;
        cursor: hand;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
      
      .sticky-new {
        background-color: white;
        border-radius: 0;
        color: black;
        border: 2px solid #ffbf2f;
        /* border-top: 8px solid #ffbf2f; */
        padding: 10px !important;
      }
      
      .sticky-new .TopPlashka {
        /* display: flex; */
        font-size: 16px;
      }
      
      .sticky-new .ak-border {
        background-color: black;
        color: white;
      }
      /* .sticky-new #hidden_p {
			display: none;
		} */
      
      .wtsp_rev .owl-next {
        background-position: right center;
        -webkit-border-radius: 6px 0 0 6px;
        -moz-border-radius: 6px 0 0 6px;
        border-radius: 6px 0 0 6px;
        right: -15px;
      }
      
      .main-subtitle {
        font-size: 17px;
      }
      
      .description-item .content h3 {
        font-size: 20px;
        margin-bottom: 7px;
        text-transform: uppercase;
        line-height: 1.3;
      }
      
      @keyframes marqueeAnimation {
        0% {
          transform: translateX(100%);
        }
        100% {
          transform: translateX(-100%);
        }
      }
      
      .marquee-container {
        overflow: hidden;
      }
      
      .marquee-text {
        animation: marqueeAnimation 10s linear infinite;
        white-space: nowrap;
        font-size: 16px;
      }
    </style>

    <!-- Meta Pixel Code -->
    <script>
      ! function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
          n.callMethod ?
            n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
      }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    </script>

    <?php if (!empty($_SESSION['fbp_list'])): ?>
      <?php foreach($_SESSION['fbp_list'] as $pixel_id): ?>
        <script>
          fbq('init', '<?= $pixel_id; ?>');
          fbq('track', 'PageView');
        </script>
        <?php endforeach; ?>
          <?php endif; ?>

            <?php if (!empty($_SESSION['fbp_list'])): ?>
              <?php foreach($_SESSION['fbp_list'] as $pixel_id): ?>
                <noscript>
                  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?= $pixel_id; ?>&ev=PageView&noscript=1" />
                </noscript>
                <?php endforeach; ?>
                  <?php endif; ?>
                    <!-- End Meta Pixel Code -->

                    <?php if($tiktok != ""){ ?>
                      <!-- TikTok Pixel Code Start -->
                      <script>
                        ! function(w, d, t) {
                          w.TiktokAnalyticsObject = t;
                          var ttq = w[t] = w[t] || [];
                          ttq.methods = ["page", "track", "identify", "instances", "debug", "on", "off", "once", "ready", "alias", "group", "enableCookie", "disableCookie", "holdConsent", "revokeConsent", "grantConsent"], ttq.setAndDefer = function(t, e) {
                            t[e] = function() {
                              t.push([e].concat(Array.prototype.slice.call(arguments, 0)))
                            }
                          };
                          for (var i = 0; i < ttq.methods.length; i++) ttq.setAndDefer(ttq, ttq.methods[i]);
                          ttq.instance = function(t) {
                            for (
                              var e = ttq._i[t] || [], n = 0; n < ttq.methods.length; n++) ttq.setAndDefer(e, ttq.methods[n]);
                            return e
                          }, ttq.load = function(e, n) {
                            var r = "https://analytics.tiktok.com/i18n/pixel/events.js",
                              o = n && n.partner;
                            ttq._i = ttq._i || {}, ttq._i[e] = [], ttq._i[e]._u = r, ttq._t = ttq._t || {}, ttq._t[e] = +new Date, ttq._o = ttq._o || {}, ttq._o[e] = n || {};
                            n = document.createElement("script");
                            n.type = "text/javascript", n.async = !0, n.src = r + "?sdkid=" + e + "&lib=" + t;
                            e = document.getElementsByTagName("script")[0];
                            e.parentNode.insertBefore(n, e)
                          };
                          ttq.load('<?= $tiktok; ?>');
                          ttq.page();
                        }(window, document, 'ttq');
                      </script>
                      <!-- TikTok Pixel Code End -->
                      <?php } ?>
  </head>

  <body>
    <div class="main-wrapper">
      <div class="burger-bg"></div>
      <header class="header">
        <div class="header-wrapper">
          <a href="#" class="logo">
            <img src="images/logo1.png" alt="">
          </a>

          

          
        </div>
      </header>

      <main>
        <section class="intro">
          <!-- <div class="container">
                    <div class="intro-title-wrap">
                        <h2 class="main-title">МАГНІТНИЙ КОНСТРУКТОР</h2>
                        <p class="main-subtitle">дитячі STEM набори</p>
                    </div>
                    <div class="intro-image-wrap">
                        
                    </div>
                </div> -->
          <div style="    height: 100%;
                    background-size: 100% 100%;
                    color: #3c4152;
                    text-align: center;
                    font-size: 16px;
                    padding-top: 4px;
                    padding-bottom: 4px;
                    font-weight: 500; background: white;">

            
          </div>
          

          
        </section>
        <section class="products">
  <div class="container">

    <!-- PRODUCT 1 -->
    <div class="product-card">
      <div class="swiper product-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="images/p1/1.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p1/2.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p1/3.jpg" alt=""></div>
          </div>

              <!-- стрелки -->
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            
              <!-- точки -->
              <div class="swiper-pagination"></div>
            </div>

                <br>
      <h2 class="product-title">ГОРЩИКИ ЛОТОС</h2>
                
      <p class="product-mini">Матеріал: червона кераміка</p>
      <p class="product-mini">Об`єм: 600 мл</p>
                <br>
      <div class="product-actions">
        <button class="order-pack-btn"
                data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_84"
                data-product-title="Горщики Лотос 600 мл"
                data-count="2"
                data-total="629">
          Замовити 2 шт - 629 грн
        </button>

        <button class="order-pack-btn is-best" class="order-pack-btn"
                data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_84"
                data-product-title="Горщики Лотос 600 мл"
                data-count="4"
                data-total="929">
          Замовити 4 шт - 929 грн ( 329 грн економії )
        </button>

        
      </div>
    </div>
        <br>
    <!-- PRODUCT 2 -->
    <div class="product-card">
      <div class="swiper product-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="images/p2/1.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p2/2.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p2/3.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p2/4.jpg" alt=""></div>
          </div>

              <!-- стрелки -->
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            
              <!-- точки -->
              <div class="swiper-pagination"></div>
            </div>
                         <br>
      <h2 class="product-title">ГОРЩИКИ АНГОБ</h2>
                         
      <p class="product-mini">Матеріал: червона кераміка</p>
      <p class="product-mini">Об`єм: 600 мл</p>
                        <br>
      <div class="product-actions">
        <button class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_85" data-product-title="Горщики АНГОБ 600 мл" data-count="2" data-total="599">Замовити 2 шт - 599 грн</button>
        <button class="order-pack-btn is-best" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_85" data-product-title="Горщики АНГОБ 600 мл" data-count="4" data-total="899">Замовити 4 шт - 899 грн ( 299 грн економії )</button>
        <button class="order-pack-btn is-max" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_85" data-product-title="Горщики АНГОБ 600 мл" data-count="6" data-total="1199">Замовити 6 шт - 1199 грн ( 598 грн економії )</button>
      </div>
    </div>
            <br>
    <!-- PRODUCT 3 -->
    <div class="product-card">
      <div class="swiper product-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="images/p3/1.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p3/2.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p3/3.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p3/4.jpg" alt=""></div>
          </div>

              <!-- стрелки -->
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            
              <!-- точки -->
              <div class="swiper-pagination"></div>
            </div>
                    <br>
      <h2 class="product-title">ГОРЩИКИ З ВІЗЕРУНКОМ</h2>
                    
      <p class="product-mini">Матеріал: червона кераміка</p>
      <p class="product-mini">Об`єм: 600 мл</p>
                    <br>
      <div class="product-actions">
        <button class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_86" data-product-title="Горщики З ВІЗЕРУНКОМ 600 мл" data-count="2" data-total="599">Замовити 2 шт - 599 грн</button>
        <button class="order-pack-btn is-best" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_86" data-product-title="Горщики З ВІЗЕРУНКОМ 600 мл" data-count="4" data-total="899">Замовити 4 шт - 899 грн ( 299 грн економії )</button>
        <button class="order-pack-btn is-max" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_86" data-product-title="Горщики З ВІЗЕРУНКОМ 600 мл" data-count="6" data-total="1199">Замовити 6 шт - 1199 грн ( 598 грн економії )</button>
      </div>
    </div>
        <br>
    <!-- PRODUCT 4 -->
    <div class="product-card">
      <div class="swiper product-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="images/p4/1.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p4/2.jpg" alt=""></div>
            <div class="swiper-slide"><img src="images/p4/3.jpg" alt=""></div>
            
          </div>

              <!-- стрелки -->
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            
              <!-- точки -->
              <div class="swiper-pagination"></div>
            </div>
                    <br>
      <h2 class="product-title">ГОРЩИКИ ГЛАДКІ</h2>
                   
      <p class="product-mini">Матеріал: червона кераміка</p>
      <p class="product-mini">Об`єм: 600 мл</p>
                    <br>
      <div class="product-actions">
        <button class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_83" data-product-title="Горщики ГЛАДКІ 600 мл" data-count="2" data-total="599">Замовити 2 шт - 599 грн</button>
        <button class="order-pack-btn is-best" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_83" data-product-title="Горщики ГЛАДКІ 600 мл" data-count="4" data-total="899">Замовити 4 шт - 899 грн ( 299 грн економії )</button>
        <button class="order-pack-btn is-max" class="order-pack-btn" data-bs-toggle="modal" data-bs-target="#exampleModal"
                data-product-id="id_83" data-product-title="Горщики ГЛАДКІ 600 мл" data-count="6" data-total="1199">Замовити 6 шт - 1199 грн ( 598 грн економії )</button>
      </div>
    </div>

  </div>
</section>

        <br>

            <section class="reviews" id="rev">
              <h3 class="section-title">
                            НАШІ ВІДГУКИ
                        </h3>
              <br>
              <div class="wtsp_rev owl-carousel owl-loaded">

                <div class="owl-stage-outer">
                  <div class="owl-stage">
                    <div class="owl-item">
                      <div class="wtsp_item">
                        <div class="info clearfix">
                          <img src="images/avan1.webp" alt="">
                          <div class="text">
                            <p>Ірина Шпак</p>
                            <small>був(-ла) вчора о 19:14</small>
                          </div>
                        </div>
                        <div class="date">
                          <span>Вчора</span>
                        </div>
                        <div class="message_container clearfix">
                          <div class="message client">
                            <p>
                                                              Замовляла у вас 6 горщиків за дуже приємною ціною — покупкою залишилась на всі 100%.
                                Страви в них виходять неймовірно смачні, ароматні, ніби з печі.
                                Вся родина у захваті, особливо діти — а їх, як відомо, ще треба вмовити нормально поїсти 😊
                                Тепер готую в цих горщиках постійно, щиро рекомендую!
                            </p>
                            
                            <div class="time">17:01</div>
                          </div>
                          <div class="message author">
                            <p>
                              Добрий вечір, Ірина! Ми дуже раді, що Ви залишилися задоволені! Дякуємо за відгук😍
                            </p>
                            <div class="time">17:12</div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="owl-item ">
                      <div class="wtsp_item">
                        <div class="info clearfix">
                          <img src="images/avan2.webp" alt="">
                          <div class="text">
                            <p>Сергій Кривоніс</p>
                            <small>був(-ла) сьогодні о 09:12</small>
                          </div>
                        </div>
                        <div class="date">
                          <span>Вчора</span>
                        </div>
                        <div class="message_container clearfix">
                          <div class="message author">
                            <p>
                              Сергій, доброго дня! Ви залишали заявку в нашому інтернет-магазині. Не могли б ви написати невеликий відгук про товар?
                            </p>
                            <div class="time">14:25</div>
                          </div>
                          <div class="message client">
                            <p>
                                                          Замовляв у вас горщики для запікання — дуже зручна річ у господарстві.
                            Готую в них м’ясо, овочі, каші — все виходить соковите й смачне, нічого не підгорає.
                            Особливо подобається, що страви довго залишаються теплими.
                            Покупкою задоволений, користуюся постійно.
                            </p>
                            
                            <div class="time">15:47</div>
                          </div>
                          <!-- <div class="message author">
                                                    <p>Ми раді, що Вам все сподобалося! Дякую за відгук)</p>
                                                    <div class="time">15:53</div>
                                                </div> -->
                        </div>
                      </div>
                    </div>
                    <div class="owl-item">
                      <div class="wtsp_item">
                        <div class="info clearfix">
                          <img src="images/ava4.png" alt="">
                          <div class="text">
                            <p>ВАЛЕРІЯ</p>
                            <small>був(-ла) сьогодні о 09:13</small>
                          </div>
                        </div>
                        <div class="date">
                          <span>Вчора</span>
                        </div>
                        <div class="message_container clearfix">
                          <div class="message client">
                            <p>
                                                          Горщики дуже сподобались — якісні й зручні.
                            Їжа в них виходить смачна, домашня.
                            Покупкою задоволена.

                            </p>
                            <!--<img src="images/r3.webp" alt="" style="aspect-ratio: 1/1.3; object-fit: cover;">-->
                            <div class="time">16:45</div>
                          </div>
                          <div class="message author">
                            <p>
                              Доброго дня, Ігор! Дякуємо Вам за відгук. Замовляйте ще😍
                            </p>
                            <div class="time">16:47</div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </section>
            <br>
            

            <div class="steps" id="how">
              <h3 class="section-title">
                            Як замовити товар?
                        </h3>
              <br>
              <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                  <h3>Оберіть кількість горщиків</h3>
                                      <p>Оберіть на сайті потрібний варіант — 2, 4 або 6 горщиків — та натисніть кнопку «Замовити».
                    Ви одразу побачите вартість обраного набору.</p>
                </div>
              </div>

              <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                  <h3>Залиште контактні дані</h3>
                                  <p>У відкритому вікні вкажіть ім’я та номер телефону — це займе менше хвилини.
                Наш менеджер зв’яжеться з вами для підтвердження замовлення.
                  </p>
                </div>
              </div>

              <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                  <h3>Отримайте замовлення</h3>
                  <p>Відправляємо горщики Новою поштою або Укрпоштою протягом 2–3 днів.
Оплата при отриманні — без передоплати.</p>
                </div>
              </div>
            </div>

            

          </div>
        </section>

      </main>

      <footer class="footer">
        <div class="contacts-wrap">
          <img class="logo" src="images/logo.png" alt="">

          <a href="policy.html" style="font-size: 14px; padding: 7px;
                text-decoration: underline;" class="policy" target="_blank">Полiтика конфiденцiйностi</a>
          <a href="agreement.html" style="font-size: 14px; padding: 7px;
                text-decoration: underline;" class="policy" target="_blank">Угода користувача</a>
          <a href="umovy.html" style="font-size: 14px; padding: 7px;
                text-decoration: underline;" class="policy" target="_blank">Умови гарантії і повернення</a>
          <br>
          <span style="color: white;">Всі права захищено © 2025</span>
        </div>
      </footer>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header" style="position: relative; justify-content: center;">
            <h1 class="modal-title fs-5" id="exampleModalLabel" style="font-size: 25px!important;
                text-transform: uppercase;">Оформлення замовлення </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 1rem; right: 1rem;"></button>
          </div>

          <form action="order/index.php" class="order-form np-form" method="post" style="display: block;">
  <div class="order-summary">
  <div><b>Товар:</b> <span id="modal_product_title">—</span></div>
  <div><b>Кількість горщиків:</b> <span id="modal_product_count">—</span></div>
  <div><b>Ціна:</b> <span id="modal_product_total">—</span> грн</div>
</div>


  <div class="field-wrap">
    <label for="firstname">Введіть ваше Ім'я та Прізвище</label>
    <input type="text" id="firstname" name="name" class="field" required>
  </div>

  <div class="field-wrap">
    <label for="userphone">Номер телефону:</label>
    <input type="tel" id="userphone" name="phone" class="field" placeholder="+38(___)___--" required>
  </div>

  <!-- Hidden-поля для точної передачі даних -->
  <input type="hidden" name="product_price" id="product_price" value="">
  <input type="hidden" name="product_count" id="product_count" value="">
  <input type="hidden" name="product_title" id="product_title" value="">
  <input type="hidden" name="product_id" id="product_id" value="id_3">
  <input type="hidden" name="city_hidden">
  <input type="hidden" name="warehouse_hidden">

  <button type="submit" class="order-btn main-btn">Оформити замовлення</button>
</form>


          <script>
document.addEventListener('DOMContentLoaded', () => {
  const priceField = document.getElementById('product_price');
  const countField = document.getElementById('product_count');
  const titleField = document.getElementById('product_title');
  const idField    = document.getElementById('product_id');

  const uiTitle = document.getElementById('modal_product_title');
  const uiCount = document.getElementById('modal_product_count');
  const uiTotal = document.getElementById('modal_product_total');

  document.querySelectorAll('.order-pack-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const title = btn.dataset.productTitle || '';
      const id    = btn.dataset.productId || '';
      const count = parseInt(btn.dataset.count || '1', 10);
      const total = parseFloat(btn.dataset.total || '0');

      // В твоём order/index.php используется costPerItem → считаем цену за 1 шт
      const perItem = count > 0 ? (total / count) : total;

      titleField.value = title;
      idField.value    = id;
      countField.value = String(count);
      priceField.value = String(perItem.toFixed(2));

      if (uiTitle) uiTitle.textContent = title;
      if (uiCount) uiCount.textContent = String(count);
      if (uiTotal) uiTotal.textContent = String(Math.round(total));
    });
  });
});
</script>

        </div>
      </div>
    </div>

    <script src="npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/jquery.maskedinput.min.js"></script>
    <script src="ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/plyr.js"></script>
    <script src="js/scripts.js"></script>
    <script src="npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script src="ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <script>
      $('.product-img').slick({
        // dots: true,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        adaptiveHeight: true,
        fade: true,
      });
    </script>

    <script>
      const tomorrow = new Date();
      tomorrow.setDate(tomorrow.getDate() + 1);
      const day = String(tomorrow.getDate()).padStart(2, '0');
      const month = String(tomorrow.getMonth() + 1).padStart(2, '0');
      const year = tomorrow.getFullYear();
      document.getElementById("doc_time").textContent = `${day}.${month}.${year}`;
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        var forms = document.querySelectorAll('form');
        forms.forEach(function(form) {
          form.addEventListener('submit', function() {
            fbq('track', 'Lead');
          });
        });
      });
    </script>

    <script src="js/np-select.umd.js"></script>
    <script src="js/np.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Инициализация каруселей -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.product-swiper').forEach((el) => {
        new Swiper(el, {
          loop: true,
          pagination: {
            el: el.querySelector('.swiper-pagination'),
            clickable: true
          },
          navigation: {
            nextEl: el.querySelector('.swiper-button-next'),
            prevEl: el.querySelector('.swiper-button-prev'),
          }
        });
      });
    });
    </script>




  </body>

</html>