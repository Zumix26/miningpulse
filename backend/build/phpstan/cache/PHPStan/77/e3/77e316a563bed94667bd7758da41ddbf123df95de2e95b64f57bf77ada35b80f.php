<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Console/Commands/ReceiveTrapSnapshotsCommand.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Console\Commands\ReceiveTrapSnapshotsCommand
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-c115b6f85a21d73a013a91a1a435700c21884d8568fa35040b0f0e9ec03a1bdf',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Console/Commands/ReceiveTrapSnapshotsCommand.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Console\\Commands',
    'name' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
    'shortName' => 'ReceiveTrapSnapshotsCommand',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 13,
    'endLine' => 99,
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
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'name' => 'signature',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'amqp:receive-trap-snapshots\'',
          'attributes' => 
          array (
            'startLine' => 15,
            'endLine' => 15,
            'startTokenPos' => 58,
            'startFilePos' => 367,
            'endTokenPos' => 58,
            'endFilePos' => 395,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 15,
        'endLine' => 15,
        'startColumn' => 5,
        'endColumn' => 57,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'name' => 'description',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'Receive raw JPEG snapshots from trap_photo_inbound and dispatch processing jobs\'',
          'attributes' => 
          array (
            'startLine' => 17,
            'endLine' => 17,
            'startTokenPos' => 67,
            'startFilePos' => 428,
            'endTokenPos' => 67,
            'endFilePos' => 508,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 17,
        'endLine' => 17,
        'startColumn' => 5,
        'endColumn' => 111,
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
            'name' => 'void',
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
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Console\\Commands',
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'currentClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'aliasName' => NULL,
      ),
      'handleMessage' => 
      array (
        'name' => 'handleMessage',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'PhpAmqpLib\\Message\\AMQPMessage',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 58,
            'endLine' => 58,
            'startColumn' => 36,
            'endColumn' => 55,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 58,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Infrastructure\\Console\\Commands',
        'declaringClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'implementingClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
        'currentClassName' => 'Infrastructure\\Console\\Commands\\ReceiveTrapSnapshotsCommand',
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