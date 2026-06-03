<?php

    require_once "bootstrap.php";

    use Repository\AutomobilRepository;

    $id = (int)($_GET["id"] ?? 0);
    $page = (int)($_GET["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    if ($id <= 0) {
        header("Location: automobili.php");
        exit;
    }

    try {
        $repository = new AutomobilRepository();

        $repository->delete($id);

        header("Location: automobili.php?deleted=1");
        exit;
    } catch (Exception $e) {
        header("Location: automobili.php?delete_error=1");
        exit;
    }