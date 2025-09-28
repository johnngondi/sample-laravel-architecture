<?php

namespace App\Http\Resources\V1\Crm;

use App\Http\Resources\V1\Common\ExpenseTypeResource;
use App\Http\Resources\V1\Common\TicketResource;
use App\Http\Resources\V1\Common\UploadResource;
use App\Http\Resources\V1\Common\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProcurementRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'type' => $this->whenHas('type', $this->resource->type),
            'title' => $this->whenHas('title', $this->resource->title),
            'description' => $this->whenHas('description', $this->resource->description),
            'ticket' => TicketResource::make($this->whenLoaded('ticket')),
            'is_emergency' => $this->whenHas('is_emergency'),
            'require_site_visit' => $this->whenHas('require_site_visit'),
            'site_visit_instructions' => $this->whenHas('site_visit_instructions'),
            'priority' => $this->whenHas('priority', $this->resource->priority?->get()),
            'facility' => FacilityResource::make($this->whenLoaded('facility')),
            'asset' => AssetResource::make($this->whenLoaded('asset')),
            'owner' => UserResource::make($this->whenLoaded('owner')),
            'expenseType' => ExpenseTypeResource::make($this->whenLoaded('expenseType')),
            'expenseSubType' => ExpenseSubTypeResource::make($this->whenLoaded('expenseSubType')),
            'contextFile' => UploadResource::make($this->whenLoaded('contextFile')),
            'context_information' => $this->whenHas('context_information', $this->resource->context_information),
            'status' => $this->whenHas('status', $this->resource->status?->get()),
            'deadline' => $this->whenHas('deadline', [
                'raw' => $this->resource->deadline,
                'formatted' => $this->resource->deadline?->format('d M, Y'),
                'diff' => $this->resource->deadline?->diffForHumans()
            ]),
            'created' => $this->whenHas('created_at', [
                'raw' => $this->resource->created_at,
                'formatted' => $this->resource->created_at?->format('d M, Y'),
                'diff' => $this->resource->created_at?->diffForHumans()
            ]),
            'uploads' => UploadResource::collection($this->whenLoaded('uploads')),
            'steps' => ProcurementRequestStepResource::collection($this->whenLoaded('steps')),
            'items' => ProcurementRequestItemResource::collection($this->whenLoaded('items'))
        ];
    }
}
