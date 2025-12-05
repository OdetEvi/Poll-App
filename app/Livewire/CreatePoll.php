<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Poll;

class CreatePoll extends Component
{
    public $title;
    public $options = [''];

    protected $rules = [
        'title' => 'required|string|max:255|min:3',
        'options' => 'required|array|min:2',
        'options.*' => 'required|string|max:255|min:3',
    ];
    
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected $messages = [
       'options.*' => 'Option must be at least 3 characters long',];

    public function render()
    {
        return view('livewire.create-poll');
    }

    public function addOption()
    {
        $this->options[] = '';
        $this->resetValidation('options');
    }

    public function removeOption($index)
    {
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }

    public function createPoll()
    { 
        $this->validate();
        Poll::create([
            'title' => $this->title,
        ])->options()->createMany(collect($this->options)->map(function ($option) {
            return ['option' => $option];
        })->all());
        $this->reset('title', 'options');
        $this->dispatch('pollCreated');
    }
}
