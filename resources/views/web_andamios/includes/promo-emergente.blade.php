@php
use App\PromocionesModel;

$previewPromoParam = request()->query('preview_promo');
$previewPromoId = is_numeric($previewPromoParam) ? (int) $previewPromoParam : 0;

if ($previewPromoId > 1) {
    $promo = PromocionesModel::where('id_promo', $previewPromoId)
        ->where('status', 1)
        ->first();
}

if (empty($promo)) {
    // Buscar UNA promoción que sea destacada (1) Y activa (1), en orden aleatorio
    $promo = PromocionesModel::where('destacado_modal', 1)
        ->where('status', 1)
        ->inRandomOrder()
        ->first();
}
@endphp

@if($promo)
@php
    $promoUrl = url('promociones/' . $promo->url_promo);
    $promoImgUrl = !empty($promo->img_banner) ? url('web/prom/' . $promo->img_banner) : '';
    $promoTitulo = trim(preg_replace('/[\x{2B50}\x{1F31F}\s]+/u', ' ', (string) $promo->nombre_promo));
    if ($promoTitulo === '') {
        $promoTitulo = 'Promoción especial';
    }

    $rawDesc = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $promo->descripcion, ENT_QUOTES, 'UTF-8'))));
    $tituloNorm = mb_strtolower($promoTitulo, 'UTF-8');
    $descNorm = mb_strtolower($rawDesc, 'UTF-8');

    if ($rawDesc === '' || $descNorm === $tituloNorm || mb_strlen($rawDesc, 'UTF-8') < 18) {
        $promoDesc = 'Aprovecha esta promoción por tiempo limitado en equipos galvanizados Andamios Ligeros.';
    } elseif (mb_strlen($rawDesc, 'UTF-8') > 115) {
        $corte = mb_substr($rawDesc, 0, 115, 'UTF-8');
        $ultimoEspacio = mb_strrpos($corte, ' ', 0, 'UTF-8');
        $promoDesc = ($ultimoEspacio !== false ? mb_substr($corte, 0, $ultimoEspacio, 'UTF-8') : $corte) . '...';
    } else {
        $promoDesc = $rawDesc;
    }

    $textoDetect = mb_strtolower($promoTitulo . ' ' . $promo->url_promo, 'UTF-8');
    $esEnvioGratis = (strpos($textoDetect, 'envio') !== false || strpos($textoDetect, 'envío') !== false)
        && strpos($textoDetect, 'gratis') !== false;
    $badgeTexto = $esEnvioGratis ? 'Envío gratis' : 'Promoción vigente';

    $precioFinal = (float) ($promo->costo_item ?? 0);
    $precioAntes = (float) ($promo->costo_desc ?? 0);
    $costoEnvio = (float) ($promo->envio ?? 0);
@endphp

<style>
    .promo-popup-overlay {
        --al-navy: #0b2e6b;
        --al-blue: #0648d6;
        --al-yellow: #ffbb01;
        --al-steel: #eef2f6;
        --al-steel-border: #cbd5e1;
        --al-dark: #111827;
        --al-muted: #475569;
        position: fixed;
        inset: 0;
        background: rgba(8, 19, 41, 0.74);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 99999;
        box-sizing: border-box;
    }

    .promo-popup-overlay *,
    .promo-popup-overlay *::before,
    .promo-popup-overlay *::after {
        box-sizing: border-box;
    }

    .promo-popup-overlay.is-visible {
        display: flex;
    }

    .promo-popup {
        position: relative;
        width: min(93vw, 850px);
        min-height: 460px;
        max-height: 92vh;
        background: #ffffff;
        border-radius: 14px;
        border: 2px solid var(--al-navy);
        box-shadow: 0 28px 70px rgba(4, 12, 28, 0.55);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: promoPopupIn 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        font-family: "Poppins", "Montserrat", sans-serif;
    }

    /* Cinta de seguridad diagonal característica de Andamios Ligeros */
    .promo-popup-stripe {
        width: 100%;
        height: 7px;
        flex-shrink: 0;
        background: repeating-linear-gradient(
            -45deg,
            #ffbb01 0px,
            #ffbb01 12px,
            #0b2e6b 12px,
            #0b2e6b 24px
        );
    }

    .promo-popup-grid {
        position: relative;
        display: flex;
        flex-direction: row;
        flex: 1;
        min-height: 0;
        overflow: hidden;
    }

    #promo-popup .promo-popup-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 8px;
        border: 2px solid var(--al-navy);
        background: #ffffff;
        color: var(--al-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 25;
        box-shadow: 0 3px 10px rgba(11, 46, 107, 0.14);
        transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }

    #promo-popup .promo-popup-close:hover {
        background: var(--al-navy);
        color: var(--al-yellow);
        transform: scale(1.06);
    }

    .promo-popup-close svg {
        width: 17px;
        height: 17px;
        display: block;
    }

    /* Columna izquierda (56%): Máximo protagonismo para la imagen sobre textura de marca */
    .promo-popup-media {
        flex: 0 0 56%;
        position: relative;
        background-color: var(--al-blue);
        background-image:
            url("{{ url('web/img/default_pattern.png') }}"),
            linear-gradient(155deg, #0648d6 0%, #0b2e6b 75%, #071e46 100%);
        background-repeat: repeat, no-repeat;
        background-size: auto, cover;
        padding: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 3px solid var(--al-yellow);
        overflow: hidden;
    }

    .promo-popup-img-link {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .promo-popup-img {
        display: block;
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: min(76vh, 520px);
        object-fit: contain;
        border-radius: 10px;
        border: 2px solid rgba(255, 255, 255, 0.92);
        background: #ffffff;
        box-shadow: 0 16px 38px rgba(4, 12, 28, 0.45);
        transition: transform 0.22s ease;
    }

    .promo-popup-img-link:hover .promo-popup-img {
        transform: scale(1.015);
    }

    /* Columna derecha (44%): Cabecera compacta de marca + oferta + CTA */
    .promo-popup-body {
        position: relative;
        flex: 1 1 44%;
        padding: 20px 22px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        overflow: hidden;
    }

    .promo-popup-body > *:not(.promo-popup-xmas-flake) {
        position: relative;
        z-index: 1;
    }

    .promo-popup-xmas-flake {
        position: absolute;
        color: #3b82f6;
        pointer-events: none;
        z-index: 0;
    }

    .promo-popup-xmas-flake--tr {
        top: 30px;
        right: -12px;
        width: 80px;
        height: 80px;
        opacity: 0.16;
        transform: rotate(14deg);
    }

    .promo-popup-xmas-flake--mr {
        top: 112px;
        right: 16px;
        width: 28px;
        height: 28px;
        color: #60a5fa;
        opacity: 0.28;
        transform: rotate(-18deg);
    }

    .promo-popup-xmas-flake--bl {
        bottom: -14px;
        left: -12px;
        width: 74px;
        height: 74px;
        opacity: 0.15;
        transform: rotate(-10deg);
    }

    .promo-popup-xmas-flake--br {
        bottom: 6px;
        right: 14px;
        width: 34px;
        height: 34px;
        color: #60a5fa;
        opacity: 0.26;
        transform: rotate(22deg);
    }

    .promo-popup-brandrow {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-right: 42px;
        margin-bottom: 10px;
    }

    .promo-popup-logo {
        height: 24px;
        width: auto;
        display: block;
    }

    .promo-popup-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border-radius: 6px;
        background: var(--al-yellow);
        color: var(--al-navy);
        font-family: "Montserrat", sans-serif;
        font-size: 10.5px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 0.45px;
        text-transform: uppercase;
        box-shadow: 0 2px 6px rgba(11, 46, 107, 0.14);
    }

    #promo-popup .promo-popup-title {
        font-family: "Montserrat", sans-serif;
        font-size: clamp(17px, 1.75vw, 20px);
        font-weight: 900;
        line-height: 1.2;
        text-transform: uppercase;
        color: var(--al-navy);
        margin: 0 0 9px 0;
        padding-bottom: 8px;
        border-bottom: 3px solid var(--al-yellow);
        text-align: left;
    }

    #promo-popup .promo-popup-desc {
        font-family: "Poppins", sans-serif;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.48;
        color: var(--al-muted);
        margin: 0;
        text-align: left;
    }

    .promo-popup-offer {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .promo-popup-price-card {
        background: var(--al-steel);
        border: 1px solid var(--al-steel-border);
        border-left: 5px solid var(--al-blue);
        border-radius: 10px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .promo-popup-price-label {
        display: block;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 2px;
    }

    .promo-popup-price-row {
        display: flex;
        align-items: baseline;
        gap: 7px;
        flex-wrap: wrap;
    }

    .promo-popup-price-old {
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        text-decoration: line-through;
    }

    .promo-popup-price-main {
        font-family: "Montserrat", sans-serif;
        font-size: 21px;
        font-weight: 900;
        color: var(--al-navy);
        line-height: 1.1;
    }

    .promo-popup-price-currency {
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
    }

    .promo-popup-chip {
        background: var(--al-navy);
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .promo-popup-chip--gratis {
        background: #15803d;
    }

    .promo-popup-highlight-card {
        background: var(--al-steel);
        border: 1px solid var(--al-steel-border);
        border-left: 5px solid var(--al-yellow);
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--al-navy);
        line-height: 1.38;
    }

    .promo-popup-perks {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .promo-popup-perks li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.28;
    }

    .promo-popup-perks img {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        display: block;
    }

    .promo-popup-actions {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 7px;
    }

    #promo-popup .promo-popup-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 18px;
        border-radius: 10px;
        background: var(--al-yellow);
        color: var(--al-navy) !important;
        border: 2px solid var(--al-navy);
        font-family: "Montserrat", sans-serif;
        font-size: 14.5px;
        font-weight: 900;
        line-height: 1.2;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: none !important;
        box-shadow: 0 4px 0 var(--al-navy);
        transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    #promo-popup .promo-popup-cta:hover {
        background: #ffc826;
        transform: translateY(-2px);
        box-shadow: 0 6px 0 var(--al-navy);
        color: var(--al-navy) !important;
        text-decoration: none !important;
    }

    #promo-popup .promo-popup-cta:active {
        transform: translateY(1px);
        box-shadow: 0 2px 0 var(--al-navy);
    }

    .promo-popup-cta svg {
        width: 17px;
        height: 17px;
        transition: transform 0.18s ease;
    }

    #promo-popup .promo-popup-cta:hover svg {
        transform: translateX(3px);
    }

    .promo-popup-dismiss {
        background: none;
        border: none;
        padding: 3px 8px;
        font-family: "Poppins", sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.15s ease;
    }

    .promo-popup-dismiss:hover {
        color: var(--al-navy);
    }

    @keyframes promoPopupIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(0.96);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Móviles verticales y pantallas estrechas */
    @media (max-width: 719px) {
        .promo-popup-overlay {
            padding: 10px;
        }

        .promo-popup {
            width: min(95vw, 440px);
            min-height: 0;
            max-height: 94vh;
            overflow-y: auto;
        }

        .promo-popup-grid {
            flex-direction: column;
            overflow: visible;
        }

        #promo-popup .promo-popup-close {
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
        }

        .promo-popup-media {
            flex: none;
            padding: 12px 44px 12px 12px;
            border-right: none;
            border-bottom: 3px solid var(--al-yellow);
        }

        .promo-popup-img {
            max-height: 44vh;
        }

        .promo-popup-body {
            flex: none;
            padding: 14px 16px 16px;
            gap: 11px;
            overflow-y: visible;
        }

        .promo-popup-brandrow {
            padding-right: 0;
            margin-bottom: 6px;
        }

        .promo-popup-logo {
            height: 20px;
        }

        .promo-popup-badge {
            font-size: 10px;
        }

        #promo-popup .promo-popup-title {
            font-size: 16px;
            margin-bottom: 6px;
            padding-bottom: 6px;
        }

        #promo-popup .promo-popup-desc {
            font-size: 12.5px;
            line-height: 1.42;
        }

        .promo-popup-price-main {
            font-size: 19px;
        }

        #promo-popup .promo-popup-cta {
            padding: 11px 16px;
            font-size: 13.5px;
        }
    }

    /* Móviles horizontales (landscape con poca altura) */
    @media (max-height: 540px) and (min-width: 560px) {
        .promo-popup {
            width: min(94vw, 760px);
            min-height: 0;
            max-height: 92vh;
        }

        .promo-popup-grid {
            flex-direction: row;
        }

        .promo-popup-media {
            flex: 0 0 50%;
            padding: 10px;
            border-right: 3px solid var(--al-yellow);
            border-bottom: none;
        }

        .promo-popup-img {
            max-height: 76vh;
        }

        .promo-popup-body {
            flex: 1 1 50%;
            padding: 12px 15px;
            gap: 8px;
            overflow-y: auto;
        }

        .promo-popup-brandrow {
            margin-bottom: 4px;
        }

        .promo-popup-logo {
            height: 18px;
        }

        #promo-popup .promo-popup-title {
            font-size: 15px;
            margin-bottom: 5px;
            padding-bottom: 5px;
        }

        #promo-popup .promo-popup-desc {
            font-size: 11.5px;
        }

        #promo-popup .promo-popup-cta {
            padding: 9px 14px;
            font-size: 13px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .promo-popup {
            animation: none;
        }
    }
</style>

{{-- Popup Promoción --}}
<div id="promo-popup" class="promo-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="promo-popup-title" inert>
    <div class="promo-popup">
        <div class="promo-popup-stripe" aria-hidden="true"></div>

        <div class="promo-popup-grid">
            <button type="button" class="promo-popup-close" aria-label="Cerrar promoción">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            @if($promoImgUrl !== '')
            <div class="promo-popup-media">
                <a href="{{ $promoUrl }}" class="promo-popup-img-link" aria-label="{{ $promoTitulo }}">
                    <img src="{{ $promoImgUrl }}" alt="{{ $promoTitulo }}" class="promo-popup-img">
                </a>
            </div>
            @endif

            <div class="promo-popup-body">
                <svg class="promo-popup-xmas-flake promo-popup-xmas-flake--tr" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M32 6v52M6 32h52M13.6 13.6l36.8 36.8M50.4 13.6L13.6 50.4"/>
                    <path d="M26 12l6 6 6-6M26 52l6-6 6 6M12 26l6 6-6 6M52 26l-6 6 6 6"/>
                </svg>
                <svg class="promo-popup-xmas-flake promo-popup-xmas-flake--mr" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true">
                    <path d="M32 6v52M6 32h52M13.6 13.6l36.8 36.8M50.4 13.6L13.6 50.4"/>
                    <path d="M26 12l6 6 6-6M26 52l6-6 6 6M12 26l6 6-6 6M52 26l-6 6 6 6"/>
                </svg>
                <svg class="promo-popup-xmas-flake promo-popup-xmas-flake--bl" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M32 6v52M6 32h52M13.6 13.6l36.8 36.8M50.4 13.6L13.6 50.4"/>
                    <path d="M26 12l6 6 6-6M26 52l6-6 6 6M12 26l6 6-6 6M52 26l-6 6 6 6"/>
                </svg>
                <svg class="promo-popup-xmas-flake promo-popup-xmas-flake--br" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true">
                    <path d="M32 6v52M6 32h52M13.6 13.6l36.8 36.8M50.4 13.6L13.6 50.4"/>
                    <path d="M26 12l6 6 6-6M26 52l6-6 6 6M12 26l6 6-6 6M52 26l-6 6 6 6"/>
                </svg>
                <div>
                    <div class="promo-popup-brandrow">
                        <img src="{{ url('web/img/logo-andamios-merida.webp') }}" alt="Andamios Ligeros" class="promo-popup-logo">
                        <span class="promo-popup-badge">&#10052; {{ $badgeTexto }}</span>
                    </div>
                    <h2 id="promo-popup-title" class="promo-popup-title">{{ $promoTitulo }}</h2>
                    <p class="promo-popup-desc">{{ $promoDesc }}</p>
                </div>

                <div class="promo-popup-offer">
                    @if($precioFinal > 0)
                        <div class="promo-popup-price-card">
                            <div>
                                <span class="promo-popup-price-label">Precio promocional</span>
                                <div class="promo-popup-price-row">
                                    @if($precioAntes > $precioFinal)
                                        <span class="promo-popup-price-old">${{ number_format($precioAntes, 0, '.', ',') }}</span>
                                    @endif
                                    <span class="promo-popup-price-main">${{ number_format($precioFinal, 0, '.', ',') }}</span>
                                    <span class="promo-popup-price-currency">MXN</span>
                                </div>
                            </div>
                            @if($costoEnvio == 0)
                                <span class="promo-popup-chip promo-popup-chip--gratis">Envío gratis</span>
                            @else
                                <span class="promo-popup-chip">+ IVA</span>
                            @endif
                        </div>
                    @else
                        <div class="promo-popup-highlight-card">
                            Beneficio disponible por tiempo limitado. Solicítalo directamente en nuestra página de promoción.
                        </div>
                    @endif

                    <ul class="promo-popup-perks">
                        <li>
                            <img src="{{ url('web/img/iconos/icono-galvanizado.svg') }}" alt="" aria-hidden="true">
                            <span>Acero totalmente galvanizado de alta resistencia</span>
                        </li>
                        <li>
                            <img src="{{ url('web/img/iconos/icono-seguridad.svg') }}" alt="" aria-hidden="true">
                            <span>Compra segura con tarjeta y envíos a todo México</span>
                        </li>
                    </ul>
                </div>

                <div class="promo-popup-actions">
                    <a href="{{ $promoUrl }}" class="promo-popup-cta">
                        <span>Ver promoción</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <button type="button" class="promo-popup-dismiss">No, gracias. Seguir viendo el sitio</button>
                </div>
            </div>
        </div>

        <div class="promo-popup-stripe" aria-hidden="true"></div>
    </div>
</div>

<script>
    (function() {
        const POPUP_DELAY_MS = 3200;
        const POPUP_STORAGE_KEY = 'promo_popup_shown_session_v1';

        function initPromoPopup() {
            const overlay = document.getElementById('promo-popup');
            if (!overlay) return;

            const isPreview = /(?:\?|&)preview_promo=\d+/.test(window.location.search);

            if (!isPreview && sessionStorage.getItem(POPUP_STORAGE_KEY) === '1') {
                return;
            }

            let prevOverflow = '';

            const open = () => {
                prevOverflow = document.body.style.overflow || '';
                overlay.classList.add('is-visible');
                overlay.removeAttribute('inert');
                if (window.getComputedStyle(overlay).display !== 'none') {
                    document.body.style.overflow = 'hidden';
                }
                if (!isPreview) {
                    sessionStorage.setItem(POPUP_STORAGE_KEY, '1');
                }
            };

            const close = () => {
                if (!overlay.classList.contains('is-visible')) return;
                overlay.classList.remove('is-visible');
                overlay.setAttribute('inert', '');
                document.body.style.overflow = prevOverflow;
                if (!isPreview) {
                    sessionStorage.setItem(POPUP_STORAGE_KEY, '1');
                }
            };

            setTimeout(open, isPreview ? 150 : POPUP_DELAY_MS);

            const closeBtn = overlay.querySelector('.promo-popup-close');
            const dismissBtn = overlay.querySelector('.promo-popup-dismiss');

            if (closeBtn) closeBtn.addEventListener('click', close);
            if (dismissBtn) dismissBtn.addEventListener('click', close);

            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) close();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') close();
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPromoPopup);
        } else {
            initPromoPopup();
        }
    })();
</script>
@endif
