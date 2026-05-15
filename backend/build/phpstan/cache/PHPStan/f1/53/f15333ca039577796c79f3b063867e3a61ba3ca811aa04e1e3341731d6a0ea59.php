<?php declare(strict_types = 1);

// odsl-/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/OpenApiSpec.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Http\Controllers\Api\OpenApiSpec
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.0-8.4.21-fb92efc1bad2a3706b1fbf7ea8552f9e73f44321eb8b7aa1fe4596dc51e5b78b',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Http\\Controllers\\Api\\OpenApiSpec',
        'filename' => '/home/nick/pest-control.pro/backend/src/Application/Http/Controllers/Api/OpenApiSpec.php',
      ),
    ),
    'namespace' => 'App\\Http\\Controllers\\Api',
    'name' => 'App\\Http\\Controllers\\Api\\OpenApiSpec',
    'shortName' => 'OpenApiSpec',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
      0 => 
      array (
        'name' => 'OpenApi\\Attributes\\Info',
        'isRepeated' => false,
        'arguments' => 
        array (
          'version' => 
          array (
            'code' => '\'1.0.0\'',
            'attributes' => 
            array (
              'startLine' => 10,
              'endLine' => 10,
              'startTokenPos' => 31,
              'startFilePos' => 125,
              'endTokenPos' => 31,
              'endFilePos' => 131,
            ),
          ),
          'title' => 
          array (
            'code' => '\'IoT Trap Monitoring System API\'',
            'attributes' => 
            array (
              'startLine' => 11,
              'endLine' => 11,
              'startTokenPos' => 37,
              'startFilePos' => 145,
              'endTokenPos' => 37,
              'endFilePos' => 176,
            ),
          ),
          'description' => 
          array (
            'code' => '\'API для системы мониторинга IoT ловушек для борьбы с вредителями. Включает управление шлюзами, ловушками и регистрацию событий срабатывания.\'',
            'attributes' => 
            array (
              'startLine' => 12,
              'endLine' => 12,
              'startTokenPos' => 43,
              'startFilePos' => 196,
              'endTokenPos' => 43,
              'endFilePos' => 451,
            ),
          ),
          'contact' => 
          array (
            'code' => 'new \\OpenApi\\Attributes\\Contact(email: \'support@trap-monitoring.local\')',
            'attributes' => 
            array (
              'startLine' => 13,
              'endLine' => 15,
              'startTokenPos' => 49,
              'startFilePos' => 467,
              'endTokenPos' => 59,
              'endFilePos' => 534,
            ),
          ),
          'license' => 
          array (
            'code' => 'new \\OpenApi\\Attributes\\License(name: \'MIT\')',
            'attributes' => 
            array (
              'startLine' => 16,
              'endLine' => 18,
              'startTokenPos' => 65,
              'startFilePos' => 550,
              'endTokenPos' => 75,
              'endFilePos' => 590,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'name' => 'OpenApi\\Attributes\\Server',
        'isRepeated' => true,
        'arguments' => 
        array (
          'url' => 
          array (
            'code' => '\'http://127.0.0.1:3000/api\'',
            'attributes' => 
            array (
              'startLine' => 21,
              'endLine' => 21,
              'startTokenPos' => 87,
              'startFilePos' => 617,
              'endTokenPos' => 87,
              'endFilePos' => 643,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Local Development Server\'',
            'attributes' => 
            array (
              'startLine' => 22,
              'endLine' => 22,
              'startTokenPos' => 93,
              'startFilePos' => 663,
              'endTokenPos' => 93,
              'endFilePos' => 688,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'name' => 'OpenApi\\Attributes\\Server',
        'isRepeated' => true,
        'arguments' => 
        array (
          'url' => 
          array (
            'code' => '\'https://api.trap-monitoring.local/api\'',
            'attributes' => 
            array (
              'startLine' => 25,
              'endLine' => 25,
              'startTokenPos' => 105,
              'startFilePos' => 715,
              'endTokenPos' => 105,
              'endFilePos' => 753,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Production Server\'',
            'attributes' => 
            array (
              'startLine' => 26,
              'endLine' => 26,
              'startTokenPos' => 111,
              'startFilePos' => 773,
              'endTokenPos' => 111,
              'endFilePos' => 791,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'name' => 'OpenApi\\Attributes\\SecurityScheme',
        'isRepeated' => false,
        'arguments' => 
        array (
          'securityScheme' => 
          array (
            'code' => '\'HmacSignature\'',
            'attributes' => 
            array (
              'startLine' => 29,
              'endLine' => 29,
              'startTokenPos' => 123,
              'startFilePos' => 837,
              'endTokenPos' => 123,
              'endFilePos' => 851,
            ),
          ),
          'type' => 
          array (
            'code' => '\'apiKey\'',
            'attributes' => 
            array (
              'startLine' => 30,
              'endLine' => 30,
              'startTokenPos' => 129,
              'startFilePos' => 864,
              'endTokenPos' => 129,
              'endFilePos' => 871,
            ),
          ),
          'in' => 
          array (
            'code' => '\'header\'',
            'attributes' => 
            array (
              'startLine' => 31,
              'endLine' => 31,
              'startTokenPos' => 135,
              'startFilePos' => 882,
              'endTokenPos' => 135,
              'endFilePos' => 889,
            ),
          ),
          'name' => 
          array (
            'code' => '\'X-Signature\'',
            'attributes' => 
            array (
              'startLine' => 32,
              'endLine' => 32,
              'startTokenPos' => 141,
              'startFilePos' => 902,
              'endTokenPos' => 141,
              'endFilePos' => 914,
            ),
          ),
          'description' => 
          array (
            'code' => '\'HMAC SHA-256 signature для защиты IoT endpoints. Используйте hash_hmac("sha256", payload, gateway_api_key)\'',
            'attributes' => 
            array (
              'startLine' => 33,
              'endLine' => 33,
              'startTokenPos' => 147,
              'startFilePos' => 934,
              'endTokenPos' => 147,
              'endFilePos' => 1061,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'name' => 'OpenApi\\Attributes\\Tag',
        'isRepeated' => true,
        'arguments' => 
        array (
          'name' => 
          array (
            'code' => '\'Gateways\'',
            'attributes' => 
            array (
              'startLine' => 36,
              'endLine' => 36,
              'startTokenPos' => 159,
              'startFilePos' => 1086,
              'endTokenPos' => 159,
              'endFilePos' => 1095,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Управление IoT шлюзами\'',
            'attributes' => 
            array (
              'startLine' => 37,
              'endLine' => 37,
              'startTokenPos' => 165,
              'startFilePos' => 1115,
              'endTokenPos' => 165,
              'endFilePos' => 1155,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'name' => 'OpenApi\\Attributes\\Tag',
        'isRepeated' => true,
        'arguments' => 
        array (
          'name' => 
          array (
            'code' => '\'Traps\'',
            'attributes' => 
            array (
              'startLine' => 40,
              'endLine' => 40,
              'startTokenPos' => 177,
              'startFilePos' => 1180,
              'endTokenPos' => 177,
              'endFilePos' => 1186,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Управление ловушками для вредителей\'',
            'attributes' => 
            array (
              'startLine' => 41,
              'endLine' => 41,
              'startTokenPos' => 183,
              'startFilePos' => 1206,
              'endTokenPos' => 183,
              'endFilePos' => 1274,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'name' => 'OpenApi\\Attributes\\Tag',
        'isRepeated' => true,
        'arguments' => 
        array (
          'name' => 
          array (
            'code' => '\'Trap Events\'',
            'attributes' => 
            array (
              'startLine' => 44,
              'endLine' => 44,
              'startTokenPos' => 195,
              'startFilePos' => 1299,
              'endTokenPos' => 195,
              'endFilePos' => 1311,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Регистрация событий срабатывания ловушек\'',
            'attributes' => 
            array (
              'startLine' => 45,
              'endLine' => 45,
              'startTokenPos' => 201,
              'startFilePos' => 1331,
              'endTokenPos' => 201,
              'endFilePos' => 1409,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'name' => 'OpenApi\\Attributes\\Tag',
        'isRepeated' => true,
        'arguments' => 
        array (
          'name' => 
          array (
            'code' => '\'Facilities\'',
            'attributes' => 
            array (
              'startLine' => 48,
              'endLine' => 48,
              'startTokenPos' => 213,
              'startFilePos' => 1434,
              'endTokenPos' => 213,
              'endFilePos' => 1445,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Управление объектами/зданиями\'',
            'attributes' => 
            array (
              'startLine' => 49,
              'endLine' => 49,
              'startTokenPos' => 219,
              'startFilePos' => 1465,
              'endTokenPos' => 219,
              'endFilePos' => 1522,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'name' => 'OpenApi\\Attributes\\Tag',
        'isRepeated' => true,
        'arguments' => 
        array (
          'name' => 
          array (
            'code' => '\'Customers\'',
            'attributes' => 
            array (
              'startLine' => 52,
              'endLine' => 52,
              'startTokenPos' => 231,
              'startFilePos' => 1547,
              'endTokenPos' => 231,
              'endFilePos' => 1557,
            ),
          ),
          'description' => 
          array (
            'code' => '\'Управление клиентами\'',
            'attributes' => 
            array (
              'startLine' => 53,
              'endLine' => 53,
              'startTokenPos' => 237,
              'startFilePos' => 1577,
              'endTokenPos' => 237,
              'endFilePos' => 1617,
            ),
          ),
        ),
      ),
    ),
    'startLine' => 9,
    'endLine' => 58,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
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