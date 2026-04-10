{% extends "price.php" %}


{% block preversion %}
$external_url = 'platform';
{% endblock %}


{% block version %}
<?php
include_once $ROOT . 'lp/platform/translation.php';
include_once $ROOT . 'lp/platform/version.php';
?>
{% endblock %}
