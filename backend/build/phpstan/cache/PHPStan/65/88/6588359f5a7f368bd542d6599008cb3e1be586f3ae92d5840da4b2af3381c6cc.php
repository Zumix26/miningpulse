<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/TrapPhoto.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Domain\Monitoring\Models\TrapPhoto
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-8c2db10ed1b24ba52624373bb5604e155a4922a1e7f7f5a569de6a4057718d35',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'filename' => '/home/nick/pest-control.pro/backend/src/Domain/Monitoring/Models/TrapPhoto.php',
      ),
    ),
    'namespace' => 'Domain\\Monitoring\\Models',
    'name' => 'Domain\\Monitoring\\Models\\TrapPhoto',
    'shortName' => 'TrapPhoto',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 12,
    'endLine' => 44,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Illuminate\\Database\\Eloquent\\Concerns\\HasUuids',
    ),
    'immediateConstants' => 
    array (
      'UPDATED_AT' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'name' => 'UPDATED_AT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 18,
            'endLine' => 18,
            'startTokenPos' => 69,
            'startFilePos' => 371,
            'endTokenPos' => 69,
            'endFilePos' => 374,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 18,
        'endLine' => 18,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'table' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'name' => 'table',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'trap_photos\'',
          'attributes' => 
          array (
            'startLine' => 16,
            'endLine' => 16,
            'startTokenPos' => 58,
            'startFilePos' => 325,
            'endTokenPos' => 58,
            'endFilePos' => 337,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 16,
        'endLine' => 16,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'fillable' => 
      array (
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'trap_id\', \'file_path\', \'file_size\', \'captured_at\', \'ai_result\']',
          'attributes' => 
          array (
            'startLine' => 20,
            'endLine' => 26,
            'startTokenPos' => 78,
            'startFilePos' => 404,
            'endTokenPos' => 95,
            'endFilePos' => 515,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 20,
        'endLine' => 26,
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
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'name' => 'casts',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'captured_at\' => \'datetime\', \'created_at\' => \'datetime\', \'file_size\' => \'integer\', \'ai_result\' => \'array\']',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 33,
            'startTokenPos' => 104,
            'startFilePos' => 542,
            'endTokenPos' => 134,
            'endFilePos' => 687,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 33,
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
        'startLine' => 35,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'currentClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'aliasName' => NULL,
      ),
      'trap' => 
      array (
        'name' => 'trap',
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
        'startLine' => 40,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Domain\\Monitoring\\Models',
        'declaringClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'implementingClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
        'currentClassName' => 'Domain\\Monitoring\\Models\\TrapPhoto',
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