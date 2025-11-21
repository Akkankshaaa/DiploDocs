
<<?php
try {
    $connection = new PDO(
        "mysql:host=localhost;dbname=diplodocs;charset=utf8",
        "root",
        ""
    );

    // VERY IMPORTANT
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
