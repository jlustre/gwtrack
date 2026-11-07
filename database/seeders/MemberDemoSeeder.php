<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Rank;
use App\Models\Team;
use App\Models\User;
use App\Services\DownlineHierarchyService;
use App\Support\LocationOptions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds 100 demo members spread across every rank and every role, for QA/testing
 * of the admin User Management screens (list filters, edit form, rank dropdown, etc.).
 *
 * Login for any seeded member: <email> / Password123
 * Stable emails: qa.member.001@gwtracks.com .. qa.member.100@gwtracks.com
 */
class MemberDemoSeeder extends Seeder
{
    /** @var list<string> */
    private const FIRST_NAMES = [
        'Addison', 'Blake', 'Chloe', 'Derek', 'Eliza', 'Felix', 'Gianna', 'Hassan', 'Ingrid', 'Jaxon',
        'Kiara', 'Lincoln', 'Maya', 'Nasser', 'Octavia', 'Preston', 'Quincy', 'Raya', 'Simon', 'Talia',
        'Ulysses', 'Valeria', 'Wesley', 'Ximena', 'Yusuf', 'Zoey', 'Adrian', 'Brielle', 'Connor', 'Delilah',
        'Ernesto', 'Freya', 'Gideon', 'Holly', 'Ibrahim', 'Jolene', 'Kenji', 'Lara', 'Mateusz', 'Nadine',
        'Omar', 'Paloma', 'Quinn', 'Renata', 'Soren', 'Tessa', 'Umar', 'Vivian', 'Wyatt', 'Yolanda',
    ];

    /** @var list<string> */
    private const LAST_NAMES = [
        'Abernathy', 'Blackwood', 'Castillo', 'Donovan', 'Ellison', 'Farrow', 'Guerrero', 'Harrington',
        'Iverson', 'Jennings', 'Kowalski', 'Lindqvist', 'Mercer', 'Nakamura', 'Osei', 'Pemberton',
        'Quintero', 'Rourke', 'Sinclair', 'Thackeray', 'Underwood', 'Vasquez', 'Whitfield', 'Yamada',
        'Zimmerman', 'Albright', 'Beaumont', 'Carvalho', 'Delacroix', 'Eastwood',
    ];

    /** @var list<string> */
    private const CITIES = [
        'Vancouver', 'Calgary', 'Toronto', 'Montreal', 'Seattle', 'Portland', 'Phoenix', 'Denver',
        'Austin', 'Chicago',
    ];

    /**
     * Ordered seniority (roots first, so later users can sponsor off earlier ones) with
     * the Greatway rank codes each role is realistically drawn from.
     *
     * @var list<array{role: string, count: int, ranks: list<string>}>
     */
    private const ROLE_GROUPS = [
        ['role' => 'super-admin', 'count' => 3, 'ranks' => ['SEVC', 'NEVC']],
        ['role' => 'admin', 'count' => 3, 'ranks' => ['EVP', 'EVC', 'SEVC']],
        ['role' => 'agency-owner', 'count' => 4, 'ranks' => ['SVP', 'EVP', 'EVC']],
        ['role' => 'team-leader', 'count' => 10, 'ranks' => ['MB', 'SMB', 'AVP', 'SVP']],
        ['role' => 'certified-field-mentor', 'count' => 10, 'ranks' => ['SA', 'MB', 'SMB', 'AVP']],
        ['role' => 'trainer', 'count' => 8, 'ranks' => ['SA', 'MB', 'SMB']],
        ['role' => 'support-agent', 'count' => 7, 'ranks' => ['ASC', 'SA']],
        ['role' => 'associate', 'count' => 15, 'ranks' => ['ASC', 'SA', 'MB']],
        ['role' => 'member', 'count' => 30, 'ranks' => ['TA', 'ASC']],
        ['role' => 'new-recruit', 'count' => 10, 'ranks' => ['TA']],
    ];

    public function run(): void
    {
        $this->call([
            CountrySeeder::class,
            StateProvinceSeeder::class,
            TimezoneSeeder::class,
        ]);

        $team = Team::firstOrCreate(
            ['name' => 'QA Demo Member Pool'],
            ['description' => 'Seeded pool of demo members spanning every rank and role, for admin-panel testing.', 'is_active' => true],
        );

        $rankIds = Rank::query()->pluck('id', 'code')->all();

        $rootSponsorId = null;
        $sequence = 0;
        $createdUserIds = [];

        foreach (self::ROLE_GROUPS as $group) {
            foreach (range(1, $group['count']) as $indexInGroup) {
                $sequence++;

                $rankCode = $group['ranks'][($indexInGroup - 1) % count($group['ranks'])];
                $email = sprintf('qa.member.%03d@gwtracks.com', $sequence);
                $name = self::FIRST_NAMES[$sequence % count(self::FIRST_NAMES)]
                    .' '.self::LAST_NAMES[($sequence * 7) % count(self::LAST_NAMES)];

                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make('Password123'),
                        'rank_id' => $rankIds[$rankCode] ?? null,
                        'team_id' => $team->id,
                        'sponsor_id' => $rootSponsorId,
                        'mentor_id' => null,
                        'is_active' => $sequence % 20 !== 0,
                        'joined_at' => now()->subMonths(($sequence * 7) % 48 + 1),
                        'last_login_at' => now()->subDays(($sequence * 3) % 30 + 1),
                        'email_verified_at' => $group['role'] === 'new-recruit' ? null : now()->subDays($sequence),
                    ],
                );

                $user->syncRoles([$group['role']]);

                $createdUserIds[] = $user->id;

                if ($rootSponsorId === null) {
                    $rootSponsorId = $user->id;
                }
            }
        }

        User::query()
            ->whereIn('id', $createdUserIds)
            ->orderBy('id')
            ->get()
            ->each(function (User $user, int $index): void {
                $city = self::CITIES[$index % count(self::CITIES)];
                $country = $index % 4 === 0 ? 'United States' : 'Canada';
                $timezone = $country === 'United States' ? 'MST' : 'Canada Pacific Time';

                Profile::updateOrCreate(
                    ['user_id' => $user->id],
                    LocationOptions::profileAttributesForStorage([
                        'phone' => '555-02'.str_pad((string) ($index % 100), 2, '0', STR_PAD_LEFT),
                        'city' => $city,
                        'country_id' => LocationOptions::resolveCountryId($country),
                        'timezone_id' => LocationOptions::resolveTimezoneId($timezone),
                        'license_number' => $index % 3 === 0 ? 'LIC-QA-'.$user->id : null,
                        'gw_associate_id' => 'QA-'.$user->id,
                        'is_gw_active_associate' => $user->is_active,
                        'recruited_at' => $user->joined_at,
                    ]),
                );
            });

        app(DownlineHierarchyService::class)->rebuild();
    }
}
