# Design Cart Xmas

Świąteczna kartka origami z animacją, śniegiem i parallaksą — wersja WordPress wtyczki **Design Cart Xmas** (odpowiednik modułu OpenCart `dc_xmas`).

Autor: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html  
Firma: Design Cart — https://www.designcart.pl/

## Instalacja

1. Skopiuj folder `design-cart-xmas` do `wp-content/plugins/`.
2. Aktywuj wtyczkę: **Wtyczki → Design Cart Xmas**.
3. Menu **Design Cart Xmas** po lewej stronie:
   - **Kokpit** — kafle: Ustawienia ogólne, Treści, Wygląd, Podgląd + szybki przełącznik statusu
   - **Ustawienia** — zakładki Ogólne / Treści / Wygląd

## Funkcje

- włącznik modułu,
- zakres: wszystkie strony lub tylko strona startowa,
- częstotliwość: tylko raz (domyślnie) lub zawsze,
- opóźnienie otwarcia (ms),
- treści per język: nadtytuł, tytuł, treść życzeń, tekst CTA,
- CTA: zamknij popup lub URL (osobny URL per język),
- typografia tytułu, treści i CTA,
- języki: Polylang / WPML / język witryny.

## Struktura

```
design-cart-xmas.php
includes/
  class-config.php
  class-languages.php
  class-settings.php
  class-renderer.php
  class-plugin.php
  admin/
    class-admin.php
    class-admin-helpers.php
    class-admin-dashboard.php
    class-admin-settings.php
  frontend/
    class-frontend.php
assets/
  admin/   (DC Interface + font-awesome + admin.js/css)
  frontend/ (front.css + front.js — scenografia origami)
```
