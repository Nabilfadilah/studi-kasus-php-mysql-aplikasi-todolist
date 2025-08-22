<?php

// namespace entity
namespace Entity {

    // class comment
    class Todolist
    {
        // property/variabel id
        private int $id;

        // property/variabel todo
        private string $todo;

        // _construct: method yang otomatis dipanggil saat membuat object Todolist
        // Parameternya $todo (default "" jika tidak dikasih nilai)
        public function __construct(string $todo = "")
        {
            $this->todo = $todo;
        }

        // Setter untuk properti id.
        // Digunakan untuk mengubah atau mengisi nilai id.
        public function setId(int $id): void
        {
            $this->id = $id;
        }

        // Getter untuk properti id.
        // Digunakan untuk mengambil nilai id dari object.
        public function getId(): int
        {
            return $this->id;
        }

        // Getter untuk properti todo.
        // Mengembalikan teks tugas yang ada di object.
        public function getTodo(): string
        {
            return $this->todo;
        }

        // Setter untuk properti todo.
        // Mengubah isi teks tugas yang tersimpan di object.
        public function setTodo(string $todo): void
        {
            $this->todo = $todo;
        }
    }
}
