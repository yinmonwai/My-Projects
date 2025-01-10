<?php

namespace App\Livewire;

use App\Models\FrequentlyAskedQuestion as ModelsFrequentlyAskedQuestion;
use Livewire\Attributes\Computed;
use Livewire\Component;

class FrequentlyAskedQuestion extends Component
{
    // public $showHideStatus = false;
    // public $createModalStatus = false;
    // public $question = '';
    // public $answer = '';
    // public $updateQuestion = '';
    // public $updateAnswer = '';
    // public $id;
    // public $accordion = [];
    // public $updateModalStatus = false;

    // #[Computed]
    // public function frequentlyAskedQuestion() {
    //     $frequentlyAskedQuestion = ModelsFrequentlyAskedQuestion::get();
    //     return $frequentlyAskedQuestion;
    // }

    // #[Computed]
    // public function editQuestionAndAnswer() {
    //     $questionAndAnswer = ModelsFrequentlyAskedQuestion::findOrFail($this->id);
    //     return $questionAndAnswer;
    // }

    // public function accordionControl($id) {
    //     $this->accordion[$id] = !$this->accordion[$id];
    //     $this->id = $id;
    // }

    // public function openCreateModal() {
    //     $this->createModalStatus = true;
    // }

    // public function closeCreatemodal() {
    //     $this->createModalStatus = false;
    // }

    // public function save() {
    //     ModelsFrequentlyAskedQuestion::create([
    //         'question' => $this->question,
    //         'answer' => $this->answer,
    //     ]);
    //     $this->initialAccordion();
    //     $this->reset('question', 'answer');
    //     $this->dispatch('createSuccess')->to(SuccessAlert::class);
    // }

    // public function openEditModal($id) {
    //     $this->id = $id;
    //     $this->updateModalStatus = true;
    //     $this->question = $this->editQuestionAndAnswer()->question;
    //     $this->answer = $this->editQuestionAndAnswer()->answer;
    // }

    // public function closeUpdateModal() {
    //     $this->updateModalStatus = false;
    // }

    // public function update() {
    //     $this->editQuestionAndAnswer()->update([
    //         'question' => $this->updateQuestion,
    //         'answer' => $this->updateAnswer,
    //     ]);
    //     $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    // }

    // public function delete($id) {
    //     ModelsFrequentlyAskedQuestion::where('id', $id)->delete();
    // }
    
    // private function initialAccordion() {
    //     foreach ($this->frequentlyAskedQuestion() as $item) {
    //         $this->accordion[$item->id] = false;
    //     }
    // }

    // public function mount() {
    //     $this->initialAccordion();
    // }

    public function render()
    {
        return view('livewire.frequently-asked-question');
    }
}
