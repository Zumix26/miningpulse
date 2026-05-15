<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Operation.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\Operation
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-c0d7d5dbaeaf1a0e9e9ff53f2511aee67939d540f5f09e0b0c8fd0dbf1d2ea7f-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\Operation',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Operation.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\Operation',
    'shortName' => 'Operation',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * Base class for `@OA\\Get`,  `@OA\\Post`,  `@OA\\Put`,  etc.
 *
 * Describes a single API operation on a path.
 *
 * @see [OAI Operation Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#operation-object)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 21,
    'endLine' => 249,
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
      'path' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'path',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 28,
            'startTokenPos' => 52,
            'startFilePos' => 588,
            'endTokenPos' => 54,
            'endFilePos' => 607,
          ),
        ),
        'docComment' => '/**
 * Key in the OpenApi "Paths Object" for this operation.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'tags' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'tags',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 37,
            'endLine' => 37,
            'startTokenPos' => 65,
            'startFilePos' => 830,
            'endTokenPos' => 67,
            'endFilePos' => 849,
          ),
        ),
        'docComment' => '/**
 * A list of tags for API documentation control.
 *
 * Tags can be used for logical grouping of operations by resources or any other qualifier.
 *
 * @var string[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 37,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'method' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'method',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 46,
            'endLine' => 46,
            'startTokenPos' => 78,
            'startFilePos' => 1082,
            'endTokenPos' => 80,
            'endFilePos' => 1101,
          ),
        ),
        'docComment' => '/**
 * Key in the OpenApi "Path Item Object" for this operation.
 *
 * Allowed values: \'get\', \'post\', put\', \'patch\', \'delete\', \'options\', \'head\' and \'trace\'.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'summary' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'summary',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 53,
            'endLine' => 53,
            'startTokenPos' => 91,
            'startFilePos' => 1220,
            'endTokenPos' => 93,
            'endFilePos' => 1239,
          ),
        ),
        'docComment' => '/**
 * A short summary of what the operation does.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'description',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 62,
            'endLine' => 62,
            'startTokenPos' => 104,
            'startFilePos' => 1441,
            'endTokenPos' => 106,
            'endFilePos' => 1460,
          ),
        ),
        'docComment' => '/**
 * A verbose explanation of the operation behavior.
 *
 * CommonMark syntax MAY be used for rich text representation.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 62,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'externalDocs' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'externalDocs',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 69,
            'endLine' => 69,
            'startTokenPos' => 117,
            'startFilePos' => 1609,
            'endTokenPos' => 119,
            'endFilePos' => 1628,
          ),
        ),
        'docComment' => '/**
 * Additional external documentation for this operation.
 *
 * @var ExternalDocumentation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 69,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 48,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'operationId' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'operationId',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 80,
            'endLine' => 80,
            'startTokenPos' => 130,
            'startFilePos' => 2003,
            'endTokenPos' => 132,
            'endFilePos' => 2022,
          ),
        ),
        'docComment' => '/**
 * Unique string used to identify the operation.
 *
 * The id must be unique among all operations described in the API.
 * Tools and libraries may use the operationId to uniquely identify an operation, therefore, it is recommended to
 * follow common programming naming conventions.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 80,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'parameters' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'parameters',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 95,
            'endLine' => 95,
            'startTokenPos' => 143,
            'startFilePos' => 2579,
            'endTokenPos' => 145,
            'endFilePos' => 2598,
          ),
        ),
        'docComment' => '/**
 * A list of parameters that are applicable for this operation.
 *
 * If a parameter is already defined at the Path Item, the new definition will override it but can never remove it.
 * The list must not include duplicated parameters.
 *
 * A unique parameter is defined by a combination of a name and location.
 *
 * The list can use the Reference Object to link to parameters that are defined at the OpenAPI Object\'s
 * components/parameters.
 *
 * @var Parameter[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 95,
        'endLine' => 95,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'requestBody' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'requestBody',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 106,
            'endLine' => 106,
            'startTokenPos' => 156,
            'startFilePos' => 2990,
            'endTokenPos' => 158,
            'endFilePos' => 3009,
          ),
        ),
        'docComment' => '/**
 * The request body applicable for this operation.
 *
 * The requestBody is only supported in HTTP methods where the HTTP 1.1 specification RFC7231 has explicitly
 * defined semantics for request bodies. In other cases where the HTTP spec is vague, requestBody shall be ignored
 * by consumers.
 *
 * @var RequestBody
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 106,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'responses' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'responses',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 113,
            'endLine' => 113,
            'startTokenPos' => 169,
            'startFilePos' => 3173,
            'endTokenPos' => 171,
            'endFilePos' => 3192,
          ),
        ),
        'docComment' => '/**
 * The list of possible responses as they are returned from executing this operation.
 *
 * @var Response[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'callbacks' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'callbacks',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 126,
            'endLine' => 126,
            'startTokenPos' => 182,
            'startFilePos' => 3725,
            'endTokenPos' => 184,
            'endFilePos' => 3744,
          ),
        ),
        'docComment' => '/**
 * A map of possible out-of band callbacks related to the parent operation.
 *
 * The key is a unique identifier for the Callback Object.
 *
 * Each value in the map is a Callback Object that describes a request that may be initiated by the API provider
 * and the expected responses. The key value used to identify the callback object is an expression, evaluated at
 * runtime, that identifies a URL to use for the callback operation.
 *
 * @var array
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 126,
        'endLine' => 126,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'deprecated' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'deprecated',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 137,
            'endLine' => 137,
            'startTokenPos' => 195,
            'startFilePos' => 3977,
            'endTokenPos' => 197,
            'endFilePos' => 3996,
          ),
        ),
        'docComment' => '/**
 * Declares this operation to be deprecated.
 *
 * Consumers should refrain from usage of the declared operation.
 *
 * Default value is false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 137,
        'endLine' => 137,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'security' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'security',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 151,
            'endLine' => 151,
            'startTokenPos' => 208,
            'startFilePos' => 4503,
            'endTokenPos' => 210,
            'endFilePos' => 4522,
          ),
        ),
        'docComment' => '/**
 * A declaration of which security mechanisms can be used for this operation.
 *
 * The list of values includes alternative security requirement objects that can be used.
 *
 * Only one of the security requirement objects need to be satisfied to authorize a request.
 *
 * This definition overrides any declared top-level security.
 * To remove a top-level security declaration, an empty array can be used.
 *
 * @var array
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 151,
        'endLine' => 151,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'servers' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => 'servers',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 161,
            'endLine' => 161,
            'startTokenPos' => 221,
            'startFilePos' => 4796,
            'endTokenPos' => 223,
            'endFilePos' => 4815,
          ),
        ),
        'docComment' => '/**
 * An alternative server array to service this operation.
 *
 * If an alternative server object is specified at the Path Item Object or Root level, it will be overridden by
 * this value.
 *
 * @var Server[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 161,
        'endLine' => 161,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_required' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => '_required',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'responses\']',
          'attributes' => 
          array (
            'startLine' => 166,
            'endLine' => 166,
            'startTokenPos' => 236,
            'startFilePos' => 4885,
            'endTokenPos' => 238,
            'endFilePos' => 4897,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 166,
        'endLine' => 166,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_types' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => '_types',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'path\' => \'string\', \'method\' => \'string\', \'tags\' => \'[string]\', \'summary\' => \'string\', \'description\' => \'string\', \'deprecated\' => \'boolean\']',
          'attributes' => 
          array (
            'startLine' => 171,
            'endLine' => 178,
            'startTokenPos' => 251,
            'startFilePos' => 4964,
            'endTokenPos' => 295,
            'endFilePos' => 5159,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 171,
        'endLine' => 178,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Parameter::class => [\'parameters\'], \\OpenApi\\Annotations\\PathParameter::class => [\'parameters\'], \\OpenApi\\Annotations\\Response::class => [\'responses\', \'response\'], \\OpenApi\\Annotations\\ExternalDocumentation::class => \'externalDocs\', \\OpenApi\\Annotations\\Server::class => [\'servers\'], \\OpenApi\\Annotations\\RequestBody::class => \'requestBody\', \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 183,
            'endLine' => 191,
            'startTokenPos' => 308,
            'startFilePos' => 5227,
            'endTokenPos' => 386,
            'endFilePos' => 5564,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 183,
        'endLine' => 191,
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
      'jsonSerialize' => 
      array (
        'name' => 'jsonSerialize',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'startLine' => 196,
        'endLine' => 212,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'currentClassName' => 'OpenApi\\Annotations\\Operation',
        'aliasName' => NULL,
      ),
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
                'startLine' => 217,
                'endLine' => 217,
                'startTokenPos' => 513,
                'startFilePos' => 6139,
                'endTokenPos' => 514,
                'endFilePos' => 6140,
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
            'startLine' => 217,
            'endLine' => 217,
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
                'startLine' => 217,
                'endLine' => 217,
                'startTokenPos' => 523,
                'startFilePos' => 6157,
                'endTokenPos' => 524,
                'endFilePos' => 6158,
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
            'startLine' => 217,
            'endLine' => 217,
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
                'startLine' => 217,
                'endLine' => 217,
                'startTokenPos' => 533,
                'startFilePos' => 6175,
                'endTokenPos' => 533,
                'endFilePos' => 6176,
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
            'startLine' => 217,
            'endLine' => 217,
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
                'startLine' => 217,
                'endLine' => 217,
                'startTokenPos' => 540,
                'startFilePos' => 6190,
                'endTokenPos' => 540,
                'endFilePos' => 6193,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 217,
            'endLine' => 217,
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
        'startLine' => 217,
        'endLine' => 248,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Operation',
        'implementingClassName' => 'OpenApi\\Annotations\\Operation',
        'currentClassName' => 'OpenApi\\Annotations\\Operation',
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