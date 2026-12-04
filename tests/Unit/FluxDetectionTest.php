<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Piranha\Grid\Support\Flux;

beforeEach(function () {
    Flux::reset();
});

afterEach(function () {
    Flux::reset();
});

describe('flux detection', function () {
    it('has no listbox variant in the free Flux package', function () {
        expect(Flux::hasListbox())->toBeFalse();
    });

    it('detects a listbox variant in a registered Flux component path', function () {
        $path = sys_get_temp_dir() . '/piranha-grid-flux-' . uniqid();

        mkdir($path . '/select/variants', recursive: true);
        touch($path . '/select/variants/listbox.blade.php');

        Blade::anonymousComponentPath($path, 'flux');

        try {
            expect(Flux::hasListbox())->toBeTrue();
        } finally {
            unlink($path . '/select/variants/listbox.blade.php');
            rmdir($path . '/select/variants');
            rmdir($path . '/select');
            rmdir($path);
        }
    });

    it('ignores listbox components registered under another prefix', function () {
        $path = sys_get_temp_dir() . '/piranha-grid-other-' . uniqid();

        mkdir($path . '/select/variants', recursive: true);
        touch($path . '/select/variants/listbox.blade.php');

        Blade::anonymousComponentPath($path, 'other');

        try {
            expect(Flux::hasListbox())->toBeFalse();
        } finally {
            unlink($path . '/select/variants/listbox.blade.php');
            rmdir($path . '/select/variants');
            rmdir($path . '/select');
            rmdir($path);
        }
    });
});
