<?php

class Controller {

    protected function view($path, $data = []) {
        extract($data);
        include "views/layout/header.php";
        include "views/$path.php";
        include "views/layout/footer.php";
    }

    protected function redirect($page) {
        header("Location: index.php?page=$page");
        exit;
    }
}
