<?php
declare(strict_types=1);

require_once __DIR__ . '/PackageCatalog.php';

final class CheckoutFlow
{
    private PackageCatalog $catalog;

    public function __construct(PackageCatalog $catalog)
    {
        $this->catalog = $catalog;
    }

    /** @return array{ok: bool, message: string} */
    public function choose(string $packageId): array
    {
        $package = $this->catalog->find($packageId);
        if ($package === null) {
            return ['ok' => false, 'message' => 'Paket tidak ditemukan. Silakan pilih paket yang tersedia.'];
        }

        $_SESSION['paketku_selected_package'] = $package->id;
        unset($_SESSION['paketku_demo_paid']);
        return ['ok' => true, 'message' => ''];
    }

    public function selectedPackage(): ?Package
    {
        $id = $_SESSION['paketku_selected_package'] ?? null;
        return is_string($id) ? $this->catalog->find($id) : null;
    }

    /** @return array{ok: bool, message: string} */
    public function confirmDemoPayment(): array
    {
        if ($this->selectedPackage() === null) {
            return ['ok' => false, 'message' => 'Pilih paket terlebih dahulu.'];
        }

        $_SESSION['paketku_demo_paid'] = true;
        return ['ok' => true, 'message' => ''];
    }

    public function reset(): void
    {
        unset($_SESSION['paketku_selected_package'], $_SESSION['paketku_demo_paid']);
    }
}
