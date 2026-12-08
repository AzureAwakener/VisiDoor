<?php
/* include this first to everything that uses php */
// for php stuff
define("ROOT_DIR", __DIR__ . "/pupstc-library");
define("INCLUDES_DIR", ROOT_DIR . "/includes");

// for html stuff
define("BASE_URL", "/VisiDoor/pupstc-library");
define("ASSETS_DIR", BASE_URL . "/assets");

//  bootstrap
define("BS_CSS", "/VisiDoor/node_modules/bootstrap/dist/css/bootstrap.min.css");
define(
    "BS_JS",
    "/VisiDoor/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js",
);

// fontawesome
define(
    "FA_CSS",
    "/VisiDoor/node_modules/@fortawesome/fontawesome-free/css/all.min.css",
);
?>
