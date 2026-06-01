<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/Platforms/AbstractPlatform.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\DBAL\Platforms\AbstractPlatform
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-7b39651fec9c233b860266481013f67021b97fb91366327302fa506769e8c88e-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/Platforms/AbstractPlatform.php',
      ),
    ),
    'namespace' => 'Doctrine\\DBAL\\Platforms',
    'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
    'shortName' => 'AbstractPlatform',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * Base class for all DatabasePlatforms. The DatabasePlatforms are the central
 * point of abstraction of platform-specific behaviors, features and SQL dialects.
 * They are a passive source of information.
 *
 * @phpstan-import-type ColumnProperties from Column
 * @phpstan-type CreateTableParameters = array{
 *    primary?: list<string>,
 *    primary_index?: Index,
 *    indexes?: list<Index>,
 *    uniqueConstraints?: list<UniqueConstraint>,
 *    foreignKeys?: list<ForeignKeyConstraint>,
 *    comment?: string,
 * }
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 87,
    'endLine' => 2487,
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
      'CREATE_INDEXES' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'name' => 'CREATE_INDEXES',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 90,
            'endLine' => 90,
            'startTokenPos' => 400,
            'startFilePos' => 3016,
            'endTokenPos' => 400,
            'endFilePos' => 3016,
          ),
        ),
        'docComment' => '/** @deprecated */',
        'attributes' => 
        array (
        ),
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 36,
      ),
      'CREATE_FOREIGNKEYS' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'name' => 'CREATE_FOREIGNKEYS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 93,
            'endLine' => 93,
            'startTokenPos' => 413,
            'startFilePos' => 3081,
            'endTokenPos' => 413,
            'endFilePos' => 3081,
          ),
        ),
        'docComment' => '/** @deprecated */',
        'attributes' => 
        array (
        ),
        'startLine' => 93,
        'endLine' => 93,
        'startColumn' => 5,
        'endColumn' => 40,
      ),
    ),
    'immediateProperties' => 
    array (
      'doctrineTypeMapping' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'name' => 'doctrineTypeMapping',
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
                  'name' => 'array',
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
            'startLine' => 96,
            'endLine' => 96,
            'startTokenPos' => 427,
            'startFilePos' => 3159,
            'endTokenPos' => 427,
            'endFilePos' => 3162,
          ),
        ),
        'docComment' => '/** @var string[]|null */',
        'attributes' => 
        array (
        ),
        'startLine' => 96,
        'endLine' => 96,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_keywords' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'name' => '_keywords',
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
                  'name' => 'Doctrine\\DBAL\\Platforms\\Keywords\\KeywordList',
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
            'startLine' => 103,
            'endLine' => 103,
            'startTokenPos' => 441,
            'startFilePos' => 3312,
            'endTokenPos' => 441,
            'endFilePos' => 3315,
          ),
        ),
        'docComment' => '/**
 * Holds the KeywordList instance for the current platform.
 *
 * @deprecated
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 103,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'unquotedIdentifierFolding' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'name' => 'unquotedIdentifierFolding',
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
                  'name' => 'Doctrine\\DBAL\\Schema\\Name\\UnquotedIdentifierFolding',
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
            'startTokenPos' => 455,
            'startFilePos' => 3475,
            'endTokenPos' => 455,
            'endFilePos' => 3478,
          ),
        ),
        'docComment' => '/**
 * Defines how the platform folds the case of unquoted identifiers.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 108,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 73,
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
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'unquotedIdentifierFolding' => 
          array (
            'name' => 'unquotedIdentifierFolding',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 110,
                'endLine' => 110,
                'startTokenPos' => 471,
                'startFilePos' => 3570,
                'endTokenPos' => 471,
                'endFilePos' => 3573,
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
                      'name' => 'Doctrine\\DBAL\\Schema\\Name\\UnquotedIdentifierFolding',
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
            'startLine' => 110,
            'endLine' => 110,
            'startColumn' => 33,
            'endColumn' => 92,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 110,
        'endLine' => 122,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBooleanTypeDeclarationSQL' => 
      array (
        'name' => 'getBooleanTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 129,
            'endLine' => 129,
            'startColumn' => 59,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares a boolean column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 129,
        'endLine' => 129,
        'startColumn' => 5,
        'endColumn' => 81,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getIntegerTypeDeclarationSQL' => 
      array (
        'name' => 'getIntegerTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 136,
            'endLine' => 136,
            'startColumn' => 59,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares a 4 byte integer column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 136,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 81,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBigIntTypeDeclarationSQL' => 
      array (
        'name' => 'getBigIntTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 143,
            'endLine' => 143,
            'startColumn' => 58,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares an 8 byte integer column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 143,
        'endLine' => 143,
        'startColumn' => 5,
        'endColumn' => 80,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getSmallIntTypeDeclarationSQL' => 
      array (
        'name' => 'getSmallIntTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 150,
            'endLine' => 150,
            'startColumn' => 60,
            'endColumn' => 72,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares a 2 byte integer column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 150,
        'endLine' => 150,
        'startColumn' => 5,
        'endColumn' => 82,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      '_getCommonIntegerTypeDeclarationSQL' => 
      array (
        'name' => '_getCommonIntegerTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 157,
            'endLine' => 157,
            'startColumn' => 69,
            'endColumn' => 81,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares common properties of an integer column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 157,
        'endLine' => 157,
        'startColumn' => 5,
        'endColumn' => 91,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'initializeDoctrineTypeMappings' => 
      array (
        'name' => 'initializeDoctrineTypeMappings',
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
 * Lazy load Doctrine Type Mappings.
 */',
        'startLine' => 162,
        'endLine' => 162,
        'startColumn' => 5,
        'endColumn' => 71,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'initializeAllDoctrineTypeMappings' => 
      array (
        'name' => 'initializeAllDoctrineTypeMappings',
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
 * Initializes Doctrine Type Mappings with the platform defaults
 * and with all additional type mappings.
 *
 * @throws TypesException
 */',
        'startLine' => 170,
        'endLine' => 180,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getAsciiStringTypeDeclarationSQL' => 
      array (
        'name' => 'getAsciiStringTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 188,
            'endLine' => 188,
            'startColumn' => 54,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a column that can
 * store characters in the ASCII character set
 *
 * @param array<string, mixed> $column The column definition.
 */',
        'startLine' => 188,
        'endLine' => 191,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getStringTypeDeclarationSQL' => 
      array (
        'name' => 'getStringTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 198,
            'endLine' => 198,
            'startColumn' => 49,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a string column type.
 *
 * @param array<string, mixed> $column The column definition.
 */',
        'startLine' => 198,
        'endLine' => 211,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBinaryTypeDeclarationSQL' => 
      array (
        'name' => 'getBinaryTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 218,
            'endLine' => 218,
            'startColumn' => 49,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a binary string column type.
 *
 * @param array<string, mixed> $column The column definition.
 */',
        'startLine' => 218,
        'endLine' => 231,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getEnumDeclarationSQL' => 
      array (
        'name' => 'getEnumDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 243,
            'endLine' => 243,
            'startColumn' => 43,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to declare an ENUM column.
 *
 * Enum is a non-standard type that is especially popular in MySQL and MariaDB. By default, this method map to
 * a simple VARCHAR field which allows us to deploy it on any platform, e.g. SQLite.
 *
 * @param array<string, mixed> $column
 *
 * @throws ColumnValuesRequired If the column definition does not contain any values.
 */',
        'startLine' => 243,
        'endLine' => 266,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getGuidTypeDeclarationSQL' => 
      array (
        'name' => 'getGuidTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 276,
            'endLine' => 276,
            'startColumn' => 47,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to declare a GUID/UUID column.
 *
 * By default this maps directly to a CHAR(36) and only maps to more
 * special datatypes when the underlying databases support this datatype.
 *
 * @param array<string, mixed> $column The column definition.
 */',
        'startLine' => 276,
        'endLine' => 282,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getJsonTypeDeclarationSQL' => 
      array (
        'name' => 'getJsonTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 292,
            'endLine' => 292,
            'startColumn' => 47,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to declare a JSON column.
 *
 * By default this maps directly to a CLOB and only maps to more
 * special datatypes when the underlying databases support this datatype.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 292,
        'endLine' => 303,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getJsonbTypeDeclarationSQL' => 
      array (
        'name' => 'getJsonbTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 310,
            'endLine' => 310,
            'startColumn' => 48,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to declare a JSONB column.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 310,
        'endLine' => 313,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCharTypeDeclarationSQLSnippet' => 
      array (
        'name' => 'getCharTypeDeclarationSQLSnippet',
        'parameters' => 
        array (
          'length' => 
          array (
            'name' => 'length',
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
            'startLine' => 319,
            'endLine' => 319,
            'startColumn' => 57,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param int|null $length The length of the column in characters
 *                         or NULL if the length should be omitted.
 */',
        'startLine' => 319,
        'endLine' => 328,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getVarcharTypeDeclarationSQLSnippet' => 
      array (
        'name' => 'getVarcharTypeDeclarationSQLSnippet',
        'parameters' => 
        array (
          'length' => 
          array (
            'name' => 'length',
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
            'startLine' => 334,
            'endLine' => 334,
            'startColumn' => 60,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param int|null $length The length of the column in characters
 *                         or NULL if the length should be omitted.
 */',
        'startLine' => 334,
        'endLine' => 341,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBinaryTypeDeclarationSQLSnippet' => 
      array (
        'name' => 'getBinaryTypeDeclarationSQLSnippet',
        'parameters' => 
        array (
          'length' => 
          array (
            'name' => 'length',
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
            'startLine' => 349,
            'endLine' => 349,
            'startColumn' => 59,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a fixed length binary column type.
 *
 * @param int|null $length The length of the column in bytes
 *                         or NULL if the length should be omitted.
 */',
        'startLine' => 349,
        'endLine' => 358,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getVarbinaryTypeDeclarationSQLSnippet' => 
      array (
        'name' => 'getVarbinaryTypeDeclarationSQLSnippet',
        'parameters' => 
        array (
          'length' => 
          array (
            'name' => 'length',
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
            'startLine' => 366,
            'endLine' => 366,
            'startColumn' => 62,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a variable length binary column type.
 *
 * @param int|null $length The length of the column in bytes
 *                         or NULL if the length should be omitted.
 */',
        'startLine' => 366,
        'endLine' => 373,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getClobTypeDeclarationSQL' => 
      array (
        'name' => 'getClobTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 380,
            'endLine' => 380,
            'startColumn' => 56,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet used to declare a CLOB column type.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 380,
        'endLine' => 380,
        'startColumn' => 5,
        'endColumn' => 78,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBlobTypeDeclarationSQL' => 
      array (
        'name' => 'getBlobTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 387,
            'endLine' => 387,
            'startColumn' => 56,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL Snippet used to declare a BLOB column type.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 387,
        'endLine' => 387,
        'startColumn' => 5,
        'endColumn' => 78,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'registerDoctrineTypeMapping' => 
      array (
        'name' => 'registerDoctrineTypeMapping',
        'parameters' => 
        array (
          'dbType' => 
          array (
            'name' => 'dbType',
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
            'startLine' => 394,
            'endLine' => 394,
            'startColumn' => 49,
            'endColumn' => 62,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'doctrineType' => 
          array (
            'name' => 'doctrineType',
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
            'startLine' => 394,
            'endLine' => 394,
            'startColumn' => 65,
            'endColumn' => 84,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Registers a doctrine type to be used in conjunction with a column type of this platform.
 *
 * @throws Exception If the type is not found.
 */',
        'startLine' => 394,
        'endLine' => 406,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDoctrineTypeMapping' => 
      array (
        'name' => 'getDoctrineTypeMapping',
        'parameters' => 
        array (
          'dbType' => 
          array (
            'name' => 'dbType',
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
            'startLine' => 413,
            'endLine' => 413,
            'startColumn' => 44,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the Doctrine type that is mapped for the given database column type.
 *
 * @throws TypesException
 */',
        'startLine' => 413,
        'endLine' => 430,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'hasDoctrineTypeMappingFor' => 
      array (
        'name' => 'hasDoctrineTypeMappingFor',
        'parameters' => 
        array (
          'dbType' => 
          array (
            'name' => 'dbType',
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
            'startLine' => 437,
            'endLine' => 437,
            'startColumn' => 47,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Checks if a database type is currently supported by this platform.
 *
 * @throws TypesException
 */',
        'startLine' => 437,
        'endLine' => 446,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getRegexpExpression' => 
      array (
        'name' => 'getRegexpExpression',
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
 * Returns the regular expression operator.
 */',
        'startLine' => 451,
        'endLine' => 454,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getLengthExpression' => 
      array (
        'name' => 'getLengthExpression',
        'parameters' => 
        array (
          'string' => 
          array (
            'name' => 'string',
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
            'startLine' => 461,
            'endLine' => 461,
            'startColumn' => 41,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to get the length of a text column in characters.
 *
 * @param string $string SQL expression producing the string.
 */',
        'startLine' => 461,
        'endLine' => 464,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getModExpression' => 
      array (
        'name' => 'getModExpression',
        'parameters' => 
        array (
          'dividend' => 
          array (
            'name' => 'dividend',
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
            'startLine' => 472,
            'endLine' => 472,
            'startColumn' => 38,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'divisor' => 
          array (
            'name' => 'divisor',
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
            'startLine' => 472,
            'endLine' => 472,
            'startColumn' => 56,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to get the remainder of the operation of division of dividend by divisor.
 *
 * @param string $dividend SQL expression producing the dividend.
 * @param string $divisor  SQL expression producing the divisor.
 */',
        'startLine' => 472,
        'endLine' => 475,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getTrimExpression' => 
      array (
        'name' => 'getTrimExpression',
        'parameters' => 
        array (
          'str' => 
          array (
            'name' => 'str',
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
            'startLine' => 485,
            'endLine' => 485,
            'startColumn' => 9,
            'endColumn' => 19,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'mode' => 
          array (
            'name' => 'mode',
            'default' => 
            array (
              'code' => '\\Doctrine\\DBAL\\Platforms\\TrimMode::UNSPECIFIED',
              'attributes' => 
              array (
                'startLine' => 486,
                'endLine' => 486,
                'startTokenPos' => 2000,
                'startFilePos' => 15583,
                'endTokenPos' => 2002,
                'endFilePos' => 15603,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\TrimMode',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 486,
            'endLine' => 486,
            'startColumn' => 9,
            'endColumn' => 46,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'char' => 
          array (
            'name' => 'char',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 487,
                'endLine' => 487,
                'startTokenPos' => 2012,
                'startFilePos' => 15630,
                'endTokenPos' => 2012,
                'endFilePos' => 15633,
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
            'startLine' => 487,
            'endLine' => 487,
            'startColumn' => 9,
            'endColumn' => 28,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to trim a string.
 *
 * @param string      $str  The expression to apply the trim to.
 * @param TrimMode    $mode The position of the trim.
 * @param string|null $char The char to trim, has to be quoted already. Defaults to space.
 */',
        'startLine' => 484,
        'endLine' => 519,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getLocateExpression' => 
      array (
        'name' => 'getLocateExpression',
        'parameters' => 
        array (
          'string' => 
          array (
            'name' => 'string',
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
            'startLine' => 529,
            'endLine' => 529,
            'startColumn' => 50,
            'endColumn' => 63,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'substring' => 
          array (
            'name' => 'substring',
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
            'startLine' => 529,
            'endLine' => 529,
            'startColumn' => 66,
            'endColumn' => 82,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'start' => 
          array (
            'name' => 'start',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 529,
                'endLine' => 529,
                'startTokenPos' => 2211,
                'startFilePos' => 16894,
                'endTokenPos' => 2211,
                'endFilePos' => 16897,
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
            'startLine' => 529,
            'endLine' => 529,
            'startColumn' => 85,
            'endColumn' => 105,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to get the position of the first occurrence of the substring in the string.
 *
 * @param string      $string    SQL expression producing the string to locate the substring in.
 * @param string      $substring SQL expression producing the substring to locate.
 * @param string|null $start     SQL expression producing the position to start at.
 *                               Defaults to the beginning of the string.
 */',
        'startLine' => 529,
        'endLine' => 529,
        'startColumn' => 5,
        'endColumn' => 115,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getSubstringExpression' => 
      array (
        'name' => 'getSubstringExpression',
        'parameters' => 
        array (
          'string' => 
          array (
            'name' => 'string',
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
            'startLine' => 541,
            'endLine' => 541,
            'startColumn' => 44,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'start' => 
          array (
            'name' => 'start',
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
            'startLine' => 541,
            'endLine' => 541,
            'startColumn' => 60,
            'endColumn' => 72,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'length' => 
          array (
            'name' => 'length',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 541,
                'endLine' => 541,
                'startTokenPos' => 2243,
                'startFilePos' => 17540,
                'endTokenPos' => 2243,
                'endFilePos' => 17543,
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
            'startLine' => 541,
            'endLine' => 541,
            'startColumn' => 75,
            'endColumn' => 96,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns an SQL snippet to get a substring inside the string.
 *
 * Note: Not SQL92, but common functionality.
 *
 * @param string      $string SQL expression producing the string from which a substring should be extracted.
 * @param string      $start  SQL expression producing the position to start at,
 * @param string|null $length SQL expression producing the length of the substring portion to be returned.
 *                            By default, the entire substring is returned.
 */',
        'startLine' => 541,
        'endLine' => 548,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getConcatExpression' => 
      array (
        'name' => 'getConcatExpression',
        'parameters' => 
        array (
          'string' => 
          array (
            'name' => 'string',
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
            'isVariadic' => true,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 553,
            'endLine' => 553,
            'startColumn' => 41,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a SQL snippet to concatenate the given strings.
 */',
        'startLine' => 553,
        'endLine' => 556,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => true,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateDiffExpression' => 
      array (
        'name' => 'getDateDiffExpression',
        'parameters' => 
        array (
          'date1' => 
          array (
            'name' => 'date1',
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
            'startLine' => 563,
            'endLine' => 563,
            'startColumn' => 52,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'date2' => 
          array (
            'name' => 'date2',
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
            'startLine' => 563,
            'endLine' => 563,
            'startColumn' => 67,
            'endColumn' => 79,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to calculate the difference in days between the two passed dates.
 *
 * Computes diff = date1 - date2.
 */',
        'startLine' => 563,
        'endLine' => 563,
        'startColumn' => 5,
        'endColumn' => 89,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddSecondsExpression' => 
      array (
        'name' => 'getDateAddSecondsExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 571,
            'endLine' => 571,
            'startColumn' => 49,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'seconds' => 
          array (
            'name' => 'seconds',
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
            'startLine' => 571,
            'endLine' => 571,
            'startColumn' => 63,
            'endColumn' => 77,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given seconds to a date.
 *
 * @param string $date    SQL expression producing the date.
 * @param string $seconds SQL expression producing the number of seconds.
 */',
        'startLine' => 571,
        'endLine' => 574,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubSecondsExpression' => 
      array (
        'name' => 'getDateSubSecondsExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 582,
            'endLine' => 582,
            'startColumn' => 49,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'seconds' => 
          array (
            'name' => 'seconds',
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
            'startLine' => 582,
            'endLine' => 582,
            'startColumn' => 63,
            'endColumn' => 77,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given seconds from a date.
 *
 * @param string $date    SQL expression producing the date.
 * @param string $seconds SQL expression producing the number of seconds.
 */',
        'startLine' => 582,
        'endLine' => 585,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddMinutesExpression' => 
      array (
        'name' => 'getDateAddMinutesExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 593,
            'endLine' => 593,
            'startColumn' => 49,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'minutes' => 
          array (
            'name' => 'minutes',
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
            'startLine' => 593,
            'endLine' => 593,
            'startColumn' => 63,
            'endColumn' => 77,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given minutes to a date.
 *
 * @param string $date    SQL expression producing the date.
 * @param string $minutes SQL expression producing the number of minutes.
 */',
        'startLine' => 593,
        'endLine' => 596,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubMinutesExpression' => 
      array (
        'name' => 'getDateSubMinutesExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 604,
            'endLine' => 604,
            'startColumn' => 49,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'minutes' => 
          array (
            'name' => 'minutes',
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
            'startLine' => 604,
            'endLine' => 604,
            'startColumn' => 63,
            'endColumn' => 77,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given minutes from a date.
 *
 * @param string $date    SQL expression producing the date.
 * @param string $minutes SQL expression producing the number of minutes.
 */',
        'startLine' => 604,
        'endLine' => 607,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddHourExpression' => 
      array (
        'name' => 'getDateAddHourExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 615,
            'endLine' => 615,
            'startColumn' => 46,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'hours' => 
          array (
            'name' => 'hours',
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
            'startLine' => 615,
            'endLine' => 615,
            'startColumn' => 60,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given hours to a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $hours SQL expression producing the number of hours.
 */',
        'startLine' => 615,
        'endLine' => 618,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubHourExpression' => 
      array (
        'name' => 'getDateSubHourExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 626,
            'endLine' => 626,
            'startColumn' => 46,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'hours' => 
          array (
            'name' => 'hours',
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
            'startLine' => 626,
            'endLine' => 626,
            'startColumn' => 60,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given hours to a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $hours SQL expression producing the number of hours.
 */',
        'startLine' => 626,
        'endLine' => 629,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddDaysExpression' => 
      array (
        'name' => 'getDateAddDaysExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 637,
            'endLine' => 637,
            'startColumn' => 46,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'days' => 
          array (
            'name' => 'days',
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
            'startLine' => 637,
            'endLine' => 637,
            'startColumn' => 60,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given days to a date.
 *
 * @param string $date SQL expression producing the date.
 * @param string $days SQL expression producing the number of days.
 */',
        'startLine' => 637,
        'endLine' => 640,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubDaysExpression' => 
      array (
        'name' => 'getDateSubDaysExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 648,
            'endLine' => 648,
            'startColumn' => 46,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'days' => 
          array (
            'name' => 'days',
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
            'startLine' => 648,
            'endLine' => 648,
            'startColumn' => 60,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given days to a date.
 *
 * @param string $date SQL expression producing the date.
 * @param string $days SQL expression producing the number of days.
 */',
        'startLine' => 648,
        'endLine' => 651,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddWeeksExpression' => 
      array (
        'name' => 'getDateAddWeeksExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 659,
            'endLine' => 659,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'weeks' => 
          array (
            'name' => 'weeks',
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
            'startLine' => 659,
            'endLine' => 659,
            'startColumn' => 61,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given weeks to a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $weeks SQL expression producing the number of weeks.
 */',
        'startLine' => 659,
        'endLine' => 662,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubWeeksExpression' => 
      array (
        'name' => 'getDateSubWeeksExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 670,
            'endLine' => 670,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'weeks' => 
          array (
            'name' => 'weeks',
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
            'startLine' => 670,
            'endLine' => 670,
            'startColumn' => 61,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given weeks from a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $weeks SQL expression producing the number of weeks.
 */',
        'startLine' => 670,
        'endLine' => 673,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddMonthExpression' => 
      array (
        'name' => 'getDateAddMonthExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 681,
            'endLine' => 681,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'months' => 
          array (
            'name' => 'months',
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
            'startLine' => 681,
            'endLine' => 681,
            'startColumn' => 61,
            'endColumn' => 74,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given months to a date.
 *
 * @param string $date   SQL expression producing the date.
 * @param string $months SQL expression producing the number of months.
 */',
        'startLine' => 681,
        'endLine' => 684,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubMonthExpression' => 
      array (
        'name' => 'getDateSubMonthExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 692,
            'endLine' => 692,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'months' => 
          array (
            'name' => 'months',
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
            'startLine' => 692,
            'endLine' => 692,
            'startColumn' => 61,
            'endColumn' => 74,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given months to a date.
 *
 * @param string $date   SQL expression producing the date.
 * @param string $months SQL expression producing the number of months.
 */',
        'startLine' => 692,
        'endLine' => 695,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddQuartersExpression' => 
      array (
        'name' => 'getDateAddQuartersExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 703,
            'endLine' => 703,
            'startColumn' => 50,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'quarters' => 
          array (
            'name' => 'quarters',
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
            'startLine' => 703,
            'endLine' => 703,
            'startColumn' => 64,
            'endColumn' => 79,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given quarters to a date.
 *
 * @param string $date     SQL expression producing the date.
 * @param string $quarters SQL expression producing the number of quarters.
 */',
        'startLine' => 703,
        'endLine' => 706,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubQuartersExpression' => 
      array (
        'name' => 'getDateSubQuartersExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 714,
            'endLine' => 714,
            'startColumn' => 50,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'quarters' => 
          array (
            'name' => 'quarters',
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
            'startLine' => 714,
            'endLine' => 714,
            'startColumn' => 64,
            'endColumn' => 79,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given quarters from a date.
 *
 * @param string $date     SQL expression producing the date.
 * @param string $quarters SQL expression producing the number of quarters.
 */',
        'startLine' => 714,
        'endLine' => 717,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateAddYearsExpression' => 
      array (
        'name' => 'getDateAddYearsExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 725,
            'endLine' => 725,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'years' => 
          array (
            'name' => 'years',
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
            'startLine' => 725,
            'endLine' => 725,
            'startColumn' => 61,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to add the number of given years to a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $years SQL expression producing the number of years.
 */',
        'startLine' => 725,
        'endLine' => 728,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateSubYearsExpression' => 
      array (
        'name' => 'getDateSubYearsExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 736,
            'endLine' => 736,
            'startColumn' => 47,
            'endColumn' => 58,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'years' => 
          array (
            'name' => 'years',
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
            'startLine' => 736,
            'endLine' => 736,
            'startColumn' => 61,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to subtract the number of given years from a date.
 *
 * @param string $date  SQL expression producing the date.
 * @param string $years SQL expression producing the number of years.
 */',
        'startLine' => 736,
        'endLine' => 739,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateArithmeticIntervalExpression' => 
      array (
        'name' => 'getDateArithmeticIntervalExpression',
        'parameters' => 
        array (
          'date' => 
          array (
            'name' => 'date',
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
            'startLine' => 751,
            'endLine' => 751,
            'startColumn' => 9,
            'endColumn' => 20,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'operator' => 
          array (
            'name' => 'operator',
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
            'startLine' => 752,
            'endLine' => 752,
            'startColumn' => 9,
            'endColumn' => 24,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'interval' => 
          array (
            'name' => 'interval',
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
            'startLine' => 753,
            'endLine' => 753,
            'startColumn' => 9,
            'endColumn' => 24,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'unit' => 
          array (
            'name' => 'unit',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\DateIntervalUnit',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 754,
            'endLine' => 754,
            'startColumn' => 9,
            'endColumn' => 30,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL for a date arithmetic expression.
 *
 * @param string           $date     SQL expression representing a date to perform the arithmetic operation on.
 * @param string           $operator The arithmetic operator (+ or -).
 * @param string           $interval SQL expression representing the value of the interval that shall be calculated
 *                                   into the date.
 * @param DateIntervalUnit $unit     The unit of the interval that shall be calculated into the date.
 */',
        'startLine' => 750,
        'endLine' => 755,
        'startColumn' => 5,
        'endColumn' => 14,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'multiplyInterval' => 
      array (
        'name' => 'multiplyInterval',
        'parameters' => 
        array (
          'interval' => 
          array (
            'name' => 'interval',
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
            'startLine' => 763,
            'endLine' => 763,
            'startColumn' => 41,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'multiplier' => 
          array (
            'name' => 'multiplier',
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
            'startLine' => 763,
            'endLine' => 763,
            'startColumn' => 59,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Generates the SQL expression which represents the given date interval multiplied by a number
 *
 * @param string $interval   SQL expression describing the interval value
 * @param int    $multiplier Interval multiplier
 */',
        'startLine' => 763,
        'endLine' => 766,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBitAndComparisonExpression' => 
      array (
        'name' => 'getBitAndComparisonExpression',
        'parameters' => 
        array (
          'value1' => 
          array (
            'name' => 'value1',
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
            'startLine' => 774,
            'endLine' => 774,
            'startColumn' => 51,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'value2' => 
          array (
            'name' => 'value2',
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
            'startLine' => 774,
            'endLine' => 774,
            'startColumn' => 67,
            'endColumn' => 80,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL bit AND comparison expression.
 *
 * @param string $value1 SQL expression producing the first value.
 * @param string $value2 SQL expression producing the second value.
 */',
        'startLine' => 774,
        'endLine' => 777,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getBitOrComparisonExpression' => 
      array (
        'name' => 'getBitOrComparisonExpression',
        'parameters' => 
        array (
          'value1' => 
          array (
            'name' => 'value1',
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
            'startLine' => 785,
            'endLine' => 785,
            'startColumn' => 50,
            'endColumn' => 63,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'value2' => 
          array (
            'name' => 'value2',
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
            'startLine' => 785,
            'endLine' => 785,
            'startColumn' => 66,
            'endColumn' => 79,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL bit OR comparison expression.
 *
 * @param string $value1 SQL expression producing the first value.
 * @param string $value2 SQL expression producing the second value.
 */',
        'startLine' => 785,
        'endLine' => 788,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCurrentDatabaseExpression' => 
      array (
        'name' => 'getCurrentDatabaseExpression',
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
 * Returns the SQL expression which represents the currently selected database.
 */',
        'startLine' => 793,
        'endLine' => 793,
        'startColumn' => 5,
        'endColumn' => 68,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'appendLockHint' => 
      array (
        'name' => 'appendLockHint',
        'parameters' => 
        array (
          'fromClause' => 
          array (
            'name' => 'fromClause',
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
            'startLine' => 801,
            'endLine' => 801,
            'startColumn' => 36,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'lockMode' => 
          array (
            'name' => 'lockMode',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\LockMode',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 801,
            'endLine' => 801,
            'startColumn' => 56,
            'endColumn' => 73,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Honors that some SQL vendors such as MsSql use table hints for locking instead of the
 * ANSI SQL FOR UPDATE specification.
 *
 * @param string $fromClause The FROM clause to append the hint for the given lock mode to
 */',
        'startLine' => 801,
        'endLine' => 804,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropTableSQL' => 
      array (
        'name' => 'getDropTableSQL',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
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
            'startColumn' => 37,
            'endColumn' => 49,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to drop an existing table.
 */',
        'startLine' => 809,
        'endLine' => 812,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropTemporaryTableSQL' => 
      array (
        'name' => 'getDropTemporaryTableSQL',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 817,
            'endLine' => 817,
            'startColumn' => 46,
            'endColumn' => 58,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to safely drop a temporary table WITHOUT implicitly committing an open transaction.
 */',
        'startLine' => 817,
        'endLine' => 820,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropIndexSQL' => 
      array (
        'name' => 'getDropIndexSQL',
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
            'startLine' => 825,
            'endLine' => 825,
            'startColumn' => 37,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 825,
            'endLine' => 825,
            'startColumn' => 51,
            'endColumn' => 63,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to drop an index from a table.
 */',
        'startLine' => 825,
        'endLine' => 828,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropConstraintSQL' => 
      array (
        'name' => 'getDropConstraintSQL',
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
            'startLine' => 835,
            'endLine' => 835,
            'startColumn' => 45,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 835,
            'endLine' => 835,
            'startColumn' => 59,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to drop a constraint.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 835,
        'endLine' => 838,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropForeignKeySQL' => 
      array (
        'name' => 'getDropForeignKeySQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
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
            'startLine' => 843,
            'endLine' => 843,
            'startColumn' => 42,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 843,
            'endLine' => 843,
            'startColumn' => 62,
            'endColumn' => 74,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to drop a foreign key.
 */',
        'startLine' => 843,
        'endLine' => 846,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropUniqueConstraintSQL' => 
      array (
        'name' => 'getDropUniqueConstraintSQL',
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
            'startLine' => 851,
            'endLine' => 851,
            'startColumn' => 48,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 851,
            'endLine' => 851,
            'startColumn' => 62,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to drop a unique constraint.
 */',
        'startLine' => 851,
        'endLine' => 854,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateTableSQL' => 
      array (
        'name' => 'getCreateTableSQL',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Table',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 862,
            'endLine' => 862,
            'startColumn' => 39,
            'endColumn' => 50,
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
 * Returns the SQL statement(s) to create a table with the specified name, columns and constraints
 * on this platform.
 *
 * @return list<string> The list of SQL statements.
 */',
        'startLine' => 862,
        'endLine' => 865,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createSelectSQLBuilder' => 
      array (
        'name' => 'createSelectSQLBuilder',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\SQL\\Builder\\SelectSQLBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 867,
        'endLine' => 870,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createUnionSQLBuilder' => 
      array (
        'name' => 'createUnionSQLBuilder',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\SQL\\Builder\\UnionSQLBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 872,
        'endLine' => 875,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createWithSQLBuilder' => 
      array (
        'name' => 'createWithSQLBuilder',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\SQL\\Builder\\WithSQLBuilder',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 877,
        'endLine' => 880,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateTableWithoutForeignKeysSQL' => 
      array (
        'name' => 'getCreateTableWithoutForeignKeysSQL',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Table',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 887,
            'endLine' => 887,
            'startColumn' => 66,
            'endColumn' => 77,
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
 * @internal
 *
 * @return list<string>
 */',
        'startLine' => 887,
        'endLine' => 890,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 34,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'buildCreateTableSQL' => 
      array (
        'name' => 'buildCreateTableSQL',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Table',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 893,
            'endLine' => 893,
            'startColumn' => 42,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'createForeignKeys' => 
          array (
            'name' => 'createForeignKeys',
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
            'startLine' => 893,
            'endLine' => 893,
            'startColumn' => 56,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return list<string> */',
        'startLine' => 893,
        'endLine' => 952,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateTablesSQL' => 
      array (
        'name' => 'getCreateTablesSQL',
        'parameters' => 
        array (
          'tables' => 
          array (
            'name' => 'tables',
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
            'startLine' => 959,
            'endLine' => 959,
            'startColumn' => 40,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param array<Table> $tables
 *
 * @return list<string>
 */',
        'startLine' => 959,
        'endLine' => 977,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropTablesSQL' => 
      array (
        'name' => 'getDropTablesSQL',
        'parameters' => 
        array (
          'tables' => 
          array (
            'name' => 'tables',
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
            'startLine' => 984,
            'endLine' => 984,
            'startColumn' => 38,
            'endColumn' => 50,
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
 * @param array<Table> $tables
 *
 * @return list<string>
 */',
        'startLine' => 984,
        'endLine' => 1002,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCommentOnTableSQL' => 
      array (
        'name' => 'getCommentOnTableSQL',
        'parameters' => 
        array (
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1004,
            'endLine' => 1004,
            'startColumn' => 45,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'comment' => 
          array (
            'name' => 'comment',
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
            'startLine' => 1004,
            'endLine' => 1004,
            'startColumn' => 64,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 1004,
        'endLine' => 1013,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCommentOnColumnSQL' => 
      array (
        'name' => 'getCommentOnColumnSQL',
        'parameters' => 
        array (
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1016,
            'endLine' => 1016,
            'startColumn' => 43,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'columnName' => 
          array (
            'name' => 'columnName',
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
            'startLine' => 1016,
            'endLine' => 1016,
            'startColumn' => 62,
            'endColumn' => 79,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'comment' => 
          array (
            'name' => 'comment',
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
            'startLine' => 1016,
            'endLine' => 1016,
            'startColumn' => 82,
            'endColumn' => 96,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy. */',
        'startLine' => 1016,
        'endLine' => 1027,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getInlineColumnCommentSQL' => 
      array (
        'name' => 'getInlineColumnCommentSQL',
        'parameters' => 
        array (
          'comment' => 
          array (
            'name' => 'comment',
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
            'startLine' => 1034,
            'endLine' => 1034,
            'startColumn' => 47,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create inline comment on a column.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 1034,
        'endLine' => 1041,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      '_getCreateTableSQL' => 
      array (
        'name' => '_getCreateTableSQL',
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
            'startLine' => 1051,
            'endLine' => 1051,
            'startColumn' => 43,
            'endColumn' => 54,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'columns' => 
          array (
            'name' => 'columns',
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
            'startLine' => 1051,
            'endLine' => 1051,
            'startColumn' => 57,
            'endColumn' => 70,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1051,
                'endLine' => 1051,
                'startTokenPos' => 4608,
                'startFilePos' => 34876,
                'endTokenPos' => 4609,
                'endFilePos' => 34877,
              ),
            ),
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
            'startLine' => 1051,
            'endLine' => 1051,
            'startColumn' => 73,
            'endColumn' => 91,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL used to create a table.
 *
 * @param list<ColumnProperties> $columns
 * @param CreateTableParameters  $options
 *
 * @return list<string>
 */',
        'startLine' => 1051,
        'endLine' => 1091,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'validateCreateTableOptions' => 
      array (
        'name' => 'validateCreateTableOptions',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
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
            'startLine' => 1098,
            'endLine' => 1098,
            'startColumn' => 57,
            'endColumn' => 70,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'methodName' => 
          array (
            'name' => 'methodName',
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
            'startLine' => 1098,
            'endLine' => 1098,
            'startColumn' => 73,
            'endColumn' => 90,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @internal
 *
 * @param CreateTableParameters $options
 */',
        'startLine' => 1098,
        'endLine' => 1118,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 34,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateTemporaryTableSnippetSQL' => 
      array (
        'name' => 'getCreateTemporaryTableSnippetSQL',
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
        'startLine' => 1120,
        'endLine' => 1123,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getAlterSchemaSQL' => 
      array (
        'name' => 'getAlterSchemaSQL',
        'parameters' => 
        array (
          'diff' => 
          array (
            'name' => 'diff',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\SchemaDiff',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1130,
            'endLine' => 1130,
            'startColumn' => 39,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Generates SQL statements that can be used to apply the diff.
 *
 * @return list<string>
 */',
        'startLine' => 1130,
        'endLine' => 1169,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateSequenceSQL' => 
      array (
        'name' => 'getCreateSequenceSQL',
        'parameters' => 
        array (
          'sequence' => 
          array (
            'name' => 'sequence',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Sequence',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1174,
            'endLine' => 1174,
            'startColumn' => 42,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a sequence on this platform.
 */',
        'startLine' => 1174,
        'endLine' => 1177,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getAlterSequenceSQL' => 
      array (
        'name' => 'getAlterSequenceSQL',
        'parameters' => 
        array (
          'sequence' => 
          array (
            'name' => 'sequence',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Sequence',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1182,
            'endLine' => 1182,
            'startColumn' => 41,
            'endColumn' => 58,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to change a sequence on this platform.
 */',
        'startLine' => 1182,
        'endLine' => 1185,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropSequenceSQL' => 
      array (
        'name' => 'getDropSequenceSQL',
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
            'startLine' => 1190,
            'endLine' => 1190,
            'startColumn' => 40,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to drop an existing sequence.
 */',
        'startLine' => 1190,
        'endLine' => 1197,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateIndexSQL' => 
      array (
        'name' => 'getCreateIndexSQL',
        'parameters' => 
        array (
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1202,
            'endLine' => 1202,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 1202,
            'endLine' => 1202,
            'startColumn' => 53,
            'endColumn' => 65,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create an index on a table on this platform.
 */',
        'startLine' => 1202,
        'endLine' => 1223,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getPartialIndexSQL' => 
      array (
        'name' => 'getPartialIndexSQL',
        'parameters' => 
        array (
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1228,
            'endLine' => 1228,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds condition for partial index.
 */',
        'startLine' => 1228,
        'endLine' => 1235,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateIndexSQLFlags' => 
      array (
        'name' => 'getCreateIndexSQLFlags',
        'parameters' => 
        array (
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1240,
            'endLine' => 1240,
            'startColumn' => 47,
            'endColumn' => 58,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds additional flags for index generation.
 */',
        'startLine' => 1240,
        'endLine' => 1243,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreatePrimaryKeySQL' => 
      array (
        'name' => 'getCreatePrimaryKeySQL',
        'parameters' => 
        array (
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1250,
            'endLine' => 1250,
            'startColumn' => 44,
            'endColumn' => 55,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 1250,
            'endLine' => 1250,
            'startColumn' => 58,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create an unnamed primary key constraint.
 *
 * @deprecated
 */',
        'startLine' => 1250,
        'endLine' => 1260,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateSchemaSQL' => 
      array (
        'name' => 'getCreateSchemaSQL',
        'parameters' => 
        array (
          'schemaName' => 
          array (
            'name' => 'schemaName',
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
            'startLine' => 1265,
            'endLine' => 1265,
            'startColumn' => 40,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a named schema.
 */',
        'startLine' => 1265,
        'endLine' => 1272,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateUniqueConstraintSQL' => 
      array (
        'name' => 'getCreateUniqueConstraintSQL',
        'parameters' => 
        array (
          'constraint' => 
          array (
            'name' => 'constraint',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\UniqueConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1277,
            'endLine' => 1277,
            'startColumn' => 50,
            'endColumn' => 77,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1277,
            'endLine' => 1277,
            'startColumn' => 80,
            'endColumn' => 96,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a unique constraint on a table on this platform.
 */',
        'startLine' => 1277,
        'endLine' => 1280,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropSchemaSQL' => 
      array (
        'name' => 'getDropSchemaSQL',
        'parameters' => 
        array (
          'schemaName' => 
          array (
            'name' => 'schemaName',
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
            'startLine' => 1285,
            'endLine' => 1285,
            'startColumn' => 38,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to drop a schema.
 */',
        'startLine' => 1285,
        'endLine' => 1292,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'quoteIdentifier' => 
      array (
        'name' => 'quoteIdentifier',
        'parameters' => 
        array (
          'identifier' => 
          array (
            'name' => 'identifier',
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
            'startLine' => 1309,
            'endLine' => 1309,
            'startColumn' => 37,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Quotes a string so that it can be safely used as a table or column name,
 * even if it is a reserved word of the platform. This also detects identifier
 * chains separated by dot and quotes them independently.
 *
 * NOTE: Just because you CAN use quoted identifiers doesn\'t mean
 * you SHOULD use them. In general, they end up causing way more
 * problems than they solve.
 *
 * @deprecated Use {@link quoteSingleIdentifier()} individually for each part of a qualified name instead.
 *
 * @param string $identifier The identifier name to be quoted.
 *
 * @return string The quoted identifier string.
 */',
        'startLine' => 1309,
        'endLine' => 1328,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'quoteSingleIdentifier' => 
      array (
        'name' => 'quoteSingleIdentifier',
        'parameters' => 
        array (
          'str' => 
          array (
            'name' => 'str',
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
            'startLine' => 1337,
            'endLine' => 1337,
            'startColumn' => 43,
            'endColumn' => 53,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Quotes a single identifier (no dot chain separation).
 *
 * @param string $str The identifier name to be quoted.
 *
 * @return string The quoted identifier string.
 */',
        'startLine' => 1337,
        'endLine' => 1340,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateForeignKeySQL' => 
      array (
        'name' => 'getCreateForeignKeySQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\ForeignKeyConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1348,
            'endLine' => 1348,
            'startColumn' => 44,
            'endColumn' => 75,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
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
            'startLine' => 1348,
            'endLine' => 1348,
            'startColumn' => 78,
            'endColumn' => 90,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a new foreign key.
 *
 * @param ForeignKeyConstraint $foreignKey The foreign key constraint.
 * @param string               $table      The name of the table on which the foreign key is to be created.
 */',
        'startLine' => 1348,
        'endLine' => 1351,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getAlterTableSQL' => 
      array (
        'name' => 'getAlterTableSQL',
        'parameters' => 
        array (
          'diff' => 
          array (
            'name' => 'diff',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\TableDiff',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1360,
            'endLine' => 1360,
            'startColumn' => 47,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the SQL statements for altering an existing table.
 *
 * This method returns an array of SQL statements, since some platforms need several statements.
 *
 * @return list<string>
 */',
        'startLine' => 1360,
        'endLine' => 1360,
        'startColumn' => 5,
        'endColumn' => 70,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getRenameTableSQL' => 
      array (
        'name' => 'getRenameTableSQL',
        'parameters' => 
        array (
          'oldName' => 
          array (
            'name' => 'oldName',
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
            'startLine' => 1362,
            'endLine' => 1362,
            'startColumn' => 39,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'newName' => 
          array (
            'name' => 'newName',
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
            'startLine' => 1362,
            'endLine' => 1362,
            'startColumn' => 56,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 1362,
        'endLine' => 1365,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getPreAlterTableIndexForeignKeySQL' => 
      array (
        'name' => 'getPreAlterTableIndexForeignKeySQL',
        'parameters' => 
        array (
          'diff' => 
          array (
            'name' => 'diff',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\TableDiff',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1368,
            'endLine' => 1368,
            'startColumn' => 59,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return list<string> */',
        'startLine' => 1368,
        'endLine' => 1391,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getPostAlterTableIndexForeignKeySQL' => 
      array (
        'name' => 'getPostAlterTableIndexForeignKeySQL',
        'parameters' => 
        array (
          'diff' => 
          array (
            'name' => 'diff',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\TableDiff',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1394,
            'endLine' => 1394,
            'startColumn' => 60,
            'endColumn' => 74,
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
        'docComment' => '/** @return list<string> */',
        'startLine' => 1394,
        'endLine' => 1425,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getRenameIndexSQL' => 
      array (
        'name' => 'getRenameIndexSQL',
        'parameters' => 
        array (
          'oldIndexName' => 
          array (
            'name' => 'oldIndexName',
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
            'startLine' => 1436,
            'endLine' => 1436,
            'startColumn' => 42,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1436,
            'endLine' => 1436,
            'startColumn' => 64,
            'endColumn' => 75,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1436,
            'endLine' => 1436,
            'startColumn' => 78,
            'endColumn' => 94,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL for renaming an index on a table.
 *
 * @param string $oldIndexName The name of the index to rename from.
 * @param Index  $index        The definition of the index to rename to.
 * @param string $tableName    The table to rename the given index on.
 *
 * @return list<string> The sequence of SQL statements for renaming the given index.
 */',
        'startLine' => 1436,
        'endLine' => 1442,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getRenameColumnSQL' => 
      array (
        'name' => 'getRenameColumnSQL',
        'parameters' => 
        array (
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1453,
            'endLine' => 1453,
            'startColumn' => 43,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'oldColumnName' => 
          array (
            'name' => 'oldColumnName',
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
            'startLine' => 1453,
            'endLine' => 1453,
            'startColumn' => 62,
            'endColumn' => 82,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'newColumnName' => 
          array (
            'name' => 'newColumnName',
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
            'startLine' => 1453,
            'endLine' => 1453,
            'startColumn' => 85,
            'endColumn' => 105,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL for renaming a column
 *
 * @param string $tableName     The table to rename the column on.
 * @param string $oldColumnName The name of the column we want to rename.
 * @param string $newColumnName The name we should rename it to.
 *
 * @return list<string> The sequence of SQL statements for renaming the given column.
 */',
        'startLine' => 1453,
        'endLine' => 1456,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getColumnDeclarationListSQL' => 
      array (
        'name' => 'getColumnDeclarationListSQL',
        'parameters' => 
        array (
          'columns' => 
          array (
            'name' => 'columns',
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
            'startLine' => 1463,
            'endLine' => 1463,
            'startColumn' => 49,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets declaration of a number of columns in bulk.
 *
 * @param list<ColumnProperties> $columns The properties of the columns to be declared.
 */',
        'startLine' => 1463,
        'endLine' => 1472,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getColumnDeclarationSQL' => 
      array (
        'name' => 'getColumnDeclarationSQL',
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
            'startLine' => 1485,
            'endLine' => 1485,
            'startColumn' => 45,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 1485,
            'endLine' => 1485,
            'startColumn' => 59,
            'endColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to declare a generic type
 * column to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param string           $name   The name of the column to be declared.
 * @param ColumnProperties $column Column properties.
 *
 * @return string DBMS specific SQL code portion that should be used to declare the column.
 */',
        'startLine' => 1485,
        'endLine' => 1509,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDecimalTypeDeclarationSQL' => 
      array (
        'name' => 'getDecimalTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 1516,
            'endLine' => 1516,
            'startColumn' => 50,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet that declares a floating point column of arbitrary precision.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 1516,
        'endLine' => 1527,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDefaultValueDeclarationSQL' => 
      array (
        'name' => 'getDefaultValueDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 1539,
            'endLine' => 1539,
            'startColumn' => 51,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set a default value
 * declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param array<string, mixed> $column The column definition array.
 *
 * @return string DBMS specific SQL code portion needed to set a default value.
 */',
        'startLine' => 1539,
        'endLine' => 1603,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCheckDeclarationSQL' => 
      array (
        'name' => 'getCheckDeclarationSQL',
        'parameters' => 
        array (
          'definition' => 
          array (
            'name' => 'definition',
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
            'startLine' => 1615,
            'endLine' => 1615,
            'startColumn' => 44,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set a CHECK constraint
 * declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param list<string|ColumnProperties> $definition The check definition.
 *
 * @return string DBMS specific SQL code portion needed to set a CHECK constraint.
 */',
        'startLine' => 1615,
        'endLine' => 1643,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getUniqueConstraintDeclarationSQL' => 
      array (
        'name' => 'getUniqueConstraintDeclarationSQL',
        'parameters' => 
        array (
          'constraint' => 
          array (
            'name' => 'constraint',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\UniqueConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1655,
            'endLine' => 1655,
            'startColumn' => 55,
            'endColumn' => 82,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific DDL fragment that defines a unique constraint to be used in statements like <code>CREATE
 * TABLE</code> or <code>ALTER TABLE</code>.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param UniqueConstraint $constraint The unique constraint definition.
 *
 * @return string DBMS specific DDL fragment that defines the constraint.
 */',
        'startLine' => 1655,
        'endLine' => 1679,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getIndexDeclarationSQL' => 
      array (
        'name' => 'getIndexDeclarationSQL',
        'parameters' => 
        array (
          'index' => 
          array (
            'name' => 'index',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Index',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1691,
            'endLine' => 1691,
            'startColumn' => 44,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set an index
 * declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param Index $index The index definition.
 *
 * @return string DBMS specific SQL code portion needed to set an index.
 */',
        'startLine' => 1691,
        'endLine' => 1701,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getTemporaryTableName' => 
      array (
        'name' => 'getTemporaryTableName',
        'parameters' => 
        array (
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 1706,
            'endLine' => 1706,
            'startColumn' => 43,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Some vendors require temporary table names to be qualified specially.
 */',
        'startLine' => 1706,
        'endLine' => 1709,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getForeignKeyDeclarationSQL' => 
      array (
        'name' => 'getForeignKeyDeclarationSQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\ForeignKeyConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1720,
            'endLine' => 1720,
            'startColumn' => 49,
            'endColumn' => 80,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtain DBMS specific SQL code portion needed to set the FOREIGN KEY constraint
 * of a column declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @return string DBMS specific SQL code portion needed to set the FOREIGN KEY constraint
 *                of a column declaration.
 */',
        'startLine' => 1720,
        'endLine' => 1726,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getAdvancedForeignKeyOptionsSQL' => 
      array (
        'name' => 'getAdvancedForeignKeyOptionsSQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\ForeignKeyConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1736,
            'endLine' => 1736,
            'startColumn' => 53,
            'endColumn' => 84,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the FOREIGN KEY query section dealing with non-standard options
 * as MATCH, INITIALLY DEFERRED, ON UPDATE, ...
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param ForeignKeyConstraint $foreignKey The foreign key definition.
 */',
        'startLine' => 1736,
        'endLine' => 1748,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getConstraintDeferrabilitySQL' => 
      array (
        'name' => 'getConstraintDeferrabilitySQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\ForeignKeyConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1753,
            'endLine' => 1753,
            'startColumn' => 54,
            'endColumn' => 85,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL fragment representing the deferrability of a constraint.
 */',
        'startLine' => 1753,
        'endLine' => 1774,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getForeignKeyReferentialActionSQL' => 
      array (
        'name' => 'getForeignKeyReferentialActionSQL',
        'parameters' => 
        array (
          'action' => 
          array (
            'name' => 'action',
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
            'startLine' => 1783,
            'endLine' => 1783,
            'startColumn' => 55,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the given referential action in uppercase if valid, otherwise throws an exception.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param string $action The foreign key referential action.
 */',
        'startLine' => 1783,
        'endLine' => 1795,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getForeignKeyBaseDeclarationSQL' => 
      array (
        'name' => 'getForeignKeyBaseDeclarationSQL',
        'parameters' => 
        array (
          'foreignKey' => 
          array (
            'name' => 'foreignKey',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\ForeignKeyConstraint',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1803,
            'endLine' => 1803,
            'startColumn' => 53,
            'endColumn' => 84,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set the FOREIGN KEY constraint
 * of a column declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 1803,
        'endLine' => 1828,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getColumnCharsetDeclarationSQL' => 
      array (
        'name' => 'getColumnCharsetDeclarationSQL',
        'parameters' => 
        array (
          'charset' => 
          array (
            'name' => 'charset',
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
            'startLine' => 1841,
            'endLine' => 1841,
            'startColumn' => 52,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set the CHARACTER SET
 * of a column declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param string $charset The name of the charset.
 *
 * @return string DBMS specific SQL code portion needed to set the CHARACTER SET
 *                of a column declaration.
 */',
        'startLine' => 1841,
        'endLine' => 1844,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getColumnCollationDeclarationSQL' => 
      array (
        'name' => 'getColumnCollationDeclarationSQL',
        'parameters' => 
        array (
          'collation' => 
          array (
            'name' => 'collation',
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
            'startLine' => 1857,
            'endLine' => 1857,
            'startColumn' => 54,
            'endColumn' => 70,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL code portion needed to set the COLLATION
 * of a column declaration to be used in statements like CREATE TABLE.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 *
 * @param string $collation The name of the collation.
 *
 * @return string DBMS specific SQL code portion needed to set the COLLATION
 *                of a column declaration.
 */',
        'startLine' => 1857,
        'endLine' => 1860,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'convertBooleans' => 
      array (
        'name' => 'convertBooleans',
        'parameters' => 
        array (
          'item' => 
          array (
            'name' => 'item',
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
            'startLine' => 1876,
            'endLine' => 1876,
            'startColumn' => 37,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Some platforms need the boolean values to be converted.
 *
 * The default conversion in this implementation converts to integers (false => 0, true => 1).
 *
 * Note: if the input is not a boolean the original input might be returned.
 *
 * There are two contexts when converting booleans: Literals and Prepared Statements.
 * This method should handle the literal case
 *
 * @param mixed $item A boolean or an array of them.
 *
 * @return mixed A boolean database value or an array of them.
 */',
        'startLine' => 1876,
        'endLine' => 1891,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'convertFromBoolean' => 
      array (
        'name' => 'convertFromBoolean',
        'parameters' => 
        array (
          'item' => 
          array (
            'name' => 'item',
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
            'startLine' => 1904,
            'endLine' => 1904,
            'startColumn' => 40,
            'endColumn' => 50,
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
                  'name' => 'bool',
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
 * Some platforms have boolean literals that needs to be correctly converted
 *
 * The default conversion tries to convert value into bool "(bool)$item"
 *
 * @param T $item
 *
 * @return (T is null ? null : bool)
 *
 * @template T
 */',
        'startLine' => 1904,
        'endLine' => 1911,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'convertBooleansToDatabaseValue' => 
      array (
        'name' => 'convertBooleansToDatabaseValue',
        'parameters' => 
        array (
          'item' => 
          array (
            'name' => 'item',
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
            'startLine' => 1923,
            'endLine' => 1923,
            'startColumn' => 52,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method should handle the prepared statements case. When there is no
 * distinction, it\'s OK to use the same method.
 *
 * Note: if the input is not a boolean the original input might be returned.
 *
 * @param mixed $item A boolean or an array of them.
 *
 * @return mixed A boolean database value or an array of them.
 */',
        'startLine' => 1923,
        'endLine' => 1926,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCurrentDateSQL' => 
      array (
        'name' => 'getCurrentDateSQL',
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
 * Returns the SQL specific for the platform to get the current date.
 */',
        'startLine' => 1931,
        'endLine' => 1934,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCurrentTimeSQL' => 
      array (
        'name' => 'getCurrentTimeSQL',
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
 * Returns the SQL specific for the platform to get the current time.
 */',
        'startLine' => 1939,
        'endLine' => 1942,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCurrentTimestampSQL' => 
      array (
        'name' => 'getCurrentTimestampSQL',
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
 * Returns the SQL specific for the platform to get the current timestamp
 */',
        'startLine' => 1947,
        'endLine' => 1950,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      '_getTransactionIsolationLevelSQL' => 
      array (
        'name' => '_getTransactionIsolationLevelSQL',
        'parameters' => 
        array (
          'level' => 
          array (
            'name' => 'level',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\TransactionIsolationLevel',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1955,
            'endLine' => 1955,
            'startColumn' => 57,
            'endColumn' => 88,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL for a given transaction isolation level Connection constant.
 */',
        'startLine' => 1955,
        'endLine' => 1963,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getListDatabasesSQL' => 
      array (
        'name' => 'getListDatabasesSQL',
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
        'docComment' => '/** @internal The method should be only used from within the {@see AbstractSchemaManager} class hierarchy. */',
        'startLine' => 1966,
        'endLine' => 1969,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getListSequencesSQL' => 
      array (
        'name' => 'getListSequencesSQL',
        'parameters' => 
        array (
          'database' => 
          array (
            'name' => 'database',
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
            'startLine' => 1972,
            'endLine' => 1972,
            'startColumn' => 41,
            'endColumn' => 56,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @internal The method should be only used from within the {@see AbstractSchemaManager} class hierarchy. */',
        'startLine' => 1972,
        'endLine' => 1975,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getListViewsSQL' => 
      array (
        'name' => 'getListViewsSQL',
        'parameters' => 
        array (
          'database' => 
          array (
            'name' => 'database',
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
            'startLine' => 1982,
            'endLine' => 1982,
            'startColumn' => 46,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to list all views of a database or user.
 *
 * @internal The method should be only used from within the {@see AbstractSchemaManager} class hierarchy.
 */',
        'startLine' => 1982,
        'endLine' => 1982,
        'startColumn' => 5,
        'endColumn' => 71,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateViewSQL' => 
      array (
        'name' => 'getCreateViewSQL',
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
            'startLine' => 1984,
            'endLine' => 1984,
            'startColumn' => 38,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 1984,
            'endLine' => 1984,
            'startColumn' => 52,
            'endColumn' => 62,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 1984,
        'endLine' => 1987,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropViewSQL' => 
      array (
        'name' => 'getDropViewSQL',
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
            'startLine' => 1989,
            'endLine' => 1989,
            'startColumn' => 36,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 1989,
        'endLine' => 1992,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getSequenceNextValSQL' => 
      array (
        'name' => 'getSequenceNextValSQL',
        'parameters' => 
        array (
          'sequence' => 
          array (
            'name' => 'sequence',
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
            'startLine' => 1994,
            'endLine' => 1994,
            'startColumn' => 43,
            'endColumn' => 58,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 1994,
        'endLine' => 1997,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getCreateDatabaseSQL' => 
      array (
        'name' => 'getCreateDatabaseSQL',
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
            'startLine' => 2004,
            'endLine' => 2004,
            'startColumn' => 42,
            'endColumn' => 53,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a new database.
 *
 * @param string $name The name of the database that should be created.
 */',
        'startLine' => 2004,
        'endLine' => 2007,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDropDatabaseSQL' => 
      array (
        'name' => 'getDropDatabaseSQL',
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
            'startLine' => 2014,
            'endLine' => 2014,
            'startColumn' => 40,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL snippet to drop an existing database.
 *
 * @param string $name The name of the database that should be dropped.
 */',
        'startLine' => 2014,
        'endLine' => 2017,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getSetTransactionIsolationSQL' => 
      array (
        'name' => 'getSetTransactionIsolationSQL',
        'parameters' => 
        array (
          'level' => 
          array (
            'name' => 'level',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\TransactionIsolationLevel',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2022,
            'endLine' => 2022,
            'startColumn' => 60,
            'endColumn' => 91,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to set the transaction isolation level.
 */',
        'startLine' => 2022,
        'endLine' => 2022,
        'startColumn' => 5,
        'endColumn' => 101,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateTimeTypeDeclarationSQL' => 
      array (
        'name' => 'getDateTimeTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2030,
            'endLine' => 2030,
            'startColumn' => 60,
            'endColumn' => 72,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL to be used to create datetime columns in
 * statements like CREATE TABLE.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 2030,
        'endLine' => 2030,
        'startColumn' => 5,
        'endColumn' => 82,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateTimeTzTypeDeclarationSQL' => 
      array (
        'name' => 'getDateTimeTzTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2037,
            'endLine' => 2037,
            'startColumn' => 53,
            'endColumn' => 65,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL to be used to create datetime with timezone offset columns.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 2037,
        'endLine' => 2040,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateTypeDeclarationSQL' => 
      array (
        'name' => 'getDateTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2048,
            'endLine' => 2048,
            'startColumn' => 56,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL to be used to create date columns in statements
 * like CREATE TABLE.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 2048,
        'endLine' => 2048,
        'startColumn' => 5,
        'endColumn' => 78,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getTimeTypeDeclarationSQL' => 
      array (
        'name' => 'getTimeTypeDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2056,
            'endLine' => 2056,
            'startColumn' => 56,
            'endColumn' => 68,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Obtains DBMS specific SQL to be used to create time columns in statements
 * like CREATE TABLE.
 *
 * @param array<string, mixed> $column
 */',
        'startLine' => 2056,
        'endLine' => 2056,
        'startColumn' => 5,
        'endColumn' => 78,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getFloatDeclarationSQL' => 
      array (
        'name' => 'getFloatDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2059,
            'endLine' => 2059,
            'startColumn' => 44,
            'endColumn' => 56,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @param array<string, mixed> $column */',
        'startLine' => 2059,
        'endLine' => 2062,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getSmallFloatDeclarationSQL' => 
      array (
        'name' => 'getSmallFloatDeclarationSQL',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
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
            'startLine' => 2065,
            'endLine' => 2065,
            'startColumn' => 49,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @param array<string, mixed> $column */',
        'startLine' => 2065,
        'endLine' => 2068,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDefaultTransactionIsolationLevel' => 
      array (
        'name' => 'getDefaultTransactionIsolationLevel',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\TransactionIsolationLevel',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the default transaction isolation level of the platform.
 *
 * @return TransactionIsolationLevel The default isolation level.
 */',
        'startLine' => 2075,
        'endLine' => 2078,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsSequences' => 
      array (
        'name' => 'supportsSequences',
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
 * Whether the platform supports sequences.
 */',
        'startLine' => 2085,
        'endLine' => 2088,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsIdentityColumns' => 
      array (
        'name' => 'supportsIdentityColumns',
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
 * Whether the platform supports identity columns.
 *
 * Identity columns are columns that receive an auto-generated value from the
 * database on insert of a row.
 */',
        'startLine' => 2096,
        'endLine' => 2099,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsPartialIndexes' => 
      array (
        'name' => 'supportsPartialIndexes',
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
 * Whether the platform supports partial indexes.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 2106,
        'endLine' => 2109,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsColumnLengthIndexes' => 
      array (
        'name' => 'supportsColumnLengthIndexes',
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
 * Whether the platform supports indexes with column length definitions.
 *
 * @deprecated
 */',
        'startLine' => 2116,
        'endLine' => 2126,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsSavepoints' => 
      array (
        'name' => 'supportsSavepoints',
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
 * Whether the platform supports savepoints.
 */',
        'startLine' => 2131,
        'endLine' => 2134,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsReleaseSavepoints' => 
      array (
        'name' => 'supportsReleaseSavepoints',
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
 * Whether the platform supports releasing savepoints.
 */',
        'startLine' => 2139,
        'endLine' => 2142,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsSchemas' => 
      array (
        'name' => 'supportsSchemas',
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
 * Whether the platform supports database schemas.
 */',
        'startLine' => 2147,
        'endLine' => 2150,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsInlineColumnComments' => 
      array (
        'name' => 'supportsInlineColumnComments',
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
 * Whether this platform support to add inline column comments as postfix.
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 2157,
        'endLine' => 2160,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsCommentOnStatement' => 
      array (
        'name' => 'supportsCommentOnStatement',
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
 * Whether this platform support the proprietary syntax "COMMENT ON asset".
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 2167,
        'endLine' => 2170,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'supportsColumnCollation' => 
      array (
        'name' => 'supportsColumnCollation',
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
 * Does this platform support column collation?
 *
 * @internal The method should be only used from within the {@see AbstractPlatform} class hierarchy.
 */',
        'startLine' => 2177,
        'endLine' => 2180,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateTimeFormatString' => 
      array (
        'name' => 'getDateTimeFormatString',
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
 * Gets the format string, as accepted by the date() function, that describes
 * the format of a stored datetime value of this platform.
 *
 * @return string The format string.
 */',
        'startLine' => 2188,
        'endLine' => 2191,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateTimeTzFormatString' => 
      array (
        'name' => 'getDateTimeTzFormatString',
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
 * Gets the format string, as accepted by the date() function, that describes
 * the format of a stored datetime with timezone value of this platform.
 *
 * @return string The format string.
 */',
        'startLine' => 2199,
        'endLine' => 2202,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDateFormatString' => 
      array (
        'name' => 'getDateFormatString',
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
 * Gets the format string, as accepted by the date() function, that describes
 * the format of a stored date value of this platform.
 *
 * @return string The format string.
 */',
        'startLine' => 2210,
        'endLine' => 2213,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getTimeFormatString' => 
      array (
        'name' => 'getTimeFormatString',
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
 * Gets the format string, as accepted by the date() function, that describes
 * the format of a stored time value of this platform.
 *
 * @return string The format string.
 */',
        'startLine' => 2221,
        'endLine' => 2224,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'modifyLimitQuery' => 
      array (
        'name' => 'modifyLimitQuery',
        'parameters' => 
        array (
          'query' => 
          array (
            'name' => 'query',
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
            'startLine' => 2229,
            'endLine' => 2229,
            'startColumn' => 44,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'limit' => 
          array (
            'name' => 'limit',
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
            'startLine' => 2229,
            'endLine' => 2229,
            'startColumn' => 59,
            'endColumn' => 69,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'offset' => 
          array (
            'name' => 'offset',
            'default' => 
            array (
              'code' => '0',
              'attributes' => 
              array (
                'startLine' => 2229,
                'endLine' => 2229,
                'startTokenPos' => 9913,
                'startFilePos' => 73056,
                'endTokenPos' => 9913,
                'endFilePos' => 73056,
              ),
            ),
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
            'startLine' => 2229,
            'endLine' => 2229,
            'startColumn' => 72,
            'endColumn' => 86,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds an driver-specific LIMIT clause to the query.
 */',
        'startLine' => 2229,
        'endLine' => 2239,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 33,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'doModifyLimitQuery' => 
      array (
        'name' => 'doModifyLimitQuery',
        'parameters' => 
        array (
          'query' => 
          array (
            'name' => 'query',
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
            'startLine' => 2244,
            'endLine' => 2244,
            'startColumn' => 43,
            'endColumn' => 55,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'limit' => 
          array (
            'name' => 'limit',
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
            'startLine' => 2244,
            'endLine' => 2244,
            'startColumn' => 58,
            'endColumn' => 68,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'offset' => 
          array (
            'name' => 'offset',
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
            'startLine' => 2244,
            'endLine' => 2244,
            'startColumn' => 71,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds an platform-specific LIMIT clause to the query.
 */',
        'startLine' => 2244,
        'endLine' => 2255,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getMaxIdentifierLength' => 
      array (
        'name' => 'getMaxIdentifierLength',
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
 * Maximum length of any given database identifier, like tables or column names.
 *
 * @return positive-int
 */',
        'startLine' => 2262,
        'endLine' => 2265,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getEmptyIdentityInsertSQL' => 
      array (
        'name' => 'getEmptyIdentityInsertSQL',
        'parameters' => 
        array (
          'quotedTableName' => 
          array (
            'name' => 'quotedTableName',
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
            'startLine' => 2270,
            'endLine' => 2270,
            'startColumn' => 47,
            'endColumn' => 69,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'quotedIdentifierColumnName' => 
          array (
            'name' => 'quotedIdentifierColumnName',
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
            'startLine' => 2270,
            'endLine' => 2270,
            'startColumn' => 72,
            'endColumn' => 105,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the insert SQL for an empty insert statement.
 */',
        'startLine' => 2270,
        'endLine' => 2273,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getTruncateTableSQL' => 
      array (
        'name' => 'getTruncateTableSQL',
        'parameters' => 
        array (
          'tableName' => 
          array (
            'name' => 'tableName',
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
            'startLine' => 2281,
            'endLine' => 2281,
            'startColumn' => 41,
            'endColumn' => 57,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'cascade' => 
          array (
            'name' => 'cascade',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 2281,
                'endLine' => 2281,
                'startTokenPos' => 10149,
                'startFilePos' => 74568,
                'endTokenPos' => 10149,
                'endFilePos' => 74572,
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
            'startLine' => 2281,
            'endLine' => 2281,
            'startColumn' => 60,
            'endColumn' => 80,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Generates a Truncate Table SQL statement for a given table.
 *
 * Cascade is not supported on many platforms but would optionally cascade the truncate by
 * following the foreign keys.
 */',
        'startLine' => 2281,
        'endLine' => 2286,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getDummySelectSQL' => 
      array (
        'name' => 'getDummySelectSQL',
        'parameters' => 
        array (
          'expression' => 
          array (
            'name' => 'expression',
            'default' => 
            array (
              'code' => '\'1\'',
              'attributes' => 
              array (
                'startLine' => 2291,
                'endLine' => 2291,
                'startTokenPos' => 10199,
                'startFilePos' => 74890,
                'endTokenPos' => 10199,
                'endFilePos' => 74892,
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
            'startLine' => 2291,
            'endLine' => 2291,
            'startColumn' => 39,
            'endColumn' => 62,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This is for test reasons, many vendors have special requirements for dummy statements.
 */',
        'startLine' => 2291,
        'endLine' => 2294,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createSavePoint' => 
      array (
        'name' => 'createSavePoint',
        'parameters' => 
        array (
          'savepoint' => 
          array (
            'name' => 'savepoint',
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
            'startLine' => 2299,
            'endLine' => 2299,
            'startColumn' => 37,
            'endColumn' => 53,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to create a new savepoint.
 */',
        'startLine' => 2299,
        'endLine' => 2302,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'releaseSavePoint' => 
      array (
        'name' => 'releaseSavePoint',
        'parameters' => 
        array (
          'savepoint' => 
          array (
            'name' => 'savepoint',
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
            'startLine' => 2307,
            'endLine' => 2307,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to release a savepoint.
 */',
        'startLine' => 2307,
        'endLine' => 2310,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'rollbackSavePoint' => 
      array (
        'name' => 'rollbackSavePoint',
        'parameters' => 
        array (
          'savepoint' => 
          array (
            'name' => 'savepoint',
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
            'startLine' => 2315,
            'endLine' => 2315,
            'startColumn' => 39,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL to rollback a savepoint.
 */',
        'startLine' => 2315,
        'endLine' => 2318,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getReservedKeywordsList' => 
      array (
        'name' => 'getReservedKeywordsList',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Platforms\\Keywords\\KeywordList',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the keyword list instance of this platform.
 *
 * @deprecated
 */',
        'startLine' => 2325,
        'endLine' => 2336,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 33,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createReservedKeywordsList' => 
      array (
        'name' => 'createReservedKeywordsList',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Platforms\\Keywords\\KeywordList',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates an instance of the reserved keyword list of this platform.
 *
 * @deprecated
 */',
        'startLine' => 2343,
        'endLine' => 2343,
        'startColumn' => 5,
        'endColumn' => 74,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'quoteStringLiteral' => 
      array (
        'name' => 'quoteStringLiteral',
        'parameters' => 
        array (
          'str' => 
          array (
            'name' => 'str',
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
            'startLine' => 2355,
            'endLine' => 2355,
            'startColumn' => 40,
            'endColumn' => 50,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Quotes a literal string.
 * This method is NOT meant to fix SQL injections!
 * It is only meant to escape this platform\'s string literal
 * quote character inside the given literal string.
 *
 * @param string $str The literal string to be quoted.
 *
 * @return string The quoted literal string.
 */',
        'startLine' => 2355,
        'endLine' => 2358,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'escapeStringForLike' => 
      array (
        'name' => 'escapeStringForLike',
        'parameters' => 
        array (
          'inputString' => 
          array (
            'name' => 'inputString',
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
            'startLine' => 2368,
            'endLine' => 2368,
            'startColumn' => 47,
            'endColumn' => 65,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'escapeChar' => 
          array (
            'name' => 'escapeChar',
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
            'startLine' => 2368,
            'endLine' => 2368,
            'startColumn' => 68,
            'endColumn' => 85,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Escapes metacharacters in a string intended to be used with a LIKE
 * operator.
 *
 * @param string $inputString a literal, unquoted string
 * @param string $escapeChar  should be reused by the caller in the LIKE
 *                            expression.
 */',
        'startLine' => 2368,
        'endLine' => 2379,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 33,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'columnToArray' => 
      array (
        'name' => 'columnToArray',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Column',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2385,
            'endLine' => 2385,
            'startColumn' => 36,
            'endColumn' => 49,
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
 * @return ColumnProperties An associative array with the name of the properties of the column being declared as
 *                          array keys.
 */',
        'startLine' => 2385,
        'endLine' => 2392,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createSQLParser' => 
      array (
        'name' => 'createSQLParser',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\SQL\\Parser',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @internal */',
        'startLine' => 2395,
        'endLine' => 2398,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getLikeWildcardCharacters' => 
      array (
        'name' => 'getLikeWildcardCharacters',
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
        'startLine' => 2400,
        'endLine' => 2403,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'columnsEqual' => 
      array (
        'name' => 'columnsEqual',
        'parameters' => 
        array (
          'column1' => 
          array (
            'name' => 'column1',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Column',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2408,
            'endLine' => 2408,
            'startColumn' => 34,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'column2' => 
          array (
            'name' => 'column2',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Schema\\Column',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2408,
            'endLine' => 2408,
            'startColumn' => 51,
            'endColumn' => 65,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Compares the definitions of the given columns in the context of this platform.
 */',
        'startLine' => 2408,
        'endLine' => 2430,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getUnionSelectPartSQL' => 
      array (
        'name' => 'getUnionSelectPartSQL',
        'parameters' => 
        array (
          'subQuery' => 
          array (
            'name' => 'subQuery',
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
            'startLine' => 2435,
            'endLine' => 2435,
            'startColumn' => 43,
            'endColumn' => 58,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the union select query part surrounded by parenthesis if possible for platform.
 */',
        'startLine' => 2435,
        'endLine' => 2438,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getUnionAllSQL' => 
      array (
        'name' => 'getUnionAllSQL',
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
 * Returns the `UNION ALL` keyword.
 */',
        'startLine' => 2443,
        'endLine' => 2446,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getUnionDistinctSQL' => 
      array (
        'name' => 'getUnionDistinctSQL',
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
 * Returns the compatible `UNION DISTINCT` keyword.
 */',
        'startLine' => 2451,
        'endLine' => 2454,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'getUnquotedIdentifierFolding' => 
      array (
        'name' => 'getUnquotedIdentifierFolding',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Schema\\Name\\UnquotedIdentifierFolding',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 2456,
        'endLine' => 2470,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createMetadataProvider' => 
      array (
        'name' => 'createMetadataProvider',
        'parameters' => 
        array (
          'connection' => 
          array (
            'name' => 'connection',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Connection',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2477,
            'endLine' => 2477,
            'startColumn' => 44,
            'endColumn' => 65,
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
            'name' => 'Doctrine\\DBAL\\Schema\\Metadata\\MetadataProvider',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a metadata provider that can be used access the metadata of the underlying database schema.
 *
 * @throws Exception
 */',
        'startLine' => 2477,
        'endLine' => 2480,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'aliasName' => NULL,
      ),
      'createSchemaManager' => 
      array (
        'name' => 'createSchemaManager',
        'parameters' => 
        array (
          'connection' => 
          array (
            'name' => 'connection',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Connection',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 2486,
            'endLine' => 2486,
            'startColumn' => 50,
            'endColumn' => 71,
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
            'name' => 'Doctrine\\DBAL\\Schema\\AbstractSchemaManager',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates the schema manager that can be used to inspect and change the underlying
 * database schema according to the dialect of the platform.
 */',
        'startLine' => 2486,
        'endLine' => 2486,
        'startColumn' => 5,
        'endColumn' => 96,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Platforms',
        'declaringClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'implementingClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
        'currentClassName' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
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