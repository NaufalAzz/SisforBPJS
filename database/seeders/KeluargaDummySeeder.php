<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KeluargaDummySeeder extends Seeder
{
    private const EXISTING_EMPLOYEE_NIP = 'PG001';

    private const EXPECTED_EMPLOYEE_COUNT = 102;

    private const DATA_AS_OF = '2026-11-28';

    /** @var array<string, int> */
    private const EXPECTED_MARITAL_STATUS_COUNTS = [
        'Menikah' => 50,
        'Belum menikah' => 26,
        'Cerai' => 26,
    ];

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
        'Wenas', 'Pangaribuan', 'Hutagalung', 'Sitorus', 'Pasaribu', 'Tanjung', 'Iskandar', 'Gunawan', 'Prakoso', 'Mahardika',
        'Rochman', 'Mulyono', 'Pangestu', 'Suhendra', 'Wirawan', 'Purnomo', 'Syahputra', 'Puspitasari',
    ];

    public function run(): void
    {
        $summary = DB::transaction(function (): array {
            $employees = DB::table('pegawai')
                ->select('nip', 'jenis_kelamin', 'tanggal_lahir', 'tanggal_mulai_kerja', 'status_pernikahan')
                ->orderBy('nip')
                ->lockForUpdate()
                ->get();

            $this->assertEmployeeDataset($employees);

            $existingPrimaryFamily = DB::table('keluarga')
                ->where('nip', self::EXISTING_EMPLOYEE_NIP)
                ->orderBy('id_keluarga')
                ->lockForUpdate()
                ->get();
            $this->assertExistingPrimaryFamily($existingPrimaryFamily);

            $faker = FakerFactory::create('id_ID');
            $faker->seed(20261128);
            $reservedNames = $existingPrimaryFamily->pluck('nama')->all();
            $familyPlan = $this->buildFamilyPlan(
                $employees,
                $faker,
                CarbonImmutable::parse(self::DATA_AS_OF)->endOfDay(),
                $reservedNames,
            );
            $this->assertFamilyPlan($employees, $familyPlan, CarbonImmutable::parse(self::DATA_AS_OF)->endOfDay());

            $existingBatch = DB::table('keluarga')
                ->where('nip', '!=', self::EXISTING_EMPLOYEE_NIP)
                ->orderBy('id_keluarga')
                ->lockForUpdate()
                ->get();

            if ($existingBatch->isNotEmpty()) {
                if (! $this->matchesExistingBatch($familyPlan, $existingBatch)) {
                    throw new RuntimeException('Existing family data is partial or inconsistent with this seeder; no records were changed.');
                }

                return [
                    'already_seeded' => true,
                    'family_count' => count($familyPlan),
                    'history_count' => $this->historyCount($familyPlan),
                ];
            }

            foreach ($familyPlan as $entry) {
                $familyId = DB::table('keluarga')->insertGetId(
                    $entry['family'] + ['created_at' => now(), 'updated_at' => now()],
                    'id_keluarga',
                );

                if ($entry['history'] !== null) {
                    DB::table('riwayat_keluarga')->insert($entry['history'] + [
                        'id_keluarga' => $familyId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $insertedFamilies = DB::table('keluarga')
                ->where('nip', '!=', self::EXISTING_EMPLOYEE_NIP)
                ->orderBy('id_keluarga')
                ->lockForUpdate()
                ->get();

            if (! $this->matchesExistingBatch($familyPlan, $insertedFamilies)) {
                throw new RuntimeException('Inserted family data did not pass the final consistency check; the transaction was rolled back.');
            }

            return [
                'already_seeded' => false,
                'family_count' => count($familyPlan),
                'history_count' => $this->historyCount($familyPlan),
            ];
        });

        $action = $summary['already_seeded'] ? 'already present' : 'inserted';
        $this->command?->info("Family seeder verified {$summary['family_count']} synthetic family records and {$summary['history_count']} birth-history records ({$action}).");
    }

    /**
     * @param  Collection<int, object>  $employees
     */
    private function assertEmployeeDataset(Collection $employees): void
    {
        if ($employees->count() !== self::EXPECTED_EMPLOYEE_COUNT) {
            throw new RuntimeException('Expected exactly 102 existing employees; no records were changed.');
        }

        $statusCounts = $employees->countBy('status_pernikahan')->all();
        ksort($statusCounts);
        $expectedStatusCounts = self::EXPECTED_MARITAL_STATUS_COUNTS;
        ksort($expectedStatusCounts);

        if ($statusCounts !== $expectedStatusCounts) {
            throw new RuntimeException('Employee marital-status counts differ from the audited distribution; no records were changed.');
        }

        $primaryEmployee = $employees->firstWhere('nip', self::EXISTING_EMPLOYEE_NIP);

        if ($primaryEmployee === null || $primaryEmployee->status_pernikahan !== 'Menikah') {
            throw new RuntimeException('PG001 must exist and remain married for its existing family records to be preserved.');
        }

        $asOf = CarbonImmutable::parse(self::DATA_AS_OF)->endOfDay();

        foreach ($employees as $employee) {
            if (! in_array($employee->status_pernikahan, array_keys(self::EXPECTED_MARITAL_STATUS_COUNTS), true)
                || ! in_array($employee->jenis_kelamin, ['L', 'P'], true)) {
                throw new RuntimeException("Unsupported employee data encountered for {$employee->nip}; no records were changed.");
            }

            $birthDate = CarbonImmutable::parse($employee->tanggal_lahir);
            $employmentDate = CarbonImmutable::parse($employee->tanggal_mulai_kerja);

            if ($birthDate->greaterThanOrEqualTo($asOf)
                || $birthDate->diffInYears($asOf) < 18
                || $employmentDate->lessThanOrEqualTo($birthDate->addYears(18))
                || $employmentDate->greaterThan($asOf)) {
                throw new RuntimeException("Invalid employee age or employment date for {$employee->nip}; no records were changed.");
            }
        }
    }

    /**
     * @param  Collection<int, object>  $familyRows
     */
    private function assertExistingPrimaryFamily(Collection $familyRows): void
    {
        $spouses = $familyRows->where('hubungan', 'Pasangan');
        $children = $familyRows->where('hubungan', 'Anak');

        if ($familyRows->count() !== 2 || $spouses->count() !== 1 || $children->count() !== 1) {
            throw new RuntimeException('PG001 must retain its one existing spouse and one existing child; no records were changed.');
        }

        $existingChild = $children->first();
        $hasBirthHistory = DB::table('riwayat_keluarga')
            ->where('id_keluarga', $existingChild->id_keluarga)
            ->where('jenis_perubahan', 'Kelahiran')
            ->exists();

        if (! $hasBirthHistory) {
            throw new RuntimeException('PG001 existing child birth history is missing; no records were changed.');
        }
    }

    /**
     * @param  Collection<int, object>  $employees
     * @param  list<string>  $reservedNames
     * @return list<array{family: array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}, history: array{jenis_perubahan: string, tanggal_perubahan: string, keterangan: string}|null}>
     */
    private function buildFamilyPlan(Collection $employees, Generator $faker, CarbonImmutable $asOf, array $reservedNames): array
    {
        $plan = [];
        $usedNames = [];

        foreach ($reservedNames as $name) {
            $usedNames[mb_strtolower($name, 'UTF-8')] = true;
        }

        $marriedIndex = 0;
        $divorcedIndex = 0;

        foreach ($employees as $employee) {
            $birthDate = CarbonImmutable::parse($employee->tanggal_lahir);
            $employmentDate = CarbonImmutable::parse($employee->tanggal_mulai_kerja);

            if ($employee->status_pernikahan === 'Menikah') {
                if ($employee->nip === self::EXISTING_EMPLOYEE_NIP) {
                    continue;
                }

                $childCount = $marriedIndex % 4;
                $marriedIndex++;
                $adultDate = $birthDate->addYears(18)->addDay();
                $earliestSpouseDate = $adultDate->greaterThan($employmentDate->subYears(2))
                    ? $adultDate
                    : $employmentDate->subYears(2);
                $latestSpouseDate = $childCount > 0 ? $asOf->subYears(2) : $asOf;

                if ($earliestSpouseDate->greaterThan($latestSpouseDate)) {
                    $latestSpouseDate = $earliestSpouseDate;
                }

                $spouseStart = $this->randomDateBetween($faker, $earliestSpouseDate, $latestSpouseDate);
                $spouseGender = $employee->jenis_kelamin === 'L' ? 'P' : 'L';
                $plan[] = [
                    'family' => $this->familyAttributes(
                        $employee->nip,
                        $this->uniqueIndonesianName($faker, $spouseGender, $usedNames),
                        'Pasangan',
                        $spouseStart,
                    ),
                    'history' => null,
                ];

                $childStart = $this->laterDate($adultDate, $spouseStart->addDay(), $asOf->subYears(25));
                $this->appendChildren($plan, $employee->nip, $childCount, $childStart, $birthDate, $faker, $asOf, $usedNames);

                continue;
            }

            if ($employee->status_pernikahan === 'Cerai') {
                $generateChildren = $divorcedIndex % 2 === 0;
                $childCount = $generateChildren ? 1 + (intdiv($divorcedIndex, 2) % 2) : 0;
                $divorcedIndex++;

                if ($childCount > 0) {
                    $childStart = $this->laterDate(
                        $birthDate->addYears(18)->addDay(),
                        $asOf->subYears(25),
                        $asOf->subDays(31),
                    );
                    $this->appendChildren($plan, $employee->nip, $childCount, $childStart, $birthDate, $faker, $asOf, $usedNames);
                }
            }
        }

        return $plan;
    }

    /**
     * @param  list<array{family: array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}, history: array{jenis_perubahan: string, tanggal_perubahan: string, keterangan: string}|null}>  $plan
     * @param  array<string, true>  $usedNames
     */
    private function appendChildren(array &$plan, string $employeeNip, int $childCount, CarbonImmutable $earliestBirthDate, CarbonImmutable $parentBirthDate, Generator $faker, CarbonImmutable $asOf, array &$usedNames): void
    {
        $latestBirthDate = $asOf->subDays(31);

        if ($childCount > 0 && $earliestBirthDate->greaterThan($latestBirthDate)) {
            throw new RuntimeException("No valid child birth-date range exists for {$employeeNip}; no records were changed.");
        }

        for ($childIndex = 0; $childIndex < $childCount; $childIndex++) {
            $birthDate = $this->randomDateBetween($faker, $earliestBirthDate, $latestBirthDate);

            if ($birthDate->lessThanOrEqualTo($parentBirthDate->addYears(18))
                || $birthDate->greaterThanOrEqualTo($asOf)) {
                throw new RuntimeException("Generated child date is invalid for {$employeeNip}; no records were changed.");
            }

            $activeDate = $birthDate->addDays($faker->numberBetween(1, 30));
            $childGender = $faker->randomElement(['L', 'P']);
            $childName = $this->uniqueIndonesianName($faker, $childGender, $usedNames);
            $plan[] = [
                'family' => $this->familyAttributes($employeeNip, $childName, 'Anak', $activeDate),
                'history' => [
                    'jenis_perubahan' => 'Kelahiran',
                    'tanggal_perubahan' => $birthDate->toDateString(),
                    'keterangan' => 'Data sintetis untuk pengujian; tanggal kelahiran disimulasikan.',
                ],
            ];
        }
    }

    /**
     * @return array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}
     */
    private function familyAttributes(string $employeeNip, string $name, string $relationship, CarbonImmutable $activeDate): array
    {
        return [
            'nip' => $employeeNip,
            'nama' => $name,
            'hubungan' => $relationship,
            'status_aktif' => true,
            'tanggal_mulai_aktif' => $activeDate->toDateString(),
            'tanggal_akhir_aktif' => null,
        ];
    }

    /**
     * @param  array<string, true>  $usedNames
     */
    private function uniqueIndonesianName(Generator $faker, string $gender, array &$usedNames): string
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

            if (mb_strlen($name, 'UTF-8') <= 100 && ! isset($usedNames[$normalizedName])) {
                $usedNames[$normalizedName] = true;

                return $name;
            }
        }

        throw new RuntimeException('Could not generate a unique Indonesian family-member name.');
    }

    private function randomDateBetween(Generator $faker, CarbonImmutable $startDate, CarbonImmutable $endDate): CarbonImmutable
    {
        if ($startDate->greaterThan($endDate)) {
            throw new RuntimeException('The requested synthetic family date range is invalid.');
        }

        return CarbonImmutable::instance($faker->dateTimeBetween($startDate->toDateString(), $endDate->toDateString()));
    }

    private function laterDate(CarbonImmutable $firstDate, CarbonImmutable $secondDate, CarbonImmutable $thirdDate): CarbonImmutable
    {
        $latestDate = $firstDate->greaterThan($secondDate) ? $firstDate : $secondDate;

        return $latestDate->greaterThan($thirdDate) ? $latestDate : $thirdDate;
    }

    /**
     * @param  Collection<int, object>  $employees
     * @param  list<array{family: array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}, history: array{jenis_perubahan: string, tanggal_perubahan: string, keterangan: string}|null}>  $familyPlan
     */
    private function assertFamilyPlan(Collection $employees, array $familyPlan, CarbonImmutable $asOf): void
    {
        $employeeByNip = $employees->keyBy('nip');
        $namesByEmployee = [];
        $relationshipCounts = ['Pasangan' => 0, 'Anak' => 0];
        $spouseCounts = [];
        $childrenByEmployee = [];
        $childrenByDivorcedEmployee = [];
        $historyCount = 0;

        foreach ($familyPlan as $entry) {
            $family = $entry['family'];
            $employee = $employeeByNip->get($family['nip']);

            if ($employee === null) {
                throw new RuntimeException("No existing employee was found for generated family NIP {$family['nip']}; no records were changed.");
            }

            $activeDate = CarbonImmutable::parse($family['tanggal_mulai_aktif']);
            $employeeBirthDate = CarbonImmutable::parse($employee->tanggal_lahir);
            $normalizedName = mb_strtolower($family['nama'], 'UTF-8');

            if (! in_array($family['hubungan'], ['Pasangan', 'Anak'], true)
                || ! $family['status_aktif']
                || mb_strlen($family['nama'], 'UTF-8') > 100
                || isset($namesByEmployee[$family['nip']][$normalizedName])
                || $activeDate->greaterThan($asOf)
                || $activeDate->lessThanOrEqualTo($employeeBirthDate->addYears(18))) {
                throw new RuntimeException("Generated family data is invalid for {$family['nip']}; no records were changed.");
            }

            if ($family['nip'] === self::EXISTING_EMPLOYEE_NIP) {
                throw new RuntimeException('The seeder must not generate or modify PG001 family records.');
            }

            if ($family['hubungan'] === 'Pasangan' && $employee->status_pernikahan !== 'Menikah') {
                throw new RuntimeException("A spouse was assigned to a non-married employee {$family['nip']}; no records were changed.");
            }

            if ($employee->status_pernikahan === 'Belum menikah'
                || ($employee->status_pernikahan === 'Cerai' && $family['hubungan'] !== 'Anak')) {
                throw new RuntimeException("Unsupported family relationship for {$family['nip']}; no records were changed.");
            }

            $namesByEmployee[$family['nip']][$normalizedName] = true;
            $relationshipCounts[$family['hubungan']]++;

            if ($family['hubungan'] === 'Pasangan') {
                $spouseCounts[$family['nip']] = ($spouseCounts[$family['nip']] ?? 0) + 1;
            }

            if ($family['hubungan'] === 'Anak' && $employee->status_pernikahan === 'Cerai') {
                $childrenByDivorcedEmployee[$family['nip']] = ($childrenByDivorcedEmployee[$family['nip']] ?? 0) + 1;
            }

            if ($family['hubungan'] === 'Anak') {
                $childrenByEmployee[$family['nip']] = ($childrenByEmployee[$family['nip']] ?? 0) + 1;
            }

            if ($entry['history'] !== null) {
                $birthDate = CarbonImmutable::parse($entry['history']['tanggal_perubahan']);

                if ($family['hubungan'] !== 'Anak'
                    || $entry['history']['jenis_perubahan'] !== 'Kelahiran'
                    || $birthDate->lessThanOrEqualTo($employeeBirthDate->addYears(18))
                    || $birthDate->greaterThanOrEqualTo($asOf)
                    || $activeDate->lessThanOrEqualTo($birthDate)) {
                    throw new RuntimeException("Generated child history is invalid for {$family['nip']}; no records were changed.");
                }

                $historyCount++;
            } elseif ($family['hubungan'] === 'Anak') {
                throw new RuntimeException("Generated child {$family['nip']} is missing its birth-history event.");
            }
        }

        if (count($familyPlan) !== 140
            || $relationshipCounts !== ['Pasangan' => 49, 'Anak' => 91]
            || $historyCount !== 91
            || count($childrenByDivorcedEmployee) !== 13) {
            throw new RuntimeException('The generated family plan does not match the approved scenarios.');
        }

        $divorcedChildCounts = array_count_values(array_values($childrenByDivorcedEmployee));
        ksort($divorcedChildCounts);

        if ($divorcedChildCounts !== [1 => 7, 2 => 6]) {
            throw new RuntimeException('Divorced employee child counts do not match the approved 1–2 child scenario.');
        }

        foreach ($childrenByEmployee as $employeeNip => $childCount) {
            $employee = $employeeByNip->get($employeeNip);

            if ($employee->status_pernikahan === 'Menikah' && $childCount > 3) {
                throw new RuntimeException("Married employee child count is out of range for {$employeeNip}.");
            }

            if ($employee->status_pernikahan === 'Cerai' && ! in_array($childCount, [1, 2], true)) {
                throw new RuntimeException("Divorced employee child count is out of range for {$employeeNip}.");
            }
        }

        foreach ($employees as $employee) {
            $spouseCount = $spouseCounts[$employee->nip] ?? 0;

            if (($employee->status_pernikahan === 'Menikah' && $employee->nip !== self::EXISTING_EMPLOYEE_NIP && $spouseCount !== 1)
                || ($employee->status_pernikahan !== 'Menikah' && $spouseCount !== 0)
                || ($employee->status_pernikahan === 'Belum menikah' && isset($childrenByDivorcedEmployee[$employee->nip]))) {
                throw new RuntimeException("Family counts do not match the employee scenario for {$employee->nip}.");
            }
        }
    }

    /**
     * @param  list<array{family: array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}, history: array{jenis_perubahan: string, tanggal_perubahan: string, keterangan: string}|null}>  $familyPlan
     * @param  Collection<int, object>  $existingFamilies
     */
    private function matchesExistingBatch(array $familyPlan, Collection $existingFamilies): bool
    {
        if ($existingFamilies->count() !== count($familyPlan)) {
            return false;
        }

        $expectedByKey = [];

        foreach ($familyPlan as $entry) {
            $key = $this->familyKey($entry['family']);

            if (isset($expectedByKey[$key])) {
                return false;
            }

            $expectedByKey[$key] = $entry;
        }

        $existingByKey = [];

        foreach ($existingFamilies as $existingFamily) {
            $key = $this->familyKey([
                'nip' => $existingFamily->nip,
                'nama' => $existingFamily->nama,
                'hubungan' => $existingFamily->hubungan,
            ]);

            if (! isset($expectedByKey[$key]) || isset($existingByKey[$key])) {
                return false;
            }

            if (! $this->familyRecordMatches($existingFamily, $expectedByKey[$key]['family'])) {
                return false;
            }

            $existingByKey[$key] = $existingFamily;
        }

        $familyIdsById = [];
        $expectedHistoriesByFamilyId = [];

        foreach ($expectedByKey as $key => $entry) {
            $familyId = (int) $existingByKey[$key]->id_keluarga;
            $familyIdsById[$familyId] = $key;

            if ($entry['history'] !== null) {
                $expectedHistoriesByFamilyId[$familyId] = $entry['history'];
            }
        }

        $existingHistories = DB::table('riwayat_keluarga')
            ->whereIn('id_keluarga', array_keys($familyIdsById))
            ->orderBy('id_riwayat')
            ->lockForUpdate()
            ->get();

        if ($existingHistories->count() !== count($expectedHistoriesByFamilyId)) {
            return false;
        }

        $matchedHistoryFamilyIds = [];

        foreach ($existingHistories as $existingHistory) {
            $familyId = (int) $existingHistory->id_keluarga;
            $expectedHistory = $expectedHistoriesByFamilyId[$familyId] ?? null;

            if ($expectedHistory === null
                || isset($matchedHistoryFamilyIds[$familyId])
                || (string) $existingHistory->jenis_perubahan !== $expectedHistory['jenis_perubahan']
                || (string) $existingHistory->tanggal_perubahan !== $expectedHistory['tanggal_perubahan']
                || (string) $existingHistory->keterangan !== $expectedHistory['keterangan']) {
                return false;
            }

            $matchedHistoryFamilyIds[$familyId] = true;
        }

        return count($matchedHistoryFamilyIds) === count($expectedHistoriesByFamilyId);
    }

    /**
     * @param  array{nip: string, nama: string, hubungan: string}  $family
     */
    private function familyKey(array $family): string
    {
        return $family['nip'].'|'.$family['hubungan'].'|'.mb_strtolower($family['nama'], 'UTF-8');
    }

    /**
     * @param  array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}  $expectedFamily
     */
    private function familyRecordMatches(object $existingFamily, array $expectedFamily): bool
    {
        return (string) $existingFamily->nip === $expectedFamily['nip']
            && (string) $existingFamily->nama === $expectedFamily['nama']
            && (string) $existingFamily->hubungan === $expectedFamily['hubungan']
            && (bool) $existingFamily->status_aktif === $expectedFamily['status_aktif']
            && (string) $existingFamily->tanggal_mulai_aktif === $expectedFamily['tanggal_mulai_aktif']
            && $existingFamily->tanggal_akhir_aktif === $expectedFamily['tanggal_akhir_aktif'];
    }

    /**
     * @param  list<array{family: array{nip: string, nama: string, hubungan: string, status_aktif: bool, tanggal_mulai_aktif: string, tanggal_akhir_aktif: null}, history: array{jenis_perubahan: string, tanggal_perubahan: string, keterangan: string}|null}>  $familyPlan
     */
    private function historyCount(array $familyPlan): int
    {
        return count(array_filter($familyPlan, fn (array $entry): bool => $entry['history'] !== null));
    }
}
