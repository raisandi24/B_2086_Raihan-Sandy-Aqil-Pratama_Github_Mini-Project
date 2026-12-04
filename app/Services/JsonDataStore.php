<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Penyimpanan data aplikasi berbasis file JSON (tanpa server SQL). */
class JsonDataStore
{
    private function path(string $name): string
    {
        $directory = storage_path('app/data');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        return $directory . '/' . $name . '.json';
    }

    private function read(string $name): array
    {
        $path = $this->path($name);
        if (! file_exists($path)) {
            $this->write($name, $this->defaults($name));
        }
        $contents = file_get_contents($path);
        $decoded = json_decode($contents ?: '[]', true);
        return is_array($decoded) ? $decoded : [];
    }

    private function write(string $name, array $data): void
    {
        $path = $this->path($name);
        file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    private function defaults(string $name): array
    {
        if ($name === 'users') {
            return [
                ['id' => 1, 'name' => 'Admin SAMDA', 'email' => 'admin@kampus.ac.id', 'password' => Hash::make('admin12345'), 'role' => 'admin', 'remember_token' => null, 'created_at' => now()->toISOString()],
                ['id' => 2, 'name' => 'Mahasiswa SAMDA', 'email' => 'user@kampus.ac.id', 'password' => Hash::make('user12345'), 'role' => 'user', 'remember_token' => null, 'created_at' => now()->toISOString()],
            ];
        }
        if ($name === 'setoran_sampah') {
            return [
                ['id' => 1, 'user_id' => 2, 'faculty' => 'Fakultas Ilmu Komputer', 'kind' => 'Botol plastik', 'category' => 'Plastik', 'weight' => 12.50, 'date' => '2026-11-10', 'status' => 'Diterima', 'created_at' => now()->toISOString(), 'updated_at' => now()->toISOString()],
                ['id' => 2, 'user_id' => 2, 'faculty' => 'Fakultas Pertanian', 'kind' => 'Kertas HVS', 'category' => 'Kertas', 'weight' => 8.00, 'date' => '2026-11-09', 'status' => 'Diproses', 'created_at' => now()->toISOString(), 'updated_at' => now()->toISOString()],
            ];
        }
        return [];
    }

    public function users(): array { return $this->read('users'); }
    public function findUserById($id): ?array { foreach ($this->users() as $row) if ((string) $row['id'] === (string) $id) return $row; return null; }
    public function findUserByEmail(string $email): ?array { foreach ($this->users() as $row) if (strtolower($row['email']) === strtolower($email)) return $row; return null; }
    public function userCountByRole(string $role): int { return count(array_filter($this->users(), fn ($u) => ($u['role'] ?? '') === $role)); }

    public function deposits(?int $userId = null): Collection
    {
        $rows = $this->read('setoran_sampah');
        if ($userId !== null) $rows = array_filter($rows, fn ($row) => (int) $row['user_id'] === $userId);
        $rows = array_map(function ($row) {
            $row['date'] = Carbon::parse($row['date']);
            return (object) $row;
        }, $rows);
        return collect($rows)->sortByDesc(fn ($row) => $row->date->timestamp . '-' . ($row->id ?? 0))->values();
    }

    public function findDeposit(int $id): ?object
    {
        return $this->deposits()->firstWhere('id', $id);
    }

    public function createDeposit(array $data): object
    {
        $rows = $this->read('setoran_sampah');
        $data['id'] = empty($rows) ? 1 : (max(array_column($rows, 'id')) + 1);
        $data['created_at'] = now()->toISOString();
        $data['updated_at'] = now()->toISOString();
        $rows[] = $data;
        $this->write('setoran_sampah', $rows);
        return $this->findDeposit((int) $data['id']);
    }

    public function updateDeposit(int $id, array $data): bool
    {
        $rows = $this->read('setoran_sampah'); $found = false;
        foreach ($rows as &$row) if ((int) $row['id'] === $id) { $row = array_merge($row, $data, ['updated_at' => now()->toISOString()]); $found = true; break; }
        unset($row); if ($found) $this->write('setoran_sampah', $rows); return $found;
    }

    public function deleteDeposit(int $id): bool
    {
        $rows = $this->read('setoran_sampah'); $filtered = array_values(array_filter($rows, fn ($row) => (int) $row['id'] !== $id));
        if (count($filtered) === count($rows)) return false;
        $this->write('setoran_sampah', $filtered); return true;
    }
}
