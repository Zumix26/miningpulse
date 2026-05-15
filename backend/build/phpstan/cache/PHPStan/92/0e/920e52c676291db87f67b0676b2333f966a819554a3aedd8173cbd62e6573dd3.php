<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateCustomerRequest.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Requests\CreateCustomerRequest
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-03ca05e950d799c1005937277d7c2fb12fabf5babec8f041e4bb98b779f17ad7',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Requests\\CreateCustomerRequest',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Requests/CreateCustomerRequest.php',
      ),
    ),
    'namespace' => 'App\\Http\\Requests',
    'name' => 'App\\Http\\Requests\\CreateCustomerRequest',
    'shortName' => 'CreateCustomerRequest',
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
            'code' => '\'CreateCustomerRequest\'',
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
            'code' => '[\'name\', \'email\', \'phone\', \'type\', \'billing_address\']',
            'attributes' => 
            array (
              'startLine' => 15,
              'endLine' => 15,
              'startTokenPos' => 57,
              'startFilePos' => 320,
              'endTokenPos' => 71,
              'endFilePos' => 372,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'name\', type: \'string\', maxLength: 255, example: \'ACME Corporation\'), new \\OpenApi\\Attributes\\Property(property: \'email\', type: \'string\', format: \'email\', example: \'info@acme.com\'), new \\OpenApi\\Attributes\\Property(property: \'phone\', type: \'string\', maxLength: 50, example: \'+380501234567\'), new \\OpenApi\\Attributes\\Property(property: \'type\', type: \'string\', enum: [\'individual\', \'company\'], example: \'company\'), new \\OpenApi\\Attributes\\Property(property: \'billing_address\', type: \'object\', required: [\'street\', \'city\', \'postal_code\', \'country\'], properties: [new \\OpenApi\\Attributes\\Property(property: \'street\', type: \'string\', example: \'123 Business Ave\'), new \\OpenApi\\Attributes\\Property(property: \'city\', type: \'string\', example: \'Kyiv\'), new \\OpenApi\\Attributes\\Property(property: \'postal_code\', type: \'string\', example: \'01001\'), new \\OpenApi\\Attributes\\Property(property: \'country\', type: \'string\', example: \'Ukraine\')]), new \\OpenApi\\Attributes\\Property(property: \'tax_number\', type: \'string\', nullable: true, example: \'1234567890\'), new \\OpenApi\\Attributes\\Property(property: \'notes\', type: \'string\', nullable: true, example: \'Premium customer\'), new \\OpenApi\\Attributes\\Property(property: \'status\', type: \'string\', enum: [\'active\', \'inactive\'], nullable: true, example: \'active\')]',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 35,
              'startTokenPos' => 77,
              'startFilePos' => 391,
              'endTokenPos' => 434,
              'endFilePos' => 1729,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 13,
    'endLine' => 61,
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
        'startLine' => 39,
        'endLine' => 42,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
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
        'startLine' => 44,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Requests',
        'declaringClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
        'implementingClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
        'currentClassName' => 'App\\Http\\Requests\\CreateCustomerRequest',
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