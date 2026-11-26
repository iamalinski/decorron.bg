<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

/**
 * Admin page that edits a single-row model (settings, home page content).
 *
 * @property-read Schema $form
 */
abstract class SingletonPage extends Page
{
    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** @return class-string<Model> */
    abstract protected static function modelClass(): string;

    protected function record(): Model
    {
        $class = static::modelClass();

        return $class::query()->first() ?? new $class;
    }

    public function mount(): void
    {
        $this->form->fill($this->record()->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->model($this->record())
            ->operation('edit')
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Запази промените')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky()->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $record = $this->record();
        $record->fill($data)->save();

        $this->form->model($record)->saveRelationships();

        Notification::make()->success()->title('Промените са запазени.')->send();
    }
}
