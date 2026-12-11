<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Latte\Engine;
use Latte\Loaders\StringLoader;
use Latte\Runtime\Html;
use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;

$prepositioner = Factory::build(Language::Slovak);

$latte = new Engine();
$latte->setLoader(new StringLoader([
    'article.latte' => <<<'LATTE'
        <h1>{$title|prepositions}</h1>
        <div>{$body|prepositionsHtml}</div>
        LATTE,
]));

// plain text (a title, a user's name): escape it first, then mark the result as HTML so the &nbsp; survives
$latte->addFilter(
    'prepositions',
    static fn(string $text): Html => new Html($prepositioner->formatText(htmlspecialchars($text, ENT_QUOTES | ENT_HTML5))),
);
// HTML you trust (an article body from your CMS): format it as it is
$latte->addFilter(
    'prepositionsHtml',
    static fn(string $html): Html => new Html($prepositioner->formatText($html)),
);

echo $latte->renderToString('article.latte', [
    'title' => 'Výlet v horách & <script>',
    'body' => '<p>Išli sme k chate a v noci pršalo.</p>',
]), "\n";
