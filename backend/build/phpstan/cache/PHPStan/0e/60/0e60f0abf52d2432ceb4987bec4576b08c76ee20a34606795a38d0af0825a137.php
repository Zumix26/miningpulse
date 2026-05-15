<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Gateway.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Domain\Monitoring\Models\Gateway
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-5a5cd432fdfb91dc8ce774bbd9530c0d5772d2a975ffd4a75ef1fe98159d51db',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Domain\\Monitoring\\Models\\Gateway',
        'filename' => '/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Gateway.php',
      ),
    ),
    'namespace' => 'Domain\\Monitoring\\Models',
    'name' => 'Domain\\Monitoring\\Models\\Gateway',
    'shortName' => 'Gateway',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 15,
    'endLine' => 79,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      1 => 'Illuminate\\Database\\Eloquent\\Concerns\\HasUuids',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'table' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'name' => 'table',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'gateways\'',
          'attributes' => 
          array (
            'startLine' => 20,
            'endLine' => 20,
            'startTokenPos' => 78,
            'startFilePos' => 493,
            'endTokenPos' => 78,
            'endFilePos' => 502,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 20,
        'endLine' => 20,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fillable' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'hardware_id\', \'facility_id\', \'api_key\', \'name\', \'location\', \'status\', \'last_seen_at\']',
          'attributes' => 
          array (
            'startLine' => 22,
            'endLine' => 30,
            'startTokenPos' => 87,
            'startFilePos' => 532,
            'endTokenPos' => 110,
            'endFilePos' => 681,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 22,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hidden' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'name' => 'hidden',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'api_key\']',
          'attributes' => 
          array (
            'startLine' => 32,
            'endLine' => 34,
            'startTokenPos' => 119,
            'startFilePos' => 709,
            'endTokenPos' => 124,
            'endFilePos' => 734,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 34,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'casts' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'name' => 'casts',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'location\' => \'array\', \'status\' => \\Domain\\Monitoring\\Enums\\GatewayStatus::class, \'last_seen_at\' => \'datetime\', \'created_at\' => \'datetime\', \'updated_at\' => \'datetime\']',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 42,
            'startTokenPos' => 133,
            'startFilePos' => 761,
            'endTokenPos' => 172,
            'endFilePos' => 950,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 42,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'newUniqueId' => 
      array (
        'name' => 'newUniqueId',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 44,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'aliasName' => NULL,
      ),
      'validateSignature' => 
      array (
        'name' => 'validateSignature',
        'parameters' => 
        array (
          'payload' => 
          array (
            'name' => 'payload',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 49,
            'endLine' => 49,
            'startColumn' => 39,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'signature' => 
          array (
            'name' => 'signature',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 49,
            'endLine' => 49,
            'startColumn' => 56,
            'endColumn' => 72,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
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
        'startLine' => 49,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'aliasName' => NULL,
      ),
      'updateLastSeen' => 
      array (
        'name' => 'updateLastSeen',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 56,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'aliasName' => NULL,
      ),
      'isOnline' => 
      array (
        'name' => 'isOnline',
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
        'startLine' => 62,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'aliasName' => NULL,
      ),
      'traps' => 
      array (
        'name' => 'traps',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 70,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'aliasName' => NULL,
      ),
      'facility' => 
      array (
        'name' => 'facility',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 75,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Gateway',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Gateway',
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