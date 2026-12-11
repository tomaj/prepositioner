<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Tomaj\Prepositioner\Factory;
use Tomaj\Prepositioner\Language;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;

$prepositioner = Factory::build(Language::Czech);

$twig = new Environment(new ArrayLoader([
    'article.twig' => "<h1>{{ title|prepositions }}</h1>\n<div>{{ body|prepositions_html }}</div>",
]));

// plain text: Twig escapes the input first (pre_escape), the result is HTML (is_safe), so the &nbsp; survives
$twig->addFilter(new TwigFilter('prepositions', $prepositioner->formatText(...), ['pre_escape' => 'html', 'is_safe' => ['html']]));
// HTML you trust (an article body from your CMS): format it as it is
$twig->addFilter(new TwigFilter('prepositions_html', $prepositioner->formatText(...), ['is_safe' => ['html']]));

echo $twig->render('article.twig', [
    'title' => 'Výlet v horách & <script>',
    'body' => '<p>Šli jsme k chatě a v noci pršelo.</p>',
]), "\n";
