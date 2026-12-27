<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
body{font-family:sans-serif;margin:0}header,footer{background:#1f4e79;color:#fff;padding:4px 20px}
.layout{display:flex;min-height:320px}nav{background:#eef3f8;padding:16px;width:170px}
nav a{display:block;margin-bottom:10px}main{padding:16px;flex:1}
table{border-collapse:collapse}td,th{padding:6px 10px;border:1px solid #ccc;text-align:left}
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
