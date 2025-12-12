<div class="max-w-2xl">
    @if($message)
        <div class="mb-4 p-4 rounded-lg {{ $messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
            {{ $message }}
        </div>
    @endif

    <form wire:submit.prevent="createBooking" class="space-y-4">
        <div>
            <label for="startDate" class="block text-sm font-medium text-gray-700 mb-2">
                Date de début
            </label>
            <input
                type="date"
                id="startDate"
                wire:model="startDate"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
            >
            @error('startDate')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="endDate" class="block text-sm font-medium text-gray-700 mb-2">
                Date de fin
            </label>
            <input
                type="date"
                id="endDate"
                wire:model="endDate"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
            >
            @error('endDate')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <button
            type="submit"
            wire:click="createBooking"
            class="w-full bg-primary hover:bg-secondary text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-300"
        >
            Réserver maintenant
        </button>
    </form>
</div>
