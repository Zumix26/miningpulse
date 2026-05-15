<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/V1/TrapController.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Controllers\Api\V1\TrapController
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-e20ca6f681fd8e5deacbfcee002f80c7b76fdeab039e829826963ff0a76b8f7a',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/V1/TrapController.php',
      ),
    ),
    'namespace' => 'App\\Http\\Controllers\\Api\\V1',
    'name' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
    'shortName' => 'TrapController',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 24,
    'endLine' => 238,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Routing\\Controller',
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
      'createTrapUseCase' => 
      array (
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'name' => 'createTrapUseCase',
        'modifiers' => 132,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Monitoring\\UseCases\\Traps\\CreateTrapUseCase',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 27,
        'endLine' => 27,
        'startColumn' => 9,
        'endColumn' => 61,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'registerTrapEventUseCase' => 
      array (
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'name' => 'registerTrapEventUseCase',
        'modifiers' => 132,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Monitoring\\UseCases\\Traps\\RegisterTrapEventUseCase',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 9,
        'endColumn' => 75,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'deleteTrapUseCase' => 
      array (
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'name' => 'deleteTrapUseCase',
        'modifiers' => 132,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Monitoring\\UseCases\\Traps\\DeleteTrapUseCase',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 29,
        'endLine' => 29,
        'startColumn' => 9,
        'endColumn' => 61,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'createTrapUseCase' => 
          array (
            'name' => 'createTrapUseCase',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Monitoring\\UseCases\\Traps\\CreateTrapUseCase',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 27,
            'endLine' => 27,
            'startColumn' => 9,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'registerTrapEventUseCase' => 
          array (
            'name' => 'registerTrapEventUseCase',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Monitoring\\UseCases\\Traps\\RegisterTrapEventUseCase',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 28,
            'endLine' => 28,
            'startColumn' => 9,
            'endColumn' => 75,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'deleteTrapUseCase' => 
          array (
            'name' => 'deleteTrapUseCase',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Monitoring\\UseCases\\Traps\\DeleteTrapUseCase',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 29,
            'endLine' => 29,
            'startColumn' => 9,
            'endColumn' => 61,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 26,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'aliasName' => NULL,
      ),
      'index' => 
      array (
        'name' => 'index',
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
            'startLine' => 78,
            'endLine' => 78,
            'startColumn' => 27,
            'endColumn' => 42,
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
            'name' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'OpenApi\\Attributes\\Get',
            'isRepeated' => false,
            'arguments' => 
            array (
              'path' => 
              array (
                'code' => '\'/v1/traps\'',
                'attributes' => 
                array (
                  'startLine' => 33,
                  'endLine' => 33,
                  'startTokenPos' => 157,
                  'startFilePos' => 1042,
                  'endTokenPos' => 157,
                  'endFilePos' => 1052,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'getTraps\'',
                'attributes' => 
                array (
                  'startLine' => 34,
                  'endLine' => 34,
                  'startTokenPos' => 163,
                  'startFilePos' => 1076,
                  'endTokenPos' => 163,
                  'endFilePos' => 1085,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Получить список всех ловушек с возможностью фильтрации по статусу, типу или шлюзу\'',
                'attributes' => 
                array (
                  'startLine' => 35,
                  'endLine' => 35,
                  'startTokenPos' => 169,
                  'startFilePos' => 1109,
                  'endTokenPos' => 169,
                  'endFilePos' => 1260,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Список ловушек\'',
                'attributes' => 
                array (
                  'startLine' => 36,
                  'endLine' => 36,
                  'startTokenPos' => 175,
                  'startFilePos' => 1280,
                  'endTokenPos' => 175,
                  'endFilePos' => 1308,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Traps\']',
                'attributes' => 
                array (
                  'startLine' => 37,
                  'endLine' => 37,
                  'startTokenPos' => 181,
                  'startFilePos' => 1325,
                  'endTokenPos' => 183,
                  'endFilePos' => 1333,
                ),
              ),
              'parameters' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Parameter(name: \'status\', description: \'Фильтр по статусу ловушки\', in: \'query\', required: false, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', enum: [\'active\', \'inactive\', \'maintenance\', \'faulty\'])), new \\OpenApi\\Attributes\\Parameter(name: \'type\', description: \'Фильтр по типу ловушки\', in: \'query\', required: false, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', enum: [\'rat\', \'mouse\', \'insect\'])), new \\OpenApi\\Attributes\\Parameter(name: \'gateway_id\', description: \'Фильтр по UUID шлюза\', in: \'query\', required: false, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', format: \'uuid\'))]',
                'attributes' => 
                array (
                  'startLine' => 38,
                  'endLine' => 66,
                  'startTokenPos' => 189,
                  'startFilePos' => 1356,
                  'endTokenPos' => 367,
                  'endFilePos' => 2388,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 200, description: \'Успешный ответ\', content: new \\OpenApi\\Attributes\\JsonContent(type: \'array\', items: new \\OpenApi\\Attributes\\Items(ref: \'#/components/schemas/TrapResource\')))]',
                'attributes' => 
                array (
                  'startLine' => 67,
                  'endLine' => 76,
                  'startTokenPos' => 373,
                  'startFilePos' => 2410,
                  'endTokenPos' => 424,
                  'endFilePos' => 2735,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 32,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'aliasName' => NULL,
      ),
      'show' => 
      array (
        'name' => 'show',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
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
            'startLine' => 125,
            'endLine' => 125,
            'startColumn' => 26,
            'endColumn' => 35,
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
            'name' => 'App\\Http\\Resources\\TrapResource',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'OpenApi\\Attributes\\Get',
            'isRepeated' => false,
            'arguments' => 
            array (
              'path' => 
              array (
                'code' => '\'/v1/traps/{id}\'',
                'attributes' => 
                array (
                  'startLine' => 94,
                  'endLine' => 94,
                  'startTokenPos' => 613,
                  'startFilePos' => 3371,
                  'endTokenPos' => 613,
                  'endFilePos' => 3386,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'getTrapById\'',
                'attributes' => 
                array (
                  'startLine' => 95,
                  'endLine' => 95,
                  'startTokenPos' => 619,
                  'startFilePos' => 3410,
                  'endTokenPos' => 619,
                  'endFilePos' => 3422,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Получить детальную информацию о ловушке по её ID\'',
                'attributes' => 
                array (
                  'startLine' => 96,
                  'endLine' => 96,
                  'startTokenPos' => 625,
                  'startFilePos' => 3446,
                  'endTokenPos' => 625,
                  'endFilePos' => 3534,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Детали ловушки\'',
                'attributes' => 
                array (
                  'startLine' => 97,
                  'endLine' => 97,
                  'startTokenPos' => 631,
                  'startFilePos' => 3554,
                  'endTokenPos' => 631,
                  'endFilePos' => 3582,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Traps\']',
                'attributes' => 
                array (
                  'startLine' => 98,
                  'endLine' => 98,
                  'startTokenPos' => 637,
                  'startFilePos' => 3599,
                  'endTokenPos' => 639,
                  'endFilePos' => 3607,
                ),
              ),
              'parameters' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Parameter(name: \'id\', description: \'UUID ловушки\', in: \'path\', required: true, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', format: \'uuid\'))]',
                'attributes' => 
                array (
                  'startLine' => 99,
                  'endLine' => 107,
                  'startTokenPos' => 645,
                  'startFilePos' => 3630,
                  'endTokenPos' => 698,
                  'endFilePos' => 3895,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 200, description: \'Успешный ответ\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/TrapResource\')), new \\OpenApi\\Attributes\\Response(response: 404, description: \'Ловушка не найдена\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'Trap not found\')]))]',
                'attributes' => 
                array (
                  'startLine' => 108,
                  'endLine' => 123,
                  'startTokenPos' => 704,
                  'startFilePos' => 3917,
                  'endTokenPos' => 799,
                  'endFilePos' => 4514,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 93,
        'endLine' => 134,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'aliasName' => NULL,
      ),
      'store' => 
      array (
        'name' => 'store',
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
                'name' => 'App\\Http\\Requests\\CreateTrapRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 168,
            'endLine' => 168,
            'startColumn' => 27,
            'endColumn' => 52,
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
            'name' => 'Illuminate\\Http\\JsonResponse',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'OpenApi\\Attributes\\Post',
            'isRepeated' => false,
            'arguments' => 
            array (
              'path' => 
              array (
                'code' => '\'/v1/traps\'',
                'attributes' => 
                array (
                  'startLine' => 137,
                  'endLine' => 137,
                  'startTokenPos' => 874,
                  'startFilePos' => 4773,
                  'endTokenPos' => 874,
                  'endFilePos' => 4783,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'createTrap\'',
                'attributes' => 
                array (
                  'startLine' => 138,
                  'endLine' => 138,
                  'startTokenPos' => 880,
                  'startFilePos' => 4807,
                  'endTokenPos' => 880,
                  'endFilePos' => 4818,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Создать новую ловушку в системе\'',
                'attributes' => 
                array (
                  'startLine' => 139,
                  'endLine' => 139,
                  'startTokenPos' => 886,
                  'startFilePos' => 4842,
                  'endTokenPos' => 886,
                  'endFilePos' => 4901,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Создать ловушку\'',
                'attributes' => 
                array (
                  'startLine' => 140,
                  'endLine' => 140,
                  'startTokenPos' => 892,
                  'startFilePos' => 4921,
                  'endTokenPos' => 892,
                  'endFilePos' => 4951,
                ),
              ),
              'requestBody' => 
              array (
                'code' => 'new \\OpenApi\\Attributes\\RequestBody(required: true, content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/CreateTrapRequest\'))',
                'attributes' => 
                array (
                  'startLine' => 141,
                  'endLine' => 144,
                  'startTokenPos' => 898,
                  'startFilePos' => 4975,
                  'endTokenPos' => 922,
                  'endFilePos' => 5118,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Traps\']',
                'attributes' => 
                array (
                  'startLine' => 145,
                  'endLine' => 145,
                  'startTokenPos' => 928,
                  'startFilePos' => 5135,
                  'endTokenPos' => 930,
                  'endFilePos' => 5143,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Ловушка успешно создана\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/TrapResource\')), new \\OpenApi\\Attributes\\Response(response: 422, description: \'Ошибка валидации\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'The hardware id has already been taken.\'), new \\OpenApi\\Attributes\\Property(property: \'errors\', type: \'object\', example: [\'hardware_id\' => [\'The hardware id has already been taken.\']])]))]',
                'attributes' => 
                array (
                  'startLine' => 146,
                  'endLine' => 166,
                  'startTokenPos' => 936,
                  'startFilePos' => 5165,
                  'endTokenPos' => 1064,
                  'endFilePos' => 6061,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 136,
        'endLine' => 176,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'aliasName' => NULL,
      ),
      'destroy' => 
      array (
        'name' => 'destroy',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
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
            'startLine' => 178,
            'endLine' => 178,
            'startColumn' => 29,
            'endColumn' => 38,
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
            'name' => 'Illuminate\\Http\\JsonResponse',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 178,
        'endLine' => 183,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'aliasName' => NULL,
      ),
      'testTrigger' => 
      array (
        'name' => 'testTrigger',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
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
            'startLine' => 217,
            'endLine' => 217,
            'startColumn' => 33,
            'endColumn' => 42,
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
            'name' => 'Illuminate\\Http\\JsonResponse',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'OpenApi\\Attributes\\Post',
            'isRepeated' => false,
            'arguments' => 
            array (
              'path' => 
              array (
                'code' => '\'/v1/traps/{id}/test-trigger\'',
                'attributes' => 
                array (
                  'startLine' => 186,
                  'endLine' => 186,
                  'startTokenPos' => 1186,
                  'startFilePos' => 6551,
                  'endTokenPos' => 1186,
                  'endFilePos' => 6579,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'testTriggerTrap\'',
                'attributes' => 
                array (
                  'startLine' => 187,
                  'endLine' => 187,
                  'startTokenPos' => 1192,
                  'startFilePos' => 6603,
                  'endTokenPos' => 1192,
                  'endFilePos' => 6619,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Тестовый endpoint для симуляции срабатывания ловушки без HMAC проверки.\'',
                'attributes' => 
                array (
                  'startLine' => 188,
                  'endLine' => 188,
                  'startTokenPos' => 1198,
                  'startFilePos' => 6643,
                  'endTokenPos' => 1198,
                  'endFilePos' => 6765,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Тестовое срабатывание ловушки\'',
                'attributes' => 
                array (
                  'startLine' => 189,
                  'endLine' => 189,
                  'startTokenPos' => 1204,
                  'startFilePos' => 6785,
                  'endTokenPos' => 1204,
                  'endFilePos' => 6842,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Traps\']',
                'attributes' => 
                array (
                  'startLine' => 190,
                  'endLine' => 190,
                  'startTokenPos' => 1210,
                  'startFilePos' => 6859,
                  'endTokenPos' => 1212,
                  'endFilePos' => 6867,
                ),
              ),
              'parameters' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Parameter(name: \'id\', description: \'UUID ловушки\', in: \'path\', required: true, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', format: \'uuid\'))]',
                'attributes' => 
                array (
                  'startLine' => 191,
                  'endLine' => 199,
                  'startTokenPos' => 1218,
                  'startFilePos' => 6890,
                  'endTokenPos' => 1271,
                  'endFilePos' => 7155,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Событие успешно создано\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/TrapEventResource\')), new \\OpenApi\\Attributes\\Response(response: 404, description: \'Ловушка не найдена\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'Trap not found\')]))]',
                'attributes' => 
                array (
                  'startLine' => 200,
                  'endLine' => 215,
                  'startTokenPos' => 1277,
                  'startFilePos' => 7177,
                  'endTokenPos' => 1372,
                  'endFilePos' => 7796,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 185,
        'endLine' => 237,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\TrapController',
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