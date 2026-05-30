<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/Types/Type.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Doctrine\DBAL\Types\Type
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-bbe6dac5d6fcd76df546103685be716d8449abc90d4bd3da297f9c6cb481b6d0-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Doctrine\\DBAL\\Types\\Type',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../doctrine/dbal/src/Types/Type.php',
      ),
    ),
    'namespace' => 'Doctrine\\DBAL\\Types',
    'name' => 'Doctrine\\DBAL\\Types\\Type',
    'shortName' => 'Type',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * The base class for so-called Doctrine mapping types.
 *
 * A Type object is obtained by calling the static {@see getType()} method.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 22,
    'endLine' => 245,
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
      'BUILTIN_TYPES_MAP' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'name' => 'BUILTIN_TYPES_MAP',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\\Doctrine\\DBAL\\Types\\Types::ASCII_STRING => \\Doctrine\\DBAL\\Types\\AsciiStringType::class, \\Doctrine\\DBAL\\Types\\Types::BIGINT => \\Doctrine\\DBAL\\Types\\BigIntType::class, \\Doctrine\\DBAL\\Types\\Types::BINARY => \\Doctrine\\DBAL\\Types\\BinaryType::class, \\Doctrine\\DBAL\\Types\\Types::BLOB => \\Doctrine\\DBAL\\Types\\BlobType::class, \\Doctrine\\DBAL\\Types\\Types::BOOLEAN => \\Doctrine\\DBAL\\Types\\BooleanType::class, \\Doctrine\\DBAL\\Types\\Types::DATE_MUTABLE => \\Doctrine\\DBAL\\Types\\DateType::class, \\Doctrine\\DBAL\\Types\\Types::DATE_IMMUTABLE => \\Doctrine\\DBAL\\Types\\DateImmutableType::class, \\Doctrine\\DBAL\\Types\\Types::DATEINTERVAL => \\Doctrine\\DBAL\\Types\\DateIntervalType::class, \\Doctrine\\DBAL\\Types\\Types::DATETIME_MUTABLE => \\Doctrine\\DBAL\\Types\\DateTimeType::class, \\Doctrine\\DBAL\\Types\\Types::DATETIME_IMMUTABLE => \\Doctrine\\DBAL\\Types\\DateTimeImmutableType::class, \\Doctrine\\DBAL\\Types\\Types::DATETIMETZ_MUTABLE => \\Doctrine\\DBAL\\Types\\DateTimeTzType::class, \\Doctrine\\DBAL\\Types\\Types::DATETIMETZ_IMMUTABLE => \\Doctrine\\DBAL\\Types\\DateTimeTzImmutableType::class, \\Doctrine\\DBAL\\Types\\Types::DECIMAL => \\Doctrine\\DBAL\\Types\\DecimalType::class, \\Doctrine\\DBAL\\Types\\Types::NUMBER => \\Doctrine\\DBAL\\Types\\NumberType::class, \\Doctrine\\DBAL\\Types\\Types::ENUM => \\Doctrine\\DBAL\\Types\\EnumType::class, \\Doctrine\\DBAL\\Types\\Types::FLOAT => \\Doctrine\\DBAL\\Types\\FloatType::class, \\Doctrine\\DBAL\\Types\\Types::GUID => \\Doctrine\\DBAL\\Types\\GuidType::class, \\Doctrine\\DBAL\\Types\\Types::INTEGER => \\Doctrine\\DBAL\\Types\\IntegerType::class, \\Doctrine\\DBAL\\Types\\Types::JSON => \\Doctrine\\DBAL\\Types\\JsonType::class, \\Doctrine\\DBAL\\Types\\Types::JSON_OBJECT => \\Doctrine\\DBAL\\Types\\JsonObjectType::class, \\Doctrine\\DBAL\\Types\\Types::JSONB => \\Doctrine\\DBAL\\Types\\JsonbType::class, \\Doctrine\\DBAL\\Types\\Types::JSONB_OBJECT => \\Doctrine\\DBAL\\Types\\JsonbObjectType::class, \\Doctrine\\DBAL\\Types\\Types::SIMPLE_ARRAY => \\Doctrine\\DBAL\\Types\\SimpleArrayType::class, \\Doctrine\\DBAL\\Types\\Types::SMALLFLOAT => \\Doctrine\\DBAL\\Types\\SmallFloatType::class, \\Doctrine\\DBAL\\Types\\Types::SMALLINT => \\Doctrine\\DBAL\\Types\\SmallIntType::class, \\Doctrine\\DBAL\\Types\\Types::STRING => \\Doctrine\\DBAL\\Types\\StringType::class, \\Doctrine\\DBAL\\Types\\Types::TEXT => \\Doctrine\\DBAL\\Types\\TextType::class, \\Doctrine\\DBAL\\Types\\Types::TIME_MUTABLE => \\Doctrine\\DBAL\\Types\\TimeType::class, \\Doctrine\\DBAL\\Types\\Types::TIME_IMMUTABLE => \\Doctrine\\DBAL\\Types\\TimeImmutableType::class]',
          'attributes' => 
          array (
            'startLine' => 27,
            'endLine' => 57,
            'startTokenPos' => 79,
            'startFilePos' => 626,
            'endTokenPos' => 400,
            'endFilePos' => 2376,
          ),
        ),
        'docComment' => '/**
 * The map of supported doctrine mapping types.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 27,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
      'typeRegistry' => 
      array (
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'name' => 'typeRegistry',
        'modifiers' => 20,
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
                  'name' => 'Doctrine\\DBAL\\Types\\TypeRegistry',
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
            'startLine' => 59,
            'endLine' => 59,
            'startTokenPos' => 414,
            'startFilePos' => 2429,
            'endTokenPos' => 414,
            'endFilePos' => 2432,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 54,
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
      'convertToDatabaseValue' => 
      array (
        'name' => 'convertToDatabaseValue',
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
            'startLine' => 72,
            'endLine' => 72,
            'startColumn' => 44,
            'endColumn' => 55,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 72,
            'endLine' => 72,
            'startColumn' => 58,
            'endColumn' => 83,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Converts a value from its PHP representation to its database representation
 * of this type.
 *
 * @param mixed            $value    The value to convert.
 * @param AbstractPlatform $platform The currently used database platform.
 *
 * @return mixed The database representation of the value.
 *
 * @throws ConversionException
 */',
        'startLine' => 72,
        'endLine' => 75,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'convertToPHPValue' => 
      array (
        'name' => 'convertToPHPValue',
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
            'startLine' => 88,
            'endLine' => 88,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 88,
            'endLine' => 88,
            'startColumn' => 53,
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
            'name' => 'mixed',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Converts a value from its database representation to its PHP representation
 * of this type.
 *
 * @param mixed            $value    The value to convert.
 * @param AbstractPlatform $platform The currently used database platform.
 *
 * @return mixed The PHP representation of the value.
 *
 * @throws ConversionException
 */',
        'startLine' => 88,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getSQLDeclaration' => 
      array (
        'name' => 'getSQLDeclaration',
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
            'startLine' => 99,
            'endLine' => 99,
            'startColumn' => 48,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 99,
            'endLine' => 99,
            'startColumn' => 63,
            'endColumn' => 88,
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
 * Gets the SQL declaration snippet for a column of this type.
 *
 * @param array<string, mixed> $column   The column definition
 * @param AbstractPlatform     $platform The currently used database platform.
 */',
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 98,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getTypeRegistry' => 
      array (
        'name' => 'getTypeRegistry',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Types\\TypeRegistry',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @throws TypesException */',
        'startLine' => 102,
        'endLine' => 105,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 49,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'createTypeRegistry' => 
      array (
        'name' => 'createTypeRegistry',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\Types\\TypeRegistry',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @throws TypesException */',
        'startLine' => 108,
        'endLine' => 116,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 20,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getType' => 
      array (
        'name' => 'getType',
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
            'startLine' => 125,
            'endLine' => 125,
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
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Factory method to create type instances.
 *
 * @param string $name The name of the type.
 *
 * @throws TypesException
 */',
        'startLine' => 125,
        'endLine' => 128,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'lookupName' => 
      array (
        'name' => 'lookupName',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'self',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 135,
            'endLine' => 135,
            'startColumn' => 39,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Finds a name for the given type.
 *
 * @throws TypesException
 */',
        'startLine' => 135,
        'endLine' => 138,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'addType' => 
      array (
        'name' => 'addType',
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
            'startLine' => 148,
            'endLine' => 148,
            'startColumn' => 36,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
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
                      'name' => 'Doctrine\\DBAL\\Types\\Type',
                      'isIdentifier' => false,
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
            'startColumn' => 50,
            'endColumn' => 66,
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
 * Adds a custom type to the type map.
 *
 * @param string                  $name The name of the type.
 * @param class-string<Type>|Type $type The custom type or the class name of the custom type.
 *
 * @throws Exception
 */',
        'startLine' => 148,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'hasType' => 
      array (
        'name' => 'hasType',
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
            'startLine' => 170,
            'endLine' => 170,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Checks if exists support for a type.
 *
 * @param string $name The name of the type.
 *
 * @return bool TRUE if type is supported; FALSE otherwise.
 *
 * @throws TypesException
 */',
        'startLine' => 170,
        'endLine' => 173,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'overrideType' => 
      array (
        'name' => 'overrideType',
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
            'startLine' => 182,
            'endLine' => 182,
            'startColumn' => 41,
            'endColumn' => 52,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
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
                      'name' => 'Doctrine\\DBAL\\Types\\Type',
                      'isIdentifier' => false,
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
            'startLine' => 182,
            'endLine' => 182,
            'startColumn' => 55,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Overrides an already defined type to use a different implementation.
 *
 * @param class-string<Type>|Type $type The custom type or the class name of the custom type.
 *
 * @throws Exception
 */',
        'startLine' => 182,
        'endLine' => 193,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getBindingType' => 
      array (
        'name' => 'getBindingType',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Doctrine\\DBAL\\ParameterType',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Gets the (preferred) binding type for values of this type that
 * can be used when binding parameters to prepared statements.
 */',
        'startLine' => 199,
        'endLine' => 202,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getTypesMap' => 
      array (
        'name' => 'getTypesMap',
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
 * Gets the types array map which holds all registered types and the corresponding
 * type class
 *
 * @return array<string, string>
 *
 * @throws TypesException
 */',
        'startLine' => 212,
        'endLine' => 218,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'convertToDatabaseValueSQL' => 
      array (
        'name' => 'convertToDatabaseValueSQL',
        'parameters' => 
        array (
          'sqlExpr' => 
          array (
            'name' => 'sqlExpr',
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
            'startLine' => 223,
            'endLine' => 223,
            'startColumn' => 47,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 223,
            'endLine' => 223,
            'startColumn' => 64,
            'endColumn' => 89,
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
 * Modifies the SQL expression (identifier, parameter) to convert to a database value.
 */',
        'startLine' => 223,
        'endLine' => 226,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'convertToPHPValueSQL' => 
      array (
        'name' => 'convertToPHPValueSQL',
        'parameters' => 
        array (
          'sqlExpr' => 
          array (
            'name' => 'sqlExpr',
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
            'startLine' => 231,
            'endLine' => 231,
            'startColumn' => 42,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 231,
            'endLine' => 231,
            'startColumn' => 59,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Modifies the SQL expression (identifier, parameter) to convert to a PHP value.
 */',
        'startLine' => 231,
        'endLine' => 234,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'aliasName' => NULL,
      ),
      'getMappedDatabaseTypes' => 
      array (
        'name' => 'getMappedDatabaseTypes',
        'parameters' => 
        array (
          'platform' => 
          array (
            'name' => 'platform',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Doctrine\\DBAL\\Platforms\\AbstractPlatform',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 241,
            'endLine' => 241,
            'startColumn' => 44,
            'endColumn' => 69,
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
 * Gets an array of database types that map to this Doctrine type.
 *
 * @return array<int, string>
 */',
        'startLine' => 241,
        'endLine' => 244,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Doctrine\\DBAL\\Types',
        'declaringClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'implementingClassName' => 'Doctrine\\DBAL\\Types\\Type',
        'currentClassName' => 'Doctrine\\DBAL\\Types\\Type',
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