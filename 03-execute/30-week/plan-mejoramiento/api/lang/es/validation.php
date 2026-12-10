<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'uuid' => 'El campo :attribute debe ser un identificador válido.',
    'exists' => 'El valor seleccionado para :attribute no existe.',
    'array' => 'El campo :attribute debe ser una lista.',
    'file' => 'El campo :attribute debe ser un archivo.',
    'mimes' => 'El archivo :attribute debe ser de tipo: :values.',
    'in' => 'El valor seleccionado para :attribute no es válido.',
    'date_format' => 'El campo :attribute debe tener el formato :format.',

    'min' => [
        'numeric' => 'El campo :attribute debe ser mayor o igual a :min.',
        'file' => 'El archivo :attribute debe pesar al menos :min KB.',
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'array' => 'El campo :attribute debe contener al menos :min elementos.',
    ],

    'max' => [
        'numeric' => 'El campo :attribute no debe superar :max.',
        'file' => 'El archivo :attribute no debe pesar más de :max KB.',
        'string' => 'El campo :attribute no debe superar :max caracteres.',
        'array' => 'El campo :attribute no debe contener más de :max elementos.',
    ],

    'custom' => [],

    'attributes' => [
        'username' => 'usuario',
        'password' => 'contraseña',
        'q' => 'búsqueda',
        'name' => 'nombre',
        'designer' => 'diseñador',
        'reference' => 'referencia',
        'category_id' => 'categoría',
        'total_units' => 'unidades totales',
        'full_name' => 'nombre completo',
        'document_number' => 'número de documento',
        'customer_id' => 'cliente',
        'items' => 'trajes',
        'items.*.costume_id' => 'traje',
        'role' => 'rol',
        'file' => 'imagen',
        'from' => 'fecha inicial',
        'to' => 'fecha final',
        'status' => 'estado',
    ],
];
