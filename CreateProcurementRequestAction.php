<?php

namespace App\Actions\Procurement\Request;

use App\Data\ProcurementRequestData;
use App\Models\ProcurementRequest;
use Exception;

class CreateRequestAction
{
    /**
     * @throws Exception
     */
    public function execute(ProcurementRequestData $data): ProcurementRequest
    {
        $procurementRequest = ProcurementRequest::create($data->except('items')->toArray());


        if ($procurementRequest->type == 'purchase'){
            $attachItemAction = new AddRequestItemAction($procurementRequest);
            foreach ($data->items as $item) {
                $attachItemAction->execute($item);
            }
        }

        (new AttachRequestStepsAction($procurementRequest))->execute();

        return $procurementRequest;
    }
}
