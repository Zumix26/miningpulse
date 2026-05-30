<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/DriverManager.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\DBAL\DriverManager
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-70da014c749a981f81e5073811cf115010a8a29dc36d160204bed1eab407f105-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\DBAL\\DriverManager',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/DriverManager.php',
      ),
    ),
    'namespace' => 'Doctrine\\DBAL',
    'name' => 'Doctrine\\DBAL\\DriverManager',
    'shortName' => 'DriverManager',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 32,
    'docComment' => '/**
 * Factory for creating {@see Connection} instances.
 *
 * @phpstan-type OverrideParams = array{
 *     application_name?: string,
 *     charset?: string,
 *     dbname?: string,
 *     defaultTableOptions?: array<string, mixed>,
 *     driver?: key-of<self::DRIVER_MAP>,
 *     driverClass?: class-string<Driver>,
 *     driverOptions?: array<mixed>,
 *     host?: string,
 *     memory?: bool,
 *     password?: string,
 *     path?: string,
 *     persistent?: bool,
 *     port?: int,
 *     serverVersion?: string,
 *     sessionMode?: int,
 *     user?: string,
 *     unix_socket?: string,
 *     wrapperClass?: class-string<Connection>,
 * }
 * @phpstan-type Params = array{
 *     application_name?: string,
 *     charset?: string,
 *     dbname?: string,
 *     defaultTableOptions?: array<string, mixed>,
 *     driver?: key-of<self::DRIVER_MAP>,
 *     driverClass?: class-string<Driver>,
 *     driverOptions?: array<mixed>,
 *     host?: string,
 *     keepReplica?: bool,
 *     memory?: bool,
 *     password?: string,
 *     path?: string,
 *     persistent?: bool,
 *     port?: int,
 *     primary?: OverrideParams,
 *     replica?: array<OverrideParams>,
 *     serverVersion?: string,
 *     sessionMode?: int,
 *     user?: string,
 *     wrapperClass?: class-string<Connection>,
 *     unix_socket?: string,
 * }
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 70,
    'endLine' => 191,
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
      'DRIVER_MAP' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\DriverManager',
        'implementingClassName' => 'Doctrine\\DBAL\\DriverManager',
        'name' => 'DRIVER_MAP',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'pdo_mysql\' => \\Doctrine\\DBAL\\Driver\\PDO\\MySQL\\Driver::class, \'pdo_sqlite\' => \\Doctrine\\DBAL\\Driver\\PDO\\SQLite\\Driver::class, \'pdo_pgsql\' => \\Doctrine\\DBAL\\Driver\\PDO\\PgSQL\\Driver::class, \'pdo_oci\' => \\Doctrine\\DBAL\\Driver\\PDO\\OCI\\Driver::class, \'oci8\' => \\Doctrine\\DBAL\\Driver\\OCI8\\Driver::class, \'ibm_db2\' => \\Doctrine\\DBAL\\Driver\\IBMDB2\\Driver::class, \'pdo_sqlsrv\' => \\Doctrine\\DBAL\\Driver\\PDO\\SQLSrv\\Driver::class, \'mysqli\' => \\Doctrine\\DBAL\\Driver\\Mysqli\\Driver::class, \'pgsql\' => \\Doctrine\\DBAL\\Driver\\PgSQL\\Driver::class, \'sqlsrv\' => \\Doctrine\\DBAL\\Driver\\SQLSrv\\Driver::class, \'sqlite3\' => \\Doctrine\\DBAL\\Driver\\SQLite3\\Driver::class]',
          'attributes' => 
          array (
            'startLine' => 77,
            'endLine' => 89,
            'startTokenPos' => 109,
            'startFilePos' => 2146,
            'endTokenPos' => 210,
            'endFilePos' => 2671,
          ),
        ),
        'docComment' => '/**
 * List of supported drivers and their mappings to the driver classes.
 *
 * To add your own driver use the \'driverClass\' parameter to {@see DriverManager::getConnection()}.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 77,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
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
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Private constructor. This class cannot be instantiated.
 *
 * @codeCoverageIgnore
 */',
        'startLine' => 96,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\DBAL',
        'declaringClassName' => 'Doctrine\\DBAL\\DriverManager',
        'implementingClassName' => 'Doctrine\\DBAL\\DriverManager',
        'currentClassName' => 'Doctrine\\DBAL\\DriverManager',
        'aliasName' => NULL,
      ),
      'getConnection' => 
      array (
        'name' => 'getConnection',
        'parameters' => 
        array (
          'params' => 
          array (
            'name' => 'params',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
              0 => 
              array (
                'name' => 'SensitiveParameter',
                'isRepeated' => false,
                'arguments' => 
                array (
                ),
              ),
            ),
            'startLine' => 138,
            'endLine' => 139,
            'startColumn' => 9,
            'endColumn' => 21,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 140,
                'endLine' => 140,
                'startTokenPos' => 254,
                'startFilePos' => 4283,
                'endTokenPos' => 254,
                'endFilePos' => 4286,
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
                      'name' => 'Doctrine\\DBAL\\Configuration',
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
            'startLine' => 140,
            'endLine' => 140,
            'startColumn' => 9,
            'endColumn' => 37,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Connection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a connection object based on the specified parameters.
 * This method returns a Doctrine\\DBAL\\Connection which wraps the underlying
 * driver connection.
 *
 * $params must contain at least one of the following.
 *
 * Either \'driver\' with one of the array keys of {@see DRIVER_MAP},
 * OR \'driverClass\' that contains the full class name (with namespace) of the
 * driver class to instantiate.
 *
 * Other (optional) parameters:
 *
 * <b>user (string)</b>:
 * The username to use when connecting.
 *
 * <b>password (string)</b>:
 * The password to use when connecting.
 *
 * <b>driverOptions (array)</b>:
 * Any additional driver-specific options for the driver. These are just passed
 * through to the driver.
 *
 * <b>wrapperClass</b>:
 * You may specify a custom wrapper class through the \'wrapperClass\'
 * parameter but this class MUST inherit from Doctrine\\DBAL\\Connection.
 *
 * <b>driverClass</b>:
 * The driver class to use.
 *
 * @param Configuration|null $config The configuration to use.
 * @phpstan-param Params $params
 *
 * @phpstan-return ($params is array{wrapperClass: class-string<T>} ? T : Connection)
 *
 * @template T of Connection
 */',
        'startLine' => 137,
        'endLine' => 156,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL',
        'declaringClassName' => 'Doctrine\\DBAL\\DriverManager',
        'implementingClassName' => 'Doctrine\\DBAL\\DriverManager',
        'currentClassName' => 'Doctrine\\DBAL\\DriverManager',
        'aliasName' => NULL,
      ),
      'getAvailableDrivers' => 
      array (
        'name' => 'getAvailableDrivers',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the list of supported drivers.
 *
 * @return string[]
 * @phpstan-return list<key-of<self::DRIVER_MAP>>
 */',
        'startLine' => 164,
        'endLine' => 167,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL',
        'declaringClassName' => 'Doctrine\\DBAL\\DriverManager',
        'implementingClassName' => 'Doctrine\\DBAL\\DriverManager',
        'currentClassName' => 'Doctrine\\DBAL\\DriverManager',
        'aliasName' => NULL,
      ),
      'createDriver' => 
      array (
        'name' => 'createDriver',
        'parameters' => 
        array (
          'driver' => 
          array (
            'name' => 'driver',
            'default' => NULL,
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
                      'name' => 'string',
                      'isIdentifier' => true,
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
            'startLine' => 173,
            'endLine' => 173,
            'startColumn' => 42,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'driverClass' => 
          array (
            'name' => 'driverClass',
            'default' => NULL,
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
                      'name' => 'string',
                      'isIdentifier' => true,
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
            'startLine' => 173,
            'endLine' => 173,
            'startColumn' => 59,
            'endColumn' => 78,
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
            'name' => 'Doctrine\\DBAL\\Driver',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param class-string<Driver>|null     $driverClass
 * @param key-of<self::DRIVER_MAP>|null $driver
 */',
        'startLine' => 173,
        'endLine' => 190,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 20,
        'namespace' => 'Doctrine\\DBAL',
        'declaringClassName' => 'Doctrine\\DBAL\\DriverManager',
        'implementingClassName' => 'Doctrine\\DBAL\\DriverManager',
        'currentClassName' => 'Doctrine\\DBAL\\DriverManager',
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