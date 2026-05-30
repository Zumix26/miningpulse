<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Console/Commands/SimulateTrapSnapshotCommand.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Console\Commands\SimulateTrapSnapshotCommand
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-0aae971c7e6d176cbff0c99391c1be73151053ad4154370262d9b8c49859d40b',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Console/Commands/SimulateTrapSnapshotCommand.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Console\\Commands',
    'name' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
    'shortName' => 'SimulateTrapSnapshotCommand',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 11,
    'endLine' => 125,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Console\\Command',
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
      'signature' => 
      array (
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'name' => 'signature',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'trap:simulate-snapshot
                            {hardware_id : Hardware ID ловушки (10 символов [A-Z0-9])}
                            {--image= : Путь к JPEG-файлу (если не указан — генерируется симулированный снапшот)}\'',
          'attributes' => 
          array (
            'startLine' => 13,
            'endLine' => 15,
            'startTokenPos' => 48,
            'startFilePos' => 279,
            'endTokenPos' => 48,
            'endFilePos' => 575,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 13,
        'endLine' => 15,
        'startColumn' => 5,
        'endColumn' => 172,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'name' => 'description',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'Симулирует срабатывание фото-ловушки: публикует снапшот в amq.topic → trap_photo_inbound\'',
          'attributes' => 
          array (
            'startLine' => 17,
            'endLine' => 17,
            'startTokenPos' => 57,
            'startFilePos' => 608,
            'endTokenPos' => 57,
            'endFilePos' => 749,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 17,
        'endLine' => 17,
        'startColumn' => 5,
        'endColumn' => 172,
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
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @throws \\Exception
 */',
        'startLine' => 22,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Console\\Commands',
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'currentClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'aliasName' => NULL,
      ),
      'generateSimulatedJpeg' => 
      array (
        'name' => 'generateSimulatedJpeg',
        'parameters' => 
        array (
          'hardwareId' => 
          array (
            'name' => 'hardwareId',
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
            'startLine' => 83,
            'endLine' => 83,
            'startColumn' => 44,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'capturedAt' => 
          array (
            'name' => 'capturedAt',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'DateTimeImmutable',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 83,
            'endLine' => 83,
            'startColumn' => 64,
            'endColumn' => 93,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 83,
        'endLine' => 124,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Infrastructure\\Console\\Commands',
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
        'currentClassName' => 'Infrastructure\\Console\\Commands\\SimulateTrapSnapshotCommand',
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