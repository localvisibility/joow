<?php

namespace Tests\Feature\Public;

use App\Models\Invoice;
use App\Models\User;
use App\Services\Billing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Tests\TestCase;

/** Processus séparés : le moteur PDF (dompdf) charge des polices lourdes en mémoire. */
#[RunTestsInSeparateProcesses]
class InvoiceDownloadTest extends TestCase
{
    use RefreshDatabase;

    private function invoice(string $number, string $email, string $date, float $ht = 39): Invoice
    {
        $inv = Invoice::create(['invoice_number' => $number, 'client_email' => $email, 'client_name' => 'Client '.$number, 'module_name' => 'Abonnement Pro', 'price_ht' => $ht, 'tva_rate' => 20, 'status' => 'paid', 'issued_at' => $date, 'site_slug' => 'site-'.$number]);
        $inv->update(['html' => app(Billing::class)->html($inv, null)]);

        return $inv;
    }

    public function test_client_downloads_own_invoice_as_pdf_but_not_others(): void
    {
        $client = User::factory()->create(['email' => 'client@exemple.fr']);
        $mine = $this->invoice('JOOW-2026-0001', 'client@exemple.fr', '2026-10-05');
        $other = $this->invoice('JOOW-2026-0002', 'autre@exemple.fr', '2026-10-06');

        $r = $this->actingAs($client)->get(route('invoices.pdf', $mine))->assertOk();
        $this->assertSame('application/pdf', $r->headers->get('Content-Type'));
        $this->assertStringContainsString('Facture-joow-2026-0001.pdf', $r->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $r->getContent());

        $this->actingAs($client)->get(route('invoices.pdf', $other))->assertForbidden();
    }

    public function test_admin_exports_zip_with_pdfs_and_sales_journal_by_period(): void
    {
        config(['joow.admins' => ['boss@joow.fr']]);
        $admin = User::factory()->create(['email' => 'boss@joow.fr']);
        $this->invoice('JOOW-2026-0010', 'a@exemple.fr', '2026-10-05', 19);
        $this->invoice('JOOW-2026-0011', 'b@exemple.fr', '2026-11-02', 39);

        // Toutes les factures
        $r = $this->actingAs($admin)->get(route('invoices.export', ['periode' => 'tout']))->assertOk();
        $zip = new \ZipArchive;
        $zip->open($r->baseResponse->getFile()->getPathname());
        $names = array_map(fn ($i) => $zip->getNameIndex($i), range(0, $zip->numFiles - 1));
        sort($names);
        $this->assertSame(['Facture-joow-2026-0010.pdf', 'Facture-joow-2026-0011.pdf', 'journal-des-ventes-tout.csv'], $names);
        $csv = $zip->getFromName('journal-des-ventes-tout.csv');
        $this->assertStringContainsString('JOOW-2026-0011;02/11/2026;"Client JOOW-2026-0011";b@exemple.fr', $csv);
        $this->assertStringContainsString(';39,00;20,00;7,80;46,80;EUR;Payée', $csv);
        $zip->close();

        // Un mois : seulement la facture de novembre
        $r = $this->actingAs($admin)->get(route('invoices.export', ['periode' => '2026-11']))->assertOk();
        $zip = new \ZipArchive;
        $zip->open($r->baseResponse->getFile()->getPathname());
        $this->assertSame(2, $zip->numFiles);
        $this->assertNotFalse($zip->locateName('Facture-joow-2026-0011.pdf'));
        $zip->close();

        // Période sans facture
        $this->actingAs($admin)->get(route('invoices.export', ['periode' => '2025']))->assertNotFound();
    }

    public function test_client_export_contains_only_own_invoices(): void
    {
        $client = User::factory()->create(['email' => 'client@exemple.fr']);
        $this->invoice('JOOW-2026-0020', 'client@exemple.fr', '2026-11-05');
        $this->invoice('JOOW-2026-0021', 'autre@exemple.fr', '2026-11-06');

        $r = $this->actingAs($client)->get(route('invoices.export', ['periode' => '2026']))->assertOk();
        $zip = new \ZipArchive;
        $zip->open($r->baseResponse->getFile()->getPathname());
        $this->assertNotFalse($zip->locateName('Facture-joow-2026-0020.pdf'));
        $this->assertFalse($zip->locateName('Facture-joow-2026-0021.pdf'));
        $zip->close();
    }
}
