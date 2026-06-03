<?php

    require_once "bootstrap.php";

    use Repository\VlasnikRepository;

    $id = (int)($_GET["id"] ?? 0);
    $page = (int)($_GET["page"] ?? 1);

    if ($page < 1) {
        $page = 1;
    }

    if ($id <= 0) {
        header("Location: vlasnici.php");
        exit;
    }

    try {
        $repository = new VlasnikRepository();

        $repository->delete($id);

        header("Location: vlasnici.php?deleted=1");
        exit;
    } catch (Exception $e) {
        header("Location: vlasnici.php?delete_error=1");
        exit;
    }