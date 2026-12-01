<?php
// Root redirect -> customer page (keeps ?shop=CODE)
$q = isset($_GET['shop']) ? '?shop=' . urlencode($_GET['shop']) : '';
header('Location: customer/index.php' . $q);
