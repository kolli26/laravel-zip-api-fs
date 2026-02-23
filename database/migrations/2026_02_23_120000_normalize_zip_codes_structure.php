<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('counties')) {
            Schema::create('counties', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cities')) {
            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->foreignId('county_id')->nullable()->constrained('counties')->nullOnDelete();
                $table->timestamps();

                $table->unique(['name', 'county_id']);
            });
        }

        if (! Schema::hasColumn('zip_codes', 'city_id')) {
            Schema::table('zip_codes', function (Blueprint $table) {
                $table->foreignId('city_id')->nullable()->after('zip_code')->constrained('cities')->nullOnDelete();
            });
        }

        $legacyRows = DB::table('zip_codes')
            ->select(['id', 'city', 'county'])
            ->get();

        foreach ($legacyRows as $legacyRow) {
            $countyName = trim((string) ($legacyRow->county ?? ''));
            $cityName = trim((string) ($legacyRow->city ?? ''));

            if ($cityName === '') {
                continue;
            }

            $countyId = null;

            if ($countyName !== '') {
                $countyId = DB::table('counties')->where('name', $countyName)->value('id');

                if ($countyId === null) {
                    $countyId = DB::table('counties')->insertGetId([
                        'name' => $countyName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $cityId = DB::table('cities')
                ->where('name', $cityName)
                ->where('county_id', $countyId)
                ->value('id');

            if ($cityId === null) {
                $cityId = DB::table('cities')->insertGetId([
                    'name' => $cityName,
                    'county_id' => $countyId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('zip_codes')
                ->where('id', $legacyRow->id)
                ->update(['city_id' => $cityId]);
        }

        $prefixedTableName = DB::getTablePrefix().'zip_codes';

        $this->dropIndexIfExists($prefixedTableName, 'zip_codes_zip_code_city_unique');
        $this->dropIndexIfExists($prefixedTableName, 'zip_codes_city_index');
        $this->dropIndexIfExists($prefixedTableName, 'zip_codes_zip_code_index');
        $this->dropIndexIfExists($prefixedTableName, $prefixedTableName.'_zip_code_city_unique');
        $this->dropIndexIfExists($prefixedTableName, $prefixedTableName.'_city_index');
        $this->dropIndexIfExists($prefixedTableName, $prefixedTableName.'_zip_code_index');

        if (Schema::hasColumn('zip_codes', 'city') || Schema::hasColumn('zip_codes', 'county')) {
            Schema::table('zip_codes', function (Blueprint $table) {
                if (Schema::hasColumn('zip_codes', 'city')) {
                    $table->dropColumn('city');
                }

                if (Schema::hasColumn('zip_codes', 'county')) {
                    $table->dropColumn('county');
                }
            });
        }

        $this->createUniqueIfMissing(
            $prefixedTableName,
            'zip_codes_zip_code_city_id_unique',
            '`zip_code`, `city_id`'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('zip_codes', function (Blueprint $table) {
            $table->string('city', 120)->nullable()->after('zip_code');
            $table->string('county', 120)->nullable()->after('city');
        });

        $rows = DB::table('zip_codes')
            ->leftJoin('cities', 'zip_codes.city_id', '=', 'cities.id')
            ->leftJoin('counties', 'cities.county_id', '=', 'counties.id')
            ->select([
                'zip_codes.id as id',
                'cities.name as city_name',
                'counties.name as county_name',
            ])
            ->get();

        foreach ($rows as $row) {
            DB::table('zip_codes')->where('id', $row->id)->update([
                'city' => $row->city_name,
                'county' => $row->county_name,
            ]);
        }

        Schema::table('zip_codes', function (Blueprint $table) {
            $table->dropUnique(['zip_code', 'city_id']);
            $table->dropConstrainedForeignId('city_id');
            $table->unique(['zip_code', 'city']);
            $table->index('city');
        });

        Schema::dropIfExists('cities');
        Schema::dropIfExists('counties');
    }

    private function dropIndexIfExists(string $table, string $index): void
    {
        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'sqlite') {
                DB::statement("DROP INDEX IF EXISTS `{$index}`");

                return;
            }

            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
        } catch (QueryException $exception) {
            $driverErrorCode = (int) ($exception->errorInfo[1] ?? 0);

            if ($driverErrorCode !== 1091) {
                throw $exception;
            }
        }
    }

    private function createUniqueIfMissing(string $table, string $index, string $columns): void
    {
        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'sqlite') {
                DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS `{$index}` ON `{$table}` ({$columns})");

                return;
            }

            DB::statement("ALTER TABLE `{$table}` ADD UNIQUE `{$index}` ({$columns})");
        } catch (QueryException $exception) {
            $driverErrorCode = (int) ($exception->errorInfo[1] ?? 0);

            if ($driverErrorCode !== 1061) {
                throw $exception;
            }
        }
    }
};
