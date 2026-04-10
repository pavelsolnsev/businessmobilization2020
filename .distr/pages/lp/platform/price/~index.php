<?php
/**
 * Портфолио: удалённая подгрузка зеркала продакшена отключена.
 * Используйте собранные статические страницы в public/lp/platform/price/.
 */
http_response_code(503);
header('Content-Type: text/plain; charset=utf-8');
echo 'Remote mirror disabled in portfolio build.';
