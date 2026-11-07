<?php

namespace Database\Seeders;

use App\Models\Prospect;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeds 100 demo prospects, one per QA demo member (see MemberDemoSeeder), so the
 * CRM / Prospect Management admin screens have realistic data spread across many
 * different owners instead of a single demo account.
 *
 * Must run after MemberDemoSeeder.
 */
class MemberProspectDemoSeeder extends Seeder
{
    /** @var list<string> */
    private const FIRST_NAMES = [
        'Aiden', 'Belle', 'Cyrus', 'Danika', 'Emmett', 'Fiona', 'Grayson', 'Harlow', 'Idris', 'Juniper',
        'Kellan', 'Liora', 'Milo', 'Nova', 'Orion', 'Petra', 'Rayna', 'Sawyer', 'Thea', 'Uriel',
        'Vesper', 'Wren', 'Xiomara', 'Yael', 'Zephyr', 'Alessio', 'Bexley', 'Calla', 'Dashiell', 'Elowen',
        'Fenwick', 'Giulia', 'Huxley', 'Imara', 'Jericho', 'Kaia', 'Lennox', 'Marisol', 'Niall', 'Odalys',
    ];

    /** @var list<string> */
    private const LAST_NAMES = [
        'Alvarado', 'Bergstrom', 'Caddell', 'Dunwoody', 'Ekstrom', 'Fairweather', 'Galloway', 'Hollister',
        'Isherwood', 'Jarvis', 'Kirkland', 'Lachance', 'Monteiro', 'Northcott', 'Osgood', 'Pennington',
        'Quibell', 'Radcliffe', 'Sutherland', 'Tremblay',
    ];

    /** @var list<string> */
    private const CITIES = ['Vancouver', 'Toronto', 'Calgary', 'Seattle', 'Los Angeles', 'Edmonton'];

    public function run(): void
    {
        $owners = User::query()
            ->where('email', 'like', 'qa.member.%@gwtracks.com')
            ->orderBy('id')
            ->get(['id']);

        if ($owners->isEmpty()) {
            $this->call(MemberDemoSeeder::class);

            $owners = User::query()
                ->where('email', 'like', 'qa.member.%@gwtracks.com')
                ->orderBy('id')
                ->get(['id']);
        }

        $sourceIds = DB::table('prospect_sources')->pluck('id')->all();
        $stageIds = DB::table('pipeline_stages')->whereNull('user_id')->pluck('id')->all();
        $typeIds = DB::table('prospect_types')->pluck('id')->all();
        $interestIds = DB::table('prospect_interests')->pluck('id')->all();

        $ownerCount = $owners->count();

        foreach (range(1, 100) as $index) {
            $owner = $owners[($index - 1) % $ownerCount];

            $firstName = self::FIRST_NAMES[$index % count(self::FIRST_NAMES)];
            $lastName = self::LAST_NAMES[($index * 5) % count(self::LAST_NAMES)];
            $interestLevel = ['cold', 'warm', 'hot'][$index % 3];
            $priority = ['low', 'medium', 'high', 'urgent'][$index % 4];
            $isArchived = $index % 13 === 0;
            $nextFollowUp = now()->addDays(($index % 10) - 4)->setTime(9 + ($index % 8), 0);
            $lastContacted = now()->subDays($index % 20)->setTime(10 + ($index % 6), 30);

            $prospect = Prospect::updateOrCreate(
                [
                    'owner_id' => $owner->id,
                    'email' => Str::slug($firstName.'.'.$lastName).'.qa-prospect@example.com',
                ],
                [
                    'prospect_source_id' => $sourceIds[$index % count($sourceIds)] ?? null,
                    'pipeline_stage_id' => $stageIds[$index % count($stageIds)] ?? null,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'preferred_name' => $firstName,
                    'phone' => '555-03'.str_pad((string) ($index % 100), 2, '0', STR_PAD_LEFT),
                    'city' => self::CITIES[$index % count(self::CITIES)],
                    'state_province' => ['BC', 'ON', 'AB', 'WA', 'CA', 'AB'][$index % 6],
                    'country' => $index % 5 === 0 ? 'United States' : 'Canada',
                    'timezone' => $index % 5 === 0 ? 'America/Los_Angeles' : 'America/Vancouver',
                    'preferred_language' => ['English', 'Spanish', 'Tagalog', 'French'][$index % 4],
                    'occupation' => ['Nurse', 'Business Owner', 'Engineer', 'Teacher', 'Realtor', 'Consultant', 'Accountant'][$index % 7],
                    'employer_business' => ['Independent', 'Healthcare Group', 'Tech Studio', 'Real Estate Office', null][$index % 5],
                    'date_of_birth' => now()->subYears(23 + ($index % 30))->subDays($index)->toDateString(),
                    'gender' => ['Female', 'Male', 'Prefer not to say'][$index % 3],
                    'marital_status' => ['Single', 'Married', 'Partnered'][$index % 3],
                    'children_count' => $index % 4,
                    'status' => $isArchived ? 'archived' : 'active',
                    'interest_level' => $interestLevel,
                    'priority' => $priority,
                    'next_follow_up_at' => $isArchived ? null : $nextFollowUp,
                    'last_contacted_at' => $lastContacted,
                    'notes_summary' => 'QA demo prospect #'.$index.' for prospect-management testing. '.ucfirst($interestLevel).' interest, '.$priority.' priority.',
                    'is_client' => $index % 19 === 0,
                    'is_archived' => $isArchived,
                    'archived_at' => $isArchived ? now()->subDays(5) : null,
                ],
            );

            $this->syncPivot('prospect_type_prospect', 'prospect_type_id', $prospect->id, $this->sliceIds($typeIds, $index, 2));
            $this->syncPivot('prospect_interest_prospect', 'prospect_interest_id', $prospect->id, $this->sliceIds($interestIds, $index, 2));

            DB::table('prospect_notes')->updateOrInsert(
                ['prospect_id' => $prospect->id, 'user_id' => $owner->id, 'note' => 'Initial intake note for '.$firstName.'.'],
                [
                    'is_private' => false,
                    'deleted_at' => null,
                    'created_at' => now()->subDays(3),
                    'updated_at' => now(),
                ],
            );
        }
    }

    /**
     * @param  list<int>  $ids
     * @return list<int>
     */
    private function sliceIds(array $ids, int $offset, int $count): array
    {
        if ($ids === []) {
            return [];
        }

        return collect(range(0, $count - 1))
            ->map(fn (int $i): int => $ids[($offset + $i) % count($ids)])
            ->unique()
            ->values()
            ->all();
    }

    private function syncPivot(string $table, string $column, string $prospectId, array $ids): void
    {
        DB::table($table)->where('prospect_id', $prospectId)->delete();

        foreach ($ids as $id) {
            DB::table($table)->insert([
                'prospect_id' => $prospectId,
                $column => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
