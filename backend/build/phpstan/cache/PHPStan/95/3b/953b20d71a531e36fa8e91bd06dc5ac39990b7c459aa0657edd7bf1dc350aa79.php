<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateFacilityRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Requests\CreateFacilityRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-595c6e530fe05f9ed102f6a8cfd7dfecf8b73e78a09080f15eea8892b66af60d',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Requests\\CreateFacilityRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateFacilityRequest.php',
      ),
    ),
    'namespace' => 'App\\Http\\Requests',
    'name' => 'App\\Http\\Requests\\CreateFacilityRequest',
    'shortName' => 'CreateFacilityRequest',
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
            'code' => '\'CreateFacilityRequest\'',
            'attributes' => 
            array (
              'startLine' => 14,
              'endLine' => 14,
              'startTokenPos' => 51,
              'startFilePos' => 281,
              'endTokenPos' => 51,
              'endFilePos' => 303,
            ),
          ),
          'required' => 
          array (
            'code' => '[\'name\', \'address\', \'contact_person\', \'contact_phone\', \'type\', \'area\']',
            'attributes' => 
            array (
              'startLine' => 15,
              'endLine' => 15,
              'startTokenPos' => 57,
              'startFilePos' => 320,
              'endTokenPos' => 74,
              'endFilePos' => 389,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'name\', type: \'string\', maxLength: 255, example: \'Main Warehouse\'), new \\OpenApi\\Attributes\\Property(property: \'address\', type: \'object\', required: [\'street\', \'city\', \'postal_code\', \'country\'], properties: [new \\OpenApi\\Attributes\\Property(property: \'street\', type: \'string\', example: \'123 Main Street\'), new \\OpenApi\\Attributes\\Property(property: \'city\', type: \'string\', example: \'Kyiv\'), new \\OpenApi\\Attributes\\Property(property: \'postal_code\', type: \'string\', example: \'01001\'), new \\OpenApi\\Attributes\\Property(property: \'country\', type: \'string\', example: \'Ukraine\')]), new \\OpenApi\\Attributes\\Property(property: \'contact_person\', type: \'string\', example: \'John Doe\'), new \\OpenApi\\Attributes\\Property(property: \'contact_phone\', type: \'string\', example: \'+380501234567\'), new \\OpenApi\\Attributes\\Property(property: \'type\', type: \'string\', enum: [\'warehouse\', \'restaurant\', \'office\', \'retail\', \'industrial\'], example: \'warehouse\'), new \\OpenApi\\Attributes\\Property(property: \'area\', type: \'number\', format: \'float\', minimum: 0, example: 1500.5), new \\OpenApi\\Attributes\\Property(property: \'description\', type: \'string\', nullable: true, example: \'Main distribution center\'), new \\OpenApi\\Attributes\\Property(property: \'status\', type: \'string\', enum: [\'active\', \'inactive\'], nullable: true, example: \'active\'), new \\OpenApi\\Attributes\\Property(property: \'customer_id\', type: \'string\', format: \'uuid\', nullable: true, example: \'01963e34-e7bc-7890-b23c-000000000001\')]',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 36,
              'startTokenPos' => 80,
              'startFilePos' => 408,
              'endTokenPos' => 475,
              'endFilePos' => 1915,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 13,
    'endLine' => 63,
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
        'startLine' => 40,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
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
        'startLine' => 45,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateFacilityRequest',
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