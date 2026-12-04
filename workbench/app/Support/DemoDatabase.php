<?php

declare(strict_types=1);

namespace Workbench\App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use function array_chunk;
use function dirname;
use function is_dir;
use function is_file;
use function json_encode;
use function mkdir;
use function touch;

use const JSON_THROW_ON_ERROR;

final class DemoDatabase
{
    public const string CONNECTION = 'demo';

    public const string TABLE = 'demo_users';

    private const int ROWS = 200;

    /**
     * @return array<string, mixed>
     */
    public static function connection(): array
    {
        return [
            'driver' => 'sqlite',
            'database' => storage_path('piranha-grid-demo.sqlite'),
            'prefix' => '',
            'foreign_key_constraints' => true,
        ];
    }

    public static function ensure(): void
    {
        self::ensureFile();

        $schema = Schema::connection(self::CONNECTION);

        if (!$schema->hasTable(self::TABLE)) {
            $schema->create(self::TABLE, static function (Blueprint $table): void {
                $table->integer('id')->primary();
                $table->string('name')->index();
                $table->string('email');
                $table->string('website');
                $table->string('city')->index();
                $table->string('status')->index();
                $table->json('roles');
                $table->unsignedSmallInteger('score')->index();
                $table->boolean('verified');
                $table->string('notes')->nullable();
                $table->dateTime('joined');
                $table->time('shift_start');
            });
        }

        $table = DB::connection(self::CONNECTION)->table(self::TABLE);

        if ($table->doesntExist()) {
            $rows = DemoData::rows(self::ROWS)
                ->map(static fn (array $row): array => [
                    ...$row,
                    'roles' => json_encode($row['roles'], JSON_THROW_ON_ERROR),
                ])
                ->all();

            foreach (array_chunk($rows, length: 50) as $chunk) {
                $table->insert($chunk);
            }
        }
    }

    private static function ensureFile(): void
    {
        /** @var string $path */
        $path = config('database.connections.' . self::CONNECTION . '.database');

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), permissions: 0o755, recursive: true);
        }

        if (!is_file($path)) {
            touch($path);
        }
    }
}

