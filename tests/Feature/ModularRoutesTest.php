<?php

test('the home page renders', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('home/Home'));
});

test('the login page renders', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('auth/login'));
});

test('public events and results routes are registered', function () {
    expect(route('events', absolute: false))->toBe('/events')
        ->and(route('results', absolute: false))->toBe('/results')
        ->and(route('admin.dashboard', absolute: false))->toBe('/x/home')
        ->and(route('participant.home', absolute: false))->toBe('/participant/home');
});
