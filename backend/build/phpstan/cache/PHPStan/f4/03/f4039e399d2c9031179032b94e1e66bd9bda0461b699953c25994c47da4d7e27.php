<?php declare(strict_types = 1);

// odsl-/var/www/src/Infrastructure/Http/Controllers/Api/V1/TrapEventController.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Controllers\Api\V1\TrapEventController
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-d497f1213366a153198cdb89130f17d940a26064c5ea5f8e07d1ab6198c89b98',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\TrapEventController',
        'filename' => '/var/www/src/Infrastructure/Http/Controllers/Api/V1/TrapEventController.php',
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
    'startLine' => 16,
    'endLine' => 72,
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
    ),
    'immediateMethods' => 
    array (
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
            'startLine' => 61,
            'endLine' => 61,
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
                  'startLine' => 20,
                  'endLine' => 20,
                  'startTokenPos' => 78,
                  'startFilePos' => 512,
                  'endTokenPos' => 78,
                  'endFilePos' => 528,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'registerTrapEvent\'',
                'attributes' => 
                array (
                  'startLine' => 21,
                  'endLine' => 21,
                  'startTokenPos' => 84,
                  'startFilePos' => 552,
                  'endTokenPos' => 84,
                  'endFilePos' => 570,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Зарегистрировать событие срабатывания ловушки. Требует HMAC подпись в заголовке X-Signature для аутентификации IoT устройства.\'',
                'attributes' => 
                array (
                  'startLine' => 22,
                  'endLine' => 22,
                  'startTokenPos' => 90,
                  'startFilePos' => 594,
                  'endTokenPos' => 90,
                  'endFilePos' => 814,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Зарегистрировать событие ловушки\'',
                'attributes' => 
                array (
                  'startLine' => 23,
                  'endLine' => 23,
                  'startTokenPos' => 96,
                  'startFilePos' => 834,
                  'endTokenPos' => 96,
                  'endFilePos' => 897,
                ),
              ),
              'security' => 
              array (
                'code' => '[[\'HmacSignature\' => []]]',
                'attributes' => 
                array (
                  'startLine' => 24,
                  'endLine' => 24,
                  'startTokenPos' => 102,
                  'startFilePos' => 918,
                  'endTokenPos' => 111,
                  'endFilePos' => 942,
                ),
              ),
              'requestBody' => 
              array (
                'code' => 'new \\OpenApi\\Attributes\\RequestBody(required: true, content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/RegisterTrapEventRequest\'))',
                'attributes' => 
                array (
                  'startLine' => 25,
                  'endLine' => 28,
                  'startTokenPos' => 117,
                  'startFilePos' => 966,
                  'endTokenPos' => 141,
                  'endFilePos' => 1116,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Trap Events\']',
                'attributes' => 
                array (
                  'startLine' => 29,
                  'endLine' => 29,
                  'startTokenPos' => 147,
                  'startFilePos' => 1133,
                  'endTokenPos' => 149,
                  'endFilePos' => 1147,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Событие успешно зарегистрировано\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/TrapEventResource\')), new \\OpenApi\\Attributes\\Response(response: 401, description: \'Неверная или отсутствующая HMAC подпись\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'Invalid signature\')])), new \\OpenApi\\Attributes\\Response(response: 422, description: \'Ошибка валидации\', content: new \\OpenApi\\Attributes\\JsonContent(properties: [new \\OpenApi\\Attributes\\Property(property: \'message\', type: \'string\', example: \'The trap id field is required.\'), new \\OpenApi\\Attributes\\Property(property: \'errors\', type: \'object\', example: [\'trap_id\' => [\'The trap id field is required.\']])]))]',
                'attributes' => 
                array (
                  'startLine' => 30,
                  'endLine' => 59,
                  'startTokenPos' => 155,
                  'startFilePos' => 1169,
                  'endTokenPos' => 343,
                  'endFilePos' => 2471,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 19,
        'endLine' => 64,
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
            'startLine' => 66,
            'endLine' => 66,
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
        'startLine' => 66,
        'endLine' => 71,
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