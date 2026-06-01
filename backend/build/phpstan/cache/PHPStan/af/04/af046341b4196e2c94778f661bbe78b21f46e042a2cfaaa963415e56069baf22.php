<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Requests/RegisterTrapEventRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Requests\RegisterTrapEventRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-23286b498d1ceb789d8f1db1d0a5df0eff25ca8db7575d313ed09344b268ffb5',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Requests/RegisterTrapEventRequest.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Http\\Requests',
    'name' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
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
              'startFilePos' => 174,
              'endTokenPos' => 36,
              'endFilePos' => 199,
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
              'startFilePos' => 216,
              'endTokenPos' => 50,
              'endFilePos' => 251,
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
              'startFilePos' => 270,
              'endTokenPos' => 264,
              'endFilePos' => 1671,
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
        'namespace' => 'Infrastructure\\Http\\Requests',
        'declaringClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
        'implementingClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
        'currentClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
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
        'namespace' => 'Infrastructure\\Http\\Requests',
        'declaringClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
        'implementingClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
        'currentClassName' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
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