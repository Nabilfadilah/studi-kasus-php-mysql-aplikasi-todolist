<?php

namespace Repository {

    // Mengimpor class TodoList dari namespace Entity supaya bisa dipakai di sini
    use Entity\Todolist;

    // Interface mendefinisikan kontrak oleh repository untuk entitas Todolist.
    interface TodolistRepository
    {
        // masukkan todolist baru, kembalikan objek todolist
        function save(Todolist $todolist): void;

        // remove berdasarkan number, yang tipenya boolean
        function remove(int $number): bool;

        // ambil semua todolist sebagai array of todolist
        function findAll(): array;
    }

    // implementasi konkret dari TodolistRepository
    class TodolistRepositoryImpl implements TodolistRepository
    {

        // varameter todolist jadikan sebuah array
        public array $todolist = array();

        // property promotion kita otomatis
        private \PDO $connection;

        // construct menerima dependency berupa PDO connection
        public function __construct(\PDO $connection)
        {
            $this->connection = $connection;
        }

        // Menyimpan (insert) object Todolist ke database
        function save(Todolist $todolist): void
        {
            // $number = sizeof($this->todolist) + 1;
            // $this->todolist[$number] = $todolist;

            $sql = "INSERT INTO todolist(todo) VALUES (?)"; // SQL dengan placeholder (?) untuk mencegah SQL Injection
            $statement = $this->connection->prepare($sql); // Persiapkan statement
            $statement->execute([$todolist->getTodo()]); // Eksekusi dengan parameter (mengambil nilai todo dari object Todolist)
        }

        // Menghapus todolist berdasarkan id (parameter $number)
        function remove(int $number): bool
        {
            //            if ($number > sizeof($this->todolist)) {
            //                return false;
            //            }
            //
            //            for ($i = $number; $i < sizeof($this->todolist); $i++) {
            //                $this->todolist[$i] = $this->todolist[$i + 1];
            //            }
            //
            //            unset($this->todolist[sizeof($this->todolist)]);
            //
            //            return true;

            // Cek apakah todolist dengan id tertentu ada di database
            $sql = "SELECT id FROM todolist WHERE id = ?";
            $statement = $this->connection->prepare($sql); // koneksi 
            $statement->execute([$number]); // excecute number yang akan di delete

            // jika record ditemukan
            if ($statement->fetch()) {
                // Hapus todolist dari tabel berdasarkan id
                $sql = "DELETE FROM todolist WHERE id = ?";
                $statement = $this->connection->prepare($sql);
                $statement->execute([$number]); // excecute number yang akan di delete
                return true; // hapus berhasil
            } else {
                // todolist tidak ada
                return false;
            }
        }

        // ambil semua record todolist 
        function findAll(): array
        {
            // return $this->todolist;
            // Query semua data id dan todo dari tabel todolist
            $sql = "SELECT id, todo FROM todolist";
            $statement = $this->connection->prepare($sql); // Persiapkan statement
            $statement->execute(); // eksekusi statement 

            $result = []; // Siapkan array kosong untuk menampung hasil

            // Loop hasil query (fetch row by row)
            foreach ($statement as $row) {
                // Buat object Todolist untuk setiap row
                $todolist = new Todolist();
                $todolist->setId($row['id']); // set id dari database
                $todolist->setTodo($row['todo']); // set todo dari database

                $result[] = $todolist; // masukan object ke array hasil 
            }

            // Kembalikan array berisi objek Comment (bisa kosong jika tidak ada data)
            return $result;
        }
    }
}
