<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Resources/TrapResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Resources\TrapResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-5ca027b15a43118bf313d320a70fc09a80834f21c949b955101e6df56b4fc941',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Resources\\TrapResource',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Resources/TrapResource.php',
      ),
    ),
    'namespace' => 'App\\Http\\Resources',
    'name' => 'App\\Http\\Resources\\TrapResource',
    'shortName' => 'TrapResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * @property Trap $resource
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
            'code' => '\'TrapResource\'',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 16,
              'startTokenPos' => 48,
              'startFilePos' => 269,
              'endTokenPos' => 48,
              'endFilePos' => 282,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'id\', description: \'UUID ловушки\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'hardware_id\', description: \'Идентификатор оборудования\', type: \'string\', example: \'TRAP-001-XYZ789\'), new \\OpenApi\\Attributes\\Property(property: \'gateway_id\', description: \'UUID шлюза\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'name\', description: \'Название ловушки\', type: \'string\', example: \'Trap Kitchen Area\'), new \\OpenApi\\Attributes\\Property(property: \'type\', description: \'Тип ловушки\', type: \'string\', enum: [\'rat\', \'mouse\', \'insect\'], example: \'rat\'), new \\OpenApi\\Attributes\\Property(property: \'status\', description: \'Статус ловушки\', type: \'string\', enum: [\'active\', \'inactive\', \'maintenance\', \'faulty\'], example: \'active\'), new \\OpenApi\\Attributes\\Property(property: \'location\', description: \'Координаты расположения\', properties: [new \\OpenApi\\Attributes\\Property(property: \'latitude\', type: \'number\', format: \'float\', example: 50.4501), new \\OpenApi\\Attributes\\Property(property: \'longitude\', type: \'number\', format: \'float\', example: 30.5234)], type: \'object\'), new \\OpenApi\\Attributes\\Property(property: \'battery_level\', description: \'Уровень заряда батареи (%)\', type: \'integer\', minimum: 0, maximum: 100, example: 85), new \\OpenApi\\Attributes\\Property(property: \'is_low_battery\', description: \'Низкий заряд батареи\', type: \'boolean\', example: false), new \\OpenApi\\Attributes\\Property(property: \'is_operational\', description: \'Операционный статус\', type: \'boolean\', example: true), new \\OpenApi\\Attributes\\Property(property: \'total_catches\', description: \'Общее количество срабатываний\', type: \'integer\', minimum: 0, example: 42), new \\OpenApi\\Attributes\\Property(property: \'last_event_at\', description: \'Время последнего события\', type: \'string\', format: \'date-time\', nullable: true, example: \'2024-01-01T12:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'created_at\', description: \'Дата создания\', type: \'string\', format: \'date-time\', example: \'2024-01-01T10:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'updated_at\', description: \'Дата обновления\', type: \'string\', format: \'date-time\', example: \'2024-01-01T12:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'deleted_at\', description: \'Дата удаления\', type: \'string\', format: \'date-time\', nullable: true, example: null)]',
            'attributes' => 
            array (
              'startLine' => 17,
              'endLine' => 41,
              'startTokenPos' => 54,
              'startFilePos' => 301,
              'endTokenPos' => 650,
              'endFilePos' => 2996,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 15,
    'endLine' => 65,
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
            'startLine' => 45,
            'endLine' => 45,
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
        'startLine' => 45,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Resources',
        'declaringClassName' => 'App\\Http\\Resources\\TrapResource',
        'implementingClassName' => 'App\\Http\\Resources\\TrapResource',
        'currentClassName' => 'App\\Http\\Resources\\TrapResource',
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