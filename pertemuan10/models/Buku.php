<?php
class Buku {
    public function __construct(private PDO $db) {}

    public function semua(): array {
        return $this->db
            ->query("SELECT id, judul, penulis, tahun FROM buku ORDER BY id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cari(int $id): array|false {
        $st = $this->db->prepare("SELECT id, judul, penulis, tahun FROM buku WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah(array $d): int {
        $st = $this->db->prepare("INSERT INTO buku (judul, penulis, tahun) VALUES (?, ?, ?)");
        $st->execute([
            trim((string) $d['judul']),
            trim((string) $d['penulis']),
            (int) $d['tahun']
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, array $d): bool {
        $st = $this->db->prepare("UPDATE buku SET judul = ?, penulis = ?, tahun = ? WHERE id = ?");
        return $st->execute([
            trim((string) $d['judul']),
            trim((string) $d['penulis']),
            (int) $d['tahun'],
            $id
        ]);
    }

    public function hapus(int $id): bool {
        $st = $this->db->prepare("DELETE FROM buku WHERE id = ?");
        return $st->execute([$id]);
    }
}