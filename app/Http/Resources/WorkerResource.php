<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
          'name'=> $this->name,
            'position'=>$this->position,
            'email'=>$this->email,
            'company'=>[
                'id'=>$this->company->id,
                'name'=>$this->company->name,
            ],
            'created_at'=>$this->created_at ? $this->created_at->format('d-m-Y H:m:s') : null,

        ];
    }
}
