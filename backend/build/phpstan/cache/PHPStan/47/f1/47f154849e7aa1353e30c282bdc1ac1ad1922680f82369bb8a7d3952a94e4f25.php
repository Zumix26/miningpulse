<?php declare(strict_types = 1);

// osfsl-/home/nick/pest-control.pro/backend/vendor/composer/../darkaonline/l5-swagger/src/Console/GenerateDocsCommand.php-PHPStan\BetterReflection\Reflection\ReflectionClass-L5Swagger\Console\GenerateDocsCommand
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-0ac08ca7561652908cbc3621a5ad40dbd44a6e110d131c127d04503d5399ad9f-8.4.21-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'filename' => '/home/nick/pest-control.pro/backend/vendor/composer/../darkaonline/l5-swagger/src/Console/GenerateDocsCommand.php',
      ),
    ),
    'namespace' => 'L5Swagger\\Console',
    'name' => 'L5Swagger\\Console\\GenerateDocsCommand',
    'shortName' => 'GenerateDocsCommand',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 9,
    'endLine' => 74,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Console\\Command',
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
      'signature' => 
      array (
        'declaringClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'implementingClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'name' => 'signature',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'l5-swagger:generate {documentation?} {--all}\'',
          'attributes' => 
          array (
            'startLine' => 21,
            'endLine' => 21,
            'startTokenPos' => 59,
            'startFilePos' => 392,
            'endTokenPos' => 59,
            'endFilePos' => 437,
          ),
        ),
        'docComment' => '/**
 * The name and signature of the console command.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 21,
        'endLine' => 21,
        'startColumn' => 5,
        'endColumn' => 74,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'description' => 
      array (
        'declaringClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'implementingClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'name' => 'description',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'Regenerate docs\'',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 28,
            'startTokenPos' => 70,
            'startFilePos' => 552,
            'endTokenPos' => 70,
            'endFilePos' => 568,
          ),
        ),
        'docComment' => '/**
 * The console command description.
 *
 * @var string
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 47,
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
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 11,
        'endLine' => 14,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'L5Swagger\\Console',
        'declaringClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'implementingClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'currentClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'aliasName' => NULL,
      ),
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'generatorFactory' => 
          array (
            'name' => 'generatorFactory',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'L5Swagger\\GeneratorFactory',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 38,
            'endLine' => 38,
            'startColumn' => 28,
            'endColumn' => 61,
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
 * Execute the console command.
 *
 * @param  GeneratorFactory  $generatorFactory
 * @return void
 *
 * @throws L5SwaggerException
 */',
        'startLine' => 38,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'L5Swagger\\Console',
        'declaringClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'implementingClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'currentClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'aliasName' => NULL,
      ),
      'generateDocumentation' => 
      array (
        'name' => 'generateDocumentation',
        'parameters' => 
        array (
          'generatorFactory' => 
          array (
            'name' => 'generatorFactory',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'L5Swagger\\GeneratorFactory',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 67,
            'endLine' => 67,
            'startColumn' => 44,
            'endColumn' => 77,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'documentation' => 
          array (
            'name' => 'documentation',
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
            'startLine' => 67,
            'endLine' => 67,
            'startColumn' => 80,
            'endColumn' => 100,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param  GeneratorFactory  $generatorFactory
 * @param  string  $documentation
 *
 * @throws L5SwaggerException
 */',
        'startLine' => 67,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'L5Swagger\\Console',
        'declaringClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'implementingClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
        'currentClassName' => 'L5Swagger\\Console\\GenerateDocsCommand',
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