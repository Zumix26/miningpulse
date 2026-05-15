<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/V1/GatewayController.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Controllers\Api\V1\GatewayController
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-815207a40138b506f0ca18d5a89f1ddf0dfc93de42aa18e5fd77af0fa6de4cc4',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/V1/GatewayController.php',
      ),
    ),
    'namespace' => 'App\\Http\\Controllers\\Api\\V1',
    'name' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
    'shortName' => 'GatewayController',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 19,
    'endLine' => 149,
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
      'createGatewayUseCase' => 
      array (
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'name' => 'createGatewayUseCase',
        'modifiers' => 132,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Monitoring\\UseCases\\Gateways\\CreateGatewayUseCase',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 22,
        'endLine' => 22,
        'startColumn' => 9,
        'endColumn' => 67,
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
          'createGatewayUseCase' => 
          array (
            'name' => 'createGatewayUseCase',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Monitoring\\UseCases\\Gateways\\CreateGatewayUseCase',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 9,
            'endColumn' => 67,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 21,
        'endLine' => 23,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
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
            'startLine' => 54,
            'endLine' => 54,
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
                'code' => '\'/v1/gateways\'',
                'attributes' => 
                array (
                  'startLine' => 26,
                  'endLine' => 26,
                  'startTokenPos' => 114,
                  'startFilePos' => 712,
                  'endTokenPos' => 114,
                  'endFilePos' => 725,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'getGateways\'',
                'attributes' => 
                array (
                  'startLine' => 27,
                  'endLine' => 27,
                  'startTokenPos' => 120,
                  'startFilePos' => 749,
                  'endTokenPos' => 120,
                  'endFilePos' => 761,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Получить список всех IoT шлюзов с возможностью фильтрации по статусу\'',
                'attributes' => 
                array (
                  'startLine' => 28,
                  'endLine' => 28,
                  'startTokenPos' => 126,
                  'startFilePos' => 785,
                  'endTokenPos' => 126,
                  'endFilePos' => 910,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Список шлюзов\'',
                'attributes' => 
                array (
                  'startLine' => 29,
                  'endLine' => 29,
                  'startTokenPos' => 132,
                  'startFilePos' => 930,
                  'endTokenPos' => 132,
                  'endFilePos' => 956,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Gateways\']',
                'attributes' => 
                array (
                  'startLine' => 30,
                  'endLine' => 30,
                  'startTokenPos' => 138,
                  'startFilePos' => 973,
                  'endTokenPos' => 140,
                  'endFilePos' => 984,
                ),
              ),
              'parameters' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Parameter(name: \'status\', description: \'Фильтр по статусу шлюза\', in: \'query\', required: false, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', enum: [\'online\', \'offline\', \'maintenance\']))]',
                'attributes' => 
                array (
                  'startLine' => 31,
                  'endLine' => 42,
                  'startTokenPos' => 146,
                  'startFilePos' => 1007,
                  'endTokenPos' => 209,
                  'endFilePos' => 1388,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 200, description: \'Успешный ответ\', content: new \\OpenApi\\Attributes\\JsonContent(type: \'array\', items: new \\OpenApi\\Attributes\\Items(ref: \'#/components/schemas/GatewayResource\')))]',
                'attributes' => 
                array (
                  'startLine' => 43,
                  'endLine' => 52,
                  'startTokenPos' => 215,
                  'startFilePos' => 1410,
                  'endTokenPos' => 266,
                  'endFilePos' => 1738,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 25,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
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
            'startLine' => 97,
            'endLine' => 97,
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
            'name' => 'App\\Http\\Resources\\GatewayResource',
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
                'code' => '\'/v1/gateways/{id}\'',
                'attributes' => 
                array (
                  'startLine' => 66,
                  'endLine' => 66,
                  'startTokenPos' => 368,
                  'startFilePos' => 2120,
                  'endTokenPos' => 368,
                  'endFilePos' => 2138,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'getGatewayById\'',
                'attributes' => 
                array (
                  'startLine' => 67,
                  'endLine' => 67,
                  'startTokenPos' => 374,
                  'startFilePos' => 2162,
                  'endTokenPos' => 374,
                  'endFilePos' => 2177,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Получить детальную информацию об IoT шлюзе по его ID\'',
                'attributes' => 
                array (
                  'startLine' => 68,
                  'endLine' => 68,
                  'startTokenPos' => 380,
                  'startFilePos' => 2201,
                  'endTokenPos' => 380,
                  'endFilePos' => 2293,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Детали шлюза\'',
                'attributes' => 
                array (
                  'startLine' => 69,
                  'endLine' => 69,
                  'startTokenPos' => 386,
                  'startFilePos' => 2313,
                  'endTokenPos' => 386,
                  'endFilePos' => 2337,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Gateways\']',
                'attributes' => 
                array (
                  'startLine' => 70,
                  'endLine' => 70,
                  'startTokenPos' => 392,
                  'startFilePos' => 2354,
                  'endTokenPos' => 394,
                  'endFilePos' => 2365,
                ),
              ),
              'parameters' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Parameter(name: \'id\', description: \'UUID шлюза\', in: \'path\', required: true, schema: new \\OpenApi\\Attributes\\Schema(type: \'string\', format: \'uuid\'))]',
                'attributes' => 
                array (
                  'startLine' => 71,
                  'endLine' => 79,
                  'startTokenPos' => 400,
                  'startFilePos' => 2388,
                  'endTokenPos' => 453,
                  'endFilePos' => 2649,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 200, description: \'Успешный ответ\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/GatewayResource\')), new \\OpenApi\\Attributes\\Response(response: 404, description: \'Шлюз не найден\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'Gateway not found\')]))]',
                'attributes' => 
                array (
                  'startLine' => 80,
                  'endLine' => 95,
                  'startTokenPos' => 459,
                  'startFilePos' => 2671,
                  'endTokenPos' => 554,
                  'endFilePos' => 3266,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 65,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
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
                'name' => 'App\\Http\\Requests\\CreateGatewayRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 140,
            'endLine' => 140,
            'startColumn' => 27,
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
                'code' => '\'/v1/gateways\'',
                'attributes' => 
                array (
                  'startLine' => 109,
                  'endLine' => 109,
                  'startTokenPos' => 629,
                  'startFilePos' => 3546,
                  'endTokenPos' => 629,
                  'endFilePos' => 3559,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'createGateway\'',
                'attributes' => 
                array (
                  'startLine' => 110,
                  'endLine' => 110,
                  'startTokenPos' => 635,
                  'startFilePos' => 3583,
                  'endTokenPos' => 635,
                  'endFilePos' => 3597,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Создать новый IoT шлюз в системе\'',
                'attributes' => 
                array (
                  'startLine' => 111,
                  'endLine' => 111,
                  'startTokenPos' => 641,
                  'startFilePos' => 3621,
                  'endTokenPos' => 641,
                  'endFilePos' => 3678,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Создать шлюз\'',
                'attributes' => 
                array (
                  'startLine' => 112,
                  'endLine' => 112,
                  'startTokenPos' => 647,
                  'startFilePos' => 3698,
                  'endTokenPos' => 647,
                  'endFilePos' => 3722,
                ),
              ),
              'requestBody' => 
              array (
                'code' => 'new \\OpenApi\\Attributes\\RequestBody(required: true, content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/CreateGatewayRequest\'))',
                'attributes' => 
                array (
                  'startLine' => 113,
                  'endLine' => 116,
                  'startTokenPos' => 653,
                  'startFilePos' => 3746,
                  'endTokenPos' => 677,
                  'endFilePos' => 3892,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Gateways\']',
                'attributes' => 
                array (
                  'startLine' => 117,
                  'endLine' => 117,
                  'startTokenPos' => 683,
                  'startFilePos' => 3909,
                  'endTokenPos' => 685,
                  'endFilePos' => 3920,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Шлюз успешно создан\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/GatewayResource\')), new \\OpenApi\\Attributes\\Response(response: 422, description: \'Ошибка валидации\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'The hardware id has already been taken.\'), new \\OpenApi\\Attributes\\Property(property: \'errors\', type: \'object\', example: [\'hardware_id\' => [\'The hardware id has already been taken.\']])]))]',
                'attributes' => 
                array (
                  'startLine' => 118,
                  'endLine' => 138,
                  'startTokenPos' => 691,
                  'startFilePos' => 3942,
                  'endTokenPos' => 819,
                  'endFilePos' => 4833,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 108,
        'endLine' => 148,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'implementingClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
        'currentClassName' => 'App\\Http\\Controllers\\Api\\V1\\GatewayController',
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