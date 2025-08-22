<?php

require_once __DIR__ . "/../Entity/Todolist.php";
require_once __DIR__ . "/../Repository/TodolistRepository.php";
require_once __DIR__ . "/../Service/TodolistService.php";
require_once __DIR__ . "/../Config/Database.php";

use Entity\Todolist;
use Service\TodolistServiceImpl;
use Repository\TodolistRepositoryImpl;

// menampilkan todolist
function testShowTodolist(): void
{
    $connection = \Config\Database::getConnection();  // ambil koneksi database dari class Database
    $todolistRepository = new TodolistRepositoryImpl($connection);  // buat object repository dengan parameter koneksi database
    $todolistService = new TodolistServiceImpl($todolistRepository); // buat object service dengan parameter repository

    // tambahkan beberapa data todolist
    $todolistService->addTodolist("Belajar PHP");
    $todolistService->addTodolist("Belajar PHP OOP");
    $todolistService->addTodolist("Belajar PHP Database");

    // $todolistService->showTodolist(); // panggil service untuk menampilkan todolist
}

// add todolist
function testAddTodolist(): void
{
    $connection = \Config\Database::getConnection(); // ambil koneksi database

    // repository adalah layer untuk berhubungan langsung dengan database
    $todolistRepository = new TodolistRepositoryImpl($connection); // dipakai untuk save, remove, find all

    // service adalah layer untuk menjalankan logic aplikasi
    $todolistService = new TodolistServiceImpl($todolistRepository); //  butuh repository agar bisa menyimpan data todolist ke DB

    // tambah beberapa data ke todolist
    $todolistService->addTodolist("Belajar PHP");
    $todolistService->addTodolist("Belajar PHP OOP");
    $todolistService->addTodolist("Belajar PHP Database");

    // $todolistService->showTodolist(); // tampilkan todolist
}

// menghapus todolist
function testRemoveTodolist(): void
{
    $connection = \Config\Database::getConnection(); // ambil koneksi database

    // repository adalah layer untuk berhubungan langsung dengan database
    $todolistRepository = new TodolistRepositoryImpl($connection); // dipakai untuk save, remove, find all

    // service adalah layer untuk menjalankan logic aplikasi
    $todolistService = new TodolistServiceImpl($todolistRepository); //  butuh repository agar bisa menyimpan data todolist ke DB

    // hapus id berdasarkan id
    // fungsi removeTodolist() akan return string berhasil/gagal
    echo $todolistService->removeTodolist(5) . PHP_EOL;
    echo $todolistService->removeTodolist(4) . PHP_EOL;
    echo $todolistService->removeTodolist(3) . PHP_EOL;
    echo $todolistService->removeTodolist(2) . PHP_EOL;
    echo $todolistService->removeTodolist(1) . PHP_EOL;
}

// testAddTodolist();
// testRemoveTodolist();
testShowTodolist();
