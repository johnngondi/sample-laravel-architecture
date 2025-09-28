<?php

namespace App\Data;

use App\Models\ExpenseSubType;
use Illuminate\Validation\Validator;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\RequiredIf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProcurementRequestData extends Data
{

    public function __construct(
        #[Required]
        public string            $title,

        #[Required]
        public string            $description,

        #[In(['purchase','work'])]
        public string            $type,

        #[Exists('expense_types', 'id')]
        public int               $expense_type_id,

        #[Exists('expense_sub_types', 'id')]
        public int               $expense_sub_type_id,

        #[Exists('facilities', 'id')]
        public int               $facility_id,

//        #[Exists('facility_spaces', 'id')]
//        public int|Optional|null               $facility_space_id,

        #[Exists('tickets', 'id')]
        public int|Optional|null $ticket_id = null,

        #[Exists('assets', 'id')]
        public int|Optional|null $asset_id = null,

        #[Exists('users', 'id')]
        public int|Optional|null $owner_id = null,

        #[DataCollectionOf(ProcurementRequestItemData::class)]
        #[RequiredIf('type', 'purchase')]
        public array|Optional|null $items = [],
    )
    {
        $this->owner_id = $this->owner_id ?? user('id');
    }

    public static function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $subType = ExpenseSubType::find(request('expense_sub_type_id'), [
                'expense_type_id'
            ]);

            if ($subType->expense_type_id != request('expense_type_id'))
                $validator->errors()->add('expense_sub_type_id', __("ExpenseTypes Sub Type does not belong ExpenseTypes Type"));
        });
    }
}
