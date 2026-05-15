<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Parameter.php-PHPStan\BetterReflection\Reflection\ReflectionClass-OpenApi\Annotations\Parameter
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-9c220f463d7ba7d33490b1a8d94910260978815f7bef3b06197e1390d12ad4fc-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'OpenApi\\Annotations\\Parameter',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../zircote/swagger-php/src/Annotations/Parameter.php',
      ),
    ),
    'namespace' => 'OpenApi\\Annotations',
    'name' => 'OpenApi\\Annotations\\Parameter',
    'shortName' => 'Parameter',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Describes a single operation parameter.
 *
 * A unique parameter is defined by a combination of a name and location.
 *
 * @see [OAA Parameter Object](https://github.com/OAI/OpenAPI-Specification/blob/main/versions/3.1.0.md#parameter-object)
 *
 * @Annotation
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 299,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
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
            'startTokenPos' => 41,
            'startFilePos' => 652,
            'endTokenPos' => 43,
            'endFilePos' => 671,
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
      'parameter' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'parameter',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 36,
            'startTokenPos' => 54,
            'startFilePos' => 841,
            'endTokenPos' => 56,
            'endFilePos' => 860,
          ),
        ),
        'docComment' => '/**
 * The key into <code>Components::parameters</code> or <code>PathItem::parameters</code> array.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 45,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'name' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'name',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 48,
            'endLine' => 48,
            'startTokenPos' => 67,
            'startFilePos' => 1348,
            'endTokenPos' => 69,
            'endFilePos' => 1367,
          ),
        ),
        'docComment' => '/**
 * The (case-sensitive) name of the parameter.
 *
 * If in is "path", the name field must correspond to the associated path segment from the path field in the Paths Object.
 *
 * If in is "header" and the name field is "Accept", "Content-Type" or "Authorization", the parameter definition shall be ignored.
 * For all other cases, the name corresponds to the parameter name used by the in property.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'in' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'in',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 57,
            'endLine' => 57,
            'startTokenPos' => 80,
            'startFilePos' => 1541,
            'endTokenPos' => 82,
            'endFilePos' => 1560,
          ),
        ),
        'docComment' => '/**
 * The location of the parameter.
 *
 * Possible values are "query", "header", "path" or "cookie".
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 57,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 38,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'description',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 68,
            'endLine' => 68,
            'startTokenPos' => 93,
            'startFilePos' => 1801,
            'endTokenPos' => 95,
            'endFilePos' => 1820,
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
        'startLine' => 68,
        'endLine' => 68,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'required',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 106,
            'startFilePos' => 2126,
            'endTokenPos' => 108,
            'endFilePos' => 2145,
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
        'startLine' => 78,
        'endLine' => 78,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'deprecated',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 85,
            'endLine' => 85,
            'startTokenPos' => 119,
            'startFilePos' => 2303,
            'endTokenPos' => 121,
            'endFilePos' => 2322,
          ),
        ),
        'docComment' => '/**
 * Specifies that a parameter is deprecated and should be transitioned out of usage.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 85,
        'endLine' => 85,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'allowEmptyValue' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'allowEmptyValue',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 98,
            'endLine' => 98,
            'startTokenPos' => 132,
            'startFilePos' => 2723,
            'endTokenPos' => 134,
            'endFilePos' => 2742,
          ),
        ),
        'docComment' => '/**
 * Sets the ability to pass empty-valued parameters.
 *
 * This is valid only for query parameters and allows sending a parameter with an empty value.
 *
 * Default value is false.
 *
 * If style is used, and if behavior is n/a (cannot be serialized), the value of allowEmptyValue shall be ignored.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 98,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 51,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'style' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'style',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 107,
            'endLine' => 107,
            'startTokenPos' => 145,
            'startFilePos' => 3044,
            'endTokenPos' => 147,
            'endFilePos' => 3063,
          ),
        ),
        'docComment' => '/**
 * Describes how the parameter value will be serialized depending on the type of the parameter value.
 *
 * Default values (based on value of in): for query - form; for path - simple; for header - simple; for cookie - form.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 107,
        'endLine' => 107,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'explode' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'explode',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 119,
            'endLine' => 119,
            'startTokenPos' => 158,
            'startFilePos' => 3474,
            'endTokenPos' => 160,
            'endFilePos' => 3493,
          ),
        ),
        'docComment' => '/**
 * When this is true, parameter values of type array or object generate separate parameters for each value of the array or key-value pair of the map.
 *
 * For other types of parameters this property has no effect.
 *
 * When style is form, the default value is true.
 * For all other styles, the default value is false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 119,
        'endLine' => 119,
        'startColumn' => 5,
        'endColumn' => 43,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'allowReserved' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'allowReserved',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 130,
            'endLine' => 130,
            'startTokenPos' => 171,
            'startFilePos' => 3851,
            'endTokenPos' => 173,
            'endFilePos' => 3870,
          ),
        ),
        'docComment' => '/**
 * Determines whether the parameter value should allow reserved characters, as defined by RFC3986 :/?#[]@!$&\'()*+,;= to be included without percent-encoding.
 *
 * This property only applies to parameters with an in value of query.
 *
 * The default value is false.
 *
 * @var bool
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 130,
        'endLine' => 130,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'schema' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'schema',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 137,
            'endLine' => 137,
            'startTokenPos' => 184,
            'startFilePos' => 3997,
            'endTokenPos' => 186,
            'endFilePos' => 4016,
          ),
        ),
        'docComment' => '/**
 * The schema defining the type used for the parameter.
 *
 * @var Schema
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 137,
        'endLine' => 137,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'example',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 147,
            'endLine' => 147,
            'startTokenPos' => 197,
            'startFilePos' => 4568,
            'endTokenPos' => 199,
            'endFilePos' => 4587,
          ),
        ),
        'docComment' => '/**
 * Example of the media type.
 *
 * The example should match the specified schema and encoding properties if present.
 * The example object is mutually exclusive of the examples object.
 * Furthermore, if referencing a schema which contains an example, the example value shall override the example provided by the schema.
 * To represent examples of media types that cannot naturally be represented in JSON or YAML, a string value can contain the example with escaping where necessary.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 147,
        'endLine' => 147,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'examples',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 158,
            'endLine' => 158,
            'startTokenPos' => 210,
            'startFilePos' => 5024,
            'endTokenPos' => 212,
            'endFilePos' => 5043,
          ),
        ),
        'docComment' => '/**
 * Examples of the parameter.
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
        'startLine' => 158,
        'endLine' => 158,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'content',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 168,
            'endLine' => 168,
            'startTokenPos' => 223,
            'startFilePos' => 5330,
            'endTokenPos' => 225,
            'endFilePos' => 5349,
          ),
        ),
        'docComment' => '/**
 * A map containing the representations for the parameter.
 *
 * The key is the media type and the value describes it.
 * The map must only contain one entry.
 *
 * @var array<MediaType>|JsonContent|XmlContent|Attachable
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
      'matrix' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'matrix',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 175,
            'endLine' => 175,
            'startTokenPos' => 236,
            'startFilePos' => 5519,
            'endTokenPos' => 238,
            'endFilePos' => 5538,
          ),
        ),
        'docComment' => '/**
 * Path-style parameters defined by RFC6570.
 *
 * @see [RFC6570](https://tools.ietf.org/html/rfc6570#section-3.2.7)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 175,
        'endLine' => 175,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'label' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'label',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 182,
            'endLine' => 182,
            'startTokenPos' => 249,
            'startFilePos' => 5708,
            'endTokenPos' => 251,
            'endFilePos' => 5727,
          ),
        ),
        'docComment' => '/**
 * Label style parameters defined by RFC6570.
 *
 * @see [RFC6570](https://tools.ietf.org/html/rfc6570#section-3.2.5)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 182,
        'endLine' => 182,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'form' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'form',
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
            'startFilePos' => 6038,
            'endTokenPos' => 264,
            'endFilePos' => 6057,
          ),
        ),
        'docComment' => '/**
 * Form style parameters defined by RFC6570.
 *
 * This option replaces collectionFormat with a csv (when explode is false) or multi (when explode is true) value from OpenAPI 2.0.
 *
 * @see [RFC6570](https://tools.ietf.org/html/rfc6570#section-3.2.8)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 191,
        'endLine' => 191,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'simple' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'simple',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 202,
            'endLine' => 202,
            'startTokenPos' => 275,
            'startFilePos' => 6341,
            'endTokenPos' => 277,
            'endFilePos' => 6360,
          ),
        ),
        'docComment' => '/**
 * Simple style parameters defined by RFC6570.
 *
 * This option replaces collectionFormat with a csv value from OpenAPI 2.0.
 *
 * @see [RFC6570](https://tools.ietf.org/html/rfc6570#section-3.2.2)
 *
 * @var array
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 202,
        'endLine' => 202,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'spaceDelimited' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'spaceDelimited',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 211,
            'endLine' => 211,
            'startTokenPos' => 288,
            'startFilePos' => 6554,
            'endTokenPos' => 290,
            'endFilePos' => 6573,
          ),
        ),
        'docComment' => '/**
 * Space separated array values.
 *
 * This option replaces collectionFormat equal to ssv from OpenAPI 2.0.
 *
 * @var array
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 211,
        'endLine' => 211,
        'startColumn' => 5,
        'endColumn' => 50,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'pipeDelimited' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'pipeDelimited',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 220,
            'endLine' => 220,
            'startTokenPos' => 301,
            'startFilePos' => 6767,
            'endTokenPos' => 303,
            'endFilePos' => 6786,
          ),
        ),
        'docComment' => '/**
 * Pipe separated array values.
 *
 * This option replaces collectionFormat equal to pipes from OpenAPI 2.0.
 *
 * @var array
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 220,
        'endLine' => 220,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'deepObject' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => 'deepObject',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\OpenApi\\Generator::UNDEFINED',
          'attributes' => 
          array (
            'startLine' => 225,
            'endLine' => 225,
            'startTokenPos' => 314,
            'startFilePos' => 6911,
            'endTokenPos' => 316,
            'endFilePos' => 6930,
          ),
        ),
        'docComment' => '/**
 * Provides a simple way of rendering nested objects using form parameters.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 225,
        'endLine' => 225,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_required' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => '_required',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'name\', \'in\']',
          'attributes' => 
          array (
            'startLine' => 230,
            'endLine' => 230,
            'startTokenPos' => 329,
            'startFilePos' => 7000,
            'endTokenPos' => 334,
            'endFilePos' => 7013,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 230,
        'endLine' => 230,
        'startColumn' => 5,
        'endColumn' => 46,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_types' => 
      array (
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => '_types',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'name\' => \'string\', \'in\' => [\'query\', \'header\', \'path\', \'cookie\'], \'description\' => \'string\', \'style\' => [\'matrix\', \'label\', \'form\', \'simple\', \'spaceDelimited\', \'pipeDelimited\', \'deepObject\'], \'required\' => \'boolean\']',
          'attributes' => 
          array (
            'startLine' => 235,
            'endLine' => 241,
            'startTokenPos' => 347,
            'startFilePos' => 7080,
            'endTokenPos' => 415,
            'endFilePos' => 7344,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 235,
        'endLine' => 241,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => '_nested',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Schema::class => \'schema\', \\OpenApi\\Annotations\\Examples::class => [\'examples\', \'example\'], \\OpenApi\\Annotations\\Attachable::class => [\'attachables\']]',
          'attributes' => 
          array (
            'startLine' => 246,
            'endLine' => 250,
            'startTokenPos' => 428,
            'startFilePos' => 7412,
            'endTokenPos' => 464,
            'endFilePos' => 7551,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 246,
        'endLine' => 250,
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
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'name' => '_parents',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\\OpenApi\\Annotations\\Components::class, \\OpenApi\\Annotations\\PathItem::class, \\OpenApi\\Annotations\\Operation::class, \\OpenApi\\Annotations\\Get::class, \\OpenApi\\Annotations\\Post::class, \\OpenApi\\Annotations\\Put::class, \\OpenApi\\Annotations\\Delete::class, \\OpenApi\\Annotations\\Patch::class, \\OpenApi\\Annotations\\Head::class, \\OpenApi\\Annotations\\Options::class, \\OpenApi\\Annotations\\Trace::class]',
          'attributes' => 
          array (
            'startLine' => 255,
            'endLine' => 267,
            'startTokenPos' => 477,
            'startFilePos' => 7620,
            'endTokenPos' => 534,
            'endFilePos' => 7877,
          ),
        ),
        'docComment' => '/**
 * @inheritdoc
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 255,
        'endLine' => 267,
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
                'startLine' => 272,
                'endLine' => 272,
                'startTokenPos' => 551,
                'startFilePos' => 7960,
                'endTokenPos' => 552,
                'endFilePos' => 7961,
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
            'startLine' => 272,
            'endLine' => 272,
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
                'startLine' => 272,
                'endLine' => 272,
                'startTokenPos' => 561,
                'startFilePos' => 7978,
                'endTokenPos' => 562,
                'endFilePos' => 7979,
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
            'startLine' => 272,
            'endLine' => 272,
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
                'startLine' => 272,
                'endLine' => 272,
                'startTokenPos' => 571,
                'startFilePos' => 7996,
                'endTokenPos' => 571,
                'endFilePos' => 7997,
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
            'startLine' => 272,
            'endLine' => 272,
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
                'startLine' => 272,
                'endLine' => 272,
                'startTokenPos' => 578,
                'startFilePos' => 8011,
                'endTokenPos' => 578,
                'endFilePos' => 8014,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 272,
            'endLine' => 272,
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
        'startLine' => 272,
        'endLine' => 290,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'currentClassName' => 'OpenApi\\Annotations\\Parameter',
        'aliasName' => NULL,
      ),
      'identity' => 
      array (
        'name' => 'identity',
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
 * @inheritdoc
 */',
        'startLine' => 295,
        'endLine' => 298,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'OpenApi\\Annotations',
        'declaringClassName' => 'OpenApi\\Annotations\\Parameter',
        'implementingClassName' => 'OpenApi\\Annotations\\Parameter',
        'currentClassName' => 'OpenApi\\Annotations\\Parameter',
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