<?php

use App\Models\PublicProject;

test('homepage renders canonical metadata and valid organization schema', function () {
    config(['seo.site_url' => 'https://exposis.net']);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('<title>Laboratoire d’innovation numérique en Côte d’Ivoire | EXPOSIS</title>', false)
        ->assertSee('<link rel="canonical" href="https://exposis.net/">', false)
        ->assertSee('<meta property="og:image" content="https://exposis.net/images/exposis-social-card.png">', false)
        ->assertSee('<meta property="og:locale" content="fr_CI">', false);

    expect(substr_count($response->getContent(), 'name="description"'))->toBe(1)
        ->and(preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $response->getContent(), $matches))->toBe(1);

    $structuredData = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);

    expect($structuredData['@graph'][0]['@type'])->toBe('Organization')
        ->and($structuredData['@graph'][0]['@id'])->toBe('https://exposis.net/#organization')
        ->and($structuredData['@graph'][2]['@type'])->toBe('WebPage');
});

test('public page canonicals use the configured domain without query parameters', function () {
    config(['seo.site_url' => 'https://exposis.net']);

    $this->get('/a-propos?utm_source=newsletter')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="https://exposis.net/a-propos">', false)
        ->assertSee('<meta property="og:url" content="https://exposis.net/a-propos">', false)
        ->assertSee('"@type":"AboutPage"', false);

    foreach ([
        '/services' => 'Recherche, expérimentation et projets numériques | EXPOSIS',
        '/projets' => 'Projets de recherche et d’innovation | EXPOSIS',
        '/contact' => 'Contacter EXPOSIS | Recherche et innovation numérique',
        '/mentions-legales' => 'Mentions légales | EXPOSIS',
    ] as $path => $title) {
        $response = $this->get($path);

        $response->assertOk()
            ->assertSee('<title>'.$title.'</title>', false)
            ->assertSee('<link rel="canonical" href="https://exposis.net'.$path.'">', false);

        expect(substr_count($response->getContent(), 'name="description"'))->toBe(1);
    }
});

test('about page uses a versioned stylesheet asset', function () {
    $this->get('/a-propos')
        ->assertOk()
        ->assertSee('about.css?v='.filemtime(public_path('css/about.css')), false);
});

test('robots and sitemap use canonical public URLs only', function () {
    config(['seo.site_url' => 'https://exposis.net']);

    $publishedProject = PublicProject::create([
        'slug' => 'projet-publie',
        'title' => 'Projet publié',
        'summary' => 'Une expérimentation numérique publiée.',
        'body' => 'Description du projet.',
        'pole' => 'Cybersécurité',
        'status' => 'Prototype',
        'published_at' => now()->subDay(),
    ]);

    PublicProject::create([
        'slug' => 'projet-brouillon',
        'title' => 'Projet brouillon',
        'summary' => 'Un projet non publié.',
        'body' => 'Description du projet.',
        'pole' => 'Cybersécurité',
        'status' => 'Recherche',
    ]);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('content-type', 'text/plain; charset=UTF-8')
        ->assertSee("User-agent: *\nDisallow:\nSitemap: https://exposis.net/sitemap.xml");

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee('https://exposis.net/', false)
        ->assertSee('https://exposis.net/a-propos', false)
        ->assertSee('https://exposis.net/projets/'.$publishedProject->slug, false)
        ->assertDontSee('projet-brouillon', false)
        ->assertDontSee('localhost', false)
        ->assertDontSee('/admin', false)
        ->assertDontSee('/soumettre', false);
});

test('authentication pages and filtered project listings are not indexable', function () {
    config(['seo.site_url' => 'https://exposis.net']);

    $this->get('/login')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

    $this->get('/projets?q=prototype')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, follow">', false)
        ->assertSee('<link rel="canonical" href="https://exposis.net/projets">', false);
});

test('project pages render project schema and image metadata when an image exists', function () {
    config(['seo.site_url' => 'https://exposis.net']);

    $project = PublicProject::create([
        'slug' => 'prototype-local',
        'title' => 'Prototype local',
        'summary' => 'Un prototype numérique conçu en Côte d’Ivoire.',
        'body' => 'Une description détaillée du prototype.',
        'pole' => 'Logiciel & Open Source',
        'status' => 'Prototype',
        'published_at' => now()->subDay(),
    ]);
    $image = $project->images()->create([
        'path' => 'projects/prototype-local/image.png',
        'original_name' => 'prototype.png',
        'sort_order' => 0,
    ]);

    $response = $this->get(route('public.projects.show', $project));

    $response->assertOk()
        ->assertSee('<meta property="og:image" content="https://exposis.net/api/public/projects/prototype-local/images/'.$image->id.'">', false)
        ->assertSee('"@type":"CreativeWork"', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertDontSee('<meta property="og:image:width" content="1200">', false);
});
