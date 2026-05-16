<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Requests/RegisterTrapEventRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Requests\RegisterTrapEventRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-2c927f259e155613edff66f44d8a64148d031d65cbea4d5fdfa453f4a3b47238',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Requests/RegisterTrapEventRequest.php',
      ),
    ),
    'namespace' => 'App\\Http\\Requests',
    'name' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
    'shortName' => 'RegisterTrapEventRequest',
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
            'code' => '\'RegisterTrapEventRequest\'',
            'attributes' => 
            array (
              'startLine' => 11,
              'endLine' => 11,
              'startTokenPos' => 36,
              'startFilePos' => 163,
              'endTokenPos' => 36,
              'endFilePos' => 188,
            ),
          ),
          'required' => 
          array (
            'code' => '[\'trap_id\', \'timestamp\', \'metadata\']',
            'attributes' => 
            array (
              'startLine' => 12,
              'endLine' => 12,
              'startTokenPos' => 42,
              'startFilePos' => 205,
              'endTokenPos' => 50,
              'endFilePos' => 240,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'trap_id\', description: \'UUID ловушки, которая сработала\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'timestamp\', description: \'Unix timestamp события срабатывания\', type: \'integer\', minimum: 0, example: 1704067200), new \\OpenApi\\Attributes\\Property(property: \'metadata\', description: \'Метаданные события\', required: [\'battery_level\', \'rssi\'], properties: [new \\OpenApi\\Attributes\\Property(property: \'battery_level\', description: \'Уровень заряда батареи в процентах\', type: \'integer\', maximum: 100, minimum: 0, example: 85), new \\OpenApi\\Attributes\\Property(property: \'rssi\', description: \'Мощность сигнала в dBm\', type: \'integer\', maximum: 0, minimum: -120, example: -65)], type: \'object\')]',
            'attributes' => 
            array (
              'startLine' => 13,
              'endLine' => 52,
              'startTokenPos' => 56,
              'startFilePos' => 259,
              'endTokenPos' => 264,
              'endFilePos' => 1660,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 10,
    'endLine' => 70,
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
        'startLine' => 56,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
        'implementingClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
        'currentClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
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
        'startLine' => 61,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
        'implementingClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
        'currentClassName' => 'App\\Http\\Requests\\RegisterTrapEventRequest',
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