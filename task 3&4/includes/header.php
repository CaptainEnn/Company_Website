<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ShopZone Admin</title>

    <link rel="stylesheet"
          href="assets/tailadmin/style.css">
</head>

<body class="bg-gray-50 text-gray-800">

<div class="min-h-screen flex">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="flex-1 min-w-0">

        <header class="bg-white border-b px-6 py-5 flex justify-between">
            <h1 class="text-xl font-semibold">
                ShopZone Administration
            </h1>

            <span class="text-sm text-gray-500">
                Administrator
            </span>
        </header>

        <main class="p-6">
