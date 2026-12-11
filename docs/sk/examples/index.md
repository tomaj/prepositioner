# Príklady

Každý príklad je malý Composer projekt v priečinku [`examples/`](https://github.com/tomaj/prepositioner/blob/master/examples/README.md) s kódom a presným výstupom, ktorý vypíše. CI ich spúšťa pri každom pull requeste, takže kód na týchto stránkach funguje s aktuálnou verziou.

| Príklad | Čo ukazuje |
|---|---|
| [Základné použitie](./basic) | Vstavané jazyky, HTML, bloky kódu, escapovacie značky, vlastný zoznam slov |
| [Filtre pre Latte](./latte) | Filtre pre obyčajný text a dôveryhodné HTML v šablónach Nette/Latte |
| [Filtre pre Twig](./twig) | Filtre pre obyčajný text a dôveryhodné HTML v šablónach Twig |
| [Vlastný jazyk](./custom-language) | Vlastné implementácie `LanguageInterface` |
| [Spracovanie chýb](./error-handling) | Neznáme jazyky, neplatné UTF-8, jeden `catch` pre celý balík |

Kratšie ukážky pre Laravel a Symfony sú v [príkladoch v príručke](../guide/examples).
