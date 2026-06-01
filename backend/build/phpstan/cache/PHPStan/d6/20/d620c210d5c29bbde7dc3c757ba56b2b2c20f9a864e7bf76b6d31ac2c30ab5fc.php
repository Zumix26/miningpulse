<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../php-amqplib/php-amqplib/PhpAmqpLib/Connection/AMQPStreamConnection.php-PHPStan\BetterReflection\Reflection\ReflectionClass-PhpAmqpLib\Connection\AMQPStreamConnection
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-e19b0bbc41ab4cd828bb1079916a70b25829963f0692a0ccb13db5e661e7f724-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../php-amqplib/php-amqplib/PhpAmqpLib/Connection/AMQPStreamConnection.php',
      ),
    ),
    'namespace' => 'PhpAmqpLib\\Connection',
    'name' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
    'shortName' => 'AMQPStreamConnection',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 7,
    'endLine' => 134,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'PhpAmqpLib\\Connection\\AbstractConnection',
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
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'host' => 
          array (
            'name' => 'host',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 30,
            'endLine' => 30,
            'startColumn' => 9,
            'endColumn' => 13,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'port' => 
          array (
            'name' => 'port',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 31,
            'endLine' => 31,
            'startColumn' => 9,
            'endColumn' => 13,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'user' => 
          array (
            'name' => 'user',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 32,
            'endLine' => 32,
            'startColumn' => 9,
            'endColumn' => 13,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'password' => 
          array (
            'name' => 'password',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 33,
            'endLine' => 33,
            'startColumn' => 9,
            'endColumn' => 17,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
          'vhost' => 
          array (
            'name' => 'vhost',
            'default' => 
            array (
              'code' => '\'/\'',
              'attributes' => 
              array (
                'startLine' => 34,
                'endLine' => 34,
                'startTokenPos' => 47,
                'startFilePos' => 906,
                'endTokenPos' => 47,
                'endFilePos' => 908,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 34,
            'endLine' => 34,
            'startColumn' => 9,
            'endColumn' => 20,
            'parameterIndex' => 4,
            'isOptional' => true,
          ),
          'insist' => 
          array (
            'name' => 'insist',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 35,
                'endLine' => 35,
                'startTokenPos' => 54,
                'startFilePos' => 929,
                'endTokenPos' => 54,
                'endFilePos' => 933,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 35,
            'endLine' => 35,
            'startColumn' => 9,
            'endColumn' => 23,
            'parameterIndex' => 5,
            'isOptional' => true,
          ),
          'login_method' => 
          array (
            'name' => 'login_method',
            'default' => 
            array (
              'code' => '\'AMQPLAIN\'',
              'attributes' => 
              array (
                'startLine' => 36,
                'endLine' => 36,
                'startTokenPos' => 61,
                'startFilePos' => 960,
                'endTokenPos' => 61,
                'endFilePos' => 969,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 36,
            'endLine' => 36,
            'startColumn' => 9,
            'endColumn' => 34,
            'parameterIndex' => 6,
            'isOptional' => true,
          ),
          'login_response' => 
          array (
            'name' => 'login_response',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 37,
                'endLine' => 37,
                'startTokenPos' => 68,
                'startFilePos' => 998,
                'endTokenPos' => 68,
                'endFilePos' => 1001,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 37,
            'endLine' => 37,
            'startColumn' => 9,
            'endColumn' => 30,
            'parameterIndex' => 7,
            'isOptional' => true,
          ),
          'locale' => 
          array (
            'name' => 'locale',
            'default' => 
            array (
              'code' => '\'en_US\'',
              'attributes' => 
              array (
                'startLine' => 38,
                'endLine' => 38,
                'startTokenPos' => 75,
                'startFilePos' => 1022,
                'endTokenPos' => 75,
                'endFilePos' => 1028,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 38,
            'endLine' => 38,
            'startColumn' => 9,
            'endColumn' => 25,
            'parameterIndex' => 8,
            'isOptional' => true,
          ),
          'connection_timeout' => 
          array (
            'name' => 'connection_timeout',
            'default' => 
            array (
              'code' => '3.0',
              'attributes' => 
              array (
                'startLine' => 39,
                'endLine' => 39,
                'startTokenPos' => 82,
                'startFilePos' => 1061,
                'endTokenPos' => 82,
                'endFilePos' => 1063,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 39,
            'endLine' => 39,
            'startColumn' => 9,
            'endColumn' => 33,
            'parameterIndex' => 9,
            'isOptional' => true,
          ),
          'read_write_timeout' => 
          array (
            'name' => 'read_write_timeout',
            'default' => 
            array (
              'code' => '3.0',
              'attributes' => 
              array (
                'startLine' => 40,
                'endLine' => 40,
                'startTokenPos' => 89,
                'startFilePos' => 1096,
                'endTokenPos' => 89,
                'endFilePos' => 1098,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 40,
            'endLine' => 40,
            'startColumn' => 9,
            'endColumn' => 33,
            'parameterIndex' => 10,
            'isOptional' => true,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 41,
                'endLine' => 41,
                'startTokenPos' => 96,
                'startFilePos' => 1120,
                'endTokenPos' => 96,
                'endFilePos' => 1123,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 41,
            'endLine' => 41,
            'startColumn' => 9,
            'endColumn' => 23,
            'parameterIndex' => 11,
            'isOptional' => true,
          ),
          'keepalive' => 
          array (
            'name' => 'keepalive',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 42,
                'endLine' => 42,
                'startTokenPos' => 103,
                'startFilePos' => 1147,
                'endTokenPos' => 103,
                'endFilePos' => 1151,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 42,
            'endLine' => 42,
            'startColumn' => 9,
            'endColumn' => 26,
            'parameterIndex' => 12,
            'isOptional' => true,
          ),
          'heartbeat' => 
          array (
            'name' => 'heartbeat',
            'default' => 
            array (
              'code' => '0',
              'attributes' => 
              array (
                'startLine' => 43,
                'endLine' => 43,
                'startTokenPos' => 110,
                'startFilePos' => 1175,
                'endTokenPos' => 110,
                'endFilePos' => 1175,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 43,
            'endLine' => 43,
            'startColumn' => 9,
            'endColumn' => 22,
            'parameterIndex' => 13,
            'isOptional' => true,
          ),
          'channel_rpc_timeout' => 
          array (
            'name' => 'channel_rpc_timeout',
            'default' => 
            array (
              'code' => '0.0',
              'attributes' => 
              array (
                'startLine' => 44,
                'endLine' => 44,
                'startTokenPos' => 117,
                'startFilePos' => 1209,
                'endTokenPos' => 117,
                'endFilePos' => 1211,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 44,
            'endLine' => 44,
            'startColumn' => 9,
            'endColumn' => 34,
            'parameterIndex' => 14,
            'isOptional' => true,
          ),
          'ssl_protocol' => 
          array (
            'name' => 'ssl_protocol',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 45,
                'endLine' => 45,
                'startTokenPos' => 124,
                'startFilePos' => 1238,
                'endTokenPos' => 124,
                'endFilePos' => 1241,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 45,
            'endLine' => 45,
            'startColumn' => 9,
            'endColumn' => 28,
            'parameterIndex' => 15,
            'isOptional' => true,
          ),
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 46,
                'endLine' => 46,
                'startTokenPos' => 134,
                'startFilePos' => 1284,
                'endTokenPos' => 134,
                'endFilePos' => 1287,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'PhpAmqpLib\\Connection\\AMQPConnectionConfig',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 46,
            'endLine' => 46,
            'startColumn' => 9,
            'endColumn' => 44,
            'parameterIndex' => 16,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param string $host
 * @param int $port
 * @param string $user
 * @param string $password
 * @param string $vhost
 * @param bool $insist
 * @param string $login_method
 * @param null $login_response @deprecated
 * @param string $locale
 * @param float $connection_timeout
 * @param float $read_write_timeout
 * @param resource|array|null $context
 * @param bool $keepalive
 * @param int $heartbeat
 * @param float $channel_rpc_timeout
 * @param string|AMQPConnectionConfig|null $ssl_protocol @deprecated
 * @param AMQPConnectionConfig|null $config
 * @throws \\Exception
 */',
        'startLine' => 29,
        'endLine' => 88,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => true,
        'modifiers' => 1,
        'namespace' => 'PhpAmqpLib\\Connection',
        'declaringClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'implementingClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'currentClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'aliasName' => NULL,
      ),
      'try_create_connection' => 
      array (
        'name' => 'try_create_connection',
        'parameters' => 
        array (
          'host' => 
          array (
            'name' => 'host',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 53,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'port' => 
          array (
            'name' => 'port',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 60,
            'endColumn' => 64,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'user' => 
          array (
            'name' => 'user',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 67,
            'endColumn' => 71,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'password' => 
          array (
            'name' => 'password',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 74,
            'endColumn' => 82,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
          'vhost' => 
          array (
            'name' => 'vhost',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 85,
            'endColumn' => 90,
            'parameterIndex' => 4,
            'isOptional' => false,
          ),
          'options' => 
          array (
            'name' => 'options',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 94,
            'endLine' => 94,
            'startColumn' => 93,
            'endColumn' => 100,
            'parameterIndex' => 5,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use AmqpConnectionFactory
 * @throws \\Exception
 */',
        'startLine' => 94,
        'endLine' => 133,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'PhpAmqpLib\\Connection',
        'declaringClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'implementingClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
        'currentClassName' => 'PhpAmqpLib\\Connection\\AMQPStreamConnection',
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