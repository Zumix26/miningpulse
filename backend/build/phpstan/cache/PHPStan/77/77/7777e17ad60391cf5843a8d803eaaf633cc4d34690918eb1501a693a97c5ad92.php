<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Resources/GatewayResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Resources\GatewayResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-31aa382d14e7ecd36c9352a371c1aea177d16290e827e3d34026c2614d352871',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Resources\\GatewayResource',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Resources/GatewayResource.php',
      ),
    ),
    'namespace' => 'App\\Http\\Resources',
    'name' => 'App\\Http\\Resources\\GatewayResource',
    'shortName' => 'GatewayResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * @property Gateway $resource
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
            'code' => '\'GatewayResource\'',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 16,
              'startTokenPos' => 48,
              'startFilePos' => 275,
              'endTokenPos' => 48,
              'endFilePos' => 291,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'id\', description: \'UUID шлюза\', type: \'string\', format: \'uuid\', example: \'9d4e1c45-6b2a-4f8e-9c7d-3a1b5e8f4d2c\'), new \\OpenApi\\Attributes\\Property(property: \'hardware_id\', description: \'Идентификатор оборудования\', type: \'string\', example: \'GW-001-ABC123\'), new \\OpenApi\\Attributes\\Property(property: \'facility_id\', description: \'UUID объекта\', type: \'string\', format: \'uuid\', example: \'019bac36-54b6-70dc-94c3-cea624a51791\'), new \\OpenApi\\Attributes\\Property(property: \'name\', description: \'Название шлюза\', type: \'string\', example: \'Gateway Floor 1\'), new \\OpenApi\\Attributes\\Property(property: \'location\', description: \'Координаты расположения\', properties: [new \\OpenApi\\Attributes\\Property(property: \'latitude\', type: \'number\', format: \'float\', example: 50.4501), new \\OpenApi\\Attributes\\Property(property: \'longitude\', type: \'number\', format: \'float\', example: 30.5234)], type: \'object\'), new \\OpenApi\\Attributes\\Property(property: \'status\', description: \'Статус шлюза\', type: \'string\', enum: [\'online\', \'offline\', \'maintenance\'], example: \'online\'), new \\OpenApi\\Attributes\\Property(property: \'is_online\', description: \'Онлайн статус\', type: \'boolean\', example: true), new \\OpenApi\\Attributes\\Property(property: \'last_seen_at\', description: \'Время последней активности\', type: \'string\', format: \'date-time\', example: \'2024-01-01T12:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'created_at\', description: \'Дата создания\', type: \'string\', format: \'date-time\', example: \'2024-01-01T10:00:00+00:00\'), new \\OpenApi\\Attributes\\Property(property: \'updated_at\', description: \'Дата обновления\', type: \'string\', format: \'date-time\', example: \'2024-01-01T12:00:00+00:00\')]',
            'attributes' => 
            array (
              'startLine' => 17,
              'endLine' => 36,
              'startTokenPos' => 54,
              'startFilePos' => 310,
              'endTokenPos' => 452,
              'endFilePos' => 2168,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 15,
    'endLine' => 55,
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
            'startLine' => 40,
            'endLine' => 40,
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
        'startLine' => 40,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Resources',
        'declaringClassName' => 'App\\Http\\Resources\\GatewayResource',
        'implementingClassName' => 'App\\Http\\Resources\\GatewayResource',
        'currentClassName' => 'App\\Http\\Resources\\GatewayResource',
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