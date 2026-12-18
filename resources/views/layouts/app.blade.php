<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RG Plomberie — Plombier chauffagiste à Lyon et dans l’Est lyonnais' }}</title>
    <meta name="description" content="{{ $description ?? 'RG Plomberie, plombier chauffagiste à Lyon et dans l’Est lyonnais : dépannage, installation et entretien en plomberie, chauffage, climatisation et VMC. Devis gratuit.' }}">
    <meta name="robots" content="{{ $robots ?? 'index, follow' }}">
    <meta name="theme-color" content="#0e0e10">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preload" href="{{ asset('assets/fonts/archivo.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/inter.woff2') }}" as="font" type="font/woff2" crossorigin>

    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="RG Plomberie">
    <meta property="og:title" content="{{ $title ?? 'RG Plomberie — Plombier chauffagiste à Lyon et dans l’Est lyonnais' }}">
    <meta property="og:description" content="{{ $description ?? 'Plomberie, chauffage, climatisation et VMC à Lyon et dans l’Est lyonnais. Devis gratuit.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/img/rg/apercu-partage.jpg') }}">
    <meta property="og:image:alt" content="RG Plomberie, plombier chauffagiste à Lyon et dans l’Est lyonnais">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">

    <script>document.documentElement.classList.add("js");</script>
    <link rel="stylesheet" href="{{ asset('assets/css/rg-site.css') }}?v=20261218a">

    @php
        $businessSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['Plumber', 'HVACBusiness'],
            '@id' => url('/') . '#entreprise',
            'name' => 'RG Plomberie',
            'legalName' => 'RG PLOMBERIE',
            'url' => url('/'),
            'telephone' => '+33627997646',
            'image' => asset('assets/img/rg/apercu-partage.jpg'),
            'logo' => asset('assets/img/rg/logo-rg-plomberie.webp'),
            'description' => 'Plomberie, chauffage, climatisation et VMC à Lyon et dans l’Est lyonnais. Dépannage, installation et entretien. Devis gratuit.',
            'foundingDate' => '2017',
            'priceRange' => '€€',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '4 B chemin de la Batterie',
                'postalCode' => '38280',
                'addressLocality' => 'Janneyrias',
                'addressCountry' => 'FR',
            ],
            'openingHoursSpecification' => [
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday'], 'opens' => '07:30', 'closes' => '19:30'],
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Friday', 'opens' => '07:30', 'closes' => '18:00'],
                ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '18:00'],
            ],
            'areaServed' => array_map(fn ($city) => ['@type' => 'City', 'name' => $city], [
                'Lyon', 'Villeurbanne', 'Vaulx-en-Velin', 'Bron', 'Décines-Charpieu', 'Meyzieu',
                'Chassieu', 'Genas', 'Saint-Priest', 'Jonage', 'Pusignan', 'Janneyrias',
                'Colombier-Saugnieu', 'Rillieux-la-Pape', 'Caluire-et-Cuire', 'Saint-Bonnet-de-Mure', 'Saint-Laurent-de-Mure',
            ]),
            'hasMap' => 'https://www.google.com/maps/search/?api=1&query=RG+Plomberie+Janneyrias',
            'sameAs' => ['https://g.page/r/CcS2Cbh39mnoEAE'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($businessSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body>
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-phone" viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z"/></symbol>
        <symbol id="i-sms" viewBox="0 0 24 24"><path d="M4 5h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H9l-4.5 3.5V17H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/></symbol>
        <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
        <symbol id="i-expand" viewBox="0 0 24 24"><path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/></symbol>
        <symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
        <symbol id="i-temp" viewBox="0 0 24 24"><path d="M10 14.5V5a2 2 0 0 1 4 0v9.5a4 4 0 1 1-4 0Z"/><path d="M12 9v7"/></symbol>
        <symbol id="i-drain" viewBox="0 0 24 24"><path d="M4 11h16v1.5a6 6 0 0 1-6 6h-4a6 6 0 0 1-6-6V11Z"/><path d="M12 18.5V21M9 7.5a3 3 0 0 1 6 0V11"/></symbol>
        <symbol id="i-valve" viewBox="0 0 24 24"><circle cx="12" cy="14" r="3"/><path d="M3 14h6M15 14h6M12 11V6M8 6h8"/></symbol>
        <symbol id="i-bolt" viewBox="0 0 24 24"><path d="M13 3 5 13.5h6L10 21l8-10.5h-6L13 3Z"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 5 6v5.5c0 4.3 3 7.6 7 9.5 4-1.9 7-5.2 7-9.5V6l-7-3Z"/></symbol>
        <symbol id="i-camera" viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></symbol>
        <symbol id="i-doc" viewBox="0 0 24 24"><path d="M14 3H7a1.5 1.5 0 0 0-1.5 1.5v15A1.5 1.5 0 0 0 7 21h10a1.5 1.5 0 0 0 1.5-1.5V7.5L14 3Z"/><path d="M14 3v4.5h4.5M9 12.5h6M9 16h4"/></symbol>
        <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
        <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z"/><circle cx="12" cy="10" r="2.3"/></symbol>
        <symbol id="i-drop" viewBox="0 0 24 24"><path d="M12 3c-3.6 4.6-6 8-6 11.2a6 6 0 0 0 12 0C18 11 15.6 7.6 12 3Z"/></symbol>
        <symbol id="i-radiator" viewBox="0 0 24 24"><rect x="3.5" y="6" width="17" height="12" rx="1.5"/><path d="M8 6v12M12 6v12M16 6v12M6 18v2.5M18 18v2.5"/></symbol>
        <symbol id="i-snow" viewBox="0 0 24 24"><path d="M12 3v18M4.2 7.5l15.6 9M4.2 16.5l15.6-9"/></symbol>
        <symbol id="i-air" viewBox="0 0 24 24"><path d="M3 8.5h10.5a2.5 2.5 0 1 0-2.5-2.5M3 12.5h15a3 3 0 1 1-3 3M3 16.5h6"/></symbol>
        <symbol id="i-tool" viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.1L3.5 17.2a1.8 1.8 0 0 0 2.5 2.5l5.8-5.8a4 4 0 0 0 5.1-5.4l-2.4 2.4-2.2-.6-.6-2.2 2.4-2.4Z"/></symbol>
    </svg>

    <a class="skip" href="#contenu">Aller au contenu</a>

    <header class="top" data-top>
        <div class="top__strip">
            <div class="wrap top__strip-in">
                <div class="top__status" data-open-status data-nosnippet><span class="top__dot" aria-hidden="true"></span><span data-open-text>Du lundi au samedi, dès 7 h 30</span></div>
                <p class="top__zone">Plombier chauffagiste RGE QualiPAC · Janneyrias · Lyon et Est lyonnais</p>
                <a class="top__score" href="{{ route('avis') }}"><span aria-hidden="true">★</span> 4,9/5<span class="top__score-more"> · plus de 60 avis Google</span></a>
                <p class="top__free">Devis gratuit</p>
            </div>
        </div>
        <div class="wrap top__in">
            <a class="logo" href="{{ route('home') }}" aria-label="RG Plomberie, accueil">
                <img src="{{ asset('assets/img/rg/logo-rg-plomberie-clair.webp') }}" width="480" height="222" alt="">
            </a>

            <nav class="nav" aria-label="Navigation principale">
                <span class="nav__glide" aria-hidden="true" data-glide></span>
                <ul class="nav__list" data-glide-list>
                    <li><a class="nav__link" href="{{ route('home') }}" data-nav-key="home"><span class="nav__roll"><span>Accueil</span></span></a></li>
                    <li class="nav__mega" data-mega>
                        <a class="nav__link" href="{{ route('prestations') }}" data-nav-key="prestations"><span class="nav__roll"><span>Prestations</span></span></a>
                        <button class="nav__more" type="button" aria-expanded="false" aria-controls="mega" data-mega-toggle><span class="sr-only">Afficher les prestations</span><svg class="ic" aria-hidden="true"><use href="#i-chevron"></use></svg></button>
                        <div class="mega" id="mega">
                            <div class="wrap mega__head">
                                <p class="mega__label">Nos prestations</p>
                                <a class="mega__all" href="{{ route('prestations') }}">Toutes les prestations <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
                            </div>
                            <div class="wrap mega__in">
                                <ul class="mega__list">
                                    <li><a class="mega__card" href="{{ route('prestations.plomberie') }}">
                                        <span class="mega__media"><img data-src="{{ asset('assets/img/rg/prestations/menu-plomberie.webp') }}" width="480" height="300" alt=""><em class="mega__tag is-real">Chantier</em></span>
                                        <strong class="mega__name"><svg class="mega__ic" aria-hidden="true"><use href="#i-drop"></use></svg>Plomberie</strong>
                                        <span class="mega__txt">Fuites, sanitaires, robinetterie, chauffe-eau, évacuations.</span>
                                        <span class="mega__go">Découvrir <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></span>
                                    </a></li>
                                    <li><a class="mega__card" href="{{ route('prestations.chauffage') }}">
                                        <span class="mega__media"><img data-src="{{ asset('assets/img/rg/prestations/menu-chauffage.webp') }}" width="480" height="300" alt=""><em class="mega__tag ">Illustration</em></span>
                                        <strong class="mega__name"><svg class="mega__ic" aria-hidden="true"><use href="#i-radiator"></use></svg>Chauffage</strong>
                                        <span class="mega__txt">Chaudière, radiateurs, thermostat : entretien, panne, remplacement.</span>
                                        <span class="mega__go">Découvrir <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></span>
                                    </a></li>
                                    <li><a class="mega__card" href="{{ route('prestations.climatisation') }}">
                                        <span class="mega__media"><img data-src="{{ asset('assets/img/rg/prestations/menu-climatisation.webp') }}" width="480" height="300" alt=""><em class="mega__tag ">Illustration</em></span>
                                        <strong class="mega__name"><svg class="mega__ic" aria-hidden="true"><use href="#i-snow"></use></svg>Climatisation</strong>
                                        <span class="mega__txt">Clim et pompe à chaleur : pose, mise en service, entretien, dépannage.</span>
                                        <span class="mega__go">Découvrir <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></span>
                                    </a></li>
                                    <li><a class="mega__card" href="{{ route('prestations.vmc') }}">
                                        <span class="mega__media"><img data-src="{{ asset('assets/img/rg/prestations/menu-vmc.webp') }}" width="480" height="300" alt=""><em class="mega__tag ">Illustration</em></span>
                                        <strong class="mega__name"><svg class="mega__ic" aria-hidden="true"><use href="#i-air"></use></svg>VMC</strong>
                                        <span class="mega__txt">Installation, entretien et remplacement pour un air sain.</span>
                                        <span class="mega__go">Découvrir <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></span>
                                    </a></li>
                                </ul>
                                <div class="mega__urgent">
                                    <span class="mega__kicker">Urgence</span>
                                    <strong>Fuite, panne d’eau chaude ou de chauffage&nbsp;?</strong>
                                    <a class="mega__phone" href="tel:+33627997646"><svg class="ic ic--fill" aria-hidden="true"><use href="#i-phone"></use></svg>06 27 99 76 46</a>
                                    <a class="mega__go" href="{{ route('depannage') }}">Le dépannage <svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a class="nav__link" href="{{ route('realisations') }}" data-nav-key="realisations"><span class="nav__roll"><span>Réalisations</span></span></a></li>
                    <li><a class="nav__link" href="{{ route('depannage') }}" data-nav-key="depannage"><span class="nav__roll"><span>Dépannage</span></span></a></li>
                    <li><a class="nav__link" href="{{ route('entreprise') }}" data-nav-key="entreprise"><span class="nav__roll"><span>L’entreprise</span></span></a></li>
                    <li><a class="nav__link" href="{{ route('avis') }}" data-nav-key="avis"><span class="nav__roll"><span>Avis</span></span></a></li>
                    <li><a class="nav__link" href="{{ route('contact') }}" data-nav-key="contact"><span class="nav__roll"><span>Contact</span></span></a></li>
                </ul>
            </nav>

            <a class="top__phone" href="tel:+33627997646"><span class="top__ring" aria-hidden="true"><svg class="ic ic--fill"><use href="#i-phone"></use></svg></span><span class="top__phone-text"><small>Appeler</small><strong>06 27 99 76 46</strong></span></a>
            <a class="btn btn--red top__cta" href="{{ route('contact') }}#demande">Demander un devis</a>
            <a class="top__call" href="tel:+33627997646"><svg class="ic ic--fill" aria-hidden="true"><use href="#i-phone"></use></svg><span class="sr-only">Appeler RG Plomberie</span></a>
            <button class="burger" type="button" aria-controls="menu" aria-expanded="false" data-burger><span class="sr-only">Ouvrir le menu</span><span class="burger__label" aria-hidden="true">Menu</span><span class="burger__icon" aria-hidden="true"><i></i><i></i></span></button>
        </div>
        <span class="top__progress" aria-hidden="true"></span>

        <div class="drawer" id="menu" data-menu>
            <div class="wrap drawer__in">
                <nav class="drawer__nav" aria-label="Navigation principale">
                    <ol class="drawer__list">
                    <li><a class="drawer__link" href="{{ route('home') }}" data-nav-key="home"><span class="drawer__n">01</span><span class="drawer__t"><span>Accueil</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    <li><a class="drawer__link" href="{{ route('prestations') }}" data-nav-key="prestations"><span class="drawer__n">02</span><span class="drawer__t"><span>Prestations</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
                        <ul class="drawer__sub">
                            <li><a href="{{ route('prestations.plomberie') }}">Plomberie</a></li>
                            <li><a href="{{ route('prestations.chauffage') }}">Chauffage</a></li>
                            <li><a href="{{ route('prestations.climatisation') }}">Climatisation</a></li>
                            <li><a href="{{ route('prestations.vmc') }}">VMC</a></li>
                        </ul></li>
                    <li><a class="drawer__link" href="{{ route('realisations') }}" data-nav-key="realisations"><span class="drawer__n">03</span><span class="drawer__t"><span>Réalisations</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    <li><a class="drawer__link" href="{{ route('depannage') }}" data-nav-key="depannage"><span class="drawer__n">04</span><span class="drawer__t"><span>Dépannage</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    <li><a class="drawer__link" href="{{ route('entreprise') }}" data-nav-key="entreprise"><span class="drawer__n">05</span><span class="drawer__t"><span>L’entreprise</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    <li><a class="drawer__link" href="{{ route('avis') }}" data-nav-key="avis"><span class="drawer__n">06</span><span class="drawer__t"><span>Avis</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    <li><a class="drawer__link" href="{{ route('contact') }}" data-nav-key="contact"><span class="drawer__n">07</span><span class="drawer__t"><span>Contact</span></span><svg class="ic" aria-hidden="true"><use href="#i-arrow"></use></svg></a></li>
                    </ol>
                </nav>
                <div class="drawer__foot">
                    <a class="btn btn--red btn--big" href="tel:+33627997646"><svg class="ic ic--fill" aria-hidden="true"><use href="#i-phone"></use></svg>Appeler le 06 27 99 76 46</a>
                    <a class="btn btn--line btn--big" href="{{ route('contact') }}#demande"><svg class="ic ic--fill" aria-hidden="true"><use href="#i-sms"></use></svg>Demande par SMS</a>
                    <p class="drawer__hours">Lun. – jeu. 7 h 30 – 19 h 30 · ven. 7 h 30 – 18 h · sam. 8 h – 18 h</p>
                </div>
            </div>
        </div>
    </header>

    <main id="contenu">
        @yield('content')
    </main>

    <footer class="foot">
        <div class="wrap foot__top">
            <div class="foot__brand">
                <a class="foot__logo" href="{{ route('home') }}" aria-label="RG Plomberie, accueil"><img src="{{ asset('assets/img/rg/logo-rg-plomberie-detoure.webp') }}" width="480" height="222" alt="" loading="lazy"></a>
                <p>Plombier chauffagiste à Lyon et dans l’Est lyonnais depuis 2017.</p>
                <a class="foot__rge" href="{{ route('prestations.climatisation') }}" data-offre-open><img src="{{ asset('assets/img/rg/offre/rge-qualipac.webp') }}" width="600" height="361" alt="RGE QualiPAC" loading="lazy"><span>Entreprise RGE QualiPAC<br>Pompes à chaleur</span></a>
            </div>
            <dl class="foot__info">
                <div><dt>Téléphone</dt><dd><a class="foot__phone" href="tel:+33627997646">06 27 99 76 46</a><span>Devis gratuit</span></dd></div>
                <div><dt>Adresse</dt><dd>4 B chemin de la Batterie<br>38280 Janneyrias</dd></div>
                <div><dt>Horaires</dt><dd class="foot__hours"><span>Lun. – jeu. 7 h 30 – 19 h 30</span><span>Vendredi 7 h 30 – 18 h</span><span>Samedi 8 h – 18 h</span></dd></div>
            </dl>
        </div>
        <nav class="wrap foot__nav" aria-label="Pied de page">
            <ul>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('prestations') }}">Prestations</a></li>
                <li><a href="{{ route('realisations') }}">Réalisations</a></li>
                <li><a href="{{ route('depannage') }}">Dépannage</a></li>
                <li><a href="{{ route('entreprise') }}">L’entreprise</a></li>
                <li><a href="{{ route('avis') }}">Avis</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('mentions') }}">Mentions légales</a></li>
            </ul>
        </nav>
        <div class="wrap foot__bottom">
            <p>© {{ date('Y') }} RG PLOMBERIE · SASU au capital de 5 000 € · SIREN 833 160 617</p>
            <p>Site réalisé par Rizlene Berrag</p>
        </div>
    </footer>

    <div class="callbar"><a href="tel:+33627997646">Appeler</a><a href="{{ route('contact') }}#demande">Demande par SMS</a></div>

    <script src="{{ asset('assets/js/rg-site.js') }}?v=20261209a" defer></script>
</body>
</html>
