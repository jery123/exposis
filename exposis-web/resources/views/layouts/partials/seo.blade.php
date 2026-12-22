@php
    $siteUrl = rtrim(config('seo.site_url'), '/');
    $requestPath = '/'.trim(request()->getPathInfo(), '/');
    $canonicalUrl = trim($__env->yieldContent('canonical', $siteUrl.$requestPath));
    $pageTitle = trim($__env->yieldContent('title', config('seo.title')));
    $pageDescription = trim($__env->yieldContent('description', config('seo.description')));
    $robots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large'));
    $socialImage = trim($__env->yieldContent('og_image', $siteUrl.'/images/exposis-social-card.png'));
    $socialImageAlt = trim($__env->yieldContent('og_image_alt', __('Logo EXPOSIS, laboratoire de recherche, d’expérimentation et d’innovation numérique.')));
    $seoLanguage = app()->isLocale('en') ? 'en' : 'fr-CI';
    $socialLocale = app()->isLocale('en') ? 'en_US' : 'fr_CI';
    $hasCustomSocialImage = $__env->hasSection('og_image');
    $routeName = request()->route()?->getName();
    $pageType = match (true) {
        $routeName === 'about' => 'AboutPage',
        $routeName === 'contact' => 'ContactPage',
        $routeName === 'public.projects.show' => 'CreativeWork',
        default => 'WebPage',
    };
    $organizationId = $siteUrl.'/#organization';
    $websiteId = $siteUrl.'/#website';
    $pageSchema = [
        '@type' => $pageType,
        '@id' => $canonicalUrl.'#webpage',
        'url' => $canonicalUrl,
        'name' => $pageTitle,
        'description' => $pageDescription,
        'inLanguage' => $seoLanguage,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $organizationId],
    ];

    if ($routeName === 'public.projects.show' && isset($project)) {
        $pageSchema['name'] = $project->title;
        $pageSchema['description'] = $project->summary;
        $pageSchema['about'] = $project->pole;
        $pageSchema['isPartOf'] = ['@id' => $websiteId];

        if ($project->images->isNotEmpty()) {
            $pageSchema['image'] = $siteUrl.'/api/public/projects/'.rawurlencode($project->slug)
                .'/images/'.$project->images->first()->id;
        }
    }

    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $organizationId,
                'name' => 'EXPOSIS',
                'url' => $siteUrl.'/',
                'description' => __('Laboratoire indépendant de recherche appliquée, d’expérimentation et d’innovation numérique en Côte d’Ivoire.'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $siteUrl.'/images/exposis-logo-orange.png',
                ],
                'email' => 'contact-lab@exposis.net',
                'areaServed' => [
                    ['@type' => 'Country', 'name' => __('Côte d’Ivoire')],
                    ['@type' => 'Continent', 'name' => __('Afrique')],
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $websiteId,
                'url' => $siteUrl.'/',
                'name' => 'EXPOSIS',
                'inLanguage' => $seoLanguage,
                'publisher' => ['@id' => $organizationId],
            ],
            $pageSchema,
        ],
    ];

    $breadcrumbs = match (true) {
        $routeName === 'about' => [[__('À propos'), $siteUrl.'/a-propos']],
        $routeName === 'services' => [[__('Domaines d’exploration'), $siteUrl.'/services']],
        $routeName === 'public.projects.index' => [[__('Projets'), $siteUrl.'/projets']],
        $routeName === 'public.projects.show' => [
            [__('Projets'), $siteUrl.'/projets'],
            [$project->title ?? $pageTitle, $canonicalUrl],
        ],
        $routeName === 'contact' => [[__('Contact'), $siteUrl.'/contact']],
        $routeName === 'legal' => [[__('Mentions légales'), $siteUrl.'/mentions-legales']],
        default => [],
    };

    if ($breadcrumbs !== []) {
        array_unshift($breadcrumbs, [__('Accueil'), $siteUrl.'/']);
        $breadcrumbItems = array_map(
            fn (array $breadcrumb, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb[0],
                'item' => $breadcrumb[1],
            ],
            $breadcrumbs,
            array_keys($breadcrumbs),
        );
        $structuredData['@graph'][] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbItems,
        ];
    }
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="{{ $__env->yieldContent('og_type', 'website') }}">
<meta property="og:site_name" content="EXPOSIS">
<meta property="og:locale" content="{{ $socialLocale }}">
<meta property="og:image" content="{{ $socialImage }}">
<meta property="og:image:alt" content="{{ $socialImageAlt }}">
@unless ($hasCustomSocialImage)
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endunless
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $socialImage }}">
<meta name="twitter:image:alt" content="{{ $socialImageAlt }}">
<meta name="theme-color" content="#171815">
<script type="application/ld+json">@json($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
