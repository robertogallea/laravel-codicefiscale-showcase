<?php

use App\Models\Person;

beforeEach(function () {
    config()->set('app.rust_twin_url', 'https://rust.example.test');
});

it('links the header to the same path on the Rust twin', function (string $path) {
    $this->get($path)
        ->assertOk()
        ->assertSee('href="https://rust.example.test'.($path === '/' ? '/' : $path).'"', false);
})->with([
    'home' => '/',
    'omocodia' => '/explore/omocodia',
    'repositories' => '/explore/repositories',
    'birth date resolver' => '/explore/birth-date-resolver',
    'birthplace history' => '/explore/birthplace-history',
    'validation rule' => '/explore/validation-rule',
    'people index' => '/people',
    'people create' => '/people/create',
]);

it('links a person page to the same path on the Rust twin', function () {
    $person = Person::factory()->create();

    $this->get("/people/{$person->getRouteKey()}")
        ->assertOk()
        ->assertSee('href="https://rust.example.test/people/'.$person->getRouteKey().'"', false);
});

it('ignores the query string and a trailing slash on the base URL', function () {
    config()->set('app.rust_twin_url', 'https://rust.example.test/');

    $this->get('/explore/omocodia?foo=bar')
        ->assertOk()
        ->assertSee('href="https://rust.example.test/explore/omocodia"', false)
        ->assertDontSee('foo=bar', false);
});

it('hides the link when no Rust twin URL is configured', function (?string $value) {
    config()->set('app.rust_twin_url', $value);

    $this->get('/')
        ->assertOk()
        ->assertDontSee(__('messages.nav.rust_version'))
        ->assertDontSee('rust.example.test');
})->with([null, '']);

it('labels the link in the active locale', function (string $locale, string $label) {
    $this->withSession(['locale' => $locale])
        ->get('/')
        ->assertSee($label);
})->with([
    'en' => ['en', 'Rust version'],
    'it' => ['it', 'Versione Rust'],
]);
