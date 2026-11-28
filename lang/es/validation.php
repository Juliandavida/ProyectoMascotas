<?php

return [

    'accepted'         => 'Debes aceptar el campo :attribute.',
    'boolean'          => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed'        => 'La confirmación de :attribute no coincide.',
    'current_password' => 'La contraseña actual es incorrecta.',
    'date'             => ':attribute no es una fecha válida.',
    'different'        => ':attribute y :other deben ser diferentes.',
    'email'            => ':attribute debe ser un correo electrónico válido.',
    'filled'           => 'El campo :attribute es obligatorio.',
    'image'            => ':attribute debe ser una imagen.',
    'in'               => 'El valor seleccionado en :attribute no es válido.',
    'integer'          => ':attribute debe ser un número entero.',
    'numeric'          => ':attribute debe ser un número.',
    'required'         => 'El campo :attribute es obligatorio.',
    'string'           => ':attribute debe ser texto.',
    'unique'           => 'Ya existe un registro con ese valor de :attribute.',
    'uploaded'         => 'No se pudo subir :attribute.',
    'before_or_equal'  => ':attribute debe ser una fecha anterior o igual a :date.',

    'mimes' => ':attribute debe ser un archivo de tipo: :values.',

    'max' => [
        'array'   => ':attribute no puede tener más de :max elementos.',
        'file'    => ':attribute no puede pesar más de :max kilobytes.',
        'numeric' => ':attribute no puede ser mayor que :max.',
        'string'  => ':attribute no puede superar los :max caracteres.',
    ],

    'min' => [
        'array'   => ':attribute debe tener al menos :min elementos.',
        'file'    => ':attribute debe pesar al menos :min kilobytes.',
        'numeric' => ':attribute debe ser al menos :min.',
        'string'  => ':attribute debe tener al menos :min caracteres.',
    ],

    'custom' => [],

    'attributes' => [
        'name'                  => 'nombre',
        'email'                 => 'correo electrónico',
        'password'              => 'contraseña',
        'password_confirmation' => 'confirmación de contraseña',
        'current_password'      => 'contraseña actual',
        'role'                  => 'rol',
        'species'               => 'especie',
        'breed'                 => 'raza',
        'sex'                   => 'sexo',
        'birth_date'            => 'fecha de nacimiento',
        'size'                  => 'tamaño',
        'description'           => 'descripción',
        'status'                => 'estado',
        'photo'                 => 'fotografía',
        'housing_type'          => 'tipo de vivienda',
        'has_other_pets'        => 'otras mascotas',
        'experience'            => 'experiencia',
        'message'               => 'motivo',
        'observations'          => 'observaciones',
        'weight'                => 'peso',
        'allergies'             => 'alergias',
        'medical_conditions'    => 'condiciones médicas',
        'vaccinations'          => 'vacunación',
        'sterilized'            => 'esterilización',
    ],

];
