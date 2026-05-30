<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Requests/CreateGatewayRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Requests\CreateGatewayRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-878ca173ca3854067b6ad0f7d5ce72631d0958073533d937365c1eca925ca1b6',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Requests/CreateGatewayRequest.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Http\\Requests',
    'name' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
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
              'startLine' => 11,
              'endLine' => 11,
              'startTokenPos' => 36,
              'startFilePos' => 174,
              'endTokenPos' => 36,
              'endFilePos' => 195,
            ),
          ),
          'required' => 
          array (
            'code' => '[\'hardware_id\', \'name\']',
            'attributes' => 
            array (
              'startLine' => 12,
              'endLine' => 12,
              'startTokenPos' => 42,
              'startFilePos' => 212,
              'endTokenPos' => 47,
              'endFilePos' => 234,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'hardware_id\', description: \'Уникальный идентификатор оборудования шлюза\', type: \'string\', maxLength: 255, example: \'GW-001-ABC123\'), new \\OpenApi\\Attributes\\Property(property: \'building_id\', description: \'UUID здания, в котором устанавливается этот шлюз\', type: \'string\', format: \'uuid\', example: \'019bac36-54b6-70dc-94c3-cea624a51791\', nullable: true), new \\OpenApi\\Attributes\\Property(property: \'name\', description: \'Название шлюза\', type: \'string\', maxLength: 255, example: \'Gateway Floor 1\'), new \\OpenApi\\Attributes\\Property(property: \'status\', description: \'Статус шлюза\', type: \'string\', enum: [\'online\', \'offline\', \'maintenance\'], example: \'online\', nullable: true), new \\OpenApi\\Attributes\\Property(property: \'location\', description: \'Географическое расположение шлюза\', properties: [new \\OpenApi\\Attributes\\Property(property: \'latitude\', type: \'number\', format: \'float\', maximum: 90, minimum: -90, example: 50.4501), new \\OpenApi\\Attributes\\Property(property: \'longitude\', type: \'number\', format: \'float\', maximum: 180, minimum: -180, example: 30.5234)], type: \'object\', nullable: true)]',
            'attributes' => 
            array (
              'startLine' => 13,
              'endLine' => 54,
              'startTokenPos' => 53,
              'startFilePos' => 253,
              'endTokenPos' => 346,
              'endFilePos' => 1875,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 10,
    'endLine' => 69,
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
        'startLine' => 58,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Requests',
        'declaringClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
        'implementingClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
        'currentClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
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
        'startLine' => 63,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Requests',
        'declaringClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
        'implementingClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
        'currentClassName' => 'Infrastructure\\Http\\Requests\\CreateGatewayRequest',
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