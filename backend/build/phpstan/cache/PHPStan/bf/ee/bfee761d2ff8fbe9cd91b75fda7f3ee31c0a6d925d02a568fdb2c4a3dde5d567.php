<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Facility.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Domain\Monitoring\Models\Facility
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-8020603196df2f8ee587b76d73035604512b364e8ba55c3460cd3d91334fbddf',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Domain\\Monitoring\\Models\\Facility',
        'filename' => '/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Facility.php',
      ),
    ),
    'namespace' => 'Domain\\Monitoring\\Models',
    'name' => 'Domain\\Monitoring\\Models\\Facility',
    'shortName' => 'Facility',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 18,
    'endLine' => 85,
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
      'id' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'name' => 'id',
        'modifiers' => 1,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 21,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'table' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'name' => 'table',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'facilities\'',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 26,
            'startTokenPos' => 105,
            'startFilePos' => 648,
            'endTokenPos' => 105,
            'endFilePos' => 659,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fillable' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'name\', \'address\', \'contact_person\', \'contact_phone\', \'type\', \'area\', \'description\', \'status\', \'customer_id\']',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 38,
            'startTokenPos' => 114,
            'startFilePos' => 689,
            'endTokenPos' => 143,
            'endFilePos' => 877,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 38,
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'name' => 'casts',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'address\' => \'array\', \'type\' => \\Domain\\Monitoring\\Enums\\FacilityType::class, \'status\' => \\Domain\\Monitoring\\Enums\\FacilityStatus::class, \'area\' => \'float\', \'created_at\' => \'datetime\', \'updated_at\' => \'datetime\', \'deleted_at\' => \'datetime\']',
          'attributes' => 
          array (
            'startLine' => 40,
            'endLine' => 48,
            'startTokenPos' => 152,
            'startFilePos' => 904,
            'endTokenPos' => 207,
            'endFilePos' => 1157,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 40,
        'endLine' => 48,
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
        'startLine' => 50,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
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
        'startLine' => 55,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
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
        'startLine' => 65,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'aliasName' => NULL,
      ),
      'gateways' => 
      array (
        'name' => 'gateways',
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
        'startLine' => 76,
        'endLine' => 79,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'aliasName' => NULL,
      ),
      'customer' => 
      array (
        'name' => 'customer',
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
        'startLine' => 81,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Facility',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Facility',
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