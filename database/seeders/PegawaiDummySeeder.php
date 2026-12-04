<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PegawaiDummySeeder extends Seeder
{
    /** @var array<string, int> */
    private const DIVISION_DISTRIBUTION = [
        'Operasional' => 40,
        'Keuangan' => 20,
        'Teknologi' => 20,
        'SDM' => 20,
    ];

    /** @var list<string> */
    private const POSITION_NAMES = ['Staf', 'Analis'];

    /** @var list<string> */
    private const GRADE_NAMES = ['G1', 'G2', 'G3'];

    /** @var list<string> */
    private const MALE_GIVEN_NAMES = [
        'Bayu', 'Bima', 'Candra', 'Danu', 'Eko', 'Farhan', 'Galih', 'Hendra', 'Iqbal', 'Joko',
        'Mahendra', 'Naufal', 'Prasetyo', 'Rafi', 'Surya', 'Taufik', 'Wahyu', 'Yoga', 'Yudha', 'Bintang',
        'Rangga', 'Satria', 'Agung', 'Teguh', 'Fikri', 'Haris', 'Mulyadi', 'Fadli', 'Rendra', 'Ardi',
    ];

    /** @var list<string> */
    private const FEMALE_GIVEN_NAMES = [
        'Laras', 'Wulan', 'Sekar', 'Ratih', 'Diah', 'Puspita', 'Kartika', 'Sari', 'Melati', 'Nirmala',
        'Permata', 'Utami', 'Nuraini', 'Safitri', 'Damayanti', 'Rahayu', 'Kusuma', 'Anindya', 'Cahyani', 'Pertiwi',
        'Ningsih', 'Yuliana', 'Indri', 'Cempaka', 'Rukmini', 'Mutiara', 'Anjani', 'Kirana', 'Paramita', 'Dewanti',
    ];

    /** @var list<string> */
    private const MIDDLE_NAMES = [
        'Arum', 'Ananta', 'Banyu', 'Cahya', 'Cipta', 'Danis', 'Dwi', 'Eka', 'Gita', 'Indra',
        'Jaya', 'Kencana', 'Lintang', 'Manggala', 'Nara', 'Panca', 'Pandu', 'Pradana', 'Pramana', 'Pranata',
        'Prawira', 'Puspa', 'Raka', 'Ratri', 'Rendra', 'Sasmita', 'Satya', 'Senja', 'Setya', 'Tirta',
        'Utama', 'Wening', 'Wirya', 'Yasa', 'Kinasih', 'Permadi', 'Wicaksono', 'Cakra', 'Darma', 'Andaru',
    ];

    /** @var list<string> */
    private const FAMILY_NAMES = [
        'Wijaya', 'Santoso', 'Nugroho', 'Pratama', 'Saputra', 'Kurniawan', 'Setiawan', 'Hidayat', 'Permana', 'Firmansyah',
        'Purnama', 'Kusuma', 'Suryadi', 'Wibowo', 'Hartono', 'Siregar', 'Simanjuntak', 'Hutapea', 'Sinaga', 'Situmorang',
        'Nasution', 'Harahap', 'Marpaung', 'Lubis', 'Batubara', 'Sembiring', 'Ginting', 'Manurung', 'Latuconsina', 'Pattiasina',
        'Wenas', 'Pangaribuan', 'Hutagalung', 'Sitorus', 'Pasaribu', 'Tanjung', 'Rahayu', 'Iskandar', 'Gunawan', 'Prakoso',
        'Mahardika', 'Rochman', 'Mulyono', 'Pangestu', 'Suhendra', 'Wirawan', 'Purnomo', 'Syahputra',
    ];

    private const DATA_AS_OF = '2026-11-28';

    public function run(): void
    {
        $asOf = CarbonImmutable::parse(self::DATA_AS_OF)->endOfDay();
        $faker = FakerFactory::create('id_ID');
        $faker->seed(20261128);

        $divisionIds = DB::table('divisi')
            ->whereIn('nama_divisi', array_keys(self::DIVISION_DISTRIBUTION))
            ->pluck('id_divisi', 'nama_divisi');
        $positionIds = DB::table('jabatan')
            ->whereIn('nama_jabatan', self::POSITION_NAMES)
            ->pluck('id_jabatan', 'nama_jabatan');
        $gradeIds = DB::table('golongan_kelas')
            ->whereIn('nama_golongan', self::GRADE_NAMES)
            ->pluck('id_golongan', 'nama_golongan');

        $this->assertReferenceDataExists($divisionIds, self::DIVISION_DISTRIBUTION, 'divisi');
        $this->assertReferenceDataExists($positionIds, array_fill_keys(self::POSITION_NAMES, 1), 'jabatan');
        $this->assertReferenceDataExists($gradeIds, array_fill_keys(self::GRADE_NAMES, 1), 'golongan_kelas');

        $employees = $this->buildEmployees($faker, $asOf, $divisionIds, $positionIds, $gradeIds);
        $this->assertGeneratedEmployees($employees, $asOf);

        DB::transaction(function () use ($employees, $divisionIds, $positionIds, $gradeIds): void {
            $this->assertReferencesStillExist($divisionIds, $positionIds, $gradeIds);
            $this->assertNoUnrelatedNameCollision($employees);

            $nips = array_keys($employees);
            $existingEmployees = DB::table('pegawai')->whereIn('nip', $nips)->get()->keyBy('nip');

            if ($existingEmployees->isNotEmpty() && $existingEmployees->count() !== count($nips)) {
                $occupiedNip = $existingEmployees->keys()->first();

                throw new RuntimeException("NIP collision detected for {$occupiedNip}; only part of the reserved range is occupied, so no employee records were changed.");
            }

            $employeesToInsert = [];

            foreach ($employees as $nip => $employee) {
                $existingEmployee = $existingEmployees->get($nip);

                if ($existingEmployee === null) {
                    $employeesToInsert[] = $employee;

                    continue;
                }

                if (! $this->matchesGeneratedEmployee($existingEmployee, $employee)) {
                    throw new RuntimeException("NIP collision detected for {$nip}; no employee records were changed.");
                }
            }

            if ($employeesToInsert !== []) {
                DB::table('pegawai')->insert($employeesToInsert);
            }

            $this->assertFinalDistribution($nips, $employees, $divisionIds);
        });

        $this->command?->info('Verified 100 intended dummy employees (PG003 to PG102) and their required division distribution.');
    }

    /**
     * @param  array<string, int>  $distribution
     */
    private function assertReferenceDataExists(Collection $actualIds, array $distribution, string $table): void
    {
        $missingNames = array_diff(array_keys($distribution), $actualIds->keys()->all());

        if ($missingNames !== []) {
            throw new RuntimeException('Required '.$table.' reference records are missing: '.implode(', ', $missingNames).'.');
        }
    }

    /**
     * @param  Collection<string, int|string>  $divisionIds
     * @param  Collection<string, int|string>  $positionIds
     * @param  Collection<string, int|string>  $gradeIds
     * @return array<string, array<string, int|string|null|\DateTimeInterface>>
     */
    private function buildEmployees(Generator $faker, CarbonImmutable $asOf, Collection $divisionIds, Collection $positionIds, Collection $gradeIds): array
    {
        $employees = [];
        $generatedNames = [];
        $employeeIndex = 0;
        $birthDateStart = $asOf->subYears(58)->toDateString();
        $birthDateEnd = $asOf->subYears(20)->toDateString();
        $employmentDateStart = CarbonImmutable::parse('2015-01-01');

        foreach (self::DIVISION_DISTRIBUTION as $divisionName => $employeeCount) {
            for ($divisionEmployeeIndex = 0; $divisionEmployeeIndex < $employeeCount; $divisionEmployeeIndex++) {
                $nip = 'PG'.str_pad((string) ($employeeIndex + 3), 3, '0', STR_PAD_LEFT);
                $gender = $employeeIndex % 2 === 0 ? 'L' : 'P';
                $name = $this->employeeName($faker, $gender, $generatedNames);
                $birthDate = CarbonImmutable::instance($faker->dateTimeBetween($birthDateStart, $birthDateEnd));
                $eighteenthBirthday = $birthDate->addYears(18)->addDay();
                $earliestEmploymentDate = $eighteenthBirthday->greaterThan($employmentDateStart)
                    ? $eighteenthBirthday
                    : $employmentDateStart;
                $employmentDate = CarbonImmutable::instance($faker->dateTimeBetween(
                    $earliestEmploymentDate->toDateString(),
                    $asOf->toDateString(),
                ));
                $positionName = ($employeeIndex + $divisionEmployeeIndex) % 5 === 0 ? 'Analis' : 'Staf';
                $gradeName = self::GRADE_NAMES[$employeeIndex % count(self::GRADE_NAMES)];

                $employees[$nip] = [
                    'nip' => $nip,
                    'nama' => $name,
                    'jenis_kelamin' => $gender,
                    'tanggal_lahir' => $birthDate->toDateString(),
                    'pendidikan_terakhir' => $faker->randomElement(['SMA', 'SMK', 'D3', 'S1', 'S2']),
                    'tanggal_mulai_kerja' => $employmentDate->toDateString(),
                    'status_pernikahan' => $this->maritalStatus($faker, $birthDate, $asOf),
                    'no_hp' => null,
                    'id_divisi' => (int) $divisionIds->get($divisionName),
                    'id_jabatan' => (int) $positionIds->get($positionName),
                    'id_golongan' => (int) $gradeIds->get($gradeName),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $employeeIndex++;
            }
        }

        return $employees;
    }

    /**
     * @param  array<string, true>  $generatedNames
     */
    private function employeeName(Generator $faker, string $gender, array &$generatedNames): string
    {
        $givenNames = $gender === 'L' ? self::MALE_GIVEN_NAMES : self::FEMALE_GIVEN_NAMES;

        for ($attempt = 0; $attempt < 100; $attempt++) {
            $nameParts = [
                $faker->randomElement($givenNames),
                $faker->randomElement(self::MIDDLE_NAMES),
                $faker->randomElement(self::FAMILY_NAMES),
            ];

            if (count(array_unique($nameParts)) !== count($nameParts)) {
                continue;
            }

            $name = implode(' ', $nameParts);
            $normalizedName = mb_strtolower($name, 'UTF-8');

            if (! isset($generatedNames[$normalizedName])) {
                $generatedNames[$normalizedName] = true;

                return $name;
            }
        }

        throw new RuntimeException('Could not generate a unique Indonesian employee name.');
    }

    private function maritalStatus(Generator $faker, CarbonImmutable $birthDate, CarbonImmutable $asOf): string
    {
        $age = $birthDate->diffInYears($asOf);
        $statuses = match (true) {
            $age < 25 => ['Belum menikah', 'Belum menikah', 'Belum menikah', 'Menikah', 'Cerai'],
            $age < 35 => ['Belum menikah', 'Belum menikah', 'Menikah', 'Menikah', 'Cerai'],
            default => ['Belum menikah', 'Menikah', 'Menikah', 'Menikah', 'Cerai'],
        };

        return $faker->randomElement($statuses);
    }

    /**
     * @param  array<string, array<string, int|string|null|\DateTimeInterface>>  $employees
     */
    private function assertGeneratedEmployees(array $employees, CarbonImmutable $asOf): void
    {
        $names = [];
        foreach ($employees as $nip => $employee) {
            $normalizedName = mb_strtolower((string) $employee['nama'], 'UTF-8');
            $birthDate = CarbonImmutable::parse((string) $employee['tanggal_lahir']);
            $employmentDate = CarbonImmutable::parse((string) $employee['tanggal_mulai_kerja']);

            if (mb_strlen((string) $employee['nama'], 'UTF-8') > 100 || isset($names[$normalizedName])) {
                throw new RuntimeException('Generated employee names must be unique and no longer than 100 characters.');
            }

            $phoneNumber = $employee['no_hp'];

            if ($phoneNumber !== null) {
                throw new RuntimeException('Generated synthetic employee phone numbers must remain NULL.');
            }

            if (! preg_match('/^PG(?:00[3-9]|0[1-9]\d|10[0-2])$/', $nip)
                || ! in_array($employee['jenis_kelamin'], ['L', 'P'], true)
                || ! in_array($employee['pendidikan_terakhir'], ['SMA', 'SMK', 'D3', 'S1', 'S2'], true)
                || ! in_array($employee['status_pernikahan'], ['Menikah', 'Belum menikah', 'Cerai'], true)
                || $birthDate->greaterThanOrEqualTo($asOf)
                || $birthDate->diffInYears($asOf) < 18
                || $employmentDate->lessThanOrEqualTo($birthDate->addYears(18))
                || $employmentDate->lessThan(CarbonImmutable::parse('2015-01-01'))
                || $employmentDate->greaterThan($asOf)) {
                throw new RuntimeException("Generated employee data is invalid for NIP {$nip}.");
            }

            $names[$normalizedName] = true;
        }

        if (count($employees) !== 100) {
            throw new RuntimeException('The generated employee set must contain exactly 100 rows.');
        }
    }

    /**
     * @param  array<string, array<string, int|string|null|\DateTimeInterface>>  $employees
     */
    private function assertNoUnrelatedNameCollision(array $employees): void
    {
        $nips = array_keys($employees);
        $names = array_column($employees, 'nama');

        $nameCollision = DB::table('pegawai')
            ->whereIn('nama', $names)
            ->whereNotIn('nip', $nips)
            ->value('nip');

        if ($nameCollision !== null) {
            throw new RuntimeException("Generated employee name collides with existing NIP {$nameCollision}; no employee records were changed.");
        }
    }

    /**
     * @param  array<string, int|string|null>  $employee
     */
    private function matchesGeneratedEmployee(object $existingEmployee, array $employee): bool
    {
        foreach (['nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'pendidikan_terakhir', 'tanggal_mulai_kerja', 'status_pernikahan', 'no_hp', 'id_divisi', 'id_jabatan', 'id_golongan'] as $column) {
            if ((string) $existingEmployee->{$column} !== (string) $employee[$column]) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  Collection<string, int|string>  $divisionIds
     * @param  Collection<string, int|string>  $positionIds
     * @param  Collection<string, int|string>  $gradeIds
     */
    private function assertReferencesStillExist(Collection $divisionIds, Collection $positionIds, Collection $gradeIds): void
    {
        $actualDivisionIds = DB::table('divisi')
            ->whereIn('nama_divisi', array_keys(self::DIVISION_DISTRIBUTION))
            ->pluck('id_divisi', 'nama_divisi')
            ->map(fn ($id): int => (int) $id);
        $actualPositionIds = DB::table('jabatan')
            ->whereIn('nama_jabatan', self::POSITION_NAMES)
            ->pluck('id_jabatan', 'nama_jabatan')
            ->map(fn ($id): int => (int) $id);
        $actualGradeIds = DB::table('golongan_kelas')
            ->whereIn('nama_golongan', self::GRADE_NAMES)
            ->pluck('id_golongan', 'nama_golongan')
            ->map(fn ($id): int => (int) $id);
        $expectedDivisionIds = $divisionIds->map(fn ($id): int => (int) $id);
        $expectedPositionIds = $positionIds->map(fn ($id): int => (int) $id);
        $expectedGradeIds = $gradeIds->map(fn ($id): int => (int) $id);

        if ($actualDivisionIds->all() !== $expectedDivisionIds->all()
            || $actualPositionIds->all() !== $expectedPositionIds->all()
            || $actualGradeIds->all() !== $expectedGradeIds->all()) {
            throw new RuntimeException('Required employee reference records changed before insertion; no employee records were changed.');
        }
    }

    /**
     * @param  list<string>  $nips
     * @param  array<string, array<string, int|string|null|\DateTimeInterface>>  $employees
     * @param  Collection<string, int|string>  $divisionIds
     */
    private function assertFinalDistribution(array $nips, array $employees, Collection $divisionIds): void
    {
        $expectedCounts = [];

        foreach (self::DIVISION_DISTRIBUTION as $divisionName => $employeeCount) {
            $expectedCounts[(int) $divisionIds->get($divisionName)] = $employeeCount;
        }

        $actualCounts = DB::table('pegawai')
            ->whereIn('nip', $nips)
            ->select('id_divisi', DB::raw('COUNT(*) AS employee_count'))
            ->groupBy('id_divisi')
            ->pluck('employee_count', 'id_divisi')
            ->map(fn ($count): int => (int) $count)
            ->all();

        foreach ($expectedCounts as $divisionId => $employeeCount) {
            if (($actualCounts[$divisionId] ?? 0) !== $employeeCount) {
                throw new RuntimeException('The final dummy employee division counts do not match the required distribution.');
            }
        }

        if (array_sum($actualCounts) !== count($employees)) {
            throw new RuntimeException('The final dummy employee set does not contain exactly 100 rows.');
        }
    }
}
