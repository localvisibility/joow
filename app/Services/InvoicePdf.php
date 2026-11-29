<?php

namespace App\Services;

use App\Models\Invoice;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Factures en PDF pour la comptabilité : une facture, ou une archive ZIP (toutes les factures
 * d'une période + journal des ventes CSV, ouvrable dans Excel).
 */
class InvoicePdf
{
    public function filename(Invoice $inv): string
    {
        return 'Facture-'.Str::slug($inv->invoice_number ?: (string) $inv->id).'.pdf';
    }

    /** PDF d'une facture : celui de Stripe pour les anciennes factures, sinon rendu depuis le HTML enregistré. */
    public function render(Invoice $inv): string
    {
        if (! $inv->html && $inv->external_url) {
            try {
                $r = Http::timeout(20)->get($inv->external_url);
                if ($r->ok() && str_starts_with($r->body(), '%PDF')) {
                    return $r->body();
                }
            } catch (\Throwable) {
            }
        }

        $opt = new Options;
        $opt->set('isRemoteEnabled', false);
        $opt->set('defaultFont', 'DejaVu Sans');
        $pdf = new Dompdf($opt);
        $pdf->loadHtml($this->html($inv), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();

        return (string) $pdf->output();
    }

    /** HTML adapté à l'impression (le moteur PDF ne gère pas les mises en page flexibles). */
    private function html(Invoice $inv): string
    {
        $html = $inv->html ?: '<!doctype html><html><head><meta charset="utf-8"></head><body>'
            .'<h1>Facture '.e($inv->invoice_number).'</h1>'
            .'<p>'.e($inv->module_name).'</p>'
            .'<p>Montant HT : '.number_format((float) $inv->price_ht, 2, ',', ' ').' €</p>'
            .'<p>Montant TTC : '.number_format((float) $inv->amount_ttc, 2, ',', ' ').' €</p>'
            .'<p>Émise le '.e(optional($inv->issued_at)->format('d/m/Y')).'</p></body></html>';
        $print = '<style>body{font-family:"DejaVu Sans",sans-serif;font-size:12px;padding:36px;max-width:none}'
            .'.grid{display:block;margin:22px 0}.grid .box{display:inline-block;width:45%;vertical-align:top;margin-right:3%}'
            .'table{width:100%;border-collapse:collapse}th,td{padding:8px 6px}a{color:#2563eb}</style>';

        return str_contains($html, '</head>') ? str_replace('</head>', $print.'</head>', $html) : $print.$html;
    }

    /** Archive ZIP : un PDF par facture + journal des ventes CSV. Renvoie le chemin du fichier temporaire. */
    public function zip(Collection $invoices, string $label): string
    {
        $path = tempnam(sys_get_temp_dir(), 'factures').'.zip';
        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $used = [];
        foreach ($invoices as $inv) {
            $name = $this->filename($inv);
            if (isset($used[$name])) {
                $name = Str::beforeLast($name, '.pdf').'-'.$inv->id.'.pdf';
            }
            $used[$name] = true;
            $zip->addFromString($name, $this->render($inv));
        }
        $zip->addFromString('journal-des-ventes-'.$label.'.csv', $this->csv($invoices));
        $zip->close();

        return $path;
    }

    /** Journal des ventes : séparateur « ; » et décimales à virgule, encodage UTF-8 avec BOM (Excel français). */
    public function csv(Collection $invoices): string
    {
        $n = fn ($v) => number_format((float) $v, 2, ',', '');
        $rows = [['Numéro', 'Date', 'Client', 'E-mail', 'Site', 'Désignation', 'Montant HT', 'Taux TVA (%)', 'TVA', 'Montant TTC', 'Devise', 'Statut']];
        $status = ['paid' => 'Payée', 'pending' => 'En attente', 'refunded' => 'Remboursée', 'failed' => 'Échouée'];
        foreach ($invoices as $i) {
            $rows[] = [
                $i->invoice_number, optional($i->issued_at)->format('d/m/Y'), $i->client_name ?: '', $i->client_email ?: '', $i->site_slug ?: '',
                $i->module_name, $n($i->price_ht), $n($i->tva_rate), $n((float) $i->amount_ttc - (float) $i->price_ht), $n($i->amount_ttc),
                $i->currency ?: 'EUR', $status[$i->status] ?? $i->status,
            ];
        }
        $out = fopen('php://temp', 'r+');
        foreach ($rows as $r) {
            fputcsv($out, $r, ';');
        }
        rewind($out);

        return "\xEF\xBB\xBF".stream_get_contents($out);
    }
}
