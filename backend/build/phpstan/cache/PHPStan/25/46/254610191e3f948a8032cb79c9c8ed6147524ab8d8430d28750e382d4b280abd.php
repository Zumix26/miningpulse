<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateGatewayRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Requests\CreateGatewayRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-600c85d6305d64245495ce767601ea3ffefb63df52347d3f5b4a65732d559d6a',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Requests\\CreateGatewayRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateGatewayRequest.php',
      ),
    ),
    'namespace' => 'App\\Http\\Requests',
    'name' => 'App\\Http\\Requests\\CreateGatewayRequest',
    'shortName' => 'CreateGatewayRequest',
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
            'code' => '\'CreateGatewayRequest\'',
            'attributes' => 
            array (
              'startLine' => 13,
              'endLine' => 13,
              'startTokenPos' => 46,
              'startFilePos' => 238,
              'endTokenPos' => 46,
              'endFilePos' => 259,
            ),
          ),
          'required' => 
          array (
            'code' => '[\'hardware_id\', \'name\']',
            'attributes' => 
            array (
              'startLine' => 14,
              'endLine' => 14,
              'startTokenPos' => 52,
              'startFilePos' => 276,
              'endTokenPos' => 57,
              'endFilePos' => 298,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'hardware_id\', description: \'Уникальный идентификатор оборудования шлюза\', type: \'string\', maxLength: 255, example: \'GW-001-ABC123\'), new \\OpenApi\\Attributes\\Property(property: \'facility_id\', description: \'UUID объекта, на котором устанавливается этот шлюз\', type: \'string\', format: \'uuid\', example: \'019bac36-54b6-70dc-94c3-cea624a51791\'), new \\OpenApi\\Attributes\\Property(property: \'name\', description: \'Название шлюза\', type: \'string\', maxLength: 255, example: \'Gateway Floor 1\'), new \\OpenApi\\Attributes\\Property(property: \'status\', description: \'Статус шлюза\', type: \'string\', enum: [\'online\', \'offline\', \'maintenance\'], example: \'online\', nullable: true), new \\OpenApi\\Attributes\\Property(property: \'location\', description: \'Географическое расположение шлюза\', properties: [new \\OpenApi\\Attributes\\Property(property: \'latitude\', type: \'number\', format: \'float\', maximum: 90, minimum: -90, example: 50.4501), new \\OpenApi\\Attributes\\Property(property: \'longitude\', type: \'number\', format: \'float\', maximum: 180, minimum: -180, example: 30.5234)], type: \'object\', nullable: true)]',
            'attributes' => 
            array (
              'startLine' => 15,
              'endLine' => 55,
              'startTokenPos' => 63,
              'startFilePos' => 317,
              'endTokenPos' => 350,
              'endFilePos' => 1915,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 12,
    'endLine' => 76,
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
        'startLine' => 59,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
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
        'startLine' => 64,
        'endLine' => 75,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateGatewayRequest',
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