<?php include 'cookie-consent.php'; ?>
<?php
$analytics_enabled = isset($_COOKIE['analytics_cookies']) && $_COOKIE['analytics_cookies'] === 'true';
$marketing_enabled = isset($_COOKIE['marketing_cookies']) && $_COOKIE['marketing_cookies'] === 'true';

if ($analytics_enabled || $marketing_enabled) {
?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-T9DD28RJ');</script>
<!-- End Google Tag Manager -->
<?php
}
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T9DD28RJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->