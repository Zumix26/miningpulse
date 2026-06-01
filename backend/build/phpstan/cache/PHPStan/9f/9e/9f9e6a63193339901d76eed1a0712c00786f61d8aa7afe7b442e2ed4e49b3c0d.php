<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/Query.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\ORM\Query
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-90c5e11ea515151494f74c8d00e423570febd24842114fda00c1903e9c714c2a-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\ORM\\Query',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/Query.php',
      ),
    ),
    'namespace' => 'Doctrine\\ORM',
    'name' => 'Doctrine\\ORM\\Query',
    'shortName' => 'Query',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * A Query object represents a DQL query.
 *
 * @final
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 46,
    'endLine' => 719,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Doctrine\\ORM\\AbstractQuery',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'STATE_CLEAN' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'STATE_CLEAN',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 51,
            'endLine' => 51,
            'startTokenPos' => 223,
            'startFilePos' => 1325,
            'endTokenPos' => 223,
            'endFilePos' => 1325,
          ),
        ),
        'docComment' => '/**
 * A query object is in CLEAN state when it has NO unparsed/unprocessed DQL parts.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'STATE_DIRTY' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'STATE_DIRTY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 58,
            'endLine' => 58,
            'startTokenPos' => 236,
            'startFilePos' => 1564,
            'endTokenPos' => 236,
            'endFilePos' => 1564,
          ),
        ),
        'docComment' => '/**
 * A query object is in state DIRTY when it has DQL parts that have not yet been
 * parsed/processed. This is automatically defined as DIRTY when addDqlQueryPart
 * is called.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 58,
        'endLine' => 58,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'HINT_REFRESH' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_REFRESH',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.refresh\'',
          'attributes' => 
          array (
            'startLine' => 66,
            'endLine' => 66,
            'startTokenPos' => 251,
            'startFilePos' => 1798,
            'endTokenPos' => 251,
            'endFilePos' => 1815,
          ),
        ),
        'docComment' => '/**
 * The refresh hint turns any query into a refresh query with the result that
 * any local changes in entities are overridden with the fetched values.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 66,
        'endLine' => 66,
        'startColumn' => 5,
        'endColumn' => 51,
      ),
      'HINT_CACHE_ENABLED' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_CACHE_ENABLED',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.cache.enabled\'',
          'attributes' => 
          array (
            'startLine' => 68,
            'endLine' => 68,
            'startTokenPos' => 262,
            'startFilePos' => 1857,
            'endTokenPos' => 262,
            'endFilePos' => 1880,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 68,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 63,
      ),
      'HINT_CACHE_EVICT' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_CACHE_EVICT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.cache.evict\'',
          'attributes' => 
          array (
            'startLine' => 70,
            'endLine' => 70,
            'startTokenPos' => 273,
            'startFilePos' => 1920,
            'endTokenPos' => 273,
            'endFilePos' => 1941,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 70,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 59,
      ),
      'HINT_REFRESH_ENTITY' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_REFRESH_ENTITY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.refresh.entity\'',
          'attributes' => 
          array (
            'startLine' => 75,
            'endLine' => 75,
            'startTokenPos' => 286,
            'startFilePos' => 2089,
            'endTokenPos' => 286,
            'endFilePos' => 2113,
          ),
        ),
        'docComment' => '/**
 * Internal hint: is set to the proxy entity that is currently triggered for loading
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 75,
        'endLine' => 75,
        'startColumn' => 5,
        'endColumn' => 65,
      ),
      'HINT_FORCE_PARTIAL_LOAD' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_FORCE_PARTIAL_LOAD',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.forcePartialLoad\'',
          'attributes' => 
          array (
            'startLine' => 83,
            'endLine' => 83,
            'startTokenPos' => 299,
            'startFilePos' => 2317,
            'endTokenPos' => 299,
            'endFilePos' => 2343,
          ),
        ),
        'docComment' => '/**
 * The forcePartialLoad query hint forces a particular query to return
 * partial objects.
 *
 * @todo Rename: HINT_OPTIMIZE
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 83,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 71,
      ),
      'HINT_INCLUDE_META_COLUMNS' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_INCLUDE_META_COLUMNS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.includeMetaColumns\'',
          'attributes' => 
          array (
            'startLine' => 91,
            'endLine' => 91,
            'startTokenPos' => 312,
            'startFilePos' => 2640,
            'endTokenPos' => 312,
            'endFilePos' => 2668,
          ),
        ),
        'docComment' => '/**
 * The includeMetaColumns query hint causes meta columns like foreign keys and
 * discriminator columns to be selected and returned as part of the query result.
 *
 * This hint does only apply to non-object queries.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 75,
      ),
      'HINT_CUSTOM_TREE_WALKERS' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_CUSTOM_TREE_WALKERS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.customTreeWalkers\'',
          'attributes' => 
          array (
            'startLine' => 97,
            'endLine' => 97,
            'startTokenPos' => 325,
            'startFilePos' => 2889,
            'endTokenPos' => 325,
            'endFilePos' => 2916,
          ),
        ),
        'docComment' => '/**
 * An array of class names that implement \\Doctrine\\ORM\\Query\\TreeWalker and
 * are iterated and executed after the DQL has been parsed into an AST.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 97,
        'endLine' => 97,
        'startColumn' => 5,
        'endColumn' => 73,
      ),
      'HINT_CUSTOM_OUTPUT_WALKER' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_CUSTOM_OUTPUT_WALKER',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.customOutputWalker\'',
          'attributes' => 
          array (
            'startLine' => 103,
            'endLine' => 103,
            'startTokenPos' => 338,
            'startFilePos' => 3134,
            'endTokenPos' => 338,
            'endFilePos' => 3162,
          ),
        ),
        'docComment' => '/**
 * A string with a class name that implements \\Doctrine\\ORM\\Query\\TreeWalker
 * and is used for generating the target SQL from any DQL AST tree.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 103,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 75,
      ),
      'HINT_READ_ONLY' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_READ_ONLY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.readOnly\'',
          'attributes' => 
          array (
            'startLine' => 111,
            'endLine' => 111,
            'startTokenPos' => 351,
            'startFilePos' => 3427,
            'endTokenPos' => 351,
            'endFilePos' => 3445,
          ),
        ),
        'docComment' => '/**
 * Marks queries as creating only read only objects.
 *
 * If the object retrieved from the query is already in the identity map
 * then it does not get marked as read only if it wasn\'t already.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 111,
        'endLine' => 111,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'HINT_INTERNAL_ITERATION' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_INTERNAL_ITERATION',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.internal.iteration\'',
          'attributes' => 
          array (
            'startLine' => 113,
            'endLine' => 113,
            'startTokenPos' => 362,
            'startFilePos' => 3492,
            'endTokenPos' => 362,
            'endFilePos' => 3520,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 73,
      ),
      'HINT_LOCK_MODE' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'HINT_LOCK_MODE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'doctrine.lockMode\'',
          'attributes' => 
          array (
            'startLine' => 115,
            'endLine' => 115,
            'startTokenPos' => 373,
            'startFilePos' => 3558,
            'endTokenPos' => 373,
            'endFilePos' => 3576,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 115,
        'endLine' => 115,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
    ),
    'immediateProperties' => 
    array (
      'state' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'state',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'self::STATE_DIRTY',
          'attributes' => 
          array (
            'startLine' => 122,
            'endLine' => 122,
            'startTokenPos' => 386,
            'startFilePos' => 3702,
            'endTokenPos' => 388,
            'endFilePos' => 3718,
          ),
        ),
        'docComment' => '/**
 * The current state of this query.
 *
 * @phpstan-var self::STATE_*
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 122,
        'endLine' => 122,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'parsedTypes' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'parsedTypes',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 129,
            'endLine' => 129,
            'startTokenPos' => 401,
            'startFilePos' => 3877,
            'endTokenPos' => 402,
            'endFilePos' => 3878,
          ),
        ),
        'docComment' => '/**
 * A snapshot of the parameter types the query was parsed with.
 *
 * @var array<string,Type>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 129,
        'endLine' => 129,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dql' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'dql',
        'modifiers' => 4,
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 134,
            'endLine' => 134,
            'startTokenPos' => 417,
            'startFilePos' => 3954,
            'endTokenPos' => 417,
            'endFilePos' => 3957,
          ),
        ),
        'docComment' => '/**
 * Cached DQL query.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 134,
        'endLine' => 134,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'parserResult' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'parserResult',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\ParserResult',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * The parser result that holds DQL => SQL information.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 139,
        'endLine' => 139,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'firstResult' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'firstResult',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => '0',
          'attributes' => 
          array (
            'startLine' => 144,
            'endLine' => 144,
            'startTokenPos' => 439,
            'startFilePos' => 4175,
            'endTokenPos' => 439,
            'endFilePos' => 4175,
          ),
        ),
        'docComment' => '/**
 * The first result to return (the "offset").
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 144,
        'endLine' => 144,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxResults' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'maxResults',
        'modifiers' => 4,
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 149,
            'endLine' => 149,
            'startTokenPos' => 454,
            'startFilePos' => 4292,
            'endTokenPos' => 454,
            'endFilePos' => 4295,
          ),
        ),
        'docComment' => '/**
 * The maximum number of results to return (the "limit").
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 149,
        'endLine' => 149,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'queryCache' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'queryCache',
        'modifiers' => 4,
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
                  'name' => 'Psr\\Cache\\CacheItemPoolInterface',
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 154,
            'endLine' => 154,
            'startTokenPos' => 469,
            'startFilePos' => 4419,
            'endTokenPos' => 469,
            'endFilePos' => 4422,
          ),
        ),
        'docComment' => '/**
 * The cache driver used for caching queries.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 154,
        'endLine' => 154,
        'startColumn' => 5,
        'endColumn' => 59,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'expireQueryCache' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'expireQueryCache',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 159,
            'endLine' => 159,
            'startTokenPos' => 482,
            'startFilePos' => 4525,
            'endTokenPos' => 482,
            'endFilePos' => 4529,
          ),
        ),
        'docComment' => '/**
 * Whether or not expire the query cache.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 159,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'queryCacheTTL' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'queryCacheTTL',
        'modifiers' => 4,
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 164,
            'endLine' => 164,
            'startTokenPos' => 497,
            'startFilePos' => 4620,
            'endTokenPos' => 497,
            'endFilePos' => 4623,
          ),
        ),
        'docComment' => '/**
 * The query cache lifetime.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 164,
        'endLine' => 164,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'useQueryCache' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'name' => 'useQueryCache',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 169,
            'endLine' => 169,
            'startTokenPos' => 510,
            'startFilePos' => 4746,
            'endTokenPos' => 510,
            'endFilePos' => 4749,
          ),
        ),
        'docComment' => '/**
 * Whether to use a query cache, if available. Defaults to TRUE.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 169,
        'endLine' => 169,
        'startColumn' => 5,
        'endColumn' => 39,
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
      'getSQL' => 
      array (
        'name' => 'getSQL',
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
                  'name' => 'string',
                  'isIdentifier' => true,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'array',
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
 * Gets the SQL query/queries that correspond to this DQL query.
 *
 * @return list<string>|string The built sql query or an array of all sql queries.
 */',
        'startLine' => 176,
        'endLine' => 179,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getAST' => 
      array (
        'name' => 'getAST',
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
                  'name' => 'Doctrine\\ORM\\Query\\AST\\SelectStatement',
                  'isIdentifier' => false,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Doctrine\\ORM\\Query\\AST\\UpdateStatement',
                  'isIdentifier' => false,
                ),
              ),
              2 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'Doctrine\\ORM\\Query\\AST\\DeleteStatement',
                  'isIdentifier' => false,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the corresponding AST for this DQL query.
 */',
        'startLine' => 184,
        'endLine' => 189,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getResultSetMapping' => 
      array (
        'name' => 'getResultSetMapping',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\ResultSetMapping',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 191,
        'endLine' => 199,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'parse' => 
      array (
        'name' => 'parse',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\ParserResult',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Parses the DQL query, if necessary, and stores the parser result.
 *
 * Note: Populates $this->_parserResult as a side-effect.
 */',
        'startLine' => 206,
        'endLine' => 253,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      '_doExecute' => 
      array (
        'name' => '_doExecute',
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
                  'name' => 'Doctrine\\DBAL\\Result',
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
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 255,
        'endLine' => 297,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'evictResultSetCache' => 
      array (
        'name' => 'evictResultSetCache',
        'parameters' => 
        array (
          'executor' => 
          array (
            'name' => 'executor',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\ORM\\Query\\Exec\\AbstractSqlExecutor',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 305,
            'endLine' => 305,
            'startColumn' => 9,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'sqlParams' => 
          array (
            'name' => 'sqlParams',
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
            ),
            'startLine' => 306,
            'endLine' => 306,
            'startColumn' => 9,
            'endColumn' => 24,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'types' => 
          array (
            'name' => 'types',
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
            ),
            'startLine' => 307,
            'endLine' => 307,
            'startColumn' => 9,
            'endColumn' => 20,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'connectionParams' => 
          array (
            'name' => 'connectionParams',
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
            ),
            'startLine' => 308,
            'endLine' => 308,
            'startColumn' => 9,
            'endColumn' => 31,
            'parameterIndex' => 3,
            'isOptional' => false,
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
 * @param array<string,mixed> $sqlParams
 * @param array<string,Type>  $types
 * @param array<string,mixed> $connectionParams
 */',
        'startLine' => 304,
        'endLine' => 324,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'evictEntityCacheRegion' => 
      array (
        'name' => 'evictEntityCacheRegion',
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
 * Evict entity cache region
 */',
        'startLine' => 329,
        'endLine' => 342,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'processParameterMappings' => 
      array (
        'name' => 'processParameterMappings',
        'parameters' => 
        array (
          'paramMappings' => 
          array (
            'name' => 'paramMappings',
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
            ),
            'startLine' => 354,
            'endLine' => 354,
            'startColumn' => 47,
            'endColumn' => 66,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Processes query parameter mappings.
 *
 * @param array<list<int>> $paramMappings
 *
 * @return mixed[][]
 * @phpstan-return array{0: list<mixed>, 1: array}
 *
 * @throws Query\\QueryException
 */',
        'startLine' => 354,
        'endLine' => 397,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'resolveParameterValue' => 
      array (
        'name' => 'resolveParameterValue',
        'parameters' => 
        array (
          'parameter' => 
          array (
            'name' => 'parameter',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\ORM\\Query\\Parameter',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 403,
            'endLine' => 403,
            'startColumn' => 44,
            'endColumn' => 63,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return mixed[] tuple of (value, type)
 * @phpstan-return array{0: mixed, 1: mixed}
 */',
        'startLine' => 403,
        'endLine' => 430,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setQueryCache' => 
      array (
        'name' => 'setQueryCache',
        'parameters' => 
        array (
          'queryCache' => 
          array (
            'name' => 'queryCache',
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
                      'name' => 'Psr\\Cache\\CacheItemPoolInterface',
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
            'startLine' => 437,
            'endLine' => 437,
            'startColumn' => 35,
            'endColumn' => 73,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Defines a cache driver to be used for caching queries.
 *
 * @return $this
 */',
        'startLine' => 437,
        'endLine' => 442,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'useQueryCache' => 
      array (
        'name' => 'useQueryCache',
        'parameters' => 
        array (
          'bool' => 
          array (
            'name' => 'bool',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 449,
            'endLine' => 449,
            'startColumn' => 35,
            'endColumn' => 44,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Defines whether the query should make use of a query cache, if available.
 *
 * @return $this
 */',
        'startLine' => 449,
        'endLine' => 454,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setQueryCacheLifetime' => 
      array (
        'name' => 'setQueryCacheLifetime',
        'parameters' => 
        array (
          'timeToLive' => 
          array (
            'name' => 'timeToLive',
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
            'startLine' => 463,
            'endLine' => 463,
            'startColumn' => 43,
            'endColumn' => 62,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Defines how long the query cache will be active before expire.
 *
 * @param int|null $timeToLive How long the cache entry is valid.
 *
 * @return $this
 */',
        'startLine' => 463,
        'endLine' => 468,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getQueryCacheLifetime' => 
      array (
        'name' => 'getQueryCacheLifetime',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Retrieves the lifetime of resultset cache.
 */',
        'startLine' => 473,
        'endLine' => 476,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'expireQueryCache' => 
      array (
        'name' => 'expireQueryCache',
        'parameters' => 
        array (
          'expire' => 
          array (
            'name' => 'expire',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 483,
                'endLine' => 483,
                'startTokenPos' => 2209,
                'startFilePos' => 14108,
                'endTokenPos' => 2209,
                'endFilePos' => 14111,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 483,
            'endLine' => 483,
            'startColumn' => 38,
            'endColumn' => 56,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Defines if the query cache is active or not.
 *
 * @return $this
 */',
        'startLine' => 483,
        'endLine' => 488,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getExpireQueryCache' => 
      array (
        'name' => 'getExpireQueryCache',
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
 * Retrieves if the query cache is active or not.
 */',
        'startLine' => 493,
        'endLine' => 496,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'free' => 
      array (
        'name' => 'free',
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
        'startLine' => 498,
        'endLine' => 504,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setDQL' => 
      array (
        'name' => 'setDQL',
        'parameters' => 
        array (
          'dqlQuery' => 
          array (
            'name' => 'dqlQuery',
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
            'startLine' => 509,
            'endLine' => 509,
            'startColumn' => 28,
            'endColumn' => 43,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets a DQL query string.
 */',
        'startLine' => 509,
        'endLine' => 515,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getDQL' => 
      array (
        'name' => 'getDQL',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the DQL query that is represented by this query object.
 */',
        'startLine' => 520,
        'endLine' => 523,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getState' => 
      array (
        'name' => 'getState',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the state of this query object
 * By default the type is Doctrine_ORM_Query_Abstract::STATE_CLEAN but if it appears any unprocessed DQL
 * part, it is switched to Doctrine_ORM_Query_Abstract::STATE_DIRTY.
 *
 * @see AbstractQuery::STATE_CLEAN
 * @see AbstractQuery::STATE_DIRTY
 *
 * @return int The query state.
 * @phpstan-return self::STATE_* The query state.
 */',
        'startLine' => 536,
        'endLine' => 539,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'contains' => 
      array (
        'name' => 'contains',
        'parameters' => 
        array (
          'dql' => 
          array (
            'name' => 'dql',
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
            'startLine' => 546,
            'endLine' => 546,
            'startColumn' => 30,
            'endColumn' => 40,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Method to check if an arbitrary piece of DQL exists
 *
 * @param string $dql Arbitrary piece of DQL to check for.
 */',
        'startLine' => 546,
        'endLine' => 549,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setFirstResult' => 
      array (
        'name' => 'setFirstResult',
        'parameters' => 
        array (
          'firstResult' => 
          array (
            'name' => 'firstResult',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 558,
            'endLine' => 558,
            'startColumn' => 36,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets the position of the first result to retrieve (the "offset").
 *
 * @param int $firstResult The first result to return.
 *
 * @return $this
 */',
        'startLine' => 558,
        'endLine' => 564,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getFirstResult' => 
      array (
        'name' => 'getFirstResult',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the position of the first result the query object was set to retrieve (the "offset").
 * Returns 0 if {@link setFirstResult} was not applied to this query.
 *
 * @return int The position of the first result.
 */',
        'startLine' => 572,
        'endLine' => 575,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setMaxResults' => 
      array (
        'name' => 'setMaxResults',
        'parameters' => 
        array (
          'maxResults' => 
          array (
            'name' => 'maxResults',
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
            'startLine' => 582,
            'endLine' => 582,
            'startColumn' => 35,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets the maximum number of results to retrieve (the "limit").
 *
 * @return $this
 */',
        'startLine' => 582,
        'endLine' => 588,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getMaxResults' => 
      array (
        'name' => 'getMaxResults',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the maximum number of results the query object was set to retrieve (the "limit").
 * Returns NULL if {@link setMaxResults} was not applied to this query.
 *
 * @return int|null Maximum number of results.
 */',
        'startLine' => 596,
        'endLine' => 599,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'toIterable' => 
      array (
        'name' => 'toIterable',
        'parameters' => 
        array (
          'parameters' => 
          array (
            'name' => 'parameters',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 602,
                'endLine' => 602,
                'startTokenPos' => 2589,
                'startFilePos' => 17081,
                'endTokenPos' => 2590,
                'endFilePos' => 17082,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'iterable',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 602,
            'endLine' => 602,
            'startColumn' => 32,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'self::HYDRATE_OBJECT',
              'attributes' => 
              array (
                'startLine' => 602,
                'endLine' => 602,
                'startTokenPos' => 2597,
                'startFilePos' => 17102,
                'endTokenPos' => 2599,
                'endFilePos' => 17121,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 602,
            'endLine' => 602,
            'startColumn' => 59,
            'endColumn' => 95,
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
            'name' => 'iterable',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** {@inheritDoc} */',
        'startLine' => 602,
        'endLine' => 607,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setHint' => 
      array (
        'name' => 'setHint',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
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
            'startLine' => 609,
            'endLine' => 609,
            'startColumn' => 29,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'value' => 
          array (
            'name' => 'value',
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
            'startLine' => 609,
            'endLine' => 609,
            'startColumn' => 43,
            'endColumn' => 54,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 609,
        'endLine' => 614,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setHydrationMode' => 
      array (
        'name' => 'setHydrationMode',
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
            'startLine' => 616,
            'endLine' => 616,
            'startColumn' => 38,
            'endColumn' => 62,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 616,
        'endLine' => 621,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'setLockMode' => 
      array (
        'name' => 'setLockMode',
        'parameters' => 
        array (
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
            'startLine' => 634,
            'endLine' => 634,
            'startColumn' => 33,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set the lock mode for this Query.
 *
 * @see \\Doctrine\\DBAL\\LockMode
 *
 * @phpstan-param LockMode::* $lockMode
 *
 * @return $this
 *
 * @throws TransactionRequiredException
 */',
        'startLine' => 634,
        'endLine' => 645,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getLockMode' => 
      array (
        'name' => 'getLockMode',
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
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Get the current lock mode for this query.
 *
 * @return LockMode|int|null The current lock mode of this query or NULL if no specific lock mode is set.
 * @phpstan-return LockMode::*|null
 */',
        'startLine' => 653,
        'endLine' => 662,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getQueryCacheId' => 
      array (
        'name' => 'getQueryCacheId',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Generate a cache id for the query cache - reusing the Result-Cache-Id generator.
 */',
        'startLine' => 667,
        'endLine' => 698,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getHash' => 
      array (
        'name' => 'getHash',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 700,
        'endLine' => 703,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      '__clone' => 
      array (
        'name' => '__clone',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Cleanup Query resource when clone is called.
 */',
        'startLine' => 708,
        'endLine' => 713,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
        'aliasName' => NULL,
      ),
      'getSqlExecutor' => 
      array (
        'name' => 'getSqlExecutor',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\Query\\Exec\\AbstractSqlExecutor',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 715,
        'endLine' => 718,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\Query',
        'implementingClassName' => 'Doctrine\\ORM\\Query',
        'currentClassName' => 'Doctrine\\ORM\\Query',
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