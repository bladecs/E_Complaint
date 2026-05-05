<?php

namespace Tests\Unit;

use App\Http\Requests\Complaint\StoreComplaintRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreComplaintRequestTest extends TestCase
{
    public function test_validation_passes_for_valid_complaint_payload(): void
    {
        $request = new StoreComplaintRequest();

        $validator = Validator::make([
            'complaint_category_id' => 1,
            'title' => 'Nilai belum muncul',
            'description' => 'Nilai praktikum belum muncul di portal akademik.',
            'location' => 'Portal akademik',
        ], $request->rules());

        $validator->setPresenceVerifier($this->mockPresenceVerifier([
            'complaint_categories' => [1],
        ]));

        $this->assertFalse($validator->fails());
    }

    public function test_validation_fails_for_invalid_complaint_payload(): void
    {
        $request = new StoreComplaintRequest();

        $validator = Validator::make([
            'complaint_category_id' => 999,
            'title' => '',
            'description' => 'pendek',
        ], $request->rules());

        $validator->setPresenceVerifier($this->mockPresenceVerifier([
            'complaint_categories' => [1],
        ]));

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('complaint_category_id', $validator->errors()->toArray());
        $this->assertArrayHasKey('title', $validator->errors()->toArray());
        $this->assertArrayHasKey('description', $validator->errors()->toArray());
    }

    protected function mockPresenceVerifier(array $tables): object
    {
        return new class($tables) implements \Illuminate\Validation\PresenceVerifierInterface
        {
            public function __construct(private array $tables)
            {
            }

            public function getCount($collection, $column, $value, $excludeId = null, $idColumn = null, array $extra = []): int
            {
                return in_array($value, $this->tables[$collection] ?? [], true) ? 1 : 0;
            }

            public function getMultiCount($collection, $column, array $values, array $extra = []): int
            {
                return count(array_intersect($values, $this->tables[$collection] ?? []));
            }
        };
    }
}
