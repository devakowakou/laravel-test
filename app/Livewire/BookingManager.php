<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Property;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class BookingManager extends Component
{
    public $propertyId;
    public $startDate;
    public $endDate;
    public $message = '';
    public $messageType = '';

    protected $rules = [
        'startDate' => 'required|date|after_or_equal:today',
        'endDate' => 'required|date|after:startDate',
    ];

    protected $messages = [
        'startDate.required' => 'La date de début est requise.',
        'startDate.after_or_equal' => 'La date de début doit être aujourd\'hui ou dans le futur.',
        'endDate.required' => 'La date de fin est requise.',
        'endDate.after' => 'La date de fin doit être après la date de début.',
    ];

    public function mount($propertyId)
    {
        $this->propertyId = $propertyId;
    }

    public function createBooking()
    {
        $this->validate();

        try {
            $property = Property::findOrFail($this->propertyId);

            // Créer la réservation
            Booking::create([
                'user_id' => Auth::id(),
                'property_id' => $this->propertyId,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ]);

            $this->message = 'Réservation effectuée avec succès !';
            $this->messageType = 'success';

            // Réinitialiser les champs
            $this->reset(['startDate', 'endDate']);

            // Dispatch event
            $this->dispatch('booking-created');

        } catch (\Exception $e) {
            $this->message = 'Une erreur est survenue lors de la réservation.';
            $this->messageType = 'error';
        }
    }

    public function render()
    {
        return view('livewire.booking-manager');
    }
}
