/**
 * Pré-visualização ao vivo das opções "Aparência FFLCH" no Personalizador.
 * Espelha a lógica de inc/palettes.php.
 */
(function (api, palettes) {
    'use strict';

    function hexToRgb(hex) {
        hex = String(hex || '').replace('#', '');
        if (hex.length === 3) {
            hex = hex.replace(/(.)/g, '$1$1');
        }
        if (!/^[0-9a-f]{6}$/i.test(hex)) {
            return [39, 62, 116];
        }
        return [0, 2, 4].map(function (i) { return parseInt(hex.substr(i, 2), 16); });
    }

    function shade(hex, amount) {
        var target = amount < 0 ? 0 : 255;
        amount = Math.abs(amount);
        return '#' + hexToRgb(hex).map(function (c) {
            return ('0' + Math.round(c + (target - c) * amount).toString(16)).slice(-2);
        }).join('');
    }

    function resolve() {
        var slug = api('fflch_palette').get();
        if (slug === 'custom') {
            var primary = api('fflch_custom_primary').get() || '#273e74';
            var accent = api('fflch_custom_accent').get() || '#de9c16';
            return {
                primary: primary,
                primary_dark: shade(primary, -0.32),
                primary_light: shade(primary, 0.18),
                accent: accent,
                accent_hover: shade(accent, -0.2)
            };
        }
        return palettes[slug] || palettes['default'];
    }

    function apply() {
        var c = resolve();
        var root = document.documentElement.style;
        root.setProperty('--fflch-primary', c.primary);
        root.setProperty('--fflch-primary-dark', c.primary_dark);
        root.setProperty('--fflch-primary-light', c.primary_light);
        root.setProperty('--fflch-primary-subtle', shade(c.primary, 0.92));
        root.setProperty('--fflch-primary-rgb', hexToRgb(c.primary).join(', '));
        root.setProperty('--fflch-accent', c.accent);
        root.setProperty('--fflch-accent-hover', c.accent_hover);

        var body = document.body;
        body.className = body.className.replace(/\bfflch-palette-\S+/g, '').trim() +
            ' fflch-palette-' + api('fflch_palette').get();
    }

    ['fflch_palette', 'fflch_custom_primary', 'fflch_custom_accent'].forEach(function (id) {
        api(id, function (setting) { setting.bind(apply); });
    });

    api('fflch_layout', function (setting) {
        setting.bind(function (value) {
            document.body.classList.remove('fflch-layout-fluid', 'fflch-layout-boxed');
            document.body.classList.add('fflch-layout-' + value);
        });
    });

    api('fflch_logo_tint', function (setting) {
        setting.bind(function (value) {
            document.body.classList.toggle('fflch-logo-tinted', !!value);
        });
    });
})(wp.customize, window.fflchPalettes || {});
