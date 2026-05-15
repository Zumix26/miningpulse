<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Trap.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Domain\Monitoring\Models\Trap
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-943e7ee112f3a9857a7bf7a3f91d74ef2c274b9682eee4dc9fc7236a4eb67f4b',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Domain\\Monitoring\\Models\\Trap',
        'filename' => '/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/Trap.php',
      ),
    ),
    'namespace' => 'Domain\\Monitoring\\Models',
    'name' => 'Domain\\Monitoring\\Models\\Trap',
    'shortName' => 'Trap',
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
    'endLine' => 84,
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'name' => 'table',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'traps\'',
          'attributes' => 
          array (
            'startLine' => 24,
            'endLine' => 24,
            'startTokenPos' => 98,
            'startFilePos' => 611,
            'endTokenPos' => 98,
            'endFilePos' => 617,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fillable' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'hardware_id\', \'gateway_id\', \'name\', \'type\', \'status\', \'location\', \'battery_level\', \'total_catches\', \'last_event_at\']',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 36,
            'startTokenPos' => 107,
            'startFilePos' => 647,
            'endTokenPos' => 136,
            'endFilePos' => 843,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 36,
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'name' => 'casts',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'type\' => \\Domain\\Monitoring\\Enums\\TrapType::class, \'status\' => \\Domain\\Monitoring\\Enums\\TrapStatus::class, \'location\' => \'array\', \'battery_level\' => \'integer\', \'total_catches\' => \'integer\', \'last_event_at\' => \'datetime\', \'last_seen_at\' => \'datetime\', \'installed_at\' => \'datetime\', \'created_at\' => \'datetime\', \'updated_at\' => \'datetime\', \'deleted_at\' => \'datetime\']',
          'attributes' => 
          array (
            'startLine' => 38,
            'endLine' => 50,
            'startTokenPos' => 145,
            'startFilePos' => 870,
            'endTokenPos' => 228,
            'endFilePos' => 1280,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 50,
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
        'startLine' => 52,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'aliasName' => NULL,
      ),
      'trigger' => 
      array (
        'name' => 'trigger',
        'parameters' => 
        array (
          'at' => 
          array (
            'name' => 'at',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'DateTimeInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 57,
            'endLine' => 57,
            'startColumn' => 29,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'batteryLevel' => 
          array (
            'name' => 'batteryLevel',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 57,
            'endLine' => 57,
            'startColumn' => 53,
            'endColumn' => 69,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 57,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'aliasName' => NULL,
      ),
      'isLowBattery' => 
      array (
        'name' => 'isLowBattery',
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
        'startLine' => 65,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'aliasName' => NULL,
      ),
      'isOperational' => 
      array (
        'name' => 'isOperational',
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'aliasName' => NULL,
      ),
      'gateway' => 
      array (
        'name' => 'gateway',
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'aliasName' => NULL,
      ),
      'events' => 
      array (
        'name' => 'events',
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
        'startLine' => 80,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\Trap',
        'currentClassName' => 'Domain\\Monitoring\\Models\\Trap',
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