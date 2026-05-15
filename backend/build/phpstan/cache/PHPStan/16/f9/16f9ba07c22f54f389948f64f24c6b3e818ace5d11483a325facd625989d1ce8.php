<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Resources/FacilityWithGatewaysResource.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Resources\FacilityWithGatewaysResource
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-cff8462985e76df964652c7286d1b536c5d6648615abad70675511bdf0320fff',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Resources\\FacilityWithGatewaysResource',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Resources/FacilityWithGatewaysResource.php',
      ),
    ),
    'namespace' => 'App\\Http\\Resources',
    'name' => 'App\\Http\\Resources\\FacilityWithGatewaysResource',
    'shortName' => 'FacilityWithGatewaysResource',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * @property array{facility: Facility, gateways: array, gateway_count: int} $resource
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
            'code' => '\'FacilityWithGatewaysResource\'',
            'attributes' => 
            array (
              'startLine' => 17,
              'endLine' => 17,
              'startTokenPos' => 53,
              'startFilePos' => 354,
              'endTokenPos' => 53,
              'endFilePos' => 383,
            ),
          ),
          'properties' => 
          array (
            'code' => '[new \\OpenApi\\Attributes\\Property(property: \'id\', type: \'string\', format: \'uuid\'), new \\OpenApi\\Attributes\\Property(property: \'name\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'address\', properties: [new \\OpenApi\\Attributes\\Property(property: \'street\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'city\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'postal_code\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'country\', type: \'string\')], type: \'object\'), new \\OpenApi\\Attributes\\Property(property: \'contact_person\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'contact_phone\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'type\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'area\', type: \'number\', format: \'float\'), new \\OpenApi\\Attributes\\Property(property: \'description\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'status\', type: \'string\'), new \\OpenApi\\Attributes\\Property(property: \'is_active\', type: \'boolean\'), new \\OpenApi\\Attributes\\Property(property: \'created_at\', type: \'string\', format: \'date-time\'), new \\OpenApi\\Attributes\\Property(property: \'updated_at\', type: \'string\', format: \'date-time\'), new \\OpenApi\\Attributes\\Property(property: \'gateways\', description: \'Шлюзы, установленные на объекте\', type: \'array\', items: new \\OpenApi\\Attributes\\Items(ref: \'#/components/schemas/GatewayResource\')), new \\OpenApi\\Attributes\\Property(property: \'gateway_count\', description: \'Количество шлюзов\', type: \'integer\', example: 5)]',
            'attributes' => 
            array (
              'startLine' => 18,
              'endLine' => 47,
              'startTokenPos' => 59,
              'startFilePos' => 402,
              'endTokenPos' => 435,
              'endFilePos' => 1985,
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
        'declaringClassName' => 'App\\Http\\Resources\\FacilityWithGatewaysResource',
        'implementingClassName' => 'App\\Http\\Resources\\FacilityWithGatewaysResource',
        'currentClassName' => 'App\\Http\\Resources\\FacilityWithGatewaysResource',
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