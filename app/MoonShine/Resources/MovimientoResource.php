<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Movimiento;
use MoonShine\UI\Fields\Text;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\ComponentContract;

/**
 * @extends ModelResource<Movimiento>
 */
class MovimientoResource extends ModelResource
{
    protected string $model = Movimiento::class;

    protected string $title = 'Movimientos';

     protected bool $createInModal = true;
 
    protected bool $editInModal = true;
 
    protected bool $detailInModal = false;
    
    /**
     * @return list<FieldContract>
     */
    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
             Text::make('Cantidad'),
            Text::make('Monto'),
            Text::make('Fecha'),
        ];
    }

    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                 Text::make('Cantidad'),
            Text::make('Monto'),
            Text::make('Fecha'),
            ])
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function detailFields(): iterable
    {
        return [
            ID::make(),
             Text::make('Cantidad'),
            Text::make('Monto'),
            Text::make('Fecha'),
        ];
    }

    /**
     * @param Movimiento $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
}
