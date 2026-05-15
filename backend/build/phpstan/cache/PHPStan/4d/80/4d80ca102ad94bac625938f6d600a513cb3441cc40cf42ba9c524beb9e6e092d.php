<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateTrapRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Requests\CreateTrapRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-ada23ca937643e719959f1a35adfdd0288961cd001ae55d0ccf950e32167a867',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Requests\\CreateTrapRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateTrapRequest.php',
      ),
    ),
    'namespace' => 'App\\Http\\Requests',
    'name' => 'App\\Http\\Requests\\CreateTrapRequest',
    'shortName' => 'CreateTrapRequest',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
      0 => 
      array (
        'name' => 'OpenApi\\Attributes\\Schema',
        'isRepeated' => false,
        'arguments' => 
        array (
          'schema' => 
          array (
            'code' => '\'CreateTrapRequest\'',
            'attributes' => 
            array (
              'startLine' => 14,
              'endLine' => 14,
              'startTokenPos' => 51,
              'startFilePos' => 273,
              'endTokenPos' => 51,
              'endFilePos' => 291,
            ),
          ),
          'required' => 
          array (
            'code' => '[\'hardware_id\', \'gateway_id\', \'name\', \'type\']',
            'attributes' => 
            array (
              'startLine' => 15,
              'endLine' => 15,
              'startTokenPos' => 57,
              'startFilePos' => 308,
              'endTokenPos' => 68,
              'endFilePos' => 352,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'hardware_id\', description: \'Уникальный идентификатор оборудования ловушки\', type: \'string\', maxLength: 255, example: \'TRAP-001-XYZ789\'), new \\OpenApi\\Attributes\\Property(property: \'gateway_id\', description: \'UUID шлюза, к которому подключена ловушка\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'name\', description: \'Название ловушки\', type: \'string\', maxLength: 255, example: \'Trap Kitchen Area\'), new \\OpenApi\\Attributes\\Property(property: \'type\', description: \'Тип ловушки\', type: \'string\', enum: [\'rat\', \'mouse\', \'insect\'], example: \'rat\'), new \\OpenApi\\Attributes\\Property(property: \'status\', description: \'Статус ловушки\', type: \'string\', enum: [\'active\', \'inactive\', \'maintenance\', \'faulty\'], example: \'active\', nullable: true), new \\OpenApi\\Attributes\\Property(property: \'location\', description: \'Географическое расположение ловушки\', properties: [new \\OpenApi\\Attributes\\Property(property: \'latitude\', type: \'number\', format: \'float\', maximum: 90, minimum: -90, example: 50.4501), new \\OpenApi\\Attributes\\Property(property: \'longitude\', type: \'number\', format: \'float\', maximum: 180, minimum: -180, example: 30.5234)], type: \'object\', nullable: true)]',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 63,
              'startTokenPos' => 74,
              'startFilePos' => 371,
              'endTokenPos' => 409,
              'endFilePos' => 2199,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 13,
    'endLine' => 85,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Foundation\\Http\\FormRequest',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'authorize' => 
      array (
        'name' => 'authorize',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 67,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'aliasName' => NULL,
      ),
      'rules' => 
      array (
        'name' => 'rules',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 72,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateTrapRequest',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));