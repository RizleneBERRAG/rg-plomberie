{{-- Pop-up de l'offre pompe à chaleur, demandé par le client le 09/12/2026. Ouvert par rg-site.js à chaque chargement, sauf si le visiteur a choisi « Ne plus afficher ». --}}
<dialog class="offre-pop" data-offre-pop aria-labelledby="offre-pop-titre">
    <div class="offre-pop__box">
        <button class="offre-pop__close" type="button" data-offre-close aria-label="Fermer"><svg class="ic" aria-hidden="true"><use href="#i-close"></use></svg></button>
        <h2 class="sr-only" id="offre-pop-titre">Pompe à chaleur : profitez des aides</h2>
        <img class="offre-pop__img" src="{{ asset('assets/img/rg/offre/affiche-pac-aides-760.webp') }}" srcset="{{ asset('assets/img/rg/offre/affiche-pac-aides-760.webp') }} 760w, {{ asset('assets/img/rg/offre/affiche-pac-aides.webp') }} 1204w" sizes="(max-width: 560px) 92vw, 520px" width="760" height="824" alt="Affiche RG Plomberie : pompe à chaleur à seulement 1 €* grâce aux aides de l’État, entreprise RGE QualiPAC. Pour les particuliers (maisons individuelles), le collectif (remplacement des chaudières gaz d’immeubles) et le tertiaire (bureaux, commerces et entrepôts de plus de 1 000 m²). Dossier complet pris en charge du début à la fin. Téléphone 06 27 99 76 46." loading="lazy">
        <div class="offre-pop__actions">
            <a class="btn btn--red" href="tel:+33627997646"><svg class="ic ic--fill" aria-hidden="true"><use href="#i-phone"></use></svg>06 27 99 76 46</a>
            <a class="btn btn--ink" href="{{ route('contact') }}#demande">Demander une étude</a>
        </div>
        <button class="offre-pop__never" type="button" data-offre-never>Ne plus afficher cette offre</button>
        <p class="offre-pop__note">* Offre soumise à conditions, selon l’éligibilité de votre projet aux aides (primes CEE, MaPrimeRénov’). Le montant qui reste à votre charge figure sur votre devis, avant toute signature.</p>
    </div>
</dialog>
