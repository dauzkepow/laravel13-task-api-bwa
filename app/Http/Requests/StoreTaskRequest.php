<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;
use App\Models\Task;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // pilih false jika sudah implementasi authentication
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'], // wajib diisi (required), harus string, maksimal 255 karakter.
            'description' => ['nullable', 'string', 'max:5000'], // boleh kosong, maksimal 5000 karakter
            'status' => ['sometimes', 'string', 'in:pending,in_progress,completed'], // salah satu nilai yang valid
            'due_date' => ['nullable', 'date', 'after_or_equal:today'], // boleh kosong, jika diisi harus format date dan tidak boleh di masa lalu.
            'priority' => ['sometimes', 'integer', 'min:1', 'max:5'], // optional, integer antara 1-5.
        ];
    }

    // custom message for validation rules yang lebih user-friendly
    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required',
            'title.max' => 'Task title cannot exceed 255 characters',
            'status.in' => 'Status must be one of: pending, in_progress, completed',
            'due_date.after_or_equal' => 'Due date cannot be in the past',
            'priority.min' => 'Priority must be between 1 and 5',
            'priority.max' => 'Priority must be between 1 and 5',
        ];
    }

    // Prepare data for validation, dijalankan sebelum validasi, set default value status dan default priority
    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->status ?? Task::STATUS_PENDING,
            'priority' => $this->priority ?? 1,
        ]);
    }
}
