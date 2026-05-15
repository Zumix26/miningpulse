<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/RequestBody.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\RequestBody
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6ad1bb00d88bcbfbec4e7a11e92e6263a602b2d9efd84989f7499f5b98687887-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\RequestBody',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/RequestBody.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\RequestBody',
    'shortName' => 'RequestBody',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Describes a single request body.
 *
 * @see [OAI Request Body Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#requestBodyObject)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 111,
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
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => 'ref',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 29,
            'endLine' => 29,
            'startTokenPos' => 51,
            'startFilePos' => 647,
            'endTokenPos' => 53,
            'endFilePos' => 666,
          ),
        ),
        'docComment' => '/**
 * The relative or absolute path to a request body.
 *
 * @see [Using refs](https://swagger.io/docs/specification/using-ref/)
 *
 * @var string|class-string|object
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 29,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'request' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => 'request',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 36,
            'startTokenPos' => 64,
            'startFilePos' => 787,
            'endTokenPos' => 66,
            'endFilePos' => 806,
          ),
        ),
        'docComment' => '/**
 * The key into Components->requestBodies array.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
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
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => 'description',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 77,
            'startFilePos' => 1047,
            'endTokenPos' => 79,
            'endFilePos' => 1066,
          ),
        ),
        'docComment' => '/**
 * A brief description of the parameter.
 *
 * This could contain examples of use.
 *
 * CommonMark syntax may be used for rich text representation.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'required' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => 'required',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 57,
            'endLine' => 57,
            'startTokenPos' => 90,
            'startFilePos' => 1372,
            'endTokenPos' => 92,
            'endFilePos' => 1391,
          ),
        ),
        'docComment' => '/**
 * Determines whether this parameter is mandatory.
 *
 * If the parameter location is "path", this property is required and its value must be true.
 * Otherwise, the property may be included and its default value is false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 57,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'content' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => 'content',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 67,
            'endLine' => 67,
            'startTokenPos' => 103,
            'startFilePos' => 1784,
            'endTokenPos' => 105,
            'endFilePos' => 1803,
          ),
        ),
        'docComment' => '/**
 * The content of the request body.
 *
 * The key is a media type or media type range and the value describes it. For requests that match multiple keys,
 * only the most specific key is applicable. e.g. text/plain overrides text/*.
 *
 * @var array<MediaType|JsonContent|XmlContent>|MediaType|JsonContent|XmlContent|Attachable
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 67,
        'endLine' => 67,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_types' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => '_types',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'description\' => \'string\', \'required\' => \'boolean\', \'request\' => \'string\']',
          'attributes' => 
          array (
            'startLine' => 72,
            'endLine' => 76,
            'startTokenPos' => 118,
            'startFilePos' => 1870,
            'endTokenPos' => 141,
            'endFilePos' => 1975,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 72,
        'endLine' => 76,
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
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => '_parents',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Components::class, \\OpenApi\\Annotations\\Delete::class, \\OpenApi\\Annotations\\Get::class, \\OpenApi\\Annotations\\Head::class, \\OpenApi\\Annotations\\Operation::class, \\OpenApi\\Annotations\\Options::class, \\OpenApi\\Annotations\\Patch::class, \\OpenApi\\Annotations\\Post::class, \\OpenApi\\Annotations\\Trace::class, \\OpenApi\\Annotations\\Put::class]',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 89,
            'startTokenPos' => 152,
            'startFilePos' => 2009,
            'endTokenPos' => 204,
            'endFilePos' => 2241,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 89,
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
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\MediaType::class => [\'content\', \'mediaType\'], \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 94,
            'endLine' => 97,
            'startTokenPos' => 217,
            'startFilePos' => 2309,
            'endTokenPos' => 244,
            'endFilePos' => 2415,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 94,
        'endLine' => 97,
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
        'startLine' => 102,
        'endLine' => 110,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\RequestBody',
        'implementingClassName' => 'OpenApi\\Annotations\\RequestBody',
        'currentClassName' => 'OpenApi\\Annotations\\RequestBody',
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