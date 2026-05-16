<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Schema.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\Schema
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-513a8f816d764121678e8329974681f5be06bcf1b6dcb04a69fe9dcebc5b11bc-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\Schema',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Schema.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\Schema',
    'shortName' => 'Schema',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * The definition of input and output data types.
 *
 * These types can be objects, but also primitives and arrays.
 *
 * This object is based on the [JSON Schema Specification](http://json-schema.org) and uses a predefined subset of it.
 * On top of this subset, there are extensions provided by this specification to allow for more complete documentation.
 *
 * @see [OAI Schema Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#schemaObject)
 * @see [JSON Schema](http://json-schema.org/)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 24,
    'endLine' => 519,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'ref',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 33,
            'endLine' => 33,
            'startTokenPos' => 41,
            'startFilePos' => 927,
            'endTokenPos' => 43,
            'endFilePos' => 946,
          ),
        ),
        'docComment' => '/**
 * The relative or absolute path to the endpoint.
 *
 * @see [Using refs](https://swagger.io/docs/specification/using-ref/)
 *
 * @var string|class-string|object
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'schema' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'schema',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 40,
            'endLine' => 40,
            'startTokenPos' => 54,
            'startFilePos' => 1060,
            'endTokenPos' => 56,
            'endFilePos' => 1079,
          ),
        ),
        'docComment' => '/**
 * The key into Components->schemas array.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 40,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'title' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'title',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 49,
            'endLine' => 49,
            'startTokenPos' => 67,
            'startFilePos' => 1337,
            'endTokenPos' => 69,
            'endFilePos' => 1356,
          ),
        ),
        'docComment' => '/**
 * Can be used to decorate a user interface with information about the data produced by this user interface.
 *
 * Preferably short; use <code>description</code> for more details.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 49,
        'endLine' => 49,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'description',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 56,
            'endLine' => 56,
            'startTokenPos' => 80,
            'startFilePos' => 1534,
            'endTokenPos' => 82,
            'endFilePos' => 1553,
          ),
        ),
        'docComment' => '/**
 * A description will provide explanation about the purpose of the instance described by this schema.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxProperties' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'maxProperties',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 65,
            'endLine' => 65,
            'startTokenPos' => 93,
            'startFilePos' => 1843,
            'endTokenPos' => 95,
            'endFilePos' => 1862,
          ),
        ),
        'docComment' => '/**
 * The maximum number of properties allowed in an object instance.
 * An object instance is valid against this property if its number of properties is less than, or equal to, the
 * value of this attribute.
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 65,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'minProperties' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'minProperties',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 74,
            'endLine' => 74,
            'startTokenPos' => 106,
            'startFilePos' => 2155,
            'endTokenPos' => 108,
            'endFilePos' => 2174,
          ),
        ),
        'docComment' => '/**
 * The minimum number of properties allowed in an object instance.
 * An object instance is valid against this property if its number of properties is greater than, or equal to, the
 * value of this attribute.
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 74,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'required' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'required',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 82,
            'endLine' => 82,
            'startTokenPos' => 119,
            'startFilePos' => 2383,
            'endTokenPos' => 121,
            'endFilePos' => 2402,
          ),
        ),
        'docComment' => '/**
 * An object instance is valid against this property if its property set contains all elements in this property\'s
 * array value.
 *
 * @var string[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 82,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'properties' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'properties',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 91,
            'endLine' => 91,
            'startTokenPos' => 132,
            'startFilePos' => 2641,
            'endTokenPos' => 134,
            'endFilePos' => 2660,
          ),
        ),
        'docComment' => '/**
 * A collection of properties to define for an object.
 *
 * Each property is represented as an instance of the <a href="#property">Property</a> class.
 *
 * @var Property[]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'type' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'type',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 102,
            'endLine' => 102,
            'startTokenPos' => 145,
            'startFilePos' => 2969,
            'endTokenPos' => 147,
            'endFilePos' => 2988,
          ),
        ),
        'docComment' => '/**
 * The type of the schema/property.
 *
 * OpenApi v3.0: The value MUST be one of "string", "number", "integer", "boolean", "array" or "object".
 *
 * Since OpenApi v3.1 an array of types may be used.
 *
 * @var string|non-empty-array<string>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 102,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'format' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'format',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 109,
            'endLine' => 109,
            'startTokenPos' => 158,
            'startFilePos' => 3161,
            'endTokenPos' => 160,
            'endFilePos' => 3180,
          ),
        ),
        'docComment' => '/**
 * The extending format for the previously mentioned type. See Data Type Formats for further details.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'items' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'items',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 116,
            'endLine' => 116,
            'startTokenPos' => 171,
            'startFilePos' => 3323,
            'endTokenPos' => 173,
            'endFilePos' => 3342,
          ),
        ),
        'docComment' => '/**
 * Required if type is "array". Describes the type of items in the array.
 *
 * @var Items
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 116,
        'endLine' => 116,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'collectionFormat' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'collectionFormat',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 132,
            'endLine' => 132,
            'startTokenPos' => 184,
            'startFilePos' => 3952,
            'endTokenPos' => 186,
            'endFilePos' => 3971,
          ),
        ),
        'docComment' => '/**
 * Determines the format of the array if type array is used.
 *
 * Possible values are:
 * - csv: comma separated values foo,bar.
 * - ssv: space separated values foo bar.
 * - tsv: tab separated values foo\\tbar.
 * - pipes: pipe separated values foo|bar.
 * - multi: corresponds to multiple parameter instances instead of multiple values for a single instance
 * foo=bar&foo=baz. This is valid only for parameters of type <code>query</code> or <code>formData</code>. Default
 * value is csv.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 132,
        'endLine' => 132,
        'startColumn' => 5,
        'endColumn' => 52,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'default' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'default',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 139,
            'endLine' => 139,
            'startTokenPos' => 197,
            'startFilePos' => 4223,
            'endTokenPos' => 199,
            'endFilePos' => 4242,
          ),
        ),
        'docComment' => '/**
 * Sets a default value to the parameter. The type of the value depends on the defined type.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor101)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 139,
        'endLine' => 139,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maximum' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'maximum',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 148,
            'endLine' => 148,
            'startTokenPos' => 210,
            'startFilePos' => 4511,
            'endTokenPos' => 212,
            'endFilePos' => 4530,
          ),
        ),
        'docComment' => '/**
 * The maximum value allowed for a numeric property. This value must be a number.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor17)
 *
 * @var int|float
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 148,
        'endLine' => 148,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'exclusiveMaximum' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'exclusiveMaximum',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 159,
            'endLine' => 159,
            'startTokenPos' => 223,
            'startFilePos' => 4935,
            'endTokenPos' => 225,
            'endFilePos' => 4954,
          ),
        ),
        'docComment' => '/**
 * A boolean indicating whether the maximum value is excluded from the set of valid values.
 *
 * When set to true, the maximum value is excluded, and when false or not specified, it is included.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor17)
 *
 * @var bool|int|float
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 159,
        'endLine' => 159,
        'startColumn' => 5,
        'endColumn' => 52,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'minimum' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'minimum',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 168,
            'endLine' => 168,
            'startTokenPos' => 236,
            'startFilePos' => 5223,
            'endTokenPos' => 238,
            'endFilePos' => 5242,
          ),
        ),
        'docComment' => '/**
 * The minimum value allowed for a numeric property. This value must be a number.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor21)
 *
 * @var int|float
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 168,
        'endLine' => 168,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'exclusiveMinimum' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'exclusiveMinimum',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 179,
            'endLine' => 179,
            'startTokenPos' => 249,
            'startFilePos' => 5647,
            'endTokenPos' => 251,
            'endFilePos' => 5666,
          ),
        ),
        'docComment' => '/**
 * A boolean indicating whether the minimum value is excluded from the set of valid values.
 *
 * When set to true, the minimum value is excluded, and when false or not specified, it is included.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor21)
 *
 * @var bool|int|float
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 179,
        'endLine' => 179,
        'startColumn' => 5,
        'endColumn' => 52,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxLength' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'maxLength',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 191,
            'endLine' => 191,
            'startTokenPos' => 262,
            'startFilePos' => 6033,
            'endTokenPos' => 264,
            'endFilePos' => 6052,
          ),
        ),
        'docComment' => '/**
 * The maximum length of a string property.
 *
 * A string instance is valid against this property if its length is less than, or equal to, the value of this
 * attribute.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor26)
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 191,
        'endLine' => 191,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'minLength' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'minLength',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 203,
            'endLine' => 203,
            'startTokenPos' => 275,
            'startFilePos' => 6422,
            'endTokenPos' => 277,
            'endFilePos' => 6441,
          ),
        ),
        'docComment' => '/**
 * The minimum length of a string property.
 *
 * A string instance is valid against this property if its length is greater than, or equal to, the value of this
 * attribute.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor29)
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 203,
        'endLine' => 203,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'pattern' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'pattern',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 210,
            'endLine' => 210,
            'startTokenPos' => 288,
            'startFilePos' => 6615,
            'endTokenPos' => 290,
            'endFilePos' => 6634,
          ),
        ),
        'docComment' => '/**
 * A string instance is considered valid if the regular expression matches the instance successfully.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 210,
        'endLine' => 210,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'maxItems' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'maxItems',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 222,
            'endLine' => 222,
            'startTokenPos' => 301,
            'startFilePos' => 7026,
            'endTokenPos' => 303,
            'endFilePos' => 7045,
          ),
        ),
        'docComment' => '/**
 * The maximum number of items allowed in an array property.
 *
 * An array instance is valid against this property if its number of items is less than, or equal to, the value of
 * this attribute.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor42)
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 222,
        'endLine' => 222,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'minItems' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'minItems',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 234,
            'endLine' => 234,
            'startTokenPos' => 314,
            'startFilePos' => 7440,
            'endTokenPos' => 316,
            'endFilePos' => 7459,
          ),
        ),
        'docComment' => '/**
 * The minimum number of items allowed in an array property.
 *
 * An array instance is valid against this property if its number of items is greater than, or equal to, the value
 * of this attribute.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor45)
 *
 * @var int
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 234,
        'endLine' => 234,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'uniqueItems' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'uniqueItems',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 245,
            'endLine' => 245,
            'startTokenPos' => 327,
            'startFilePos' => 7822,
            'endTokenPos' => 329,
            'endFilePos' => 7841,
          ),
        ),
        'docComment' => '/**
 * A boolean value indicating whether all items in an array property must be unique.
 *
 * If this attribute is set to true, then all items in the array must be unique.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor49)
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 245,
        'endLine' => 245,
        'startColumn' => 5,
        'endColumn' => 47,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'enum' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'enum',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 257,
            'endLine' => 257,
            'startTokenPos' => 340,
            'startFilePos' => 8256,
            'endTokenPos' => 342,
            'endFilePos' => 8275,
          ),
        ),
        'docComment' => '/**
 * A collection of allowable values for a property.
 *
 * A property instance is valid against this attribute if its value is one of the values specified in this
 * collection.
 *
 * @see [JSON schema validation](http://json-schema.org/latest/json-schema-validation.html#anchor76)
 *
 * @var array<string|int|float|bool|\\UnitEnum>|class-string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 257,
        'endLine' => 257,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'multipleOf' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'multipleOf',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 265,
            'endLine' => 265,
            'startTokenPos' => 353,
            'startFilePos' => 8498,
            'endTokenPos' => 355,
            'endFilePos' => 8517,
          ),
        ),
        'docComment' => '/**
 * A numeric instance is valid against "multipleOf" if the result of the division of the instance by this
 * property\'s value is an integer.
 *
 * @var int|float
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 265,
        'endLine' => 265,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'discriminator' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'discriminator',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 275,
            'endLine' => 275,
            'startTokenPos' => 366,
            'startFilePos' => 8838,
            'endTokenPos' => 368,
            'endFilePos' => 8857,
          ),
        ),
        'docComment' => '/**
 * Adds support for polymorphism.
 *
 * The discriminator is an object name that is used to differentiate between other schemas which may satisfy the
 * payload description. See Composition and Inheritance for more details.
 *
 * @var Discriminator
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 275,
        'endLine' => 275,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'readOnly' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'readOnly',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 289,
            'endLine' => 289,
            'startTokenPos' => 379,
            'startFilePos' => 9396,
            'endTokenPos' => 381,
            'endFilePos' => 9415,
          ),
        ),
        'docComment' => '/**
 * Declares the property as "read only".
 *
 * Relevant only for Schema "properties" definitions.
 *
 * This means that it may be sent as part of a response but should not be sent as part of the request.
 * If the property is marked as readOnly being true and is in the required list, the required will take effect on
 * the response only. A property must not be marked as both readOnly and writeOnly being true. Default value is
 * false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 289,
        'endLine' => 289,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'writeOnly' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'writeOnly',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 302,
            'endLine' => 302,
            'startTokenPos' => 392,
            'startFilePos' => 9944,
            'endTokenPos' => 394,
            'endFilePos' => 9963,
          ),
        ),
        'docComment' => '/**
 * Declares the property as "write only".
 *
 * Relevant only for Schema "properties" definitions.
 * Therefore, it may be sent as part of a request but should not be sent as part of the response.
 * If the property is marked as writeOnly being true and is in the required list, the required will take effect on
 * the request only. A property must not be marked as both readOnly and writeOnly being true. Default value is
 * false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 302,
        'endLine' => 302,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'xml' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'xml',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 312,
            'endLine' => 312,
            'startTokenPos' => 405,
            'startFilePos' => 10209,
            'endTokenPos' => 407,
            'endFilePos' => 10228,
          ),
        ),
        'docComment' => '/**
 * This may be used only on properties schemas.
 *
 * It has no effect on root schemas.
 * Adds additional metadata to describe the XML representation of this property.
 *
 * @var Xml
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 312,
        'endLine' => 312,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'externalDocs' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'externalDocs',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 319,
            'endLine' => 319,
            'startTokenPos' => 418,
            'startFilePos' => 10374,
            'endTokenPos' => 420,
            'endFilePos' => 10393,
          ),
        ),
        'docComment' => '/**
 * Additional external documentation for this schema.
 *
 * @var ExternalDocumentation
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 319,
        'endLine' => 319,
        'startColumn' => 5,
        'endColumn' => 48,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'example' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'example',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 327,
            'endLine' => 327,
            'startTokenPos' => 431,
            'startFilePos' => 10695,
            'endTokenPos' => 433,
            'endFilePos' => 10714,
          ),
        ),
        'docComment' => '/**
 * A free-form property to include an example of an instance for this schema.
 *
 * To represent examples that cannot naturally be represented in JSON or YAML, a string value can be used to
 * contain the example with escaping where necessary.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 327,
        'endLine' => 327,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'examples',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 340,
            'endLine' => 340,
            'startTokenPos' => 444,
            'startFilePos' => 11175,
            'endTokenPos' => 446,
            'endFilePos' => 11194,
          ),
        ),
        'docComment' => '/**
 * Examples of the schema.
 *
 * Each example should contain a value in the correct format as specified in the parameter encoding.
 * The examples object is mutually exclusive of the example object.
 * Furthermore, if referencing a schema which contains an example, the examples value shall override the example provided by the schema.
 *
 * @since 3.1.0
 *
 * @var array<Examples>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 340,
        'endLine' => 340,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'nullable' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'nullable',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 353,
            'endLine' => 353,
            'startTokenPos' => 457,
            'startFilePos' => 11599,
            'endTokenPos' => 459,
            'endFilePos' => 11618,
          ),
        ),
        'docComment' => '/**
 * Allows sending a null value for the defined schema.
 * Default value is false.
 *
 * This must not be used when using OpenApi version 3.1,
 * instead make the "type" property an array and add "null" as a possible type.
 *
 * @var bool
 *
 * @see https://www.openapis.org/blog/2021/02/16/migrating-from-openapi-3-0-to-3-1-0
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 353,
        'endLine' => 353,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'deprecated' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'deprecated',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 361,
            'endLine' => 361,
            'startTokenPos' => 470,
            'startFilePos' => 11804,
            'endTokenPos' => 472,
            'endFilePos' => 11823,
          ),
        ),
        'docComment' => '/**
 * Specifies that a schema is deprecated and should be transitioned out of usage.
 * Default value is false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 361,
        'endLine' => 361,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'allOf' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'allOf',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 369,
            'endLine' => 369,
            'startTokenPos' => 483,
            'startFilePos' => 12077,
            'endTokenPos' => 485,
            'endFilePos' => 12096,
          ),
        ),
        'docComment' => '/**
 * An instance validates successfully against this property if it validates successfully against all schemas
 * defined by this property\'s value.
 *
 * @var array<Schema|\\OpenApi\\Attributes\\Schema>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 369,
        'endLine' => 369,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'anyOf' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'anyOf',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 377,
            'endLine' => 377,
            'startTokenPos' => 496,
            'startFilePos' => 12358,
            'endTokenPos' => 498,
            'endFilePos' => 12377,
          ),
        ),
        'docComment' => '/**
 * An instance validates successfully against this property if it validates successfully against at least one
 * schema defined by this property\'s value.
 *
 * @var array<Schema|\\OpenApi\\Attributes\\Schema>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 377,
        'endLine' => 377,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'oneOf' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'oneOf',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 385,
            'endLine' => 385,
            'startTokenPos' => 509,
            'startFilePos' => 12638,
            'endTokenPos' => 511,
            'endFilePos' => 12657,
          ),
        ),
        'docComment' => '/**
 * An instance validates successfully against this property if it validates successfully against exactly one schema
 * defined by this property\'s value.
 *
 * @var array<Schema|\\OpenApi\\Attributes\\Schema>
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 385,
        'endLine' => 385,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'not' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'not',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 390,
            'endLine' => 390,
            'startTokenPos' => 522,
            'startFilePos' => 12778,
            'endTokenPos' => 524,
            'endFilePos' => 12797,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.29.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 390,
        'endLine' => 390,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'additionalProperties' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'additionalProperties',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 397,
            'endLine' => 397,
            'startTokenPos' => 535,
            'startFilePos' => 12972,
            'endTokenPos' => 537,
            'endFilePos' => 12991,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#anchor64.
 *
 * @var bool|AdditionalProperties
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 397,
        'endLine' => 397,
        'startColumn' => 5,
        'endColumn' => 56,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'additionalItems' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'additionalItems',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 402,
            'endLine' => 402,
            'startTokenPos' => 548,
            'startFilePos' => 13124,
            'endTokenPos' => 550,
            'endFilePos' => 13143,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.10.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 402,
        'endLine' => 402,
        'startColumn' => 5,
        'endColumn' => 51,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'contains' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'contains',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 407,
            'endLine' => 407,
            'startTokenPos' => 561,
            'startFilePos' => 13269,
            'endTokenPos' => 563,
            'endFilePos' => 13288,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.14.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 407,
        'endLine' => 407,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'patternProperties' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'patternProperties',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 412,
            'endLine' => 412,
            'startTokenPos' => 574,
            'startFilePos' => 13423,
            'endTokenPos' => 576,
            'endFilePos' => 13442,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.19.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 412,
        'endLine' => 412,
        'startColumn' => 5,
        'endColumn' => 53,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dependencies' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'dependencies',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 417,
            'endLine' => 417,
            'startTokenPos' => 587,
            'startFilePos' => 13572,
            'endTokenPos' => 589,
            'endFilePos' => 13591,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.21.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 417,
        'endLine' => 417,
        'startColumn' => 5,
        'endColumn' => 48,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'propertyNames' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'propertyNames',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 422,
            'endLine' => 422,
            'startTokenPos' => 600,
            'startFilePos' => 13722,
            'endTokenPos' => 602,
            'endFilePos' => 13741,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/latest/json-schema-validation.html#rfc.section.6.22.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 422,
        'endLine' => 422,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'const' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => 'const',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 427,
            'endLine' => 427,
            'startTokenPos' => 613,
            'startFilePos' => 13872,
            'endTokenPos' => 615,
            'endFilePos' => 13891,
          ),
        ),
        'docComment' => '/**
 * http://json-schema.org/draft/2020-12/json-schema-validation.html#rfc.section.6.1.3.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 427,
        'endLine' => 427,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => '_types',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'title\' => \'string\', \'description\' => \'string\', \'required\' => \'[string]\', \'format\' => \'string\', \'collectionFormat\' => [\'csv\', \'ssv\', \'tsv\', \'pipes\', \'multi\'], \'maximum\' => \'number\', \'exclusiveMaximum\' => \'boolean|integer|number\', \'minimum\' => \'number\', \'exclusiveMinimum\' => \'boolean|integer|number\', \'maxLength\' => \'integer\', \'minLength\' => \'integer\', \'pattern\' => \'string\', \'maxItems\' => \'integer\', \'minItems\' => \'integer\', \'uniqueItems\' => \'boolean\', \'multipleOf\' => \'integer\', \'allOf\' => \'[\' . \\OpenApi\\Annotations\\Schema::class . \']\', \'oneOf\' => \'[\' . \\OpenApi\\Annotations\\Schema::class . \']\', \'anyOf\' => \'[\' . \\OpenApi\\Annotations\\Schema::class . \']\']',
          'attributes' => 
          array (
            'startLine' => 432,
            'endLine' => 452,
            'startTokenPos' => 628,
            'startFilePos' => 13958,
            'endTokenPos' => 807,
            'endFilePos' => 14711,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 432,
        'endLine' => 452,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Discriminator::class => \'discriminator\', \\OpenApi\\Annotations\\Items::class => \'items\', \\OpenApi\\Annotations\\Property::class => [\'properties\', \'property\'], \\OpenApi\\Annotations\\ExternalDocumentation::class => \'externalDocs\', \\OpenApi\\Annotations\\Examples::class => [\'examples\', \'example\'], \\OpenApi\\Annotations\\Xml::class => \'xml\', \\OpenApi\\Annotations\\AdditionalProperties::class => \'additionalProperties\', \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 457,
            'endLine' => 466,
            'startTokenPos' => 820,
            'startFilePos' => 14779,
            'endTokenPos' => 906,
            'endFilePos' => 15168,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 457,
        'endLine' => 466,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'name' => '_parents',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Components::class, \\OpenApi\\Annotations\\Parameter::class, \\OpenApi\\Annotations\\PathParameter::class, \\OpenApi\\Annotations\\MediaType::class, \\OpenApi\\Annotations\\Header::class]',
          'attributes' => 
          array (
            'startLine' => 471,
            'endLine' => 477,
            'startTokenPos' => 919,
            'startFilePos' => 15237,
            'endTokenPos' => 946,
            'endFilePos' => 15375,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 471,
        'endLine' => 477,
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
        'startLine' => 482,
        'endLine' => 496,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'currentClassName' => 'OpenApi\\Annotations\\Schema',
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
                'startLine' => 501,
                'endLine' => 501,
                'startTokenPos' => 1060,
                'startFilePos' => 15884,
                'endTokenPos' => 1061,
                'endFilePos' => 15885,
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
            'startLine' => 501,
            'endLine' => 501,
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
                'startLine' => 501,
                'endLine' => 501,
                'startTokenPos' => 1070,
                'startFilePos' => 15902,
                'endTokenPos' => 1071,
                'endFilePos' => 15903,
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
            'startLine' => 501,
            'endLine' => 501,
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
                'startLine' => 501,
                'endLine' => 501,
                'startTokenPos' => 1080,
                'startFilePos' => 15920,
                'endTokenPos' => 1080,
                'endFilePos' => 15921,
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
            'startLine' => 501,
            'endLine' => 501,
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
                'startLine' => 501,
                'endLine' => 501,
                'startTokenPos' => 1087,
                'startFilePos' => 15935,
                'endTokenPos' => 1087,
                'endFilePos' => 15938,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 501,
            'endLine' => 501,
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
        'startLine' => 501,
        'endLine' => 518,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Schema',
        'implementingClassName' => 'OpenApi\\Annotations\\Schema',
        'currentClassName' => 'OpenApi\\Annotations\\Schema',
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