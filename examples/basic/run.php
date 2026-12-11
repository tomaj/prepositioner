<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;
use Tomaj\Prepositioner\Prepositioner;

// A built-in language, as an enum case or by name
$slovak = Factory::build(Language::Slovak);
$czech = Factory::build('czech');
$romanian = Factory::build('romanian');

echo $slovak->formatText('Stretneme sa v sobotu a v nedeľu k obedu.'), "\n";
echo $czech->formatText('Byl jsem v Praze a v Brně před týdnem.'), "\n";
echo $romanian->formatText('Merg la București cu prietenii pentru vacanță.'), "\n";

// HTML: tags and attributes stay as they are, code is not touched
echo $slovak->formatText('<p class="v k">Článok o <a href="/v/k">Slovensku</a> a o Česku.</p>'), "\n";
echo $slovak->formatText('<p>Spustite v termináli:</p><pre><code>cd do adresára</code></pre>'), "\n";

// Upper-case and consecutive prepositions
echo $slovak->formatText('V lete a v zime. K nám a k vám.'), "\n";

// Escape markers keep one occurrence as it is
echo $slovak->formatText('Písmeno #####a##### a slovo.'), "\n";

// Your own list of words
$own = new Prepositioner(['in', 'on', 'at']);
echo $own->formatText('The cat is in the box on the table at home.'), "\n";
