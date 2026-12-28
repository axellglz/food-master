<?php

namespace App\Http\Requests;

use App\Models\Reserva;
use App\Services\AgendaReservas;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

# Valida el formulario público de reservas.
# El cupo NO se revisa aquí sino en AgendaReservas::reservar(), con candado,
# porque entre validar y guardar otra persona podría quitar el último lugar.
class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    # Limpia los datos antes de validar: quita espacios sobrantes y pone el email en minúsculas
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre'   => trim((string) $this->nombre),
            'email'    => mb_strtolower(trim((string) $this->email)),
            'telefono' => trim((string) $this->telefono),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $agenda = app(AgendaReservas::class);

        return [
            'nombre'      => ['required', 'string', 'min:3', 'max:100'],
            'email'       => ['required', 'email', 'max:150'],
            # Solo dígitos, espacios, +, - y paréntesis; entre 7 y 20 caracteres
            'telefono'    => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'fecha'       => ['required', 'date_format:Y-m-d', 'after_or_equal:' . $agenda->hoy(), 'before_or_equal:' . $agenda->fechaLimite()],
            'hora'        => ['required', 'date_format:H:i'],
            'personas'    => ['required', 'integer', 'min:1', 'max:' . config('reservas.max_personas')],
            'comentarios' => ['nullable', 'string', 'max:500'],
        ];
    }

    # after(): validaciones que dependen de varios campos a la vez; corren después de rules()
    public function after(): array
    {
        return [
            function (Validator $validator) {
                # Si la fecha o la hora ya tienen error, no tiene caso seguir revisando
                if ($validator->errors()->hasAny(['fecha', 'hora'])) {
                    return;
                }

                $agenda = app(AgendaReservas::class);

                if ($agenda->horasDelDia($this->fecha) === []) {
                    $validator->errors()->add('fecha', 'Ese día el restaurante está cerrado.');
                    return;
                }

                # La hora tiene que ser uno de los turnos del día y no haber pasado ya
                if (! in_array($this->hora, $agenda->horasReservables($this->fecha), true)) {
                    $validator->errors()->add('hora', 'Ese horario ya no está disponible. Elige otro de la lista.');
                    return;
                }

                # Evita reservas duplicadas de la misma persona en el mismo horario
                $duplicada = Reserva::activas()
                    ->where('email', $this->email)
                    ->whereDate('fecha', $this->fecha)
                    ->where('hora', $this->hora)
                    ->exists();

                if ($duplicada) {
                    $validator->errors()->add('hora', 'Ya tienes una reserva en ese horario.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre'      => 'nombre',
            'email'       => 'correo electrónico',
            'telefono'    => 'teléfono',
            'fecha'       => 'fecha',
            'hora'        => 'hora',
            'personas'    => 'número de personas',
            'comentarios' => 'comentarios',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                => 'El campo :attribute es obligatorio.',
            'nombre.min'              => 'El nombre debe tener al menos :min caracteres.',
            'nombre.max'              => 'El nombre no puede tener más de :max caracteres.',
            'email.email'             => 'Escribe un correo electrónico válido.',
            'email.max'               => 'El correo no puede tener más de :max caracteres.',
            'telefono.regex'          => 'Escribe un teléfono válido (solo números, espacios, + o -).',
            'fecha.date_format'       => 'La fecha no es válida.',
            'fecha.after_or_equal'    => 'La fecha no puede ser anterior a hoy.',
            'fecha.before_or_equal'   => 'Solo se puede reservar con hasta ' . config('reservas.dias_anticipacion') . ' días de anticipación.',
            'hora.date_format'        => 'Elige una hora de la lista.',
            'personas.integer'        => 'El número de personas debe ser un número entero.',
            'personas.min'            => 'La reserva debe ser al menos para :min persona.',
            'personas.max'            => 'Para grupos de más de :max personas, llámanos por teléfono.',
            'comentarios.max'         => 'Los comentarios no pueden tener más de :max caracteres.',
        ];
    }
}
