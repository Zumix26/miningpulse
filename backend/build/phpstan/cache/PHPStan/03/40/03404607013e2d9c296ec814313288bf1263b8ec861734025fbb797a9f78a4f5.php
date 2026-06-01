<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/AbstractQuery.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\ORM\AbstractQuery
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-32c7479aa6ae264855091de9483266a812c8d99bafa1b1f5550c08a7134d81a3-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\ORM\\AbstractQuery',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/orm/src/AbstractQuery.php',
      ),
    ),
    'namespace' => 'Doctrine\\ORM',
    'name' => 'Doctrine\\ORM\\AbstractQuery',
    'shortName' => 'AbstractQuery',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * Base contract for ORM queries. Base class for Query and NativeQuery.
 *
 * @link    www.doctrine-project.org
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 47,
    'endLine' => 1111,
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
      'HYDRATE_OBJECT' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_OBJECT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 54,
            'endLine' => 54,
            'startTokenPos' => 234,
            'startFilePos' => 1420,
            'endTokenPos' => 234,
            'endFilePos' => 1420,
          ),
        ),
        'docComment' => '/**
 * Hydrates an object graph. This is the default behavior.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 54,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 36,
      ),
      'HYDRATE_ARRAY' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_ARRAY',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 59,
            'endLine' => 59,
            'startTokenPos' => 247,
            'startFilePos' => 1505,
            'endTokenPos' => 247,
            'endFilePos' => 1505,
          ),
        ),
        'docComment' => '/**
 * Hydrates an array graph.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
      'HYDRATE_SCALAR' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_SCALAR',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '3',
          'attributes' => 
          array (
            'startLine' => 64,
            'endLine' => 64,
            'startTokenPos' => 260,
            'startFilePos' => 1626,
            'endTokenPos' => 260,
            'endFilePos' => 1626,
          ),
        ),
        'docComment' => '/**
 * Hydrates a flat, rectangular result set with scalar values.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 64,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 36,
      ),
      'HYDRATE_SINGLE_SCALAR' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_SINGLE_SCALAR',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '4',
          'attributes' => 
          array (
            'startLine' => 69,
            'endLine' => 69,
            'startTokenPos' => 273,
            'startFilePos' => 1726,
            'endTokenPos' => 273,
            'endFilePos' => 1726,
          ),
        ),
        'docComment' => '/**
 * Hydrates a single scalar value.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 69,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 43,
      ),
      'HYDRATE_SIMPLEOBJECT' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_SIMPLEOBJECT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '5',
          'attributes' => 
          array (
            'startLine' => 74,
            'endLine' => 74,
            'startTokenPos' => 286,
            'startFilePos' => 1850,
            'endTokenPos' => 286,
            'endFilePos' => 1850,
          ),
        ),
        'docComment' => '/**
 * Very simple object hydrator (optimized for performance).
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 74,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 42,
      ),
      'HYDRATE_SCALAR_COLUMN' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'HYDRATE_SCALAR_COLUMN',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '6',
          'attributes' => 
          array (
            'startLine' => 79,
            'endLine' => 79,
            'startTokenPos' => 299,
            'startFilePos' => 1948,
            'endTokenPos' => 299,
            'endFilePos' => 1948,
          ),
        ),
        'docComment' => '/**
 * Hydrates scalar column value.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 79,
        'endLine' => 79,
        'startColumn' => 5,
        'endColumn' => 43,
      ),
    ),
    'immediateProperties' => 
    array (
      'parameters' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'parameters',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * The parameter map of this query.
 *
 * @var ArrayCollection|Parameter[]
 * @phpstan-var ArrayCollection<int, Parameter>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 87,
        'endLine' => 87,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'resultSetMapping' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'resultSetMapping',
        'modifiers' => 2,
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
                  'name' => 'Doctrine\\ORM\\Query\\ResultSetMapping',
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
            'startLine' => 92,
            'endLine' => 92,
            'startTokenPos' => 323,
            'startFilePos' => 2274,
            'endTokenPos' => 323,
            'endFilePos' => 2277,
          ),
        ),
        'docComment' => '/**
 * The user-specified ResultSetMapping to use.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 92,
        'endLine' => 92,
        'startColumn' => 5,
        'endColumn' => 61,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hints' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'hints',
        'modifiers' => 2,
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
            'startLine' => 99,
            'endLine' => 99,
            'startTokenPos' => 336,
            'startFilePos' => 2405,
            'endTokenPos' => 337,
            'endFilePos' => 2406,
          ),
        ),
        'docComment' => '/**
 * The map of query hints.
 *
 * @phpstan-var array<string, mixed>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hydrationMode' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'hydrationMode',
        'modifiers' => 2,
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
        'default' => 
        array (
          'code' => 'self::HYDRATE_OBJECT',
          'attributes' => 
          array (
            'startLine' => 106,
            'endLine' => 106,
            'startTokenPos' => 352,
            'startFilePos' => 2554,
            'endTokenPos' => 354,
            'endFilePos' => 2573,
          ),
        ),
        'docComment' => '/**
 * The hydration mode.
 *
 * @phpstan-var string|AbstractQuery::HYDRATE_*
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 106,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 63,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'queryCacheProfile' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'queryCacheProfile',
        'modifiers' => 2,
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
                  'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
            'startLine' => 108,
            'endLine' => 108,
            'startTokenPos' => 367,
            'startFilePos' => 2635,
            'endTokenPos' => 367,
            'endFilePos' => 2638,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 108,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 63,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'expireResultCache' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'expireResultCache',
        'modifiers' => 2,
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
            'startLine' => 113,
            'endLine' => 113,
            'startTokenPos' => 380,
            'startFilePos' => 2745,
            'endTokenPos' => 380,
            'endFilePos' => 2749,
          ),
        ),
        'docComment' => '/**
 * Whether or not expire the result cache.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hydrationCacheProfile' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'hydrationCacheProfile',
        'modifiers' => 2,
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
                  'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
            'startLine' => 115,
            'endLine' => 115,
            'startTokenPos' => 393,
            'startFilePos' => 2815,
            'endTokenPos' => 393,
            'endFilePos' => 2818,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 115,
        'endLine' => 115,
        'startColumn' => 5,
        'endColumn' => 67,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'cacheable' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'cacheable',
        'modifiers' => 2,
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
            'startLine' => 120,
            'endLine' => 120,
            'startTokenPos' => 406,
            'startFilePos' => 2926,
            'endTokenPos' => 406,
            'endFilePos' => 2930,
          ),
        ),
        'docComment' => '/**
 * Whether to use second level cache, if available.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 120,
        'endLine' => 120,
        'startColumn' => 5,
        'endColumn' => 38,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hasCache' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'hasCache',
        'modifiers' => 2,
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
            'startLine' => 122,
            'endLine' => 122,
            'startTokenPos' => 417,
            'startFilePos' => 2965,
            'endTokenPos' => 417,
            'endFilePos' => 2969,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 122,
        'endLine' => 122,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'cacheRegion' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'cacheRegion',
        'modifiers' => 2,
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
            'startLine' => 127,
            'endLine' => 127,
            'startTokenPos' => 432,
            'startFilePos' => 3069,
            'endTokenPos' => 432,
            'endFilePos' => 3072,
          ),
        ),
        'docComment' => '/**
 * Second level cache region name.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 127,
        'endLine' => 127,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'cacheMode' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'cacheMode',
        'modifiers' => 2,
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
            'startLine' => 134,
            'endLine' => 134,
            'startTokenPos' => 447,
            'startFilePos' => 3212,
            'endTokenPos' => 447,
            'endFilePos' => 3215,
          ),
        ),
        'docComment' => '/**
 * Second level query cache mode.
 *
 * @phpstan-var Cache::MODE_*|null
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 134,
        'endLine' => 134,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'cacheLogger' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'cacheLogger',
        'modifiers' => 2,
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
                  'name' => 'Doctrine\\ORM\\Cache\\Logging\\CacheLogger',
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
            'startLine' => 136,
            'endLine' => 136,
            'startTokenPos' => 460,
            'startFilePos' => 3265,
            'endTokenPos' => 460,
            'endFilePos' => 3268,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 136,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 51,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'lifetime' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'lifetime',
        'modifiers' => 2,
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
            'startLine' => 138,
            'endLine' => 138,
            'startTokenPos' => 471,
            'startFilePos' => 3302,
            'endTokenPos' => 471,
            'endFilePos' => 3302,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 138,
        'endLine' => 138,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'em' => 
      array (
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'name' => 'em',
        'modifiers' => 2,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\EntityManagerInterface',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => '/**
 * The entity manager used by this query object.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 147,
        'endLine' => 147,
        'startColumn' => 9,
        'endColumn' => 44,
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
          'em' => 
          array (
            'name' => 'em',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\ORM\\EntityManagerInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 147,
            'endLine' => 147,
            'startColumn' => 9,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Initializes a new instance of a class derived from <tt>AbstractQuery</tt>.
 */',
        'startLine' => 143,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setCacheable' => 
      array (
        'name' => 'setCacheable',
        'parameters' => 
        array (
          'cacheable' => 
          array (
            'name' => 'cacheable',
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
            'startLine' => 165,
            'endLine' => 165,
            'startColumn' => 34,
            'endColumn' => 48,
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
        'docComment' => '/**
 * Enable/disable second level query (result) caching for this query.
 *
 * @return $this
 */',
        'startLine' => 165,
        'endLine' => 170,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'isCacheable' => 
      array (
        'name' => 'isCacheable',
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
        'docComment' => '/** @return bool TRUE if the query results are enabled for second level cache, FALSE otherwise. */',
        'startLine' => 173,
        'endLine' => 176,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setCacheRegion' => 
      array (
        'name' => 'setCacheRegion',
        'parameters' => 
        array (
          'cacheRegion' => 
          array (
            'name' => 'cacheRegion',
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
            'startLine' => 179,
            'endLine' => 179,
            'startColumn' => 36,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return $this */',
        'startLine' => 179,
        'endLine' => 184,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getCacheRegion' => 
      array (
        'name' => 'getCacheRegion',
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
 * Obtain the name of the second level query cache region in which query results will be stored
 *
 * @return string|null The cache region name; NULL indicates the default region.
 */',
        'startLine' => 191,
        'endLine' => 194,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'isCacheEnabled' => 
      array (
        'name' => 'isCacheEnabled',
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
        'docComment' => '/** @return bool TRUE if the query cache and second level cache are enabled, FALSE otherwise. */',
        'startLine' => 197,
        'endLine' => 200,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getLifetime' => 
      array (
        'name' => 'getLifetime',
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
        'docComment' => NULL,
        'startLine' => 202,
        'endLine' => 205,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setLifetime' => 
      array (
        'name' => 'setLifetime',
        'parameters' => 
        array (
          'lifetime' => 
          array (
            'name' => 'lifetime',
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
            'startLine' => 212,
            'endLine' => 212,
            'startColumn' => 33,
            'endColumn' => 45,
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
        'docComment' => '/**
 * Sets the life-time for this query into second level cache.
 *
 * @return $this
 */',
        'startLine' => 212,
        'endLine' => 217,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getCacheMode' => 
      array (
        'name' => 'getCacheMode',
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
        'docComment' => '/** @phpstan-return Cache::MODE_*|null */',
        'startLine' => 220,
        'endLine' => 223,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setCacheMode' => 
      array (
        'name' => 'setCacheMode',
        'parameters' => 
        array (
          'cacheMode' => 
          array (
            'name' => 'cacheMode',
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
            'startLine' => 230,
            'endLine' => 230,
            'startColumn' => 34,
            'endColumn' => 47,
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
        'docComment' => '/**
 * @phpstan-param Cache::MODE_* $cacheMode
 *
 * @return $this
 */',
        'startLine' => 230,
        'endLine' => 235,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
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
 * Gets the SQL query that corresponds to this query object.
 * The returned SQL syntax depends on the connection driver that is used
 * by this query object at the time of this method call.
 *
 * @return list<string>|string SQL query
 */',
        'startLine' => 244,
        'endLine' => 244,
        'startColumn' => 5,
        'endColumn' => 52,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getEntityManager' => 
      array (
        'name' => 'getEntityManager',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\ORM\\EntityManagerInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Retrieves the associated EntityManager of this Query instance.
 */',
        'startLine' => 249,
        'endLine' => 252,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
        'docComment' => '/**
 * Frees the resources used by the query object.
 *
 * Resets Parameters, Parameter Types and Query Hints.
 */',
        'startLine' => 259,
        'endLine' => 264,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getParameters' => 
      array (
        'name' => 'getParameters',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Get all defined parameters.
 *
 * @phpstan-return ArrayCollection<int, Parameter>
 */',
        'startLine' => 271,
        'endLine' => 274,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getParameter' => 
      array (
        'name' => 'getParameter',
        'parameters' => 
        array (
          'key' => 
          array (
            'name' => 'key',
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
                      'name' => 'string',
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
            'startLine' => 283,
            'endLine' => 283,
            'startColumn' => 34,
            'endColumn' => 48,
            'parameterIndex' => 0,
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
                  'name' => 'Doctrine\\ORM\\Query\\Parameter',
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
 * Gets a query parameter.
 *
 * @param int|string $key The key (index or name) of the bound parameter.
 *
 * @return Parameter|null The value of the bound parameter, or NULL if not available.
 */',
        'startLine' => 283,
        'endLine' => 292,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setParameters' => 
      array (
        'name' => 'setParameters',
        'parameters' => 
        array (
          'parameters' => 
          array (
            'name' => 'parameters',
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
                      'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
                      'isIdentifier' => false,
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 302,
            'endLine' => 302,
            'startColumn' => 35,
            'endColumn' => 67,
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
        'docComment' => '/**
 * Sets a collection of query parameters.
 *
 * @param ArrayCollection|mixed[] $parameters
 * @phpstan-param ArrayCollection<int, Parameter>|mixed[] $parameters
 *
 * @return $this
 */',
        'startLine' => 302,
        'endLine' => 318,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setParameter' => 
      array (
        'name' => 'setParameter',
        'parameters' => 
        array (
          'key' => 
          array (
            'name' => 'key',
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
            'startLine' => 332,
            'endLine' => 332,
            'startColumn' => 34,
            'endColumn' => 48,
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
            'startLine' => 332,
            'endLine' => 332,
            'startColumn' => 51,
            'endColumn' => 62,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 332,
                'endLine' => 332,
                'startTokenPos' => 1197,
                'startFilePos' => 9020,
                'endTokenPos' => 1197,
                'endFilePos' => 9023,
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
                      'name' => 'Doctrine\\DBAL\\ParameterType',
                      'isIdentifier' => false,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'Doctrine\\DBAL\\ArrayParameterType',
                      'isIdentifier' => false,
                    ),
                  ),
                  2 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'string',
                      'isIdentifier' => true,
                    ),
                  ),
                  3 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'int',
                      'isIdentifier' => true,
                    ),
                  ),
                  4 => 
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
            'startLine' => 332,
            'endLine' => 332,
            'startColumn' => 65,
            'endColumn' => 125,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets a query parameter.
 *
 * @param string|int                                       $key   The parameter position or name.
 * @param mixed                                            $value The parameter value.
 * @param ParameterType|ArrayParameterType|string|int|null $type  The parameter type. If specified, the given value
 *                                                                will be run through the type conversion of this
 *                                                                type. This is usually not needed for strings and
 *                                                                numeric types.
 *
 * @return $this
 */',
        'startLine' => 332,
        'endLine' => 345,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'processParameterValue' => 
      array (
        'name' => 'processParameterValue',
        'parameters' => 
        array (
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
            'startLine' => 352,
            'endLine' => 352,
            'startColumn' => 43,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Processes an individual parameter value.
 *
 * @throws ORMInvalidArgumentException
 */',
        'startLine' => 352,
        'endLine' => 398,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'potentiallyProcessIterable' => 
      array (
        'name' => 'potentiallyProcessIterable',
        'parameters' => 
        array (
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
            'startLine' => 403,
            'endLine' => 403,
            'startColumn' => 49,
            'endColumn' => 60,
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
 * If no mapping is detected, trying to resolve the value as a Traversable
 */',
        'startLine' => 403,
        'endLine' => 411,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'processArrayParameterValue' => 
      array (
        'name' => 'processArrayParameterValue',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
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
            'startLine' => 420,
            'endLine' => 420,
            'startColumn' => 49,
            'endColumn' => 60,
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
 * Process a parameter value which was previously identified as an array
 *
 * @param mixed[] $value
 *
 * @return mixed[]
 */',
        'startLine' => 420,
        'endLine' => 428,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setResultSetMapping' => 
      array (
        'name' => 'setResultSetMapping',
        'parameters' => 
        array (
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
            'startLine' => 435,
            'endLine' => 435,
            'startColumn' => 41,
            'endColumn' => 61,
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
        'docComment' => '/**
 * Sets the ResultSetMapping that should be used for hydration.
 *
 * @return $this
 */',
        'startLine' => 435,
        'endLine' => 441,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
                  'name' => 'Doctrine\\ORM\\Query\\ResultSetMapping',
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
 * Gets the ResultSetMapping used for hydration.
 */',
        'startLine' => 446,
        'endLine' => 449,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'translateNamespaces' => 
      array (
        'name' => 'translateNamespaces',
        'parameters' => 
        array (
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
            'startLine' => 454,
            'endLine' => 454,
            'startColumn' => 42,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Allows to translate entity namespaces to full qualified names.
 */',
        'startLine' => 454,
        'endLine' => 460,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setHydrationCacheProfile' => 
      array (
        'name' => 'setHydrationCacheProfile',
        'parameters' => 
        array (
          'profile' => 
          array (
            'name' => 'profile',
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
                      'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
            'startLine' => 482,
            'endLine' => 482,
            'startColumn' => 46,
            'endColumn' => 76,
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
        'docComment' => '/**
 * Set a cache profile for hydration caching.
 *
 * If no result cache driver is set in the QueryCacheProfile, the default
 * result cache driver is used from the configuration.
 *
 * Important: Hydration caching does NOT register entities in the
 * UnitOfWork when retrieved from the cache. Never use result cached
 * entities for requests that also flush the EntityManager. If you want
 * some form of caching with UnitOfWork registration you should use
 * {@see AbstractQuery::setResultCacheProfile()}.
 *
 * @return $this
 *
 * @example
 * $lifetime = 100;
 * $resultKey = "abc";
 * $query->setHydrationCacheProfile(new QueryCacheProfile());
 * $query->setHydrationCacheProfile(new QueryCacheProfile($lifetime, $resultKey));
 */',
        'startLine' => 482,
        'endLine' => 500,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHydrationCacheProfile' => 
      array (
        'name' => 'getHydrationCacheProfile',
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
                  'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
        'docComment' => NULL,
        'startLine' => 502,
        'endLine' => 505,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setResultCacheProfile' => 
      array (
        'name' => 'setResultCacheProfile',
        'parameters' => 
        array (
          'profile' => 
          array (
            'name' => 'profile',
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
                      'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
            'startLine' => 515,
            'endLine' => 515,
            'startColumn' => 43,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set a cache profile for the result cache.
 *
 * If no result cache driver is set in the QueryCacheProfile, the default
 * result cache driver is used from the configuration.
 *
 * @return $this
 */',
        'startLine' => 515,
        'endLine' => 533,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setResultCache' => 
      array (
        'name' => 'setResultCache',
        'parameters' => 
        array (
          'resultCache' => 
          array (
            'name' => 'resultCache',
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
            'startLine' => 538,
            'endLine' => 538,
            'startColumn' => 36,
            'endColumn' => 75,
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
        'docComment' => '/**
 * Defines a cache driver to be used for caching result sets and implicitly enables caching.
 */',
        'startLine' => 538,
        'endLine' => 553,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'enableResultCache' => 
      array (
        'name' => 'enableResultCache',
        'parameters' => 
        array (
          'lifetime' => 
          array (
            'name' => 'lifetime',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 564,
                'endLine' => 564,
                'startTokenPos' => 2215,
                'startFilePos' => 16070,
                'endTokenPos' => 2215,
                'endFilePos' => 16073,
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
            'startLine' => 564,
            'endLine' => 564,
            'startColumn' => 39,
            'endColumn' => 63,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'resultCacheId' => 
          array (
            'name' => 'resultCacheId',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 564,
                'endLine' => 564,
                'startTokenPos' => 2226,
                'startFilePos' => 16105,
                'endTokenPos' => 2226,
                'endFilePos' => 16108,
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
            'startLine' => 564,
            'endLine' => 564,
            'startColumn' => 66,
            'endColumn' => 98,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Enables caching of the results of this query, for given or default amount of seconds
 * and optionally specifies which ID to use for the cache entry.
 *
 * @param int|null    $lifetime      How long the cache entry is valid, in seconds.
 * @param string|null $resultCacheId ID to use for the cache entry.
 *
 * @return $this
 */',
        'startLine' => 564,
        'endLine' => 570,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'disableResultCache' => 
      array (
        'name' => 'disableResultCache',
        'parameters' => 
        array (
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
        'docComment' => '/**
 * Disables caching of the results of this query.
 *
 * @return $this
 */',
        'startLine' => 577,
        'endLine' => 582,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setResultCacheLifetime' => 
      array (
        'name' => 'setResultCacheLifetime',
        'parameters' => 
        array (
          'lifetime' => 
          array (
            'name' => 'lifetime',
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
            'startLine' => 591,
            'endLine' => 591,
            'startColumn' => 44,
            'endColumn' => 61,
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
        'docComment' => '/**
 * Defines how long the result cache will be active before expire.
 *
 * @param int|null $lifetime How long the cache entry is valid, in seconds.
 *
 * @return $this
 */',
        'startLine' => 591,
        'endLine' => 611,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'expireResultCache' => 
      array (
        'name' => 'expireResultCache',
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
                'startLine' => 620,
                'endLine' => 620,
                'startTokenPos' => 2435,
                'startFilePos' => 17510,
                'endTokenPos' => 2435,
                'endFilePos' => 17513,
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
            'startLine' => 620,
            'endLine' => 620,
            'startColumn' => 39,
            'endColumn' => 57,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Defines if the result cache is active or not.
 *
 * @param bool $expire Whether or not to force resultset cache expiration.
 *
 * @return $this
 */',
        'startLine' => 620,
        'endLine' => 625,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getExpireResultCache' => 
      array (
        'name' => 'getExpireResultCache',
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
 * Retrieves if the resultset cache is active or not.
 */',
        'startLine' => 630,
        'endLine' => 633,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getQueryCacheProfile' => 
      array (
        'name' => 'getQueryCacheProfile',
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
                  'name' => 'Doctrine\\DBAL\\Cache\\QueryCacheProfile',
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
        'docComment' => NULL,
        'startLine' => 635,
        'endLine' => 638,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setFetchMode' => 
      array (
        'name' => 'setFetchMode',
        'parameters' => 
        array (
          'class' => 
          array (
            'name' => 'class',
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
            'startLine' => 646,
            'endLine' => 646,
            'startColumn' => 34,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'assocName' => 
          array (
            'name' => 'assocName',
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
            'startLine' => 646,
            'endLine' => 646,
            'startColumn' => 49,
            'endColumn' => 65,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'fetchMode' => 
          array (
            'name' => 'fetchMode',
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
            'startLine' => 646,
            'endLine' => 646,
            'startColumn' => 68,
            'endColumn' => 81,
            'parameterIndex' => 2,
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
        'docComment' => '/**
 * Change the default fetch mode of an association for this query.
 *
 * @param class-string $class
 * @phpstan-param Mapping\\ClassMetadata::FETCH_EAGER|Mapping\\ClassMetadata::FETCH_LAZY $fetchMode
 */',
        'startLine' => 646,
        'endLine' => 651,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
            'startLine' => 662,
            'endLine' => 662,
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
        'docComment' => '/**
 * Defines the processing mode to be used during hydration / result set transformation.
 *
 * @param string|int $hydrationMode Doctrine processing mode to be used during hydration process.
 *                                  One of the Query::HYDRATE_* constants.
 * @phpstan-param string|AbstractQuery::HYDRATE_* $hydrationMode
 *
 * @return $this
 */',
        'startLine' => 662,
        'endLine' => 667,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHydrationMode' => 
      array (
        'name' => 'getHydrationMode',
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
        'docComment' => '/**
 * Gets the hydration mode currently used by the query.
 *
 * @phpstan-return string|AbstractQuery::HYDRATE_*
 */',
        'startLine' => 674,
        'endLine' => 677,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getResult' => 
      array (
        'name' => 'getResult',
        'parameters' => 
        array (
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'self::HYDRATE_OBJECT',
              'attributes' => 
              array (
                'startLine' => 686,
                'endLine' => 686,
                'startTokenPos' => 2638,
                'startFilePos' => 19383,
                'endTokenPos' => 2640,
                'endFilePos' => 19402,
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
            'startLine' => 686,
            'endLine' => 686,
            'startColumn' => 31,
            'endColumn' => 78,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the list of results for the query.
 *
 * Alias for execute(null, $hydrationMode = HYDRATE_OBJECT).
 *
 * @phpstan-param string|AbstractQuery::HYDRATE_* $hydrationMode
 */',
        'startLine' => 686,
        'endLine' => 689,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getArrayResult' => 
      array (
        'name' => 'getArrayResult',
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
 * Gets the array of results for the query.
 *
 * Alias for execute(null, HYDRATE_ARRAY).
 *
 * @return mixed[]
 */',
        'startLine' => 698,
        'endLine' => 701,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getSingleColumnResult' => 
      array (
        'name' => 'getSingleColumnResult',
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
 * Gets one-dimensional array of results for the query.
 *
 * Alias for execute(null, HYDRATE_SCALAR_COLUMN).
 *
 * @return mixed[]
 */',
        'startLine' => 710,
        'endLine' => 713,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getScalarResult' => 
      array (
        'name' => 'getScalarResult',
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
 * Gets the scalar results for the query.
 *
 * Alias for execute(null, HYDRATE_SCALAR).
 *
 * @return mixed[]
 */',
        'startLine' => 722,
        'endLine' => 725,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getOneOrNullResult' => 
      array (
        'name' => 'getOneOrNullResult',
        'parameters' => 
        array (
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 734,
                'endLine' => 734,
                'startTokenPos' => 2777,
                'startFilePos' => 20558,
                'endTokenPos' => 2777,
                'endFilePos' => 20561,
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
            'startLine' => 734,
            'endLine' => 734,
            'startColumn' => 40,
            'endColumn' => 76,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Get exactly one result or null.
 *
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null $hydrationMode
 *
 * @throws NonUniqueResultException
 */',
        'startLine' => 734,
        'endLine' => 755,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getSingleResult' => 
      array (
        'name' => 'getSingleResult',
        'parameters' => 
        array (
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 770,
                'endLine' => 770,
                'startTokenPos' => 2924,
                'startFilePos' => 21639,
                'endTokenPos' => 2924,
                'endFilePos' => 21642,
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
            'startLine' => 770,
            'endLine' => 770,
            'startColumn' => 37,
            'endColumn' => 73,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the single result of the query.
 *
 * Enforces the presence as well as the uniqueness of the result.
 *
 * If the result is not unique, a NonUniqueResultException is thrown.
 * If there is no result, a NoResultException is thrown.
 *
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null $hydrationMode
 *
 * @throws NonUniqueResultException If the query result is not unique.
 * @throws NoResultException        If the query returned no result.
 */',
        'startLine' => 770,
        'endLine' => 787,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getSingleScalarResult' => 
      array (
        'name' => 'getSingleScalarResult',
        'parameters' => 
        array (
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
 * Gets the single scalar result of the query.
 *
 * Alias for getSingleResult(HYDRATE_SINGLE_SCALAR).
 *
 * @return bool|float|int|string|null The scalar result.
 *
 * @throws NoResultException        If the query returned no result.
 * @throws NonUniqueResultException If the query result is not unique.
 */',
        'startLine' => 799,
        'endLine' => 802,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
            'startLine' => 809,
            'endLine' => 809,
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
            'startLine' => 809,
            'endLine' => 809,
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
        'docComment' => '/**
 * Sets a query hint. If the hint name is not recognized, it is silently ignored.
 *
 * @return $this
 */',
        'startLine' => 809,
        'endLine' => 814,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHint' => 
      array (
        'name' => 'getHint',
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
            'startLine' => 821,
            'endLine' => 821,
            'startColumn' => 29,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the value of a query hint. If the hint name is not recognized, FALSE is returned.
 *
 * @return mixed The value of the hint or FALSE, if the hint name is not recognized.
 */',
        'startLine' => 821,
        'endLine' => 824,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'hasHint' => 
      array (
        'name' => 'hasHint',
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
            'startLine' => 826,
            'endLine' => 826,
            'startColumn' => 29,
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
        'docComment' => NULL,
        'startLine' => 826,
        'endLine' => 829,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHints' => 
      array (
        'name' => 'getHints',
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
 * Return the key value map of query hints that are currently set.
 *
 * @return array<string,mixed>
 */',
        'startLine' => 836,
        'endLine' => 839,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
                'startLine' => 851,
                'endLine' => 851,
                'startTokenPos' => 3213,
                'startFilePos' => 23847,
                'endTokenPos' => 3214,
                'endFilePos' => 23848,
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
                      'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
                      'isIdentifier' => false,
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
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 851,
            'endLine' => 851,
            'startColumn' => 9,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 852,
                'endLine' => 852,
                'startTokenPos' => 3227,
                'startFilePos' => 23892,
                'endTokenPos' => 3227,
                'endFilePos' => 23895,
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
            'startLine' => 852,
            'endLine' => 852,
            'startColumn' => 9,
            'endColumn' => 45,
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
        'docComment' => '/**
 * Executes the query and returns an iterable that can be used to incrementally
 * iterate over the result.
 *
 * @phpstan-param ArrayCollection<int, Parameter>|mixed[] $parameters
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null    $hydrationMode
 *
 * @return iterable<mixed>
 */',
        'startLine' => 850,
        'endLine' => 870,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'execute' => 
      array (
        'name' => 'execute',
        'parameters' => 
        array (
          'parameters' => 
          array (
            'name' => 'parameters',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 879,
                'endLine' => 879,
                'startTokenPos' => 3378,
                'startFilePos' => 24711,
                'endTokenPos' => 3378,
                'endFilePos' => 24714,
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
                      'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
                      'isIdentifier' => false,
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
            'startLine' => 879,
            'endLine' => 879,
            'startColumn' => 9,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 880,
                'endLine' => 880,
                'startTokenPos' => 3391,
                'startFilePos' => 24758,
                'endTokenPos' => 3391,
                'endFilePos' => 24761,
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
            'startLine' => 880,
            'endLine' => 880,
            'startColumn' => 9,
            'endColumn' => 45,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Executes the query.
 *
 * @phpstan-param ArrayCollection<int, Parameter>|mixed[]|null $parameters
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null         $hydrationMode
 */',
        'startLine' => 878,
        'endLine' => 887,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'executeIgnoreQueryCache' => 
      array (
        'name' => 'executeIgnoreQueryCache',
        'parameters' => 
        array (
          'parameters' => 
          array (
            'name' => 'parameters',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 896,
                'endLine' => 896,
                'startTokenPos' => 3468,
                'startFilePos' => 25340,
                'endTokenPos' => 3468,
                'endFilePos' => 25343,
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
                      'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
                      'isIdentifier' => false,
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
            'startLine' => 896,
            'endLine' => 896,
            'startColumn' => 9,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 897,
                'endLine' => 897,
                'startTokenPos' => 3481,
                'startFilePos' => 25387,
                'endTokenPos' => 3481,
                'endFilePos' => 25390,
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
            'startLine' => 897,
            'endLine' => 897,
            'startColumn' => 9,
            'endColumn' => 45,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Execute query ignoring second level cache.
 *
 * @phpstan-param ArrayCollection<int, Parameter>|mixed[]|null $parameters
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null         $hydrationMode
 */',
        'startLine' => 895,
        'endLine' => 948,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHydrationCache' => 
      array (
        'name' => 'getHydrationCache',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Psr\\Cache\\CacheItemPoolInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 950,
        'endLine' => 958,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'executeUsingQueryCache' => 
      array (
        'name' => 'executeUsingQueryCache',
        'parameters' => 
        array (
          'parameters' => 
          array (
            'name' => 'parameters',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 967,
                'endLine' => 967,
                'startTokenPos' => 3923,
                'startFilePos' => 27460,
                'endTokenPos' => 3923,
                'endFilePos' => 27463,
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
                      'name' => 'Doctrine\\Common\\Collections\\ArrayCollection',
                      'isIdentifier' => false,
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
            'startLine' => 967,
            'endLine' => 967,
            'startColumn' => 9,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'hydrationMode' => 
          array (
            'name' => 'hydrationMode',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 968,
                'endLine' => 968,
                'startTokenPos' => 3936,
                'startFilePos' => 27507,
                'endTokenPos' => 3936,
                'endFilePos' => 27510,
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
            'startLine' => 968,
            'endLine' => 968,
            'startColumn' => 9,
            'endColumn' => 45,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Load from second level cache or executes the query and put into cache.
 *
 * @phpstan-param ArrayCollection<int, Parameter>|mixed[]|null $parameters
 * @phpstan-param string|AbstractQuery::HYDRATE_*|null         $hydrationMode
 */',
        'startLine' => 966,
        'endLine' => 1005,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getTimestampKey' => 
      array (
        'name' => 'getTimestampKey',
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
                  'name' => 'Doctrine\\ORM\\Cache\\TimestampCacheKey',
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
        'docComment' => NULL,
        'startLine' => 1007,
        'endLine' => 1019,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'getHydrationCacheId' => 
      array (
        'name' => 'getHydrationCacheId',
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
 * Get the result cache id to use to store the result set cache entry.
 * Will return the configured id if it exists otherwise a hash will be
 * automatically generated for you.
 *
 * @return string[] ($key, $hash)
 * @phpstan-return array{string, string} ($key, $hash)
 */',
        'startLine' => 1029,
        'endLine' => 1049,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'aliasName' => NULL,
      ),
      'setResultCacheId' => 
      array (
        'name' => 'setResultCacheId',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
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
            'startLine' => 1056,
            'endLine' => 1056,
            'startColumn' => 38,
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
            'name' => 'static',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set the result cache id to use to store the result set cache entry.
 * If this is not explicitly set by the developer then a hash is automatically
 * generated for you.
 */',
        'startLine' => 1056,
        'endLine' => 1065,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
        'docComment' => '/**
 * Executes the query and returns the resulting Statement object.
 *
 * @return Result|int The executed database statement that holds
 *                    the results, or an integer indicating how
 *                    many rows were affected.
 */',
        'startLine' => 1074,
        'endLine' => 1074,
        'startColumn' => 5,
        'endColumn' => 57,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
        'startLine' => 1079,
        'endLine' => 1085,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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
        'docComment' => '/**
 * Generates a string of currently query to use for the cache second level cache.
 */',
        'startLine' => 1090,
        'endLine' => 1110,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\ORM',
        'declaringClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'implementingClassName' => 'Doctrine\\ORM\\AbstractQuery',
        'currentClassName' => 'Doctrine\\ORM\\AbstractQuery',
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