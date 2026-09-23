# amedio.cz

Statická prezentace bez PHP a bez sestavování. Na hosting nahrajte `index.html`
a adresář `node_modules/bootstrap/dist/css/`, ze kterého stránka načítá styly.
Původní `index.php` na hostingu odstraňte, aby se nenačítal místo HTML.
Písmo Raleway se načítá z Google Fonts; bez připojení se použije systémové bezpatkové písmo.

HTML obsahuje Content Security Policy a zásadu pro referrer. Ochranu proti
vložení do cizího rámce (`Content-Security-Policy: frame-ancestors 'self'`
a `X-Frame-Options: SAMEORIGIN`), `X-Content-Type-Options: nosniff` a HSTS
(`Strict-Transport-Security: max-age=63072000`, pouze na HTTPS) je potřeba
nastavit v HTTP hlavičkách hostingu; samotné HTML je nahradit neumí.

Původní PHP verze včetně Bootstrapu je uložená v úvodním Git commitu.
