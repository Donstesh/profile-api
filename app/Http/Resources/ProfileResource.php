<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'display_name' => $this->display_name,
            'profile_image' => $this->profile_image,
            'alternate_phone' => $this->alternate_phone,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'timezone' => $this->timezone,
            'language' => $this->language,
        ];
    }
}