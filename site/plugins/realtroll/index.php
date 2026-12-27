<?php

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Content\Field;
use RealTroll\Website\ResendEmail;

load([
    'RealTroll\\Website\\ResendEmail' => 'classes/ResendEmail.php',
], __DIR__);

App::plugin('realtroll/website', [
    'components' => [
        'email' => fn (App $kirby, array $props, bool $debug = false): ResendEmail => new ResendEmail(
            (string)$kirby->option('realtroll.website.resend.apiKey', ''),
            $props,
            $debug
        )
    ],
    'siteMethods' => [
        'realTroll' => function (): array {
            $sameAs = ['https://realtroll.de', 'https://realtroll.hpage.com'];
            foreach ($this->social()->toStructure() as $entry) {
                if ($entry->url()->isNotEmpty()) {
                    $sameAs[] = $entry->url()->value();
                }
            }

            return [
                '@type' => 'Person',
                'name' => 'real Troll',
                'url' => 'https://realtroll.de',
                'sameAs' => $sameAs
            ];
        }
    ],
    'pageMethods' => [
        'breadcrumbList' => function (): array {
            // The games page redirects to the home page, so the trail skips it.
            $ancestors = $this->parents()->flip()->filter(
                fn (Page $ancestor) => $ancestor->intendedTemplate()->name() !== 'games'
            );
            $crumbs = [$this->site()->homePage(), ...$ancestors->values(), $this];

            $items = [];
            $position = 1;
            foreach ($crumbs as $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $crumb->title()->value(),
                    'item' => $crumb->url()
                ];
            }

            return ['itemListElement' => $items];
        }
    ],
    'fieldMethods' => [
        'toLocalizedDate' => function (
            Field $field,
            int $dateType = IntlDateFormatter::LONG,
            int $timeType = IntlDateFormatter::NONE
        ): string|null {
            static $formatters = [];
            $locale = App::instance()->languageCode() ?? 'de';
            $key = "{$locale}:{$dateType}:{$timeType}";
            $formatters[$key] ??= new IntlDateFormatter($locale, $dateType, $timeType);

            return $field->toDate($formatters[$key]);
        }
    ]
]);
