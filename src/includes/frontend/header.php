<?php require_once '/var/www/src/config/session.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#126b55">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'KhoaMart') ?> | KhoaMart
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/storefront.css">
</head>

<body>