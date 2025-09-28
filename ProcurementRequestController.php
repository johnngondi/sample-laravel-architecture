<?php

namespace App\Http\Controllers\Api\V1\Crm\Procurement\Request;

use App\Actions\Procurement\Request\CreateRequestAction;
use App\Actions\Procurement\Request\DeleteRequestAction;
use App\Actions\Procurement\Request\UpdateRequestAction;
use App\Data\ProcurementRequestData;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Common\DataResource;
use App\Http\Resources\V1\Crm\ProcurementRequestResource;
use App\Models\ProcurementRequest;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;

class ProcurementRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = QueryBuilder::for(ProcurementRequest::query()->accessibleToUser(user()))
            ->with([
                'ticket:id,title', 'facility:id,name', 'expenseType:id,name', 'owner',
                'expenseSubType:id,name', 'contextFile', 'asset:id,name'
            ])
            ->allowedFilters([
                'id', 'title', 'ticket_id', 'facility_id', 'asset_id', 'expense_type_id', 'expense_sub_type_id', 'created_at',
                'priority', 'type'
            ])
            ->allowedSorts(['id', 'title', 'type', 'created_at', 'priority'])
            ->paginate($request->get('per_page', config('app.query.default_per_page')));

        return ProcurementRequestResource::collection($requests);
    }

    /**
     * @throws Exception
     */
    public function store(Request $request)
    {
        $this->authorize('create', ProcurementRequest::class);

        $procurementRequestData = ProcurementRequestData::from($request);

        DB::beginTransaction();
        try {
            $procurementRequest = (new CreateProcurementRequestAction())->execute($procurementRequestData);
            DB::commit();
            $procurementRequest->load([
                'ticket:id,title', 'facility:id,name', 'expenseType:id,name', 'owner',
                'expenseSubType:id,name', 'contextFile', 'uploads', 'asset:id,name'
            ]);

            return new DataResource([
                'message' => __("Procurement Request created successfully."),
                'procurementRequest' => ProcurementRequestResource::make($procurementRequest)
            ]);

        } catch (Exception $exception) {
            DB::rollBack();
            log_exception($exception, 'Error creating Procurement Request', $request->all());
            throw $exception; //new Exception(__("Error creating Procurement Request"));
        }
    }

    public function show(ProcurementRequest $procurementRequest)
    {
        return ProcurementRequestResource::make($procurementRequest->load([
            'ticket:id,title', 'facility:id,name', 'expenseType:id,name', 'owner',
            'expenseSubType:id,name', 'contextFile', 'uploads', 'asset:id,name',
            'steps:id,procurement_request_id,title,comment,status,reviewed_at,prompted_at,actor_id,actors_ids',
            'steps.actor', 'items.selectedVendor', 'items.item:id,name,stock_keeping_unit_id',
            'items.item.sku:id,name,symbol', 'items.item.taxType:id,name'
        ]));

    }

    /**
     * @throws Exception
     */
    public function update(Request $request, ProcurementRequest $procurementRequest)
    {
        $this->authorize('update', $procurementRequest);

        $procurementRequestData = ProcurementRequestData::from($request);

        DB::beginTransaction();
        try {
            $procurementRequest = (new UpdateProcurementRequestAction($procurementRequest))->execute($procurementRequestData);
            DB::commit();
            $procurementRequest->refresh()->load([
                'ticket:id,title', 'facility:id,name', 'expenseType:id,name', 'owner',
                'expenseSubType:id,name', 'contextFile', 'uploads', 'asset:id,name'
            ])->refresh();

            return new DataResource([
                'message' => __("Procurement Request updated successfully."),
                'procurementRequest' => ProcurementRequestResource::make($procurementRequest)
            ]);

        } catch (Exception $exception) {
            DB::rollBack();
            log_exception($exception, 'Error updating Procurement Request', $request->all());
            throw new Exception(__("Error updating Procurement Request"));
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(ProcurementRequest $procurementRequest)
    {
        $this->authorize('delete', $procurementRequest);

        DB::beginTransaction();
        try {
            (new DeleteProcurementRequestAction($procurementRequest))->execute();
            DB::commit();

            return new DataResource([
                'message' => __("Procurement Request deleted successfully."),
                'procurementRequest' => ProcurementRequestResource::make($procurementRequest)
            ]);

        } catch (Exception $exception) {
            DB::rollBack();
            log_exception($exception, 'Error deleting Procurement Request', $procurementRequest->all());
            throw new Exception(__("Error deleting Procurement Request"));
        }
    }
}
