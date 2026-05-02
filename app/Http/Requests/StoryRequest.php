<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoryRequest extends FormRequest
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
     
         
    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:image,video',
            'duration' => 'nullable|integer|min:3|max:60',
            'is_active' => 'boolean',
            'expires_at' => 'nullable|date',
            'user_id' => 'required|exists:users,id'
        ];
    
        return $rules;
    }
    
   public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $type = $this->input('type');
        
        if ($this->isMethod('POST')) {
            if ($type == 'image') {
                if (!$this->has('images')) {
                    $validator->errors()->add('images', 'Please select at least one image.');
                }
            } elseif ($type == 'video') {
                if (!$this->hasFile('video')) {
                    $validator->errors()->add('video', 'Please select a video file.');
                } else {
                    $video = $this->file('video');
                    if ($video && $video->getSize() > 2 * 1024 * 1024) {
                        $validator->errors()->add('video', 'Video must be less than 2MB.');
                    }
                }
            }
        }
    });
}

    
    
    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Story title is required.',
            'title.max' => 'Story title cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'type.required' => 'Please select story type.',
            'type.in' => 'Type must be either image or video.',
            'image.required' => 'Image is required for image stories.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Image must be jpeg, png, jpg, gif, or webp format.',
            'image.max' => 'Image size cannot exceed 5MB.',
            'video_url.required' => 'Video URL is required for video stories.',
            'video_url.url' => 'Please enter a valid URL.',
            'duration.min' => 'Duration must be at least 3 seconds.',
            'duration.max' => 'Duration cannot exceed 60 seconds.',
            'expires_at.after' => 'Expiry date must be in the future.',
            'user_id.required' => 'Please select a user.',
            'user_id.exists' => 'Selected user does not exist.'
        ];
    }
    
      public function attributes(): array
    {
        return [
            'title' => 'story title',
            'description' => 'description',
            'image' => 'image',
            'video_url' => 'video',
            'type' => 'type',
            'duration' => 'duration',
            'expires_at' => 'expiry date',
            'user_id' => 'user'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Automatically set user_id if not provided and user is authenticated
        if (!$this->user_id && auth()->check()) {
            $this->merge([
                'user_id' => auth()->id()
            ]);
        }

        // Clean up data
        $this->merge([
            'title' => strip_tags($this->title),
            'description' => strip_tags($this->description),
            'is_active' => $this->boolean('is_active'),
            'duration' => $this->duration ? (int) $this->duration : ($this->type == 'image' ? 5 : 15)
        ]);
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        // Set default expires_at if not provided
        if (!$this->expires_at) {
            $this->merge([
                'expires_at' => now()->addHours(24)
            ]);
        }
    }

}
