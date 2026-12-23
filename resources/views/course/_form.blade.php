@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    name="name"
    label="Name"
    :value="$course->name"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course->duration"
    required
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee"
    required
/>

<x-form-select name="difficulty" label="Difficulty" required>
    @php
        $selectedDifficulty = old(
            'difficulty',
            $course->difficulty?->value ?? \App\Enums\Difficulty::EASY->value,
        );
    @endphp

    @foreach (\App\Enums\Difficulty::cases() as $level)
        <option
            value="{{ $level->value }}"
            @selected($selectedDifficulty === $level->value)
        >
            {{ ucfirst(strtolower($level->value)) }}
        </option>
    @endforeach
</x-form-select>

<div class="flex items-center gap-3">
    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
        @checked(old('is_active', $course->is_active))
    >

    <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
</div>