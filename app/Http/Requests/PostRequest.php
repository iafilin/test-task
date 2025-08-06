<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *     schema="PostRequest",
 *     title="Post Request",
 *     description="Request schema for creating/updating a post",
 *     required={"user_id", "body"},
 *     @OA\Property(property="user_id", type="integer", example=1),
 *     @OA\Property(property="body", type="string", example="This is the content of my post")
 * )
 */
class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ];
    }
}
