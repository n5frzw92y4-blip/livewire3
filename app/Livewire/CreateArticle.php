<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Forms\ArticleForm;

class CreateArticle extends Component
{
    public ArticleForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Article successfully created.');
        return $this->redirect('/admin/articles/create');
    }

    public function render()
    {
        return view('livewire.create-article')->layout('components.layouts.admin');
    }
}
