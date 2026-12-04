<?php
// Icônes SVG du bouton de thème clair / sombre, écrites directement dans le HTML.

function icone_mode_clair(): string
{
    return '<svg class="icone-theme" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.35 10.35 L19.10 10.78 L19.10 13.22 L17.35 13.65 L16.95 14.61 L17.88 16.16 L16.16 17.88 L14.61 16.95 L13.65 17.35 L13.22 19.10 L10.78 19.10 L10.35 17.35 L9.39 16.95 L7.84 17.88 L6.12 16.16 L7.05 14.61 L6.65 13.65 L4.90 13.22 L4.90 10.78 L6.65 10.35 L7.05 9.39 L6.12 7.84 L7.84 6.12 L9.39 7.05 L10.35 6.65 L10.78 4.90 L13.22 4.90 L13.65 6.65 L14.61 7.05 L16.16 6.12 L17.88 7.84 L16.95 9.39 Z"/><circle cx="12" cy="12" r="2.4"/><line x1="19.67" y1="15.18" x2="21.79" y2="16.06"/><line x1="15.18" y1="19.67" x2="16.06" y2="21.79"/><line x1="8.82" y1="19.67" x2="7.94" y2="21.79"/><line x1="4.33" y1="15.18" x2="2.21" y2="16.06"/><line x1="4.33" y1="8.82" x2="2.21" y2="7.94"/><line x1="8.82" y1="4.33" x2="7.94" y2="2.21"/><line x1="15.18" y1="4.33" x2="16.06" y2="2.21"/><line x1="19.67" y1="8.82" x2="21.79" y2="7.94"/></svg>';
}

function icone_mode_sombre(): string
{
    return '<svg class="icone-theme" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.59 3.55 A6.6 6.6 0 1 0 20.45 11.41 A5.6 5.6 0 0 1 12.59 3.55 Z" fill="currentColor" stroke-width="1"/><path d="M9.4 14.6 L3.8 20.2" stroke-width="3.2"/><path d="M20.6 17.4 v2.6 M19.3 18.7 h2.6" stroke-width="1.4"/><path d="M5.6 3.4 v1.8 M4.7 4.3 h1.8" stroke-width="1.2"/></svg>';
}
