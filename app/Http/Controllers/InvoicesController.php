<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Site;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class InvoicesController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $query = $this->visible($request);

        $invoices = $query->take(300)->get()->map(fn ($i) => [
            'id'         => $i->id,
            'number'     => $i->invoice_number,
            'label'      => $i->module_name,
            'site_slug'  => $i->site_slug,
            'price_ht'   => (float) $i->price_ht,
            'tva_rate'   => (float) $i->tva_rate,
            'amount_ttc' => $i->amount_ttc,
            'currency'   => $i->currency,
            'status'     => $i->status,
            'issued_at'  => $i->issued_at,
            'has_pdf'    => ! empty($i->html) || ! empty($i->external_url),
        ]);

        $totalTtc = $invoices->where('status', 'paid')->sum('amount_ttc');

        return Inertia::render('Invoices', [
            'invoices' => $invoices->values(),
            'totalTtc' => round($totalTtc, 2),
            'isAdmin'  => $isAdmin,
            'periods'  => $this->periods($this->visible($request)),
        ]);
    }

    /** Factures visibles : toutes pour l'administrateur, sinon celles du client (son e-mail ou ses sites). */
    private function visible(Request $request)
    {
        $user = $request->user();
        $query = Invoice::query()->orderByDesc('issued_at');
        if (! $user->isAdmin()) {
            $slugs = Site::where('user_id', $user->id)->orWhere('owner_email', $user->email)->pluck('slug');
            $query->where(fn ($q) => $q->where('client_email', $user->email)->orWhereIn('site_slug', $slugs));
        }

        return $query;
    }

    /** Années et mois disponibles pour l'export comptable (du plus récent au plus ancien). */
    private function periods($query): array
    {
        $months = $query->whereNotNull('issued_at')->pluck('issued_at')->map(fn ($d) => \Illuminate\Support\Carbon::parse($d)->format('Y-m'))->unique()->sort()->reverse()->values();
        $years = $months->map(fn ($m) => substr($m, 0, 4))->unique()->values();

        return ['years' => $years->all(), 'months' => $months->all()];
    }

    /** Télécharge une facture en PDF (pour la comptabilité). */
    public function pdf(Request $request, Invoice $invoice, \App\Services\InvoicePdf $pdf): Response
    {
        $this->authorizeInvoice($request, $invoice);

        return response($pdf->render($invoice), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$pdf->filename($invoice).'"',
        ]);
    }

    /** Archive ZIP des factures (toutes, une année « 2026 » ou un mois « 2026-11 ») + journal des ventes CSV. */
    public function export(Request $request, \App\Services\InvoicePdf $pdf)
    {
        $period = (string) $request->query('periode', 'tout');
        abort_unless($period === 'tout' || preg_match('/^\d{4}(-\d{2})?$/', $period), 422);
        $query = $this->visible($request);
        if ($period !== 'tout') {
            $start = strlen($period) === 4 ? \Illuminate\Support\Carbon::create((int) $period, 1, 1) : \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $period.'-01')->startOfDay();
            $end = strlen($period) === 4 ? $start->copy()->addYear() : $start->copy()->addMonth();
            $query->where('issued_at', '>=', $start)->where('issued_at', '<', $end);
        }
        $invoices = $query->reorder('issued_at')->take(2000)->get();
        abort_if($invoices->isEmpty(), 404, 'Aucune facture sur cette période.');
        @set_time_limit(300);
        $file = $pdf->zip($invoices, $period);

        return response()->download($file, 'factures-joow-'.$period.'.zip', ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
    }

    private function authorizeInvoice(Request $request, Invoice $invoice): void
    {
        $user = $request->user();
        if (! $user->isAdmin()) {
            $owns = $invoice->client_email === $user->email
                || Site::where('slug', $invoice->site_slug)
                    ->where(fn ($q) => $q->where('user_id', $user->id)->orWhere('owner_email', $user->email))
                    ->exists();
            abort_unless($owns, 403);
        }
    }

    /** Affiche/télécharge la facture (HTML stocké). */
    public function show(Request $request, Invoice $invoice): Response|\Illuminate\Http\RedirectResponse
    {
        $this->authorizeInvoice($request, $invoice);

        if (! $invoice->html && $invoice->external_url) {
            return redirect()->away($invoice->external_url); // facture de l'ancien compte Stripe (PDF officiel)
        }
        $html = $invoice->html ?: '<!doctype html><meta charset="utf-8"><body style="font-family:sans-serif;padding:40px">'
            .'<h1>Facture '.$invoice->invoice_number.'</h1>'
            .'<p>'.$invoice->module_name.'</p>'
            .'<p>Montant TTC : '.number_format($invoice->amount_ttc, 2, ',', ' ').' '.$invoice->currency.'</p>'
            .'<p>Émise le '.optional($invoice->issued_at)->format('d/m/Y').'</p></body>';

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
