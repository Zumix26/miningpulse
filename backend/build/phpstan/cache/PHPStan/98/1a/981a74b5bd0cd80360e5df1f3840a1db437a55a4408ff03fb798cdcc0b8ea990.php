<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/MediaType.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\MediaType
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-f0e81cc42577b63c47b0445f497de3e4eca427a693e77007b0a829cfcfaa96a7-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\MediaType',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/MediaType.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\MediaType',
    'shortName' => 'MediaType',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Each Media Type object provides schema and examples for the media type identified by its key.
 *
 * @see [OAI Media Type Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#media-type-object)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 18,
    'endLine' => 84,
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
      'mediaType' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => 'mediaType',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 25,
            'endLine' => 25,
            'startTokenPos' => 41,
            'startFilePos' => 527,
            'endTokenPos' => 43,
            'endFilePos' => 546,
          ),
        ),
        'docComment' => '/**
 * The key into Operation->content array.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 25,
        'endLine' => 25,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'schema' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => 'schema',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 32,
            'endLine' => 32,
            'startTokenPos' => 54,
            'startFilePos' => 676,
            'endTokenPos' => 56,
            'endFilePos' => 695,
          ),
        ),
        'docComment' => '/**
 * The schema defining the type used for the request body.
 *
 * @var Schema
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'example' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => 'example',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 43,
            'endLine' => 43,
            'startTokenPos' => 67,
            'startFilePos' => 1094,
            'endTokenPos' => 69,
            'endFilePos' => 1113,
          ),
        ),
        'docComment' => '/**
 * Example of the media type.
 *
 * The example object should be in the correct format as specified by the media type.
 * The example object is mutually exclusive of the examples object.
 *
 * Furthermore, if referencing a schema which contains an example,
 * the example value shall override the example provided by the schema.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'examples' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => 'examples',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 54,
            'endLine' => 54,
            'startTokenPos' => 80,
            'startFilePos' => 1551,
            'endTokenPos' => 82,
            'endFilePos' => 1570,
          ),
        ),
        'docComment' => '/**
 * Examples of the media type.
 *
 * Each example should contain a value in the correct format as specified in the parameter encoding.
 * The examples object is mutually exclusive of the example object.
 * Furthermore, if referencing a schema which contains an example, the examples value shall override the example provided by the schema.
 *
 * @var array<Examples>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 54,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'encoding' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => 'encoding',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 66,
            'endLine' => 66,
            'startTokenPos' => 93,
            'startFilePos' => 1959,
            'endTokenPos' => 95,
            'endFilePos' => 1978,
          ),
        ),
        'docComment' => '/**
 * A map between a property name and its encoding information.
 *
 * The key, being the property name, must exist in the schema as a property.
 *
 * The encoding object shall only apply to requestBody objects when the media type is multipart or
 * application/x-www-form-urlencoded.
 *
 * @var array<string,mixed>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 66,
        'endLine' => 66,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_nested' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Schema::class => \'schema\', \\OpenApi\\Annotations\\Examples::class => [\'examples\', \'example\'], \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 71,
            'endLine' => 75,
            'startTokenPos' => 108,
            'startFilePos' => 2046,
            'endTokenPos' => 144,
            'endFilePos' => 2185,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 71,
        'endLine' => 75,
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
        'declaringClassName' => 'OpenApi\\Annotations\\MediaType',
        'implementingClassName' => 'OpenApi\\Annotations\\MediaType',
        'name' => '_parents',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Response::class, \\OpenApi\\Annotations\\RequestBody::class]',
          'attributes' => 
          array (
            'startLine' => 80,
            'endLine' => 83,
            'startTokenPos' => 157,
            'startFilePos' => 2254,
            'endTokenPos' => 169,
            'endFilePos' => 2313,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 80,
        'endLine' => 83,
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