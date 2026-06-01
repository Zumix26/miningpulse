<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Controllers/Api/V1/RodentCatchController.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Infrastructure\Http\Controllers\Api\V1\RodentCatchController
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-3a15e0c27ea132c75aa2af26f7c59369824199809fcd33cd2657345b92dfcaf5',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
        'filename' => '/home/nick/pest-control.pro/backend/src/Infrastructure/Http/Controllers/Api/V1/RodentCatchController.php',
      ),
    ),
    'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
    'name' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
    'shortName' => 'RodentCatchController',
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
    'endLine' => 52,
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
      'index' => 
      array (
        'name' => 'index',
        'parameters' => 
        array (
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
            'name' => 'OpenApi\\Attributes\\Get',
            'isRepeated' => false,
            'arguments' => 
            array (
              'path' => 
              array (
                'code' => '\'/v1/rodent-catches\'',
                'attributes' => 
                array (
                  'startLine' => 15,
                  'endLine' => 15,
                  'startTokenPos' => 58,
                  'startFilePos' => 326,
                  'endTokenPos' => 58,
                  'endFilePos' => 345,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'listRodentCatches\'',
                'attributes' => 
                array (
                  'startLine' => 16,
                  'endLine' => 16,
                  'startTokenPos' => 64,
                  'startFilePos' => 369,
                  'endTokenPos' => 64,
                  'endFilePos' => 387,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Список зафиксированных поимок грызунов\'',
                'attributes' => 
                array (
                  'startLine' => 17,
                  'endLine' => 17,
                  'startTokenPos' => 70,
                  'startFilePos' => 407,
                  'endTokenPos' => 70,
                  'endFilePos' => 481,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Rodent Catches\']',
                'attributes' => 
                array (
                  'startLine' => 18,
                  'endLine' => 18,
                  'startTokenPos' => 76,
                  'startFilePos' => 498,
                  'endTokenPos' => 78,
                  'endFilePos' => 515,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 200, description: \'Список поимок\', content: new \\OpenApi\\Attributes\\JsonContent(type: \'array\', items: new \\OpenApi\\Attributes\\Items(ref: \'#/components/schemas/RodentCatchResource\')))]',
                'attributes' => 
                array (
                  'startLine' => 19,
                  'endLine' => 24,
                  'startTokenPos' => 84,
                  'startFilePos' => 537,
                  'endTokenPos' => 133,
                  'endFilePos' => 793,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 14,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
        'currentClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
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
            'startLine' => 48,
            'endLine' => 48,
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
                'code' => '\'/v1/rodent-catches\'',
                'attributes' => 
                array (
                  'startLine' => 32,
                  'endLine' => 32,
                  'startTokenPos' => 181,
                  'startFilePos' => 957,
                  'endTokenPos' => 181,
                  'endFilePos' => 976,
                ),
              ),
              'operationId' => 
              array (
                'code' => '\'registerRodentCatch\'',
                'attributes' => 
                array (
                  'startLine' => 33,
                  'endLine' => 33,
                  'startTokenPos' => 187,
                  'startFilePos' => 1000,
                  'endTokenPos' => 187,
                  'endFilePos' => 1020,
                ),
              ),
              'description' => 
              array (
                'code' => '\'Зарегистрировать факт поимки грызуна. Требует HMAC подпись в заголовке X-Signature.\'',
                'attributes' => 
                array (
                  'startLine' => 34,
                  'endLine' => 34,
                  'startTokenPos' => 193,
                  'startFilePos' => 1044,
                  'endTokenPos' => 193,
                  'endFilePos' => 1185,
                ),
              ),
              'summary' => 
              array (
                'code' => '\'Зарегистрировать поимку грызуна\'',
                'attributes' => 
                array (
                  'startLine' => 35,
                  'endLine' => 35,
                  'startTokenPos' => 199,
                  'startFilePos' => 1205,
                  'endTokenPos' => 199,
                  'endFilePos' => 1266,
                ),
              ),
              'security' => 
              array (
                'code' => '[[\'HmacSignature\' => []]]',
                'attributes' => 
                array (
                  'startLine' => 36,
                  'endLine' => 36,
                  'startTokenPos' => 205,
                  'startFilePos' => 1287,
                  'endTokenPos' => 214,
                  'endFilePos' => 1311,
                ),
              ),
              'requestBody' => 
              array (
                'code' => 'new \\OpenApi\\Attributes\\RequestBody(required: true, content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/RegisterTrapEventRequest\'))',
                'attributes' => 
                array (
                  'startLine' => 37,
                  'endLine' => 40,
                  'startTokenPos' => 220,
                  'startFilePos' => 1335,
                  'endTokenPos' => 244,
                  'endFilePos' => 1485,
                ),
              ),
              'tags' => 
              array (
                'code' => '[\'Rodent Catches\']',
                'attributes' => 
                array (
                  'startLine' => 41,
                  'endLine' => 41,
                  'startTokenPos' => 250,
                  'startFilePos' => 1502,
                  'endTokenPos' => 252,
                  'endFilePos' => 1519,
                ),
              ),
              'responses' => 
              array (
                'code' => '[new \\OpenApi\\Attributes\\Response(response: 201, description: \'Поимка зарегистрирована\', content: new \\OpenApi\\Attributes\\JsonContent(ref: \'#/components/schemas/RodentCatchResource\')), new \\OpenApi\\Attributes\\Response(response: 401, description: \'Неверная подпись\'), new \\OpenApi\\Attributes\\Response(response: 422, description: \'Ошибка валидации\')]',
                'attributes' => 
                array (
                  'startLine' => 42,
                  'endLine' => 46,
                  'startTokenPos' => 258,
                  'startFilePos' => 1541,
                  'endTokenPos' => 325,
                  'endFilePos' => 1919,
                ),
              ),
            ),
          ),
        ),
        'docComment' => NULL,
        'startLine' => 31,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Infrastructure\\Http\\Controllers\\Api\\V1',
        'declaringClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
        'implementingClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
        'currentClassName' => 'Infrastructure\\Http\\Controllers\\Api\\V1\\RodentCatchController',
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