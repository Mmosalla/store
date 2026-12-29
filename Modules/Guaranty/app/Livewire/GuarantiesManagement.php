<?php

namespace Modules\Guaranty\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Modules\Guaranty\Models\Guaranty;

class GuarantiesManagement extends Component
{
    use WithPagination;

    public $EditIndex;

    public $search;

    public $title;


    public function createGuaranty(): void
    {
        $this->validate([
            'title' => [
                'required',
                'unique:brands,title',
            ],
        ]);
        Guaranty::query()->create([
            'title' => $this->title,
            'slug' => make_slug($this->title),
        ]);
        $this->reset(['title']);
        $this->dispatch('guarantyCreated', message: 'گارانتی با موفقیت ساخته شد');
    }

    public function editGuaranty($guarantyId): void
    {
        $this->EditIndex = $guarantyId;
        $guaranty = Guaranty::query()->findOrFail($guarantyId);
        $this->title = $guaranty->title;
    }

    public function updateGuaranty(): void
    {
        $guaranty = Guaranty::query()
            ->findOrFail($this->EditIndex);
        if ($guaranty) {
            $this->validate([
                'title' => [
                    'required',
                    'unique:guaranties,title,' . $guaranty->id,
                ],
            ]);
            $guaranty->update([
                'title' => $this->title,
                'slug' => make_slug($this->title),
            ]);
            $this->reset(['title', 'EditIndex']);
            $this->dispatch('guarantyUpdated', message: 'گارانتی ویرایش شد');
            return;
        } else {
            $this->dispatch('guarantyNotFound', message: 'گارانتی پیدا نشد');
            return;
        }
    }


    #[On('deleteGuaranty')]
    public function delete($guarantyId): void
    {
        $guaranty = Guaranty::query()->find($guarantyId);

        if (!$guaranty) {
            $this->dispatch('guarantyNotFound', message: 'گارانتی پیدا نشد');
            return;
        }
        $guaranty->delete();
        $this->reset(['title', 'EditIndex']);
        $this->dispatch('guarantyDeleted', message: 'گارانتی حذف شد');
    }

    #[Computed]
    public function guaranties()
    {
        return Guaranty::query()
            ->paginate(10);
    }

    public function searchData(): void
    {
        $this->guaranties = Guaranty::query()
            ->where('title', 'like', '%' . $this->search . '%')
            ->paginate('10');
    }


    #[Layout('dashboard::components.layouts.master'), Title('مدیریت گارانتی ها')]
    public function render(): view
    {
        return view('guaranty::livewire.guaranties-management');
    }
}
