<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Response.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\Response
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-1a7c8e78fb22c6d204b1c1f8c8a9fcee8d0042e003ad26355691f2de93339aba-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\Response',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Response.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\Response',
    'shortName' => 'Response',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Describes a single response from an API Operation, including design-time,
 * static links to operations based on the response.
 *
 * @see [OAI Response Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#response-object)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 19,
    'endLine' => 130,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'OpenApi\\Annotations\\AbstractAnnotation',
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
      'ref' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'ref',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 28,
            'startTokenPos' => 41,
            'startFilePos' => 657,
            'endTokenPos' => 43,
            'endFilePos' => 676,
          ),
        ),
        'docComment' => '/**
 * The relative or absolute path to a response.
 *
 * @see [Using refs](https://swagger.io/docs/specification/using-ref/)
 *
 * @var string|class-string|object
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'response' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'response',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 37,
            'endLine' => 37,
            'startTokenPos' => 54,
            'startFilePos' => 856,
            'endTokenPos' => 56,
            'endFilePos' => 875,
          ),
        ),
        'docComment' => '/**
 * The key into Operations->responses array.
 *
 * A HTTP status code or <code>default</code>.
 *
 * @var string|int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 37,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'description',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 46,
            'endLine' => 46,
            'startTokenPos' => 67,
            'startFilePos' => 1065,
            'endTokenPos' => 69,
            'endFilePos' => 1084,
          ),
        ),
        'docComment' => '/**
 * A short description of the response.
 *
 * CommonMark syntax may be used for rich text representation.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'headers' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'headers',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 59,
            'endLine' => 59,
            'startTokenPos' => 80,
            'startFilePos' => 1434,
            'endTokenPos' => 82,
            'endFilePos' => 1453,
          ),
        ),
        'docComment' => '/**
 * Maps a header name to its definition.
 *
 * RFC7230 states header names are case insensitive.
 *
 * If a response header is defined with the name "Content-Type", it shall be ignored.
 *
 * @see [RFC7230](https://tools.ietf.org/html/rfc7230#page-22)
 *
 * @var Header[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'content' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'content',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 71,
            'endLine' => 71,
            'startTokenPos' => 93,
            'startFilePos' => 1927,
            'endTokenPos' => 95,
            'endFilePos' => 1946,
          ),
        ),
        'docComment' => '/**
 * A map containing descriptions of potential response payloads.
 *
 * The key is a media type or media type range and the value describes it.
 *
 * For responses that match multiple keys, only the most specific key is applicable;
 * e.g. <code>text/plain</code> overrides <code>text/*</code>.
 *
 * @var MediaType|JsonContent|XmlContent|Attachable|array<MediaType|JsonContent|XmlContent|Attachable>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 71,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'links' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => 'links',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 81,
            'endLine' => 81,
            'startTokenPos' => 106,
            'startFilePos' => 2224,
            'endTokenPos' => 108,
            'endFilePos' => 2243,
          ),
        ),
        'docComment' => '/**
 * A map of operations links that can be followed from the response.
 *
 * The key of the map is a short name for the link, following the naming constraints of the names for Component
 * Objects.
 *
 * @var Link[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 81,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_types' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => '_types',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'description\' => \'string\']',
          'attributes' => 
          array (
            'startLine' => 86,
            'endLine' => 88,
            'startTokenPos' => 121,
            'startFilePos' => 2310,
            'endTokenPos' => 130,
            'endFilePos' => 2351,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 86,
        'endLine' => 88,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_nested' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\MediaType::class => [\'content\', \'mediaType\'], \\OpenApi\\Annotations\\Header::class => [\'headers\', \'header\'], \\OpenApi\\Annotations\\Link::class => [\'links\', \'link\'], \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 93,
            'endLine' => 98,
            'startTokenPos' => 143,
            'startFilePos' => 2419,
            'endTokenPos' => 198,
            'endFilePos' => 2615,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 93,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_parents' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'name' => '_parents',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Components::class, \\OpenApi\\Annotations\\Operation::class, \\OpenApi\\Annotations\\Get::class, \\OpenApi\\Annotations\\Post::class, \\OpenApi\\Annotations\\Put::class, \\OpenApi\\Annotations\\Patch::class, \\OpenApi\\Annotations\\Delete::class, \\OpenApi\\Annotations\\Head::class, \\OpenApi\\Annotations\\Options::class, \\OpenApi\\Annotations\\Trace::class]',
          'attributes' => 
          array (
            'startLine' => 103,
            'endLine' => 114,
            'startTokenPos' => 211,
            'startFilePos' => 2684,
            'endTokenPos' => 263,
            'endFilePos' => 2916,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 103,
        'endLine' => 114,
        'startColumn' => 5,
        'endColumn' => 6,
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
      'validate' => 
      array (
        'name' => 'validate',
        'parameters' => 
        array (
          'stack' => 
          array (
            'name' => 'stack',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 119,
                'endLine' => 119,
                'startTokenPos' => 280,
                'startFilePos' => 2999,
                'endTokenPos' => 281,
                'endFilePos' => 3000,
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
            'startLine' => 119,
            'endLine' => 119,
            'startColumn' => 30,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'skip' => 
          array (
            'name' => 'skip',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 119,
                'endLine' => 119,
                'startTokenPos' => 290,
                'startFilePos' => 3017,
                'endTokenPos' => 291,
                'endFilePos' => 3018,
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
            'startLine' => 119,
            'endLine' => 119,
            'startColumn' => 49,
            'endColumn' => 64,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'ref' => 
          array (
            'name' => 'ref',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 119,
                'endLine' => 119,
                'startTokenPos' => 300,
                'startFilePos' => 3035,
                'endTokenPos' => 300,
                'endFilePos' => 3036,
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
            'startLine' => 119,
            'endLine' => 119,
            'startColumn' => 67,
            'endColumn' => 82,
            'parameterIndex' => 2,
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
                'startLine' => 119,
                'endLine' => 119,
                'startTokenPos' => 307,
                'startFilePos' => 3050,
                'endTokenPos' => 307,
                'endFilePos' => 3053,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 119,
            'endLine' => 119,
            'startColumn' => 85,
            'endColumn' => 99,
            'parameterIndex' => 3,
            'isOptional' => true,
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
 * @inheritdoc
 */',
        'startLine' => 119,
        'endLine' => 129,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Response',
        'implementingClassName' => 'OpenApi\\Annotations\\Response',
        'currentClassName' => 'OpenApi\\Annotations\\Response',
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