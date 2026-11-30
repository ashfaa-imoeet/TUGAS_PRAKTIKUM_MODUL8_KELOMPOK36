<?php
declare(strict_types=1);

require_once __DIR__ . '/Package.php';

final class PackageCatalog
{
    /** @return Package[] */
    public function all(): array
    {
        $rows = [
            ['hemat-1', 'Paket Hemat', 'Untuk chat dan kebutuhan singkat', '5 GB', '1 hari', 8000, 'HEMAT', 'tone-mint'],
            ['harian-20', 'Kuota Harian', 'Aktivitas harian lebih leluasa', '20 GB', '2 hari', 15000, 'PALING LARIS', 'tone-peach'],
            ['mingguan-35', 'Paket Mingguan', 'Temani belajar dan streaming', '35 GB', '7 hari', 35000, 'MINGGUAN', 'tone-blue'],
            ['bulanan-75', 'Paket Puas Bulanan', 'Pilihan nyaman untuk sebulan', '75 GB', '30 hari', 85000, 'BULANAN', 'tone-lilac'],
        ];

        $packages = [];
        foreach ($rows as $row) {
            $packages[] = new Package(...$row);
        }
        return $packages;
    }

    public function find(string $id): ?Package
    {
        foreach ($this->all() as $package) {
            if ($package->id === $id) {
                return $package;
            }
        }
        return null;
    }

    public function featured(): Package
    {
        return $this->find('harian-20') ?? $this->all()[0];
    }
}
