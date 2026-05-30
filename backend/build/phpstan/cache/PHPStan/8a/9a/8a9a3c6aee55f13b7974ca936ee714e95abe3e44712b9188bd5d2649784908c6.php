<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Resources/TrapEventResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Resources\TrapEventResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-9228ceff6f625d9b6f4f6c17685003d156bdd57c1d8ff27de72633de65523661',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Resources\\TrapEventResource',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Resources/TrapEventResource.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Http\\Resources',
    'name' => 'Infrastructure\\Http\\Resources\\TrapEventResource',
    'shortName' => 'TrapEventResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * @property TrapEvent $resource
 */',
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
            'code' => '\'TrapEventResource\'',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 16,
              'startTokenPos' => 48,
              'startFilePos' => 290,
              'endTokenPos' => 48,
              'endFilePos' => 308,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'id\', description: \'UUID события\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'trap_id\', description: \'UUID ловушки\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'caught_at\', description: \'Время срабатывания\', type: \'string\', format: \'date-time\', example: \'2024-01-01T12:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'battery_level\', description: \'Уровень заряда батареи (%)\', type: \'integer\', minimum: 0, maximum: 100, example: 85), new \\OpenApi\\Attributes\\Property(property: \'rssi\', description: \'Мощность сигнала (dBm)\', type: \'integer\', minimum: -120, maximum: 0, example: -65), new \\OpenApi\\Attributes\\Property(property: \'signal_quality\', description: \'Качество сигнала\', type: \'string\', enum: [\'excellent\', \'good\', \'fair\', \'poor\', \'very_poor\'], example: \'good\'), new \\OpenApi\\Attributes\\Property(property: \'has_weak_signal\', description: \'Слабый сигнал\', type: \'boolean\', example: false), new \\OpenApi\\Attributes\\Property(property: \'metadata\', description: \'Дополнительные метаданные\', type: \'object\', example: [\'battery_level\' => 85, \'rssi\' => -65]), new \\OpenApi\\Attributes\\Property(property: \'created_at\', description: \'Дата создания записи\', type: \'string\', format: \'date-time\', example: \'2024-01-01T12:00:01+00:00\')]',
            'attributes' => 
            array (
              'startLine' => 17,
              'endLine' => 32,
              'startTokenPos' => 54,
              'startFilePos' => 327,
              'endTokenPos' => 403,
              'endFilePos' => 1891,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 15,
    'endLine' => 50,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Http\\Resources\\Json\\JsonResource',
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
      'toArray' => 
      array (
        'name' => 'toArray',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Http\\Request',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 36,
            'endLine' => 36,
            'startColumn' => 29,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
        'startLine' => 36,
        'endLine' => 49,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Resources',
        'declaringClassName' => 'Infrastructure\\Http\\Resources\\TrapEventResource',
        'implementingClassName' => 'Infrastructure\\Http\\Resources\\TrapEventResource',
        'currentClassName' => 'Infrastructure\\Http\\Resources\\TrapEventResource',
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