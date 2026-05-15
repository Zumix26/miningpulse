<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Resources/CustomerWithFacilitiesResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Resources\CustomerWithFacilitiesResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-1161eb4ba2a9956239020be83b73e31f284cfd8e06211c1d69cfc39eb7738f2f',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Resources\\CustomerWithFacilitiesResource',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Resources/CustomerWithFacilitiesResource.php',
      ),
    ),
    'namespace' => 'App\\Http\\Resources',
    'name' => 'App\\Http\\Resources\\CustomerWithFacilitiesResource',
    'shortName' => 'CustomerWithFacilitiesResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * @property array{customer: Customer, facilities: array, facilities_count: int} $resource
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
            'code' => '\'CustomerWithFacilitiesResource\'',
            'attributes' => 
            array (
              'startLine' => 17,
              'endLine' => 17,
              'startTokenPos' => 53,
              'startFilePos' => 359,
              'endTokenPos' => 53,
              'endFilePos' => 390,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'id\', type: \'string\', format: \'uuid\'), new \\OpenApi\\Attributes\\Property(property: \'name\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'email\', type: \'string\', format: \'email\'), new \\OpenApi\\Attributes\\Property(property: \'phone\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'type\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'billing_address\', type: \'object\', properties: [new \\OpenApi\\Attributes\\Property(property: \'street\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'city\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'postal_code\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'country\', type: \'string\')]), new \\OpenApi\\Attributes\\Property(property: \'tax_number\', type: \'string\', nullable: true), new \\OpenApi\\Attributes\\Property(property: \'notes\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'status\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'is_active\', type: \'boolean\'), new \\OpenApi\\Attributes\\Property(property: \'created_at\', type: \'string\', format: \'date-time\'), new \\OpenApi\\Attributes\\Property(property: \'updated_at\', type: \'string\', format: \'date-time\'), new \\OpenApi\\Attributes\\Property(property: \'facilities\', description: \'Объекты, принадлежащие клиенту\', type: \'array\', items: new \\OpenApi\\Attributes\\Items(ref: \'#/components/schemas/FacilityResource\')), new \\OpenApi\\Attributes\\Property(property: \'facilities_count\', description: \'Количество объектов\', type: \'integer\', example: 3)]',
            'attributes' => 
            array (
              'startLine' => 18,
              'endLine' => 47,
              'startTokenPos' => 59,
              'startFilePos' => 409,
              'endTokenPos' => 441,
              'endFilePos' => 2008,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 16,
    'endLine' => 74,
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
            'startLine' => 51,
            'endLine' => 51,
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
        'startLine' => 51,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Resources',
        'declaringClassName' => 'App\\Http\\Resources\\CustomerWithFacilitiesResource',
        'implementingClassName' => 'App\\Http\\Resources\\CustomerWithFacilitiesResource',
        'currentClassName' => 'App\\Http\\Resources\\CustomerWithFacilitiesResource',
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