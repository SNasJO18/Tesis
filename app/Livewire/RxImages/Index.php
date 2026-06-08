<?php

namespace App\Livewire\RxImages;

use Livewire\Component;
use App\Models\RxImage;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingRxImageDeletion = false;
    public $rxImageIdBeingDeleted;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = RxImage::query()
            ->where(function($q) {
                $q->where('rx_images_history', 'like', '%'.$this->search.'%')
                  ->orWhereHas('patient', function($query) {
                      $query->where('first_name', 'like', '%'.$this->search.'%')
                            ->orWhere('last_name', 'like', '%'.$this->search.'%');
                  });
            })
            ->with(['patient', 'student', 'teacher']);

        // Filtrado por rol
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->hasRole('profesor')) {
            $query->where('teacher_user_id', $user->id);
        } elseif ($user->hasRole('estudiante')) {
            $query->where('student_user_id', $user->id);
        }
        // Super admin ve todo sin filtro adicional

        $rxImages = $query->paginate(10);

        return view('livewire.rx-images.index', ['rxImages' => $rxImages]);
    }

    public function confirmRxImageDeletion($rxImageId)
    {
        $this->confirmingRxImageDeletion = true;
        $this->rxImageIdBeingDeleted = $rxImageId;
    }

    public function deleteRxImage()
    {
        $rxImage = RxImage::findOrFail($this->rxImageIdBeingDeleted);
        
        // Verificar permisos antes de eliminar
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && 
            !($user->hasRole('profesor') && $rxImage->teacher_user_id == $user->id) && 
            !($user->hasRole('estudiante') && $rxImage->student_user_id == $user->id)) {
            abort(403, 'No tienes permiso para eliminar esta imagen');
        }

        // Eliminar el registro (el evento deleting en el modelo se encargará de las imágenes)
        $rxImage->delete();
        
        $this->confirmingRxImageDeletion = false;
        $this->rxImageIdBeingDeleted = null;

        session()->flash('message', __(':name eliminado correctamente.', ['name' => __('RX Image')]));
    }

    public function toggleTeacherSeal($rxImageId)
    {
        $rxImage = RxImage::findOrFail($rxImageId);
        
        // Solo profesores y super-admin pueden sellar
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && !$user->hasRole('profesor')) {
            abort(403, 'No tienes permiso para realizar esta acción');
        }

        $rxImage->update(['teacher_seal' => !$rxImage->teacher_seal]);
        
        session()->flash('message', 'Sello del profesor actualizado correctamente.');
    }
}