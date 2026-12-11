# Prechod na novú verziu

Poznámky k prechodu sa vedú po anglicky v [UPGRADE-5.0.md](https://github.com/tomaj/prepositioner/blob/master/UPGRADE-5.0.md) a nižšie sú zobrazené v pôvodnom znení. Najdôležitejšie zmeny vo verzii 5.0:

- vyžaduje PHP 8.4 alebo novšie,
- všetky triedy sú `final` a `Prepositioner` je `readonly`; namiesto dedenia implementujte `LanguageInterface` alebo triedu obaľte,
- všetky výnimky balíka implementujú `PrepositionerExceptionInterface`,
- obsah `<script>`, `<style>`, `<pre>`, `<code>`, `<kbd>`, `<samp>`, `<textarea>` a HTML komentárov zostáva bez zmeny.

## Z verzie 4.x na 5.0

<!--@include: ../../UPGRADE-5.0.md{2,}-->

## Z verzie 3.x na 4.0

Poznámky k starším verziám sú v [UPGRADE-4.0.md](https://github.com/tomaj/prepositioner/blob/master/UPGRADE-4.0.md).
