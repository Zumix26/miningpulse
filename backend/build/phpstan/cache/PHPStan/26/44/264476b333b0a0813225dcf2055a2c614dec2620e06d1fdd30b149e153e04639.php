<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/EntityManagerInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\ORM\EntityManagerInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-21f395bac5b3dbfa330edce1ad1c86c7795b4d9dc504ff65976a8f174d94a08f-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\ORM\\EntityManagerInterface',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/EntityManagerInterface.php',
      ),
    ),
    'namespace' => 'Doctrine\\ORM',
    'name' => 'Doctrine\\ORM\\EntityManagerInterface',
    'shortName' => 'EntityManagerInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 241,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'Doctrine\\Persistence\\ObjectManager',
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
      'getRepository' => 
      array (
        'name' => 'getRepository',
        'parameters' => 
        array (
          'className' => 
          array (
            'name' => 'className',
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
            'startLine' => 31,
            'endLine' => 31,
            'startColumn' => 35,
            'endColumn' => 51,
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
            'name' => 'Doctrine\\ORM\\EntityRepository',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * {@inheritDoc}
 *
 * @param class-string<T> $className
 *
 * @return EntityRepository<T>
 *
 * @template T of object
 */',
        'startLine' => 31,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 71,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getCache' => 
      array (
        'name' => 'getCache',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'Doctrine\\ORM\\Cache',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the cache API for managing the second level cache regions or NULL if the cache is not enabled.
 */',
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 43,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getConnection' => 
      array (
        'name' => 'getConnection',
        'parameters' => 
        array (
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
 * Gets the database connection object used by the EntityManager.
 */',
        'startLine' => 41,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getMetadataFactory' => 
      array (
        'name' => 'getMetadataFactory',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Mapping\\ClassMetadataFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 63,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getExpressionBuilder' => 
      array (
        'name' => 'getExpressionBuilder',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\Expr',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets an ExpressionBuilder used for object-oriented construction of query expressions.
 *
 * Example:
 *
 * <code>
 *     $qb = $em->createQueryBuilder();
 *     $expr = $em->getExpressionBuilder();
 *     $qb->select(\'u\')->from(\'User\', \'u\')
 *         ->where($expr->orX($expr->eq(\'u.id\', 1), $expr->eq(\'u.id\', 2)));
 * </code>
 */',
        'startLine' => 57,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 49,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'beginTransaction' => 
      array (
        'name' => 'beginTransaction',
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
 * Starts a transaction on the underlying database connection.
 */',
        'startLine' => 62,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 45,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'wrapInTransaction' => 
      array (
        'name' => 'wrapInTransaction',
        'parameters' => 
        array (
          'func' => 
          array (
            'name' => 'func',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'callable',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 81,
            'endLine' => 81,
            'startColumn' => 39,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Executes a function in a transaction.
 *
 * The function gets passed this EntityManager instance as an (optional) parameter.
 *
 * {@link flush} is invoked prior to transaction commit.
 *
 * If an exception occurs during execution of the function or flushing or transaction commit,
 * the transaction is rolled back, the EntityManager closed and the exception re-thrown.
 *
 * @phpstan-param callable(self): T $func The function to execute transactionally.
 *
 * @return mixed The value returned from the closure.
 * @phpstan-return T
 *
 * @template T
 */',
        'startLine' => 81,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 61,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'commit' => 
      array (
        'name' => 'commit',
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
 * Commits a transaction on the underlying database connection.
 */',
        'startLine' => 86,
        'endLine' => 86,
        'startColumn' => 5,
        'endColumn' => 35,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'rollback' => 
      array (
        'name' => 'rollback',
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
 * Performs a rollback on the underlying database connection.
 */',
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 37,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'createQuery' => 
      array (
        'name' => 'createQuery',
        'parameters' => 
        array (
          'dql' => 
          array (
            'name' => 'dql',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 98,
                'endLine' => 98,
                'startTokenPos' => 231,
                'startFilePos' => 2820,
                'endTokenPos' => 231,
                'endFilePos' => 2821,
              ),
            ),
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
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 33,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a new Query object.
 *
 * @param string $dql The DQL string.
 */',
        'startLine' => 98,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 57,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'createNativeQuery' => 
      array (
        'name' => 'createNativeQuery',
        'parameters' => 
        array (
          'sql' => 
          array (
            'name' => 'sql',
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
            'startLine' => 103,
            'endLine' => 103,
            'startColumn' => 39,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'rsm' => 
          array (
            'name' => 'rsm',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\ORM\\Query\\ResultSetMapping',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 103,
            'endLine' => 103,
            'startColumn' => 52,
            'endColumn' => 72,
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
            'name' => 'Doctrine\\ORM\\NativeQuery',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a native SQL query.
 */',
        'startLine' => 103,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 87,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'createQueryBuilder' => 
      array (
        'name' => 'createQueryBuilder',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\QueryBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Create a QueryBuilder instance
 */',
        'startLine' => 108,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 55,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'find' => 
      array (
        'name' => 'find',
        'parameters' => 
        array (
          'className' => 
          array (
            'name' => 'className',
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
            'startLine' => 133,
            'endLine' => 133,
            'startColumn' => 26,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 133,
            'endLine' => 133,
            'startColumn' => 45,
            'endColumn' => 53,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'lockMode' => 
          array (
            'name' => 'lockMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 133,
                'endLine' => 133,
                'startTokenPos' => 302,
                'startFilePos' => 4222,
                'endTokenPos' => 302,
                'endFilePos' => 4225,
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
                      'name' => 'Doctrine\\DBAL\\LockMode',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  2 => 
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
            'startLine' => 133,
            'endLine' => 133,
            'startColumn' => 56,
            'endColumn' => 89,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'lockVersion' => 
          array (
            'name' => 'lockVersion',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 133,
                'endLine' => 133,
                'startTokenPos' => 313,
                'startFilePos' => 4252,
                'endTokenPos' => 313,
                'endFilePos' => 4255,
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
                      'name' => 'int',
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
            'startLine' => 133,
            'endLine' => 133,
            'startColumn' => 92,
            'endColumn' => 119,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'object',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Finds an Entity by its identifier.
 *
 * @param string            $className   The class name of the entity to find.
 * @param mixed             $id          The identity of the entity to find.
 * @param LockMode|int|null $lockMode    One of the \\Doctrine\\DBAL\\LockMode::* constants
 *                                       or NULL if no specific lock mode should be used
 *                                       during the search.
 * @param int|null          $lockVersion The version of the entity to find when using
 *                                       optimistic locking.
 * @phpstan-param class-string<T> $className
 * @phpstan-param LockMode::*|null $lockMode
 *
 * @return object|null The entity instance or NULL if the entity can not be found.
 * @phpstan-return T|null
 *
 * @throws OptimisticLockException
 * @throws ORMInvalidArgumentException
 * @throws TransactionRequiredException
 * @throws ORMException
 *
 * @template T of object
 */',
        'startLine' => 133,
        'endLine' => 133,
        'startColumn' => 5,
        'endColumn' => 134,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'refresh' => 
      array (
        'name' => 'refresh',
        'parameters' => 
        array (
          'object' => 
          array (
            'name' => 'object',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'object',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 148,
            'endLine' => 148,
            'startColumn' => 29,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'lockMode' => 
          array (
            'name' => 'lockMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 148,
                'endLine' => 148,
                'startTokenPos' => 345,
                'startFilePos' => 4922,
                'endTokenPos' => 345,
                'endFilePos' => 4925,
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
                      'name' => 'Doctrine\\DBAL\\LockMode',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  2 => 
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
            'startLine' => 148,
            'endLine' => 148,
            'startColumn' => 45,
            'endColumn' => 78,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Refreshes the persistent state of an object from the database,
 * overriding any local changes that have not yet been persisted.
 *
 * @param LockMode|int|null $lockMode One of the \\Doctrine\\DBAL\\LockMode::* constants
 *                                    or NULL if no specific lock mode should be used
 *                                    during the search.
 * @phpstan-param LockMode::*|null $lockMode
 *
 * @throws ORMInvalidArgumentException
 * @throws ORMException
 * @throws TransactionRequiredException
 */',
        'startLine' => 148,
        'endLine' => 148,
        'startColumn' => 5,
        'endColumn' => 86,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getReference' => 
      array (
        'name' => 'getReference',
        'parameters' => 
        array (
          'entityName' => 
          array (
            'name' => 'entityName',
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
            'startLine' => 163,
            'endLine' => 163,
            'startColumn' => 34,
            'endColumn' => 51,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'mixed',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 163,
            'endLine' => 163,
            'startColumn' => 54,
            'endColumn' => 62,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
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
                  'name' => 'object',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets a reference to the entity identified by the given type and identifier
 * without actually loading it, if the entity is not yet loaded.
 *
 * @param class-string<T> $entityName The name of the entity type.
 * @param mixed           $id         The entity identifier.
 *
 * @return T|null The entity reference.
 *
 * @throws ORMException
 *
 * @template T of object
 */',
        'startLine' => 163,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 77,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'close' => 
      array (
        'name' => 'close',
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
 * Closes the EntityManager. All entities that are currently managed
 * by this EntityManager become detached. The EntityManager may no longer
 * be used after it is closed.
 */',
        'startLine' => 170,
        'endLine' => 170,
        'startColumn' => 5,
        'endColumn' => 34,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'lock' => 
      array (
        'name' => 'lock',
        'parameters' => 
        array (
          'entity' => 
          array (
            'name' => 'entity',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'object',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 180,
            'endLine' => 180,
            'startColumn' => 26,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'lockMode' => 
          array (
            'name' => 'lockMode',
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
                      'name' => 'Doctrine\\DBAL\\LockMode',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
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
            'startLine' => 180,
            'endLine' => 180,
            'startColumn' => 42,
            'endColumn' => 63,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'lockVersion' => 
          array (
            'name' => 'lockVersion',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 180,
                'endLine' => 180,
                'startTokenPos' => 420,
                'startFilePos' => 5988,
                'endTokenPos' => 420,
                'endFilePos' => 5991,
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
                      'name' => 'DateTimeInterface',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  2 => 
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
            'startLine' => 180,
            'endLine' => 180,
            'startColumn' => 66,
            'endColumn' => 111,
            'parameterIndex' => 2,
            'isOptional' => true,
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
        'docComment' => '/**
 * Acquire a lock on the given entity.
 *
 * @phpstan-param LockMode::* $lockMode
 *
 * @throws OptimisticLockException
 * @throws PessimisticLockException
 */',
        'startLine' => 180,
        'endLine' => 180,
        'startColumn' => 5,
        'endColumn' => 119,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getEventManager' => 
      array (
        'name' => 'getEventManager',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\Common\\EventManager',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the EventManager used by the EntityManager.
 */',
        'startLine' => 185,
        'endLine' => 185,
        'startColumn' => 5,
        'endColumn' => 52,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getConfiguration' => 
      array (
        'name' => 'getConfiguration',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Configuration',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the Configuration used by the EntityManager.
 */',
        'startLine' => 190,
        'endLine' => 190,
        'startColumn' => 5,
        'endColumn' => 54,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'isOpen' => 
      array (
        'name' => 'isOpen',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Check if the Entity manager is open or closed.
 */',
        'startLine' => 195,
        'endLine' => 195,
        'startColumn' => 5,
        'endColumn' => 35,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getUnitOfWork' => 
      array (
        'name' => 'getUnitOfWork',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\UnitOfWork',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the UnitOfWork used by the EntityManager to coordinate operations.
 */',
        'startLine' => 200,
        'endLine' => 200,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'newHydrator' => 
      array (
        'name' => 'newHydrator',
        'parameters' => 
        array (
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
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
                      'name' => 'int',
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
            'startLine' => 209,
            'endLine' => 209,
            'startColumn' => 33,
            'endColumn' => 57,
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
            'name' => 'Doctrine\\ORM\\Internal\\Hydration\\AbstractHydrator',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Create a new instance for the given hydration mode.
 *
 * @phpstan-param string|AbstractQuery::HYDRATE_* $hydrationMode
 *
 * @throws ORMException
 */',
        'startLine' => 209,
        'endLine' => 209,
        'startColumn' => 5,
        'endColumn' => 77,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getProxyFactory' => 
      array (
        'name' => 'getProxyFactory',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Proxy\\ProxyFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the proxy factory used by the EntityManager to create entity proxies.
 */',
        'startLine' => 214,
        'endLine' => 214,
        'startColumn' => 5,
        'endColumn' => 52,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getFilters' => 
      array (
        'name' => 'getFilters',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\FilterCollection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the enabled filters.
 */',
        'startLine' => 219,
        'endLine' => 219,
        'startColumn' => 5,
        'endColumn' => 51,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'isFiltersStateClean' => 
      array (
        'name' => 'isFiltersStateClean',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Checks whether the state of the filter collection is clean.
 */',
        'startLine' => 224,
        'endLine' => 224,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'hasFilters' => 
      array (
        'name' => 'hasFilters',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Checks whether the Entity Manager has filters.
 */',
        'startLine' => 229,
        'endLine' => 229,
        'startColumn' => 5,
        'endColumn' => 39,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'aliasName' => NULL,
      ),
      'getClassMetadata' => 
      array (
        'name' => 'getClassMetadata',
        'parameters' => 
        array (
          'className' => 
          array (
            'name' => 'className',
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
            'startLine' => 240,
            'endLine' => 240,
            'startColumn' => 38,
            'endColumn' => 54,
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
            'name' => 'Doctrine\\ORM\\Mapping\\ClassMetadata',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * {@inheritDoc}
 *
 * @param string|class-string<T> $className
 *
 * @phpstan-return ($className is class-string<T> ? Mapping\\ClassMetadata<T> : Mapping\\ClassMetadata<object>)
 *
 * @phpstan-template T of object
 */',
        'startLine' => 240,
        'endLine' => 240,
        'startColumn' => 5,
        'endColumn' => 79,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'implementingClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
        'currentClassName' => 'Doctrine\\ORM\\EntityManagerInterface',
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