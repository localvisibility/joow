@extends('marketing.layout')
@php
    $check = '<svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>';
    $base = 'https://'.config('marketing.host');
@endphp
@push('jsonld')<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => $base.'/'], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Référencement SEO & GEO']]],
    ['@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]])->all()],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>@endpush
@section('content')
@include('marketing.partials.page-head', ['crumbs' => [['Accueil', route('marketing.home')], ['Référencement', null]], 'kicker' => 'Référencement · SEO & GEO', 'heading' => 'Trouvé sur Google.<br>Cité par les IA.', 'lead' => 'Chaque site Joow est construit pour le référencement naturel (SEO) et pour les moteurs de réponse IA (GEO). Et le module Référencement vous dit, page par page, quoi améliorer pour gagner du trafic.'])

<div class="mx-auto -mt-2 flex max-w-4xl flex-wrap justify-center gap-3 px-5 pb-16">
    <a href="#generateur" class="btn-brand">Créer mon site optimisé →</a>
    <a href="#module" class="inline-flex items-center rounded-xl border border-white/15 px-5 py-3 font-semibold text-white hover:bg-white/5">Voir le module</a>
</div>

{{-- ═══ 01 · Inclus dans chaque site ═══ --}}
<div class="slab slab-white">
<section class="mx-auto max-w-7xl px-5 py-24 sm:py-28">
    <div class="max-w-3xl">
        <p class="reveal eyebrow"><span>01</span>Inclus dans chaque site</p>
        <h2 class="reveal mt-3 font-display text-[2.1rem] font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">Les fondations du référencement, réglées dès la création.</h2>
        <p class="reveal mt-5 text-lg text-slate-400">Vous n'avez rien à configurer : ce qu'une agence facture en « optimisation technique » est en place dès que votre site est publié.</p>
    </div>
    <div class="stagger mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['fa-sitemap', 'Plan du site et robots.txt', 'Générés et mis à jour à chaque publication, pour que Google découvre toutes vos pages. Un aperçu non publié reste invisible des moteurs.'],
            ['fa-link', 'Adresse canonique', 'Chaque page déclare son adresse officielle : pas de doublon entre votre sous-domaine et votre nom de domaine.'],
            ['fa-store', 'Données structurées Schema.org', 'Votre activité (restaurant, plombier, chambres d\'hôtes…), votre nom, votre adresse, votre téléphone et votre zone sont décrits dans le langage des moteurs.'],
            ['fa-bolt', 'Rapide et pensé mobile', 'Pages légères, images compressées et adaptées à l\'écran, téléphone cliquable : les critères que Google mesure sur mobile.'],
            ['fa-lock', 'Nom de domaine et HTTPS', 'Votre adresse à votre nom, sécurisée, avec certificat renouvelé automatiquement.'],
            ['fa-star', 'Avis et infos Google', 'Vos avis, horaires et coordonnées de la fiche Google repris sur le site, cohérents avec ce que les moteurs connaissent déjà de vous.'],
        ] as [$ico, $t, $d])
        <div class="reveal glass rounded-3xl p-6"><span class="ico-tile"><i class="fa-solid {{ $ico }}"></i></span><h3 class="mt-4 font-display text-lg font-bold text-white">{{ $t }}</h3><p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $d }}</p></div>
        @endforeach
    </div>
</section>
</div>

{{-- ═══ 02 · SEO + GEO ═══ --}}
<section class="mx-auto max-w-7xl px-5 py-24 sm:py-32">
    <div class="mx-auto max-w-3xl text-center">
        <p class="reveal eyebrow justify-center"><span>02</span>SEO et GEO</p>
        <h2 class="reveal mt-3 font-display text-[2.1rem] font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">Vos clients cherchent sur Google. Et, de plus en plus, ils demandent à une IA.</h2>
    </div>
    <div class="mt-14 grid gap-6 lg:grid-cols-2">
        <div class="reveal glass rounded-[2rem] p-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-400">SEO · Search Engine Optimization</p>
            <h3 class="mt-3 font-display text-2xl font-bold text-white">Apparaître dans les résultats de recherche</h3>
            <p class="mt-3 text-slate-400">« plombier Chartres », « chambre d'hôtes Uzès piscine » : pour sortir sur ces recherches, chaque page a besoin d'un titre précis, d'une description qui donne envie de cliquer, d'un contenu qui parle de votre métier et de votre ville.</p>
            <ul class="mt-5 space-y-2.5 text-sm text-slate-300">
                @foreach(['Un titre et une description propres à chaque page', 'Une expression clé par page, présente dans le titre et le texte', 'Votre ville et votre zone d\'intervention mentionnées', 'Des pages reliées entre elles'] as $b)<li class="flex items-start gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-300">{!! $check !!}</span>{{ $b }}</li>@endforeach
            </ul>
        </div>
        <div class="reveal glass rounded-[2rem] p-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-400">GEO · Generative Engine Optimization</p>
            <h3 class="mt-3 font-display text-2xl font-bold text-white">Être compris par ChatGPT, Gemini, Perplexity</h3>
            <p class="mt-3 text-slate-400">Les assistants IA répondent à partir de ce qu'ils lisent sur le web. Un site clair, structuré et cohérent avec votre fiche Google leur donne des informations fiables à reprendre : qui vous êtes, ce que vous faites, où, et comment vous joindre.</p>
            <ul class="mt-5 space-y-2.5 text-sm text-slate-300">
                @foreach(['Données structurées lisibles par les machines', 'Textes factuels, sans contenu dupliqué d\'un client à l\'autre', 'Titres hiérarchisés (H1, H2) et réponses aux questions fréquentes', 'Coordonnées identiques partout : site, fiche Google, avis'] as $b)<li class="flex items-start gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-300">{!! $check !!}</span>{{ $b }}</li>@endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ═══ 03 · Le module Référencement ═══ --}}
<div class="slab slab-white">
<section id="module" class="mx-auto max-w-7xl scroll-mt-28 px-5 py-24 sm:py-32">
    <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-[1fr_1.05fr]">
        <div class="min-w-0">
            <p class="reveal eyebrow"><span>03</span>Le module Référencement</p>
            <h2 class="reveal mt-3 font-display text-[2.1rem] font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">Un score, des actions, et l'IA pour les faire.</h2>
            <p class="reveal mt-5 text-lg text-slate-400">Dans votre espace Joow, le module Référencement analyse chaque page de votre site et vous dit quoi améliorer en priorité, en langage clair.</p>
            <ol class="mt-9 space-y-6">
                @foreach([
                    ['Analyse', 'Un score sur 100 pour le site, et le détail page par page : ce qui est bon, ce qui est à améliorer, ce qui manque.'],
                    ['Correction en un clic', 'Titres et descriptions, descriptions des images, expressions clés : l\'IA les rédige pour vous (1 crédit IA par correction). Vous gardez la main pour les modifier.'],
                    ['Demander à l\'IA', 'Pour le contenu (enrichir un texte, ajouter un sous-titre, créer une page par prestation), l\'assistant du Studio s\'ouvre avec la demande déjà rédigée. Vous relisez l\'aperçu avant d\'enregistrer.'],
                    ['Aperçu dans Google', 'Vous voyez comment chaque page s\'affichera dans les résultats, avant de publier.'],
                ] as $i => [$t, $d])
                <li class="reveal flex gap-4"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand-gradient font-display text-sm font-bold text-white">{{ $i + 1 }}</span><div class="min-w-0"><h3 class="font-display text-lg font-bold text-white">{{ $t }}</h3><p class="mt-1 text-sm text-slate-400">{{ $d }}</p></div></li>
                @endforeach
            </ol>
        </div>
        <div class="reveal relative min-w-0">
            <div class="glass relative overflow-hidden rounded-[2rem] p-6 sm:p-8">
                <div class="flex items-center gap-5">
                    <div class="seo-ring" style="--p:92"><span class="font-display text-3xl font-bold text-white">92</span><span class="text-[10px] text-slate-500">/ 100</span></div>
                    <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-400">Score de référencement</p><p class="mt-1 font-display text-xl font-bold text-white">Très bonne base</p><p class="text-xs text-slate-500">Exemple de site Joow</p></div>
                </div>
                <ul class="mt-6 space-y-2.5 text-sm text-slate-300">
                    @foreach(['Titre de bonne longueur', '« chambre d\'hôtes Uzès » est dans le titre', 'Un grand titre (H1) unique', 'Toutes les images sont décrites'] as $b)<li class="flex items-center gap-2.5"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-300">{!! $check !!}</span>{{ $b }}</li>@endforeach
                    <li class="flex items-center gap-2.5"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-500/15 text-[11px] font-bold text-amber-300">!</span><span class="min-w-0 flex-1">Contenu un peu léger sur « Les chambres »</span><span class="shrink-0 rounded-lg bg-white/[0.06] px-2.5 py-1 text-[11px] font-semibold text-slate-200">✨ Demander à l'IA</span></li>
                </ul>
                <div class="mt-6 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aperçu dans Google</p>
                    <p class="mt-2 truncate text-xs text-slate-400">maison-celeste.fr</p>
                    <p class="truncate text-base font-semibold text-brand-300">Maison Céleste · Chambres d'hôtes à Uzès avec piscine</p>
                    <p class="line-clamp-2 text-xs text-slate-400">Trois chambres de charme dans un mas en pierre, petit-déjeuner maison et piscine au milieu des oliviers, à 5 min d'Uzès. Réservez en ligne.</p>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

{{-- ═══ 04 · Ce que le module contrôle ═══ --}}
<section class="mx-auto max-w-7xl px-5 py-24 sm:py-32">
    <div class="max-w-3xl">
        <p class="reveal eyebrow"><span>04</span>Ce que le module contrôle</p>
        <h2 class="reveal mt-3 font-display text-[2.1rem] font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">Les points qui comptent vraiment pour un commerce local.</h2>
    </div>
    <div class="mt-14 grid gap-6 lg:grid-cols-2">
        <div class="reveal glass rounded-[2rem] p-8">
            <h3 class="font-display text-xl font-bold text-white">Sur chaque page</h3>
            <ul class="mt-5 grid gap-x-6 gap-y-2.5 text-sm text-slate-300 sm:grid-cols-2">
                @foreach(['Titre : présent, unique, 50 à 60 caractères', 'Description : unique, 120 à 155 caractères', 'Expression clé choisie pour la page', 'Expression clé dans le titre, le H1 et l\'introduction', 'Un seul grand titre (H1)', 'Sous-titres (H2) qui structurent', 'Quantité de contenu utile', 'Ville mentionnée sur l\'accueil', 'Images décrites (texte alternatif)', 'Liens vers vos autres pages'] as $b)<li class="flex items-start gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-300">{!! $check !!}</span>{{ $b }}</li>@endforeach
            </ul>
        </div>
        <div class="reveal glass rounded-[2rem] p-8">
            <h3 class="font-display text-xl font-bold text-white">Sur le site</h3>
            <ul class="mt-5 space-y-2.5 text-sm text-slate-300">
                @foreach(['Site en ligne et indexable', 'Nom de domaine propre en HTTPS', 'Téléphone cliquable sur mobile', 'Assez de pages (une par prestation principale)', 'Avis Google affichés', 'Plan du site, robots.txt, données structurées, adresse canonique'] as $b)<li class="flex items-start gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-300">{!! $check !!}</span>{{ $b }}</li>@endforeach
            </ul>
            <p class="mt-6 text-sm text-slate-500">Chaque point non validé vient avec une explication simple et, quand c'est possible, une correction automatique.</p>
        </div>
    </div>
</section>

{{-- ═══ 05 · Questions ═══ --}}
<div class="slab slab-white">
<section class="mx-auto max-w-4xl px-5 py-24">
    <p class="reveal eyebrow"><span>05</span>Questions fréquentes</p>
    <h2 class="reveal mt-3 font-display text-[2.1rem] font-bold leading-[1.05] tracking-tight text-white sm:text-5xl">Référencement : les réponses franches.</h2>
    <div class="mt-10 space-y-3">
        @foreach($faq as $f)
        <details class="reveal glass group rounded-2xl p-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-white">{{ $f['q'] }}<span class="shrink-0 text-brand-400 transition group-open:rotate-45">+</span></summary><p class="mt-3 text-slate-400">{{ $f['a'] }}</p></details>
        @endforeach
    </div>
    <div class="reveal mt-8 flex flex-wrap gap-4 text-sm font-semibold">
        <a href="{{ route('marketing.feature', 'seo-local') }}" class="text-brand-400 hover:text-white">Le référencement local en détail →</a>
        <a href="{{ route('marketing.pricing') }}" class="text-brand-400 hover:text-white">Voir les tarifs →</a>
    </div>
</section>
</div>

@include('marketing.partials.cta', ['kicker' => 'Gratuit jusqu\'à la mise en ligne', 'title' => 'Votre site, prêt pour Google.', 'text' => 'Tapez le nom de votre établissement : en 90 secondes, vous voyez votre site, déjà optimisé pour le référencement. Vous ne payez que si vous le mettez en ligne.'])
@endsection
