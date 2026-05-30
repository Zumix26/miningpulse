<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Providers/EventServiceProvider.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Providers\EventServiceProvider
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-c246615e941f0b07e126f3200fe279f0c0c715b53833e6da419b22f6994c9231',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Providers\\EventServiceProvider',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Providers/EventServiceProvider.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Providers',
    'name' => 'Infrastructure\\Providers\\EventServiceProvider',
    'shortName' => 'EventServiceProvider',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 14,
    'endLine' => 30,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Foundation\\Support\\Providers\\EventServiceProvider',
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
      'listen' => 
      array (
        'declaringClassName' => 'Infrastructure\\Providers\\EventServiceProvider',
        'implementingClassName' => 'Infrastructure\\Providers\\EventServiceProvider',
        'name' => 'listen',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\Domain\\Events\\TrapTriggered::class => [\\App\\Listener\\CheckBatteryLevel::class, \\App\\Listener\\SendTrapTriggeredNotification::class], \\Domain\\Events\\LowBatteryDetected::class => [\\App\\Listener\\SendLowBatteryNotification::class]]',
          'attributes' => 
          array (
            'startLine' => 16,
            'endLine' => 24,
            'startTokenPos' => 67,
            'startFilePos' => 439,
            'endTokenPos' => 106,
            'endFilePos' => 675,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 16,
        'endLine' => 24,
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
      'boot' => 
      array (
        'name' => 'boot',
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
        'startLine' => 26,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Providers',
        'declaringClassName' => 'Infrastructure\\Providers\\EventServiceProvider',
        'implementingClassName' => 'Infrastructure\\Providers\\EventServiceProvider',
        'currentClassName' => 'Infrastructure\\Providers\\EventServiceProvider',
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