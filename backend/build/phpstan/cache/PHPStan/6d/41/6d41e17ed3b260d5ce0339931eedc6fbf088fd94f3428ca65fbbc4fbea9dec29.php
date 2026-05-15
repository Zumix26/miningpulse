<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Customer.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Domain\Monitoring\Models\Customer
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-6295edd6e2a75e111b2b5f262ec6a5d493b570372807da543ff681a54a741e15',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Domain\\Monitoring\\Models\\Customer',
        'filename' => '/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Customer.php',
      ),
    ),
    'namespace' => 'Domain\\Monitoring\\Models',
    'name' => 'Domain\\Monitoring\\Models\\Customer',
    'shortName' => 'Customer',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 17,
    'endLine' => 75,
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
      2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'table' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'name' => 'table',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'customers\'',
          'attributes' => 
          array (
            'startLine' => 23,
            'endLine' => 23,
            'startTokenPos' => 93,
            'startFilePos' => 571,
            'endTokenPos' => 93,
            'endFilePos' => 581,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 23,
        'endLine' => 23,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fillable' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'name\', \'email\', \'phone\', \'type\', \'billing_address\', \'tax_number\', \'notes\', \'status\']',
          'attributes' => 
          array (
            'startLine' => 25,
            'endLine' => 34,
            'startTokenPos' => 102,
            'startFilePos' => 611,
            'endTokenPos' => 128,
            'endFilePos' => 767,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 25,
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'name' => 'casts',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'billing_address\' => \'array\', \'type\' => \\Domain\\Monitoring\\Enums\\CustomerType::class, \'status\' => \\Domain\\Monitoring\\Enums\\CustomerStatus::class, \'created_at\' => \'datetime\', \'updated_at\' => \'datetime\', \'deleted_at\' => \'datetime\']',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 43,
            'startTokenPos' => 137,
            'startFilePos' => 794,
            'endTokenPos' => 185,
            'endFilePos' => 1028,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 43,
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
        'startLine' => 45,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'aliasName' => NULL,
      ),
      'activate' => 
      array (
        'name' => 'activate',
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
        'startLine' => 50,
        'endLine' => 58,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'aliasName' => NULL,
      ),
      'deactivate' => 
      array (
        'name' => 'deactivate',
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
        'startLine' => 60,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'aliasName' => NULL,
      ),
      'isActive' => 
      array (
        'name' => 'isActive',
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
        'startLine' => 66,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'aliasName' => NULL,
      ),
      'facilities' => 
      array (
        'name' => 'facilities',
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
        'startLine' => 71,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Customer',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Customer',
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