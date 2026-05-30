<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Controllers/Api/V1/TrapEventController.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Controllers\Api\V1\TrapEventController
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-075b66960d3b35a01a4908e28a2825102c758077fd8842ead2d4bc5aa64d59e2',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Controllers/Api/V1/TrapEventController.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
    'name' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
    'shortName' => 'TrapEventController',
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
    'endLine' => 88,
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
      'registerTrapEventUseCase' => 
      array (
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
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
        'startLine' => 21,
        'endLine' => 21,
        'startColumn' => 9,
        'endColumn' => 75,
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
            'startLine' => 21,
            'endLine' => 21,
            'startColumn' => 9,
            'endColumn' => 75,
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
        'startLine' => 20,
        'endLine' => 22,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'currentClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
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
                'name' => 'Infrastructure\\Http\\Requests\\RegisterTrapEventRequest',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 66,
            'endLine' => 66,
            'startColumn' => 27,
            'endColumn' => 59,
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
                'code' => '\'/v1/trap-events\'',
                'attributes' => 
                array (
                  'startLine' => 25,
                  'endLine' => 25,
                  'startTokenPos' => 109,
                  'startFilePos' => 717,
                  'endTokenPos' => 109,
                  'endFilePos' => 733,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'registerTrapEvent\'',
                'attributes' => 
                array (
                  'startLine' => 26,
                  'endLine' => 26,
                  'startTokenPos' => 115,
                  'startFilePos' => 757,
                  'endTokenPos' => 115,
                  'endFilePos' => 775,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Зарегистрировать событие срабатывания ловушки. Требует HMAC подпись в заголовке X-Signature для аутентификации IoT устройства.\'',
                'attributes' => 
                array (
                  'startLine' => 27,
                  'endLine' => 27,
                  'startTokenPos' => 121,
                  'startFilePos' => 799,
                  'endTokenPos' => 121,
                  'endFilePos' => 1019,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Зарегистрировать событие ловушки\'',
                'attributes' => 
                array (
                  'startLine' => 28,
                  'endLine' => 28,
                  'startTokenPos' => 127,
                  'startFilePos' => 1039,
                  'endTokenPos' => 127,
                  'endFilePos' => 1102,
                ),
              ),
              'security' => 
              array (
                'code' => '[[\'HmacSignature\' => []]]',
                'attributes' => 
                array (
                  'startLine' => 29,
                  'endLine' => 29,
                  'startTokenPos' => 133,
                  'startFilePos' => 1123,
                  'endTokenPos' => 142,
                  'endFilePos' => 1147,
                ),
              ),
              'requestBody' => 
              array (
                'code' => 'new \\OpenApi\\Attributes\\RequestBody(required: true, content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/RegisterTrapEventRequest\'))',
                'attributes' => 
                array (
                  'startLine' => 30,
                  'endLine' => 33,
                  'startTokenPos' => 148,
                  'startFilePos' => 1171,
                  'endTokenPos' => 172,
                  'endFilePos' => 1321,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Trap Events\']',
                'attributes' => 
                array (
                  'startLine' => 34,
                  'endLine' => 34,
                  'startTokenPos' => 178,
                  'startFilePos' => 1338,
                  'endTokenPos' => 180,
                  'endFilePos' => 1352,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Событие успешно зарегистрировано\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/TrapEventResource\')), new \\OpenApi\\Attributes\\Response(response: 401, description: \'Неверная или отсутствующая HMAC подпись\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'Invalid signature\')])), new \\OpenApi\\Attributes\\Response(response: 422, description: \'Ошибка валидации\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'The trap id field is required.\'), new \\OpenApi\\Attributes\\Property(property: \'errors\', type: \'object\', example: [\'trap_id\' => [\'The trap id field is required.\']])]))]',
                'attributes' => 
                array (
                  'startLine' => 35,
                  'endLine' => 64,
                  'startTokenPos' => 186,
                  'startFilePos' => 1374,
                  'endTokenPos' => 374,
                  'endFilePos' => 2676,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 24,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'currentClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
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
            'startLine' => 82,
            'endLine' => 82,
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
        ),
        'docComment' => NULL,
        'startLine' => 82,
        'endLine' => 87,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'currentClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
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