<?php
/**
 * OAuth Cliente (Google / Facebook)
 * Preencha as chaves em produção. Em local, DEMO_OAUTH=true permite simular login social.
 */
define('DEMO_OAUTH', true); // false em produção com chaves reais

define('GOOGLE_CLIENT_ID', '');
define('GOOGLE_CLIENT_SECRET', '');
define('GOOGLE_REDIRECT_URI', (isset($_SERVER['HTTP_HOST'])
    ? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_URL . '/oauth/google/callback')
    : ''));

define('FACEBOOK_APP_ID', '');
define('FACEBOOK_APP_SECRET', '');
define('FACEBOOK_REDIRECT_URI', (isset($_SERVER['HTTP_HOST'])
    ? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . BASE_URL . '/oauth/facebook/callback')
    : ''));
